<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_order_stats".
 *
 * @property integer $id
 * @property string $order_id
 * @property string $status
 * @property string $updated_by
 * @property string $updated_time
 * @property string $old_updated_time
 * @property string $old_status
 */
class SalesOrderStats extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_order_stats';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['updated_time', 'old_updated_time'], 'safe'],
            [['order_id', 'old_status'], 'string', 'max' => 20],
            [['status', 'updated_by'], 'string', 'max' => 30],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order ID',
            'status' => 'Status',
            'updated_by' => 'Updated By',
            'updated_time' => 'Updated Time',
            'old_updated_time' => 'Old Updated Time',
            'old_status' => 'Old Status',
        ];
    }
}
