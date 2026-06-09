<?php

namespace app\modules\deposit\models;

use Yii;
use app\modules\distribution\models\Branch;
use app\models\User;
/**
 * This is the model class for table "branch_cash_transfer".
 *
 * @property integer $id
 * @property integer $sourch_branch
 * @property integer $target_branch
 * @property integer $transfer_by
 * @property integer $received_by
 * @property string $amount
 * @property integer $transfer_date
 * @property integer $received_date
 * @property string $discription
 * @property integer $status
 */
class BranchCashTransfer extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'branch_cash_transfer';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['source_branch', 'target_branch', 'transfer_by', 'received_by'], 'integer'],
            [['amount'], 'number'],
            [['discription'], 'string', 'max' => 200],
            [['transfer_date', 'received_date','status'],'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'source_branch' => 'Sourch Branch',
            'target_branch' => 'Target Branch',
            'transfer_by' => 'Transfer By',
            'received_by' => 'Received By',
            'amount' => 'Amount',
            'transfer_date' => 'Transfer Date',
            'received_date' => 'Received Date',
            'discription' => 'Discription',
            'status' => 'Status',
        ];
    }
    public function getSourcebranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'source_branch']);
    }

    public function getTargetbranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'target_branch']);
    }

    public function getDepositer()
    {
        return $this->hasOne(User::className(), ['id' => 'transfer_by']);
    }
     public function getReceiver()
    {
        return $this->hasOne(User::className(), ['id' => 'received_by']);
    }
}
