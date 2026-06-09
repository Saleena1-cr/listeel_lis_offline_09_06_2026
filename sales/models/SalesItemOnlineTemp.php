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
 *
 * @property SalesOrderOnline $salesOrder
 */
class SalesItemOnlineTemp extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
	 
	public $sub_total;
	public $return_amount;
	public $sales_return_qty;
	public $stock;
	public $reserve, $item_name, $sales_uom, $sales_item_discount_price;
	 
	public $item_id, $sales_item_qty, $sales_order_id, $sales_item_uom, $sales_item_price_with_tax, $sales_item_discount_price_with_tax, $sales_item_updated_on, $sales_item_updated_by, $sales_item_update_ops; 
	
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
            [['product_id', 'price', 'amount', 'quantity', 'status', 'item_name'], 'string', 'max' => 45],
            [['remark'], 'string', 'max' => 200],
			
			[['item_id','sales_item_qty'], 'required'],
            [['id', 'sales_order_id', 'item_id', 'sales_item_uom', 'sales_uom'], 'integer'],
            [['sales_item_qty', 'sales_item_discount_price', 'sales_item_price_with_tax', 'sales_item_discount_price_with_tax'], 'number'],
            ['sales_item_qty', 'compare', 'compareValue' => 0, 'operator' => '>'],
            ['sales_item_discount_price_with_tax', 'compare', 'compareValue' => 0, 'operator' => '>'],
            [['sales_item_updated_on'], 'safe'],
            [['sales_item_updated_by'], 'string', 'max' => 10],
            [['sales_item_update_ops'], 'string', 'max' => 3],
            ['sales_return_qty', 'compare', 'compareValue' =>'sales_item_qty', 'operator' => '<='],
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
			
            'sales_order_id' => 'Sales Order ID',
            'item_id' => 'Item',
            'sales_item_uom' => 'Uom',
            'sales_item_qty' => 'Qty',
            'sales_item_cost_price' => 'Cost Price',
            'sales_item_price_with_tax' => 'Sales Price',
            'sales_item_discount_price_with_tax' => 'Price',
            'sales_item_discount_price_with_tax' => 'Dis Price',
            'sales_item_updated_by' => 'Updated By',
            'sales_item_updated_on' => 'Updated On',
            'sales_item_update_ops' => 'Update Ops',
			'item_name' => 'Item Name',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrderOnline::className(), ['id' => 'sales_order_id']);
    }
	
public function getSubtotal() {
    return $this->sales_item_qty * $this->sales_item_discount_price_with_tax;
}



public function getReturnamount() {
    return $this->sales_item_qty * $this->sales_item_discount_price_with_tax;
}

    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }



    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItemUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'sales_item_uom']);
    }

}
