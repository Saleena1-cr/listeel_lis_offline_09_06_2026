<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "supplier_type".
 *
 * @property integer $id
 * @property string $supplier_type_active_status
 * @property string $supplier_type
 * @property string $supplier_type_desc
 * @property string $supplier_type_updated_by
 * @property string $supplier_type_updated_on
 * @property string $supplier_type_update_ops
 * @property string $supplier_type_remarks
 *
 * @property Supplier[] $suppliers
 */
class Suppliertype extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'supplier_type';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['supplier_type', 'supplier_type_desc', 'supplier_type_updated_by', 'supplier_type_updated_on', 'supplier_type_update_ops'], 'required'],
            [['supplier_type_updated_on'], 'safe'],
            [['supplier_type_active_status'], 'string', 'max' => 1],
            [['supplier_type'], 'string', 'max' => 20],
            [['supplier_type_desc'], 'string', 'max' => 45],
            [['supplier_type_updated_by'], 'string', 'max' => 10],
            [['supplier_type_update_ops'], 'string', 'max' => 3],
            [['supplier_type_remarks'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'supplier_type_active_status' => 'Supplier Type Active Status',
            'supplier_type' => 'Supplier Type',
            'supplier_type_desc' => 'Supplier Type Desc',
            'supplier_type_updated_by' => 'Supplier Type Updated By',
            'supplier_type_updated_on' => 'Supplier Type Updated On',
            'supplier_type_update_ops' => 'Supplier Type Update Ops',
            'supplier_type_remarks' => 'Supplier Type Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSuppliers()
    {
        return $this->hasMany(Supplier::className(), ['supplier_type_id' => 'id']);
    }
}
