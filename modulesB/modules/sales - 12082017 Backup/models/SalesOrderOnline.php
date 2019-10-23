<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_order_online".
 *
 * @property integer $id
 * @property integer $client_id
 * @property string $date
 * @property string $description
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $status
 * @property string $s_date
 * @property string $e_date
 */
class SalesOrderOnline extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_order_online';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            //[['client_id', 'date', 'description', 's_date', 'e_date'], 'required'],
            [['client_id', 'created_by', 'updated_by'], 'integer'],
            [['date'], 'safe'],
            [['description'], 'string', 'max' => 200],
            [['status'], 'string', 'max' => 45],
			[['new_order'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Online ID',
            'client_id' => 'Client ID',
            'date' => 'Date',
            'description' => 'Description',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'status' => 'Status',
			'new_order' => 'New Order',
            //'s_date' => 'S Date',
            //'e_date' => 'E Date',
        ];
    }
}
