<?php

namespace app\modules\stock\models;

use Yii;

use app\modules\stock\models\StockReceipt;
use app\modules\stock\models\PurchaseOrderItem;
use app\modules\distribution\models\Warehouse;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\ItemUom;
/**
 * This is the model class for table "received_item".
 *
 * @property integer $id
 * @property integer $stock_receipt_id
 * @property integer $item_id
 * @property integer $warehouse_id
 * @property integer $def_item_uom
 * @property string $def_item_qty
 * @property string $received_item_updated_by
 * @property string $received_item_updated_on
 * @property string $received_item_update_ops
 * @property integer $alt_item_uom
 * @property string $alt_item_qty
 *
 * @property Item $item
 * @property StockReceipt $stockReceipt
 * @property Warehouse $warehouse
 */
class ReceivedItem extends \yii\db\ActiveRecord
{ 
    //here goes the user define variable
	public $ordered_uom;
	public $ordered_quantity;
	public $display_def_uom;
	public $display_alt_uom;
	public $display_item_name;
	public $received_quantity;
	public $remaining_quantity;
	
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'received_item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['def_item_qty', 'def_item_uom', 'item_id', 'warehouse_id'], 'required'],
            [['id', 'stock_receipt_id', 'item_id', 'warehouse_id', 'def_item_uom', 'alt_item_uom'], 'integer'],
            [['def_item_qty', 'alt_item_qty'], 'number'],
            [['received_item_updated_on'], 'safe'],
            [['received_item_updated_by'], 'string', 'max' => 10],
            [['received_item_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'stock_receipt_id' => 'Stock Receipt ID',
            'item_id' => 'Item ID',
            'warehouse_id' => 'Warehouse ID',
            'def_item_uom' => 'Def Item Uom',
            'def_item_qty' => 'Def Item Qty',
            'received_item_updated_by' => 'Received Item Updated By',
            'received_item_updated_on' => 'Received Item Updated On',
            'received_item_update_ops' => 'Received Item Update Ops',
            'alt_item_uom' => 'Alt Item Uom',
            'alt_item_qty' => 'Alt Item Qty',
            'ordered_uom' => 'Ordered Uom',
	        'ordered_quantity' => 'Ordered Quantity',
			'received_quantity' => 'rcv Qty',
			'remaining_quantity' => 'rem Qty',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockReceipt()
    {
        return $this->hasOne(StockReceipt::className(), ['id' => 'stock_receipt_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
   
//--------------------------------------------------------------
   public function getWarehouse()
    {
        return $this->hasOne(Warehouse::className(), ['id' => 'warehouse_id']);
    }


	public function getDefUom()
    {
        $model=Uom::findOne($this->def_item_uom);
		//$itemuom = Uom::findOne($model->purchase_order_item_uom);
		return $model?$model->uom_code:'';
    }
	
	public function getAltUom()
    {
        $model=Uom::findOne($this->alt_item_uom);
		//$itemuom = Uom::findOne($model->purchase_order_item_uom);
		return $model?$model->uom_code:'';
    }
	
	
	public function getReceived()
    {
        $stockModel = new StockReceipt;
		
		
		
		$stockModel = StockReceipt::findOne(['id' => $this->stock_receipt_id]);
		
		
		$countStockWithSamePurchaseOrder = StockReceipt::find()->where(['purchase_order_id' => $stockModel->purchase_order_id])->count();
		$itemsStockWithSamePurchaseOrder = StockReceipt::find()->where(['purchase_order_id' => $stockModel->purchase_order_id])->all();
		
		if($stockModel->stock_receipt_status != "CAN"){
			$this->received_quantity = $this->def_item_qty;
		}else{
			$this->received_quantity = 0;
		}
		
		
		if($countStockWithSamePurchaseOrder > 1){
			            foreach($itemsStockWithSamePurchaseOrder as $i => $itemstockWithSamePurchaseOrder){
											if($itemstockWithSamePurchaseOrder->id != $this->stock_receipt_id && $itemstockWithSamePurchaseOrder->stock_receipt_status != "CAN"){
												        
														$countItem = ReceivedItem::find()->where(['stock_receipt_id' => $itemstockWithSamePurchaseOrder->id])->count();
														$items = ReceivedItem::find()->where(['stock_receipt_id' => $itemstockWithSamePurchaseOrder->id])->all();
														
														
                                                        foreach($items as $k => $item){
                                                                 if($item->item_id == $this->item_id){															
																			$this->received_quantity = $this->received_quantity  + $item->def_item_qty;
																 }
														}
													}
											}
									
				}
		
		return $this?$this->received_quantity:'';
		
    }
	
	public function getOrdQty()
    {
		
        $items = StockReceipt::findOne(['id' => $this->stock_receipt_id]);
		
		$OrderedQuantity = PurchaseOrderItem::findAll(['purchase_order_id' => $items->purchase_order_id] );
		foreach( $OrderedQuantity as $orderedQuantity){
			if($orderedQuantity->item_id == $this->item_id){
				$this->ordered_quantity = $orderedQuantity->purchase_order_item_qty;
				break;
			}
		}
		return $this?$this->ordered_quantity:'';
    }
	
	public function getRemQty()
    {
		
        $this->remaining_quantity = $this->ordered_quantity - $this->received_quantity;
		return $this?$this->remaining_quantity:'';
    }
	
	
	public function changeCostPrice($purchaseOrderId,$itemId,$itemQty,$uomId){
		
		$numberOfIteminStock = 0;
		$totalItems = 0;
		$itemPrice = 0;
		$average = 0;
		$items = ItemUom::findAll(['item_id' => $itemId]);
		
		foreach($items as $item){
					if($item->uom_id == $uomId){
					$itemPrice = $item->item_cost_price;
					break;
				}	
		}	
			
		$purchaseItems = PurchaseOrderItem::findAll(['purchase_order_id' => $purchaseOrderId]);
		
		foreach($purchaseItems as $purchaseitem){
			if($purchaseitem->item_id == $itemId){
				$purchasePrice = $purchaseitem->purchase_order_item_rate;
				break;
			}
		}
		
		if($itemPrice>0){
			if( $itemPrice != $purchasePrice){
			$itemsInStock = Stock::findAll(['item_id' => $itemId]);
			 
			 foreach($itemsInStock as $stockItem){
				 $numberOfIteminStock = $numberOfIteminStock + $stockItem->quantity;
			 }
			 
			 $totalItems = $numberOfIteminStock + $itemQty;
			 $totalPrice = (($numberOfIteminStock * $itemPrice) + ($itemQty * $purchasePrice));
			 
			 $average = $totalPrice / $totalItems;
			 
			 $item->item_cost_price = $average;
			 
			 $item->save();
		}
		}
	}
		
	public function getFormRemQty($ItemId,$PurchaseId)
    {
		$countStockWithSamePurchaseOrder = StockReceipt::find()->where(['purchase_order_id' => $PurchaseId])->count();
		$itemsStockWithSamePurchaseOrder = StockReceipt::find()->where(['purchase_order_id' => $PurchaseId])->one();
        if($countStockWithSamePurchaseOrder > 0){
					$items = ReceivedItem::find()->where(['stock_receipt_id' => $itemsStockWithSamePurchaseOrder->id])->all();
														
														
                                                        foreach($items as $k => $item){
                                                                 if($item->item_id == $ItemId){															
																$item->getReceived();
																$item->getOrdQty();
																$item->remaining_quantity = $item->ordered_quantity - $item->received_quantity;
																return $item?$item->remaining_quantity:'';
					                                     }
														}
							
                                                       
					}
		else{
			$this->remaining_quantity = $this->ordered_quantity - $this->received_quantity;
			return $this?$this->remaining_quantity:'';
		}        
		
	}
	
}
