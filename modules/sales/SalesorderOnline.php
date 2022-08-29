<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "sales_order".
 *
 * @property integer $id
 * @property integer $client_id
 * @property string $date
 * @property string $description
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $status
 *
 * @property SalesItem[] $salesItems
 * @property ClientDetails $client
 */
class SalesOrder extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_order';
    }
    public $s_date, $e_date;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['client_id', 'date', 'description', 'created_by'], 'required'],
            [['client_id', 'created_by', 'updated_by'], 'integer'],
            [['date','s_date','e_date'], 'safe'],
            [['description'], 'string', 'max' => 200],
            [['status'], 'string', 'max' => 45],
            [['client_id'], 'exist', 'skipOnError' => true, 'targetClass' => Clientdetails::className(), 'targetAttribute' => ['client_id' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'client_id' => 'Client ID',
            'date' => 'Date',
            'description' => 'Description',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'status' => 'Status',
            's_date'=>'Start Date',
            'e_date'=>'End Date'
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItems()
    {
        return $this->hasMany(SalesItem::className(), ['sales_order_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClient()
    {
        return $this->hasOne(ClientDetails::className(), ['id' => 'client_id']);
    }
    public function getClientName()
    {
        return $this->client->name;
        }
}
