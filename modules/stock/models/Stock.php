<?php

namespace app\modules\Stock\models;


use Yii;



use app\modules\setup\models\Item;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\Uom;
use app\modules\distribution\models\Warehouse;
use app\modules\distribution\models\Branch;
/**
 * This is the model class for table "stock".
 *
 * @property integer $id
 * @property integer $item_id
 * @property integer $uom_id
 * @property integer $warehouse_id
 * @property string $quantity
 *
 * @property Item $item
 * @property Uom $uom
 * @property Warehouse $warehouse
 */
class Stock extends \yii\db\ActiveRecord
{
    public $branch_id;//added to search the data according branc
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'stock';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [

            [['id', 'item_id', 'uom_id', 'warehouse_id'], 'integer'],
            [['quantity'], 'number'],
            ['branch_id', 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'item_id' => 'Item ID',
            'uom_id' => 'Uom ID',
            'warehouse_id' => 'Warehouse ID',
            'quantity' => 'Quantity',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }

    public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'uom_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::className(), ['id' => 'warehouse_id']);
    }

    //--------------------------------------------------------------------
    public function getItemCost()
    {
        return $this->hasOne(ItemUom::className(), ['item_id' => 'item_id', 'uom_id' => 'uom_id']);
    }

    public function getStockitem($itemId,$warehouseId,$uomId,$rcvdefQty)
    {
        $modelStockItem = new Stock();

        $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $warehouseId])->count();
        $stockWarehouse = Stock::find()->where(['warehouse_id' => $warehouseId])->all();

        if($stockWarehouseCount > 0){
            foreach($stockWarehouse as $stockwarehouse){
                if($stockwarehouse->item_id == $itemId && $stockwarehouse->uom_id == $uomId){
                    $stockwarehouse->quantity = $stockwarehouse->quantity + $rcvdefQty;
                    $itemNotFound = 0;
                    if($stockwarehouse->save()){
                        $count = 1;
                        break;
                    }else{
                        $count = 0;
                        break;
                    }
                }else{
                    $itemNotFound = 1;
                }
            }
            if($itemNotFound == 1){
                $modelStockItem->warehouse_id = $warehouseId;
                $modelStockItem->item_id = $itemId;
                $modelStockItem->uom_id = $uomId;
                $modelStockItem->quantity = $rcvdefQty;
                if($modelStockItem->save()){
                        $count = 1;

                    }else{
                        $count = 0;

                    }
            }
        }else{
                $modelStockItem->warehouse_id = $warehouseId;
                $modelStockItem->item_id = $itemId;
                $modelStockItem->uom_id = $uomId;
                $modelStockItem->quantity = $rcvdefQty;
                if($modelStockItem->save()){
                        $count = 1;

                    }else{
                        $count = 0;

                    }
        }
        if($count == 1){
            $save = "yes";
            return $save;
        }else{
			 Yii::$app->getSession()->setFlash('error', 'SORRY! item is not present in this ware house.');
            $save = "no";
            return $save;
        }


    }

     public function findModel($id)
    {
        if (($modelsStockReceipt = StockReceipt::findOne($id)) !== null) {
            return $modelsStockReceipt;
        }else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function getCancel($itemId,$warehouseId,$uomId,$rcvdefQty)
    {
        $stockWarehouseCount = Stock::find()->where(['warehouse_id' => $warehouseId])->count();
        $stockWarehouse = Stock::find()->where(['warehouse_id' => $warehouseId])->all();
        $count = 0;

        if($stockWarehouseCount > 0){
            foreach($stockWarehouse as $stockwarehouse){
                if($stockwarehouse->item_id == $itemId && $stockwarehouse->uom_id == $uomId){
                    $stockwarehouse->quantity = $stockwarehouse->quantity - $rcvdefQty;
                    $itemNotFound = 0;
                    if($stockwarehouse->save()){
                        $count = 1;
                        break;
                    }else{
                        break;
                    }
                }else{
                    $itemNotFound = 1;
                }
            }
          }

        if($count == 1){
            $save = "yes";
            return $save;
        }else{
            $save = "no";
            return $save;
        }
    }
}

