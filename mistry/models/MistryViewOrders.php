<?php

namespace app\modules\mistry\models;

use Yii;

/**
 * This is the model class for table "mistry_view_orders".
 *
 * @property integer $id
 * @property integer $mistry_id
 * @property integer $sales_order_id
 * @property string $view
 */
class MistryViewOrders extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_view_orders';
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
            [['mistry_id', 'sales_order_id', 'view_approved'], 'required'],
            [['mistry_id', 'sales_order_id'], 'integer'],
            [['view_approved'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'mistry_id' => 'Mistry ID',
            'sales_order_id' => 'Sales Order ID',
            'view_approved' => 'Approve',
        ];
    }
}
