<?php

namespace app\modules\stockDelivery\models;

use Yii;


use app\modules\setup\models\Item;
use app\modules\distribution\models\Warehouse;
use app\modules\setup\models\Uom;


/**
 * This is the model class for table "delivered_item".
 *
 * @property integer $id
 * @property integer $stock_delivery_id
 * @property integer $item_id
 * @property integer $warehouse_id
 * @property integer $item_uom
 * @property string $item_qty
 * @property string $delivered_item_updated_by
 * @property string $delivered_item_updated_on
 * @property string $delivered_item_update_ops
 * @property integer $alt_item_uom
 * @property string $alt_item_qty
 *
 * @property Item $item
 * @property StockDelivery $stockDelivery
 * @property Uom $itemUom
 * @property Warehouse $warehouse
 */
class DeliveredItem extends \yii\db\ActiveRecord
{
	
	public $ordered_uom;
	public $ordered_quantity;
	public $display_def_uom;
	public $display_alt_uom;
	public $display_item_name;
	public $received_quantity;
	public $remaining_quantity, $stock_qty;
	
	
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'delivered_item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_id', 'warehouse_id','item_uom','item_qty'], 'required'],
            [['id', 'stock_delivery_id', 'item_id', 'warehouse_id', 'item_uom', 'alt_item_uom'], 'integer'],
            [['item_qty', 'alt_item_qty'], 'number'],
            [['delivered_item_updated_on', 'alt_item_uom'], 'safe'],
            [['delivered_item_updated_by'], 'string', 'max' => 10],
            [['delivered_item_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'stock_delivery_id' => 'Stock Delivery ID',
            'item_id' => 'Item ID',
            'warehouse_id' => 'Warehouse ID',
            'item_uom' => 'Item Uom',
            'item_qty' => 'Item Qty',
            'delivered_item_updated_by' => 'Delivered Item Updated By',
            'delivered_item_updated_on' => 'Delivered Item Updated On',
            'delivered_item_update_ops' => 'Delivered Item Update Ops',
            'alt_item_uom' => 'Alt Item Uom',
            'alt_item_qty' => 'Alt Item Qty',
            'stock_qty'     => 'Qty in Stock',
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
    public function getStockDelivery()
    {
        return $this->hasOne(StockDelivery::className(), ['id' => 'stock_delivery_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'item_uom']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::className(), ['id' => 'warehouse_id']);
    }

//-----------------------------------------------------------------------------------------------------------------------------------

	public function getReceived()
    {
        $stockModel = new StockDelivery;
		$this->received_quantity = 0;
		
		
		$stockModel = StockDelivery::findOne(['id' => $this->stock_delivery_id]);
		$countStockWithSameSalesOrder = StockDelivery::find()->where(['sales_order_id' => $stockModel->sales_order_id])->count();
		$itemsStockWithSameSalesOrder = StockDelivery::find()->where(['sales_order_id' => $stockModel->sales_order_id])->all();
		
		if($stockModel->stock_delivery_status != "CAN"){
			$this->received_quantity = $this->item_qty;
		}else{
			$this->received_quantity = 0;
		}
		
		if($countStockWithSameSalesOrder > 1){
			            foreach($itemsStockWithSameSalesOrder as $i => $itemstockWithSameOrder ){
											if($itemstockWithSameOrder->id != $this->stock_delivery_id && $itemstockWithSameOrder->stock_delivery_status != "CAN"){
												        
														$countItem = DeliveredItem::find()->where(['stock_delivery_id' => $itemstockWithSameOrder->id])->count();
														$items = DeliveredItem::find()->where(['stock_delivery_id' => $itemstockWithSameOrder->id])->all();
														
														
                                                        foreach($items as $k => $item){
                                                                 if($item->item_id == $this->item_id){															
																			$this->received_quantity = $this->received_quantity  + $item->item_qty;
																 }
														}
													}
											}
									
		}
		return $this?($this->received_quantity<1?0:$this->received_quantity):'';
		
    }
	
	public function getOrdQty()
    {
		
        $items = StockDelivery::findOne(['id' => $this->stock_delivery_id]);
		
		$OrderedQuantity = SalesItem::findAll(['sales_order_id' => $items->sales_order_id] );
		foreach( $OrderedQuantity as $orderedQuantity){
			if($orderedQuantity->item_id == $this->item_id){
				$this->ordered_quantity = $orderedQuantity->sales_item_qty;
				break;
			}
		}
		return $this?$this->ordered_quantity:'';
    }
	
	public function getRemQty()
    {
		
        $this->remaining_quantity = $this->ordered_quantity - $this->received_quantity;
		return $this?($this->remaining_quantity<1?0:$this->remaining_quantity):'';
    }
		
	public function getFormRemQty($ItemId,$SalesId)
    {
		$countStockWithSameSalesOrder = StockDelivery::find()->where(['sales_order_id' => $SalesId])->count();
		$itemsStockWithSameSalesOrder = StockDelivery::find()->where(['sales_order_id' => $SalesId])->one();
        if($countStockWithSameSalesOrder > 0){
					$items = DeliveredItem::find()->where(['stock_delivery_id' => $itemsStockWithSameSalesOrder->id])->all();
														
														
			foreach($items as $k => $item) {
					 if($item->item_id == $ItemId){															
					$item->getReceived();
					$item->getOrdQty();
					$item->remaining_quantity = $item->ordered_quantity - $item->received_quantity;
					return $item?($item->remaining_quantity<1?0:$item->remaining_quantity):'';
				}
			}
							
                                                       
		} else {
			$this->remaining_quantity = $this->ordered_quantity - $this->received_quantity;
            $this->remaining_quantity = $this->remaining_quantity < 1 ? 0 : $this->remaining_quantity;
			return $this?($this->remaining_quantity<1?0:$this->remaining_quantity):'';
		}        
		
	}

	public function getDefUom()
    {
        $model=Uom::findOne($this->item_uom);
		//$itemuom = Uom::findOne($model->purchase_order_item_uom);
		return $model?$model->uom_code:'';
    }
	
	public function getAltUom()
    {
        $model=Uom::findOne($this->alt_item_uom);
		//$itemuom = Uom::findOne($model->purchase_order_item_uom);
		return $model?$model->uom_code:'';
    }
}
