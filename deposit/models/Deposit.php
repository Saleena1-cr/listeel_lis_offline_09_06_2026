<?php

namespace app\modules\deposit\models;
use app\modules\expenditure\models\Ledgers;
use app\models\User;

use Yii;

/**
 * This is the model class for table "deposit".
 *
 * @property integer $id
 * @property string $source_ledger_id
 * @property string $destination_ledger_id
 * @property string $amount
 * @property integer $created_by
 * @property string $created_date
 * @property integer $updated_by
 * @property string $updated_date
 * @property integer $approved_by
 * @property string $approved_date
 * @property string $status
 *
 * @property Ledgers $destinationLedger
 * @property Ledgers $sourceLedger
 */
class Deposit extends \yii\db\ActiveRecord
{
	public $choosepaymenttype;
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'deposit';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['d_ledger_id','c_ledger_id', 'amount', 'created_by', 'created_date', 'status','remark'], 'required'],
			
            [['c_ledger_id', 'd_ledger_id', 'created_by', 'updated_by', 'approved_by'], 'integer'],
			
            [['amount'], 'number'],
			
            [['created_date', 'updated_date', 'approved_date','choosepaymenttype','remark'], 'safe'],
            [['status'], 'string', 'max' => 5],
			 [['deposit_no'], 'string', 'max' => 11],
			 [['cheque_no'],'string','max' =>15],
			 
			['cheque_no', 'required', 'when' => function($model) {
				return $model->choosepaymenttype =='cheque';
			}, 'whenClient' => "function (attribute, value) {
				return $('#deposit-choosepaymenttype').find(':checked').val() =='cheque';
			}"], 
		
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'c_ledger_id' => 'From Bank',
            'd_ledger_id' => 'To Bank',
            'amount' => 'Amount',
            'created_by' => 'Created By',
            'created_date' => 'Created Date',
            'updated_by' => 'Updated By',
            'updated_date' => 'Updated Date',
            'approved_by' => 'Approved By',
            'approved_date' => 'Approved Date',
            'status' => 'Status',
			'deposit_no' => 'Deposit No',
			'remark' => 'Remark',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDebitLedger()
    {
        return $this->hasOne(Ledgers::className(), ['id' => 'd_ledger_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreditLedger()
    {
        return $this->hasOne(Ledgers::className(), ['id' => 'c_ledger_id']);
    }
	 public function getCreatedUser()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }
	 public function getApprovedUser()
    {
        return $this->hasOne(User::className(), ['id' => 'approved_by']);
    }
}
