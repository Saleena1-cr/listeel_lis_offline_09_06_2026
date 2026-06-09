<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "item".
 *
 * @property integer $item_id
 * @property string $item_code
 * @property string $item_status
 * @property string $item_desc
 * @property string $item_manufacturer
 * @property integer $supplier_id
 * @property string $item_brand
 * @property integer $item_type_id
 * @property integer $item_def_uom
 * @property integer $item_alt_uom
 * @property string $item_is_packed
 * @property integer $item_pcs_per_pack
 * @property integer $item_reorder_uom
 * @property string $item_reorder_qty
 * @property string $item_taxable_ind
 * @property string $item_def_mark_up
 * @property string $item_def_show_price
 * @property string $item_def_cost_price
 * @property string $item_alt_mark_up
 * @property string $item_alt_show_price
 * @property string $item_alt_cost_price
 * @property string $item_updated_by
 * @property string $item_updated_on
 * @property string $item_update_ops
 * @property string $item_remarks
 *
 * @property Uom $itemAltUom
 * @property Uom $itemDefUom
 * @property ItemType $itemType
 * @property Supplier $supplier
 * @property PurchaseOrderItem[] $purchaseOrderItems
 */
class Item extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_id'], 'required'],
            [['item_id', 'supplier_id', 'item_type_id', 'item_def_uom', 'item_alt_uom', 'item_pcs_per_pack', 'item_reorder_uom'], 'integer'],
            [['item_reorder_qty', 'item_def_mark_up', 'item_def_show_price', 'item_def_cost_price', 'item_alt_mark_up', 'item_alt_show_price', 'item_alt_cost_price'], 'number'],
            [['item_updated_on'], 'safe'],
            [['item_code'], 'string', 'max' => 15],
            [['item_status', 'item_is_packed', 'item_taxable_ind'], 'string', 'max' => 1],
            [['item_desc'], 'string', 'max' => 45],
            [['item_manufacturer', 'item_brand'], 'string', 'max' => 20],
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
            'item_id' => 'Item ID',
            'item_code' => 'Item Code',
            'item_status' => 'Item Status',
            'item_desc' => 'Item Desc',
            'item_manufacturer' => 'Item Manufacturer',
            'supplier_id' => 'Supplier ID',
            'item_brand' => 'Item Brand',
            'item_type_id' => 'Item Type ID',
            'item_def_uom' => 'Item Def Uom',
            'item_alt_uom' => 'Item Alt Uom',
            'item_is_packed' => 'Item Is Packed',
            'item_pcs_per_pack' => 'Item Pcs Per Pack',
            'item_reorder_uom' => 'Item Reorder Uom',
            'item_reorder_qty' => 'Item Reorder Qty',
            'item_taxable_ind' => 'Item Taxable Ind',
            'item_def_mark_up' => 'Item Def Mark Up',
            'item_def_show_price' => 'Item Def Show Price',
            'item_def_cost_price' => 'Item Def Cost Price',
            'item_alt_mark_up' => 'Item Alt Mark Up',
            'item_alt_show_price' => 'Item Alt Show Price',
            'item_alt_cost_price' => 'Item Alt Cost Price',
            'item_updated_by' => 'Item Updated By',
            'item_updated_on' => 'Item Updated On',
            'item_update_ops' => 'Item Update Ops',
            'item_remarks' => 'Item Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemAltUom()
    {
        return $this->hasOne(Uom::className(), ['uom_id' => 'item_alt_uom']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemDefUom()
    {
        return $this->hasOne(Uom::className(), ['uom_id' => 'item_def_uom']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemType()
    {
        return $this->hasOne(ItemType::className(), ['item_type_id' => 'item_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSupplier()
    {
        return $this->hasOne(Supplier::className(), ['supplier_id' => 'supplier_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::className(), ['item_id' => 'item_id']);
    }
}
