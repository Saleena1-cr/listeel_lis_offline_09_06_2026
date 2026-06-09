<?php

namespace app\modules\mistry\models;

use Yii;

/**
 * This is the model class for table "mistry_point".
 *
 * @property integer $id
 * @property integer $mistry_id
 * @property integer $client_details_project_id
 * @property integer $sales_order_id
 * @property integer $point
 * @property integer $original_point
 * @property string $approval
 * @property string $approval_taken_by
 * @property string $approval_taken_date
 * @property string $redeemed
 * @property string $redeemed_date
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Mistry $mistry
 * @property ClientDetailsMistryProject $clientDetailsProject
 * @property SalesOrder $salesOrder
 */
class MistryPoint extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_point';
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
            [['mistry_id', 'client_details_project_id', 'sales_order_id', 'product_type_id', 'point', 'original_point', 'ticket_point', 'original_ticket_point'], 'required'],
            [['mistry_id', 'client_details_project_id', 'sales_order_id', 'product_type_id', 'point', 'original_point', 'ticket_point', 'original_ticket_point'], 'integer'],
            [['approval'], 'string'],
            [['approval_taken_date', 'redeemed_date', 'created_at', 'updated_at'], 'safe'],
            [['approval_taken_by'], 'string', 'max' => 255],
            [['redeemed'], 'string', 'max' => 1]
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
            'client_details_project_id' => 'Client Details Project ID',
            'sales_order_id' => 'Sales Order ID',
            'product_type_id' => 'Product Type Id',
            'point' => 'Point',
            'original_point' => 'Original Point',
            'ticket_point' => 'Ticket Point',
            'original_ticket_point' => 'Original Ticket Point',
            'approval' => 'Approval',
            'approval_taken_by' => 'Approval Taken By',
            'approval_taken_date' => 'Approval Taken Date',
            'redeemed' => 'Redeemed',
            'redeemed_date' => 'Redeemed Date',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistry()
    {
        return $this->hasOne(Mistry::className(), ['id' => 'mistry_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientDetailsProject()
    {
        return $this->hasOne(ClientDetailsMistryProject::className(), ['id' => 'client_details_project_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrder::className(), ['id' => 'sales_order_id']);
    }

    public static function getTotal($provider, $fieldName)
    {
        $total = 0;

        foreach ($provider as $item) {
            $total += $item[$fieldName];
        }

        return $total;
    }
}
