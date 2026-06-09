<?php

namespace app\modules\purchase\models;

use Yii;
use app\modules\setup\models\Ledgers;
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
	 public $status;
    public function rules()
    {
        return [
           // [['entry_id', 'ledger_id', 'dc'], 'required'],
            [['entry_id', 'ledger_id'], 'integer'],
            [['amount'], 'number'],
            [['reconciliation_date'], 'safe'],
            [['dc'], 'string', 'max' => 1],
			[['status'],'safe'],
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

	public function getCreateEntryItem($entryid,$ledgerId,$amount,$dc)
	{
		$this->entry_id 	= $entryid;
		$this->ledger_id 	= $ledgerId;
		$this->amount		= $amount;
		$this->dc 			= $dc;
		$this->reconciliation_date = date('Y-m-d');
		return $this;
	}
	public function insert_entry_item($entryid,$ledgerId,$amount,$dc)
	{
		$this->entry_id 	= $entryid;
		$this->ledger_id 	= $ledgerId;
		$this->amount		= $amount;
		$this->dc 			= $dc;
		$this->reconciliation_date = date('Y-m-d');
		$this->save();
	}
}
