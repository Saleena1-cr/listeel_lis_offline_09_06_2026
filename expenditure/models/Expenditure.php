<?php

namespace app\modules\expenditure\models;

use Yii;

use app\modules\distribution\models\Branch;
/**
 * This is the model class for table "expenditure".
 *
 * @property integer $id
 * @property string $status
 * @property string $expenditure_no
 * @property integer $branch_id
 * @property integer $c_ledger_id
 * @property integer $d_ledger_id
 * @property string $amount
 * @property string $remark
 * @property string $updated_by
 * @property string $updated_on
 */
class Expenditure extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'expenditure';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['status', 'branch_id', 'c_ledger_id', 'd_ledger_id', 'amount', 'updated_by', 'updated_on'], 'required'],
            [['c_ledger_id', 'branch_id', 'd_ledger_id'], 'integer'],
            [['amount'], 'number'],
            [['remark'], 'string'],
            [['updated_on','expenditure_no'], 'safe'],
            [['status'], 'string', 'max' => 3],
            [['expenditure_no'], 'string', 'max' => 11],
            [['updated_by'], 'string', 'max' => 30]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'branch_id' => 'branch',
            'status' => 'Status',
            'expenditure_no' => 'Expenditure No',
            'c_ledger_id' => 'Credit Ledger',
            'd_ledger_id' => 'Debit Ledger',
            'amount' => 'Amount',
            'remark' => 'Remark',
            'updated_by' => 'Updated By',
            'updated_on' => 'Updated On',
        ];
    }

     /**
     * @return \yii\db\ActiveQuery
     */
    public function getDledger()
    {
        return $this->hasOne(Ledgers::className(), ['id' => 'd_ledger_id']);
    }

     /**
     * @return \yii\db\ActiveQuery
     */
    public function getCledger()
    {
        return $this->hasOne(Ledgers::className(), ['id' => 'c_ledger_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }

}
