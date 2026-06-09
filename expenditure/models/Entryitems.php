<?php

namespace app\modules\expenditure\models;

use Yii;

/**
 * This is the model class for table "entryitems".
 *
 * @property string $id
 * @property string $entry_id
 * @property string $ledger_id
 * @property string $amount
 * @property string $dc
 * @property string $reconciliation_date
 *
 * @property Entries $entry
 * @property Ledgers $ledger
 */
class Entryitems extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'entryitems';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['entry_id', 'ledger_id', 'dc'], 'required'],
            [['entry_id', 'ledger_id'], 'integer'],
            [['amount'], 'number'],
            [['reconciliation_date'], 'safe'],
            [['dc'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'entry_id' => 'Entry ID',
            'ledger_id' => 'Ledger ID',
            'amount' => 'Amount',
            'dc' => 'Dc',
            'reconciliation_date' => 'Reconciliation Date',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEntry()
    {
        return $this->hasOne(Entries::className(), ['id' => 'entry_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getLedger()
    {
        return $this->hasOne(Ledgers::className(), ['id' => 'ledger_id']);
    }
}
