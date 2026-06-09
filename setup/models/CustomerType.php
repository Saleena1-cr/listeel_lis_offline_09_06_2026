<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "customer_type".
 *
 * @property integer $id
 * @property string $customer_type_active_status
 * @property string $customer_type_code
 * @property string $customer_type_desc
 * @property string $customer_type_updated_by
 * @property string $customer_type_updated_on
 * @property string $customer_type_update_ops
 * @property string $customer_type_remarks
 *
 * @property Customer[] $customers
 */
class CustomerType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customer_type';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['customer_type_desc','customer_type_code'], 'required'],
            [['customer_type_desc','customer_type_code'], 'unique'],
            [['customer_type_updated_on'], 'safe'],
            [['customer_type_active_status'], 'string', 'max' => 1],
            [['customer_type_code', 'customer_type_updated_by'], 'string', 'max' => 10],
            [['customer_type_desc'], 'string', 'max' => 45],
            [['customer_type_update_ops'], 'string', 'max' => 3],
            [['customer_type_remarks'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'customer_type_active_status' => 'Customer Type Active Status',
            'customer_type_code' => 'Customer Type Code',
            'customer_type_desc' => 'Customer Type Desc',
            'customer_type_updated_by' => 'Customer Type Updated By',
            'customer_type_updated_on' => 'Customer Type Updated On',
            'customer_type_update_ops' => 'Customer Type Update Ops',
            'customer_type_remarks' => 'Customer Type Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomers()
    {
        return $this->hasMany(Customer::className(), ['customer_type_id' => 'id']);
    }
}
