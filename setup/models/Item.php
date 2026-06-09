<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "item".
 *
 * @property integer $id
 * @property string $item_code
 * @property string $item_active_status
 * @property string $item_desc
 * @property string $item_manufacturer
 * @property integer $supplier_id
 * @property string $item_brand
 * @property integer $item_type_id
 * @property integer $item_def_uom
 * @property string $item_is_packed
 * @property integer $item_pcs_per_pack
 * @property string $item_taxable_ind
 * @property string $item_updated_by
 * @property string $item_updated_on
 * @property string $item_update_ops
 * @property string $item_remarks
 *
 * @property DeliveredItem[] $deliveredItems
 * @property DistributedItem[] $distributedItems
 * @property Uom $itemDefUom
 * @property ItemType $itemType
 * @property Supplier $supplier
 * @property ItemUom[] $itemUoms
 * @property PurchaseOrderItem[] $purchaseOrderItems
 * @property ReceivedItem[] $receivedItems
 * @property ReservedItem[] $reservedItems
 * @property SalesItem[] $salesItems
 * @property SalesReturnItem[] $salesReturnItems
 * @property Stock[] $stocks
 * @property StockLedger[] $stockLedgers
 * @property SupplierItem[] $supplierItems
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
            [['item_code','item_desc','item_type_id', 'item_def_uom'], 'required'],
            [['item_code','item_desc'], 'unique'],
            [['supplier_id', 'item_type_id', 'item_def_uom', 'item_pcs_per_pack'], 'integer'],
            [['item_updated_on'], 'safe'],
            [['item_code'], 'string', 'max' => 15],
            [['item_active_status', 'item_is_packed', 'item_taxable_ind'], 'string', 'max' => 1],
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
            'id' => 'ID',
            'item_code' => 'Item Code',
            'item_active_status' => 'Item Active Status',
            'item_desc' => 'Item Desc',
            'item_manufacturer' => 'Item Manufacturer',
            'supplier_id' => 'Supplier ID',
            'item_brand' => 'Item Brand',
            'item_type_id' => 'Item Type ID',
            'item_def_uom' => 'Item Def Uom',
            'item_is_packed' => 'Item Is Packed',
            'item_pcs_per_pack' => 'Item Pcs Per Pack',
            'item_taxable_ind' => 'Item Taxable Ind',
            'item_updated_by' => 'Item Updated By',
            'item_updated_on' => 'Item Updated On',
            'item_update_ops' => 'Item Update Ops',
            'item_remarks' => 'Item Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDeliveredItems()
    {
        return $this->hasMany(DeliveredItem::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDistributedItems()
    {
        return $this->hasMany(DistributedItem::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemDefUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'item_def_uom']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemType()
    {
        return $this->hasOne(ItemType::className(), ['id' => 'item_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSupplier()
    {
        return $this->hasOne(Supplier::className(), ['id' => 'supplier_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemUoms()
    {
        return $this->hasMany(ItemUom::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReceivedItems()
    {
        return $this->hasMany(ReceivedItem::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReservedItems()
    {
        return $this->hasMany(ReservedItem::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItems()
    {
        return $this->hasMany(SalesItem::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesReturnItems()
    {
        return $this->hasMany(SalesReturnItem::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStocks()
    {
        return $this->hasMany(Stock::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStockLedgers()
    {
        return $this->hasMany(StockLedger::className(), ['item_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSupplierItems()
    {
        return $this->hasMany(SupplierItem::className(), ['item_id' => 'id']);
    }
}
