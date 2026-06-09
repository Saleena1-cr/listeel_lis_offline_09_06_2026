<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_return_item".
 *
 * @property integer $id
 * @property integer $sales_return_id
 * @property integer $uom_id
 * @property integer $item_id
 * @property string $sales_return_qty
 * @property string $sales_return_price
 *
 * @property Item $item
 * @property SalesReturn $salesReturn
 * @property Uom $uom
 */
class Salesreturnitem extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_return_item';
    }

	public $sub_total;
	public $sales_qty;
	public $sales_price;
		
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['uom_id', 'item_id', 'sales_return_qty', 'sales_return_price'], 'required'],
            [['id', 'sales_return_id', 'uom_id', 'item_id'], 'integer'],
            [['sales_return_qty', 'sales_return_price'], 'number']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sales_return_id' => 'Sales Return ID',
            'uom_id' => 'Uom ID',
            'item_id' => 'Item ID',
            'sales_return_qty' => 'Sales Return Qty',
            'sales_return_price' => 'Sales Return Price',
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
    public function getSalesReturn()
    {
        return $this->hasOne(SalesReturn::className(), ['id' => 'sales_return_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'uom_id']);
    }
}
