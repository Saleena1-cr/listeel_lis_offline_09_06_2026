<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_return".
 *
 * @property integer $id
 * @property integer $sales_order_id
 * @property string $sales_return_amount
 * @property string $sales_return_updated_on
 * @property string $sales_return_updated_by
 * @property string $sales_return_update_ops
 * @property string $sales_return_remarks
 *
 * @property SalesOrderr $salesOrder
 * @property SalesReturnItem[] $salesReturnItems
 */
class Salesreturn extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_return';
    }

	public $net_total;
	
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sales_return_amount'], 'required'],
            [['id', 'sales_order_id'], 'integer'],
            [['sales_return_amount'], 'number'],
            [['sales_return_updated_on'], 'safe'],
            [['sales_return_updated_by'], 'string', 'max' => 10],
            [['sales_return_update_ops'], 'string', 'max' => 3],
            [['sales_return_remarks'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sales_order_id' => 'Sales Order ID',
            'sales_return_amount' => 'Sales Return Amount',
            'sales_return_updated_on' => 'Sales Return Updated On',
            'sales_return_updated_by' => 'Sales Return Updated By',
            'sales_return_update_ops' => 'Sales Return Update Ops',
            'sales_return_remarks' => 'Sales Return Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesOrder()
    {
        return $this->hasOne(SalesOrderr::className(), ['id' => 'sales_order_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesReturnItems()
    {
        return $this->hasMany(SalesReturnItem::className(), ['sales_return_id' => 'id']);
    }
}
