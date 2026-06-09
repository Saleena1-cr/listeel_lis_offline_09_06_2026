<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_item_online".
 *
 * @property integer $id
 * @property integer $sales_order_id
 * @property string $product_id
 * @property string $price
 * @property string $amount
 * @property string $quantity
 * @property string $remark
 * @property string $status
 * @property float|null $quantity_discount
 *
 * @property SalesOrderOnline $salesOrder
 */
class SalesItemOnline extends \yii\db\ActiveRecord
{
	public $product_name;
	
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_item_online';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sales_order_id'], 'integer'],
            [['product_id', 'price', 'amount', 'quantity', 'status'], 'string', 'max' => 45],
            [['remark'], 'string', 'max' => 200],
			[['product_name'], 'string', 'max' => 50],
            [['dis_price', 'quantity_discount'],'safe'],
            [['quantity_discount'], 'number'],
            [['quantity_discount'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sales_order_id' => 'Sales Order ID',
            'product_id' => 'Product ID',
            'price' => 'Price',
            'amount' => 'Amount',
            'quantity' => 'Quantity',
            'remark' => 'Remark',
            'status' => 'Status',
			'product_name' => 'Product Name',
            'quantity_discount' => 'Quantity Discount',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrderOnline::className(), ['id' => 'sales_order_id']);
    }
}
