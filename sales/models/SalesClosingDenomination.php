<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_closing_denomination".
 *
 * @property integer $id
 * @property string $amount
 * @property string $closed_by
 * @property string $closing_date
 * @property string $handover_to
 * @property string $remark
 * @property string $status
 * @property string $accepted_by
 * @property string $accepted_time
 * @property string $escalated_to_accounts_time
 * @property string $accounts_approved_by
 * @property string $accounts_approved_time
 * @property integer $created_by
 * @property string $created_date
 * @property string $record_status
 */
class SalesClosingDenomination extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_closing_denomination';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['amount', 'closed_by', 'closing_date', 'created_by', 'branch_id', 'handover_to'], 'required'],
            [['amount'], 'number'],
            [['closing_date', 'accepted_time', 'escalated_to_accounts_time', 'accounts_approved_time', 'created_date'], 'safe'],
            [['created_by'], 'integer'],
            [['closed_by', 'handover_to', 'remark', 'accepted_by', 'accounts_approved_by'], 'string', 'max' => 255],
            [['status', 'record_status'], 'string', 'max' => 1],
            ['report_url', 'string', 'max' => 255],
            ['report_total_amount', 'number', 'min' => 0, 'max' => 999999999]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'branch_id' => 'Branch',
            'amount' => 'Amount',
            'closed_by' => 'Closed By',
            'closing_date' => 'Closing Date',
            'handover_to' => 'Handover To',
            'remark' => 'Remark',
            'status' => 'Status',
            'accepted_by' => 'Accepted By',
            'accepted_time' => 'Accepted Time',
            'escalated_to_accounts_time' => 'Escalated To Accounts Time',
            'accounts_approved_by' => 'Accounts Approved By',
            'accounts_approved_time' => 'Accounts Approved Time',
            'created_by' => 'Created By',
            'created_date' => 'Created Date',
            'record_status' => 'Record Status',
        ];
    }

    public function getSalesClosingItemsDenomination()
    {
        return $this->hasMany(SalesClosingItemsDenomination::className(), ['sales_closing_denomination_id' => 'id'])->onCondition(['record_status'=>'1']);
    }
}
