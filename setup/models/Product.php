<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "product".
 *
 * @property integer $id
 * @property integer $product_type_id
 * @property integer $product_brand_id
 * @property string $name
 * @property string $details
 * @property string $description
 * @property string $price
 * @property string $status
 * @property string $uom
 * @property string $weight_per_pcs
 * @property string $unit_conversion
 * @property string $featured_flag
 * @property string $new_flag
 * @property string $task_new_point
 * @property string $task_process_point
 * @property string $task_submit_point
 * @property string $task_sales_point
 * @property string $task_new_time_limit
 * @property string $task_process_time_limit
 * @property string $task_submit_time_limit
 * @property string $task_sales_time_limit
 *
 * @property ClientDetails[] $clientDetails
 * @property MistryProductPointSetting[] $mistryProductPointSettings
 * @property OrderLimitSettings $orderLimitSettings
 * @property OrderedQtySchedule[] $orderedQtySchedules
 */
class Product extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'product';
    }

    /**
     * @return \yii\db\Connection the database connection used by this AR class.
     */
    public static function getDb()
    {
        return Yii::$app->get('db2');
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id', 'product_type_id', 'product_brand_id'], 'integer'],
            [['description'], 'string'],
            [['price', 'weight_per_pcs', 'task_new_point', 'task_process_point', 'task_submit_point', 'task_sales_point', 'task_new_time_limit', 'task_process_time_limit', 'task_submit_time_limit', 'task_sales_time_limit'], 'number'],
            [['name'], 'string', 'max' => 60],
            [['details'], 'string', 'max' => 100],
            [['status', 'unit_conversion', 'featured_flag', 'new_flag'], 'string', 'max' => 1],
            [['uom'], 'string', 'max' => 20]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_type_id' => 'Product Type ID',
            'product_brand_id' => 'Product Brand ID',
            'name' => 'Name',
            'details' => 'Details',
            'description' => 'Description',
            'price' => 'Price',
            'status' => 'Status',
            'uom' => 'Uom',
            'weight_per_pcs' => 'Weight Per Pcs',
            'unit_conversion' => 'Unit Conversion',
            'featured_flag' => 'Featured Flag',
            'new_flag' => 'New Flag',
            'task_new_point' => 'Task New Point',
            'task_process_point' => 'Task Process Point',
            'task_submit_point' => 'Task Submit Point',
            'task_sales_point' => 'Task Sales Point',
            'task_new_time_limit' => 'Task New Time Limit',
            'task_process_time_limit' => 'Task Process Time Limit',
            'task_submit_time_limit' => 'Task Submit Time Limit',
            'task_sales_time_limit' => 'Task Sales Time Limit',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientDetails()
    {
        return $this->hasMany(ClientDetails::className(), ['cement_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryProductPointSettings()
    {
        return $this->hasMany(MistryProductPointSetting::className(), ['product_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrderLimitSettings()
    {
        return $this->hasOne(OrderLimitSettings::className(), ['product_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOrderedQtySchedules()
    {
        return $this->hasMany(OrderedQtySchedule::className(), ['product_id' => 'id']);
    }
}
