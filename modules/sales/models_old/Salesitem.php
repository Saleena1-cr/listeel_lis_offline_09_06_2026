<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_item".
 *
 * @property integer $sales_item_id
 * @property integer $sales_order_id
 * @property integer $item_id
 * @property integer $sales_item_uom
 * @property string $sales_item_qty
 * @property string $sales_item_price
 * @property integer $discount_type
 * @property string $sales_item_discount_value
 * @property string $sales_item_updated_by
 * @property string $sales_item_updated_on
 * @property string $sales_item_update_ops
 * @property string $sales_item_tax
 */
class Salesitem extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_item';
    }

	public $sub_total;
	//public $total;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            //[['sales_item_id'], 'required'],
            [['id', 'sales_order_id', 'item_id', 'sales_item_uom', 'discount_type'], 'integer'],
            [['sales_item_qty', 'sales_item_price', 'sales_item_discount_value', 'sales_item_tax'], 'number'],
            [['sales_item_updated_on'], 'safe'],
            [['sales_item_updated_by'], 'string', 'max' => 10],
            [['sales_item_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Sales Item ID',
            'sales_order_id' => 'Sales Order ID',
            'item_id' => 'Item ID',
            'sales_item_uom' => 'Uom',
            'sales_item_qty' => 'Qty',
            'sales_item_price' => 'Sales Item Price',
            'discount_type' => 'Discount Type',
            'sales_item_discount_value' => 'Unit Value',
            'sales_item_updated_by' => 'Sales Item Updated By',
            'sales_item_updated_on' => 'Sales Item Updated On',
            'sales_item_update_ops' => 'Sales Item Update Ops',
            'sales_item_tax' => 'Sales Item Tax',
            'sub_total' => 'Sub-Total',
            'total' => 'Total',
        ];
    }

}
