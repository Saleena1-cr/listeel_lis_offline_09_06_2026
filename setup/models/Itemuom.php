<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "item_uom".
 *
 * @property integer $id
 * @property integer $item_id
 * @property integer $uom_id
 * @property string $item_reorder_qty
 * @property string $item_sales_price
 * @property string $item_show_price
 * @property string $item_cost_price
 * @property string $item_updated_by
 * @property string $item_updated_on
 * @property string $item_update_ops
 * @property string $item_remarks
 *
 * @property Item $item
 * @property Uom $uom
 */
class Itemuom extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'item_uom';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_id', 'uom_id','item_cost_price','item_sales_price','item_reorder_qty','item_factory_price','real_sales_price'], 'required'],
            [['item_id', 'uom_id'], 'integer'],
            ['real_sales_price', 'number', 'min'=>1],
			[['item_id', 'uom_id'], 'unique', 'targetAttribute' => ['item_id','uom_id']],
            [['item_reorder_qty', 'item_sales_price', 'item_show_price', 'item_cost_price','item_factory_price'], 'number'],
            [['item_updated_on'], 'safe'],
            [['item_updated_by'], 'string', 'max' => 10],
            [['item_update_ops'], 'string', 'max' => 3],
            [['item_remarks'], 'string', 'max' => 100]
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
            'item_reorder_qty' => 'Item Reorder Qty',
            'item_sales_price' => 'Item Sales Price',
            'item_show_price' => 'Item Show Price',
            'item_cost_price' => 'Item Cost Price',
            'item_updated_by' => 'Item Updated By',
            'item_updated_on' => 'Item Updated On',
            'item_update_ops' => 'Item Update Ops',
            'item_remarks' => 'Item Remarks',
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
}
