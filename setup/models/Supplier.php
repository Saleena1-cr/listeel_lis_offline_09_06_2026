<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "supplier".
 *
 * @property integer $id
 * @property string $supplier_active_status
 * @property string $supplier_code
 * @property string $supplier_name
 * @property integer $supplier_type_id
 * @property string $supplier_address
 * @property string $supplier_contact
 * @property string $supplier_updated_by
 * @property string $supplier_updated_on
 * @property string $supplier_update_ops
 * @property string $supplier_remarks
 *
 * @property Item[] $items
 * @property PurchaseOrder[] $purchaseOrders
 * @property SupplierType $supplierType
 * @property SupplierItem[] $supplierItems
 */
class Supplier extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'supplier';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['supplier_code','supplier_name','supplier_address'],'required'],
            [['supplier_type_id'], 'integer'],
            [['supplier_updated_on'], 'safe'],
            [['supplier_active_status'], 'string', 'max' => 1],
            [['supplier_code'], 'string', 'max' => 20],
            [['supplier_name', 'supplier_contact'], 'string', 'max' => 45],
            [['supplier_address', 'supplier_remarks'], 'string', 'max' => 100],
            [['supplier_updated_by'], 'string', 'max' => 10],
            [['supplier_update_ops'], 'string', 'max' => 3],
            [['supplier_code','supplier_name'], 'unique']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'supplier_active_status' => 'Supplier Active Status',
            'supplier_code' => 'Supplier Code',
            'supplier_name' => 'Supplier Name',
            'supplier_type_id' => 'Supplier Type ID',
            'supplier_address' => 'Supplier Address',
            'supplier_contact' => 'Supplier Contact',
            'supplier_updated_by' => 'Supplier Updated By',
            'supplier_updated_on' => 'Supplier Updated On',
            'supplier_update_ops' => 'Supplier Update Ops',
            'supplier_remarks' => 'Supplier Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItems()
    {
        return $this->hasMany(Item::className(), ['supplier_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPurchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::className(), ['supplier_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSupplierType()
    {
        return $this->hasOne(SupplierType::className(), ['id' => 'supplier_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSupplierItems()
    {
        return $this->hasMany(SupplierItem::className(), ['supplier_id' => 'id']);
    }
}
