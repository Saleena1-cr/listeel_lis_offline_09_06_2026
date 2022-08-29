<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "customer".
 *
 * @property integer $id
 * @property string $customer_no
 * @property string $customer_active_status
 * @property integer $customer_type_id
 * @property string $customer_name
 * @property string $customer_address
 * @property string $customer_phone
 * @property string $customer_updated_by
 * @property string $customer_updated_on
 * @property string $customer_update_ops
 * @property string $customer_remarks
 *
 * @property CustomerType $customerType
 * @property SalesOrder[] $salesOrders
 */
class Customer extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            'AuditTrailBehavior' => [
                'class' => 'bedezign\yii2\audit\AuditTrailBehavior',
                // Array with fields to save. You don't need to configure both `allowed` and `ignored`
                // 'allowed' => ['some_field'],
                // Array with fields to ignore. You don't need to configure both `allowed` and `ignored`
                //'ignored' => ['another_field'],
                // Array with classes to ignore
                // 'ignoredClasses' => ['common\models\Model'],
                // Is the behavior is active or not
                'active' => true,
                // Date format to use in stamp - set to "Y-m-d H:i:s" for datetime or "U" for timestamp
                'dateFormat' => 'Y-m-d H:i:s',
            ]
        ];
    }

	
	/**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'customer';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id', 'customer_type_id'], 'integer'],
            [['customer_updated_on'], 'safe'],
            [['customer_no', 'customer_updated_by'], 'string', 'max' => 10],
            [['customer_active_status'], 'string', 'max' => 1],
            [['customer_name', 'customer_phone'], 'string', 'max' => 45],
            [['customer_address', 'customer_remarks'], 'string', 'max' => 100],
            [['customer_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'customer_no' => 'Customer No',
            'customer_active_status' => 'Customer Active Status',
            'customer_type_id' => 'Customer Type ID',
            'customer_name' => 'Customer Name',
            'customer_address' => 'Customer Address',
            'customer_phone' => 'Customer Phone',
            'customer_updated_by' => 'Customer Updated By',
            'customer_updated_on' => 'Customer Updated On',
            'customer_update_ops' => 'Customer Update Ops',
            'customer_remarks' => 'Customer Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomerType()
    {
        return $this->hasOne(CustomerType::className(), ['id' => 'customer_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrders()
    {
        return $this->hasMany(SalesOrder::className(), ['customer_id' => 'id']);
    }
}
