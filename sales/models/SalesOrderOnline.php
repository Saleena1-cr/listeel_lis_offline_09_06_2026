<?php

namespace app\modules\sales\models;

use Yii;
use app\modules\setup\models\OnlineStatus;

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
 * @property float|null $total_quantity_discount
 * @property float|null $cash_discount
 * @property float|null $cash_back_discount
 */
class SalesOrderOnline extends \yii\db\ActiveRecord
{
	public $cus;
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
            [['total_quantity_discount'], 'number'],
            [['client_id', 'created_by', 'updated_by'], 'integer'],
            [['date', 'total_quantity_discount'], 'safe'],
            [['description', 'remark'], 'string', 'max' => 200],
			[['cash_discount', 'cash_back_discount'], 'number'],
            [['cash_discount', 'cash_back_discount'], 'safe'],

			[['remark'], 'required', 'on' => 'update'],
			[['payment_mode'], 'string', 'max' => 30],
			[['sales_order_no'], 'string', 'max' => 20],
            [['status'], 'string', 'max' => 45],
			[['new_order'], 'string', 'max' => 1],
			[['refer_by','coupon_code'],'safe'],
            [['reward_point_discount'], 'number', 'min'=>0]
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
			'sales_order_no' => 'Sales Order No.',
            'description' => 'Description',
			'remark' => 'Reason',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'status' => 'Status',
			'new_order' => 'New Order',
			'payment_mode' => 'payment_mode',
            'cash_discount' => 'Cash Discount',
            'cash_back_discount' => 'Cash Back Discount',
            //'s_date' => 'S Date',
            //'e_date' => 'E Date',
        ];
    }
	
	public function getCustomer() {
		return $this->hasOne(Customer::className(), ['online_id' => 'client_id']);
	}
	
	public function getName() {
		if ( $this->customer ) {
			return $this->customer->customer_name;
		}	
	}
	
	public function getStatus() {
		return $this->hasOne(OnlineStatus::className(), ['id' => 'status']);
	}
	
	public function getStatusName() {
		if ( $this->status ) {
			return $this->status->status_name;
		}	
	}
}
