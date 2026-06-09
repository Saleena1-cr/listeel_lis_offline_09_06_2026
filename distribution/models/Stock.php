<?php

namespace app\modules\distribution\models;

use Yii;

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
            [['quantity'], 'number']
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
	public function getStockoperation($sourcewarehouse,$targetwarehouse,$itemId,$uomId,$rcvdefQty)
    {
    	$modelStockItem = new Stock();
		$modelStockItemTarget = new Stock();

	    $stockSourceWarehouse = Stock::find()->where(['warehouse_id' => $sourcewarehouse,'item_id' => $itemId, 'uom_id' => $uomId])->one();

	    $stockTargetWarehouse = Stock::find()->where(['warehouse_id' => $targetwarehouse,'item_id' => $itemId, 'uom_id' => $uomId])->one();

		if( $stockSourceWarehouse != NULL )
        {
			$stockSourceWarehouse->quantity = $stockSourceWarehouse->quantity - $rcvdefQty;

			if($stockSourceWarehouse->save())
             {
                if($stockTargetWarehouse != NULL)
                {
    				$stockTargetWarehouse->quantity = $stockTargetWarehouse->quantity + $rcvdefQty;
    				if($stockTargetWarehouse->save())
                    {
    				   $count = 1;
    				}else
                    {
    				   $count = 0;
    				}
    			}else
                {
    				$stockTargetWarehouse2 = Stock::find()->where(['warehouse_id' => $targetwarehouse,'item_id' => $itemId])->one();
    				if($stockTargetWarehouse2 != NULL)
                    {
    					$modelStockItemTarget->uom_id = $uomId;
    					$modelStockItemTarget->quantity = $rcvdefQty;
    					if($modelStockItemTarget->save())
                        {
    						$count = 1;
    					}else
                        {
    						$count = 0;
    					}
    				}else
                    {
    					$modelStockItemTarget->warehouse_id = $targetwarehouse;
    					$modelStockItemTarget->item_id = $itemId;
    					$modelStockItemTarget->uom_id = $uomId;
    					$modelStockItemTarget->quantity = $rcvdefQty;
    					if($modelStockItemTarget->save())
                        {
    						$count = 1;
    					}else
                        {
    						$count = 0;
    					}
    			 	}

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
