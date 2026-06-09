<?php

namespace app\modules\sales\models;

use Yii;


use app\modules\purchase\models\Entryitems;

/**
 * This is the model class for table "entries".
 *
 * @property string $id
 * @property string $tag_id
 * @property string $entrytype_id
 * @property string $number
 * @property string $date
 * @property string $dr_total
 * @property string $cr_total
 * @property string $narration
 * @property string $reference
 *
 * @property Entrytypes $entrytype
 * @property Tags $tag
 * @property Entryitems[] $entryitems
 */
class Entries extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'entries';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['tag_id', 'entrytype_id', 'number'], 'integer'],
            //[['entrytype_id', 'date', 'narration'], 'required'],
            [['date'], 'safe'],
            [['dr_total', 'cr_total'], 'number'],
            [['narration'], 'string', 'max' => 500],
            [['reference'], 'string', 'max' => 15]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tag_id' => 'Tag ID',
            'entrytype_id' => 'Entrytype ID',
            'number' => 'Number',
            'date' => 'Date',
            'dr_total' => 'Dr Total',
            'cr_total' => 'Cr Total',
            'narration' => 'Narration',
            'reference' => 'Reference',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEntrytype()
    {
        return $this->hasOne(Entrytypes::className(), ['id' => 'entrytype_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTag()
    {
        return $this->hasOne(Tags::className(), ['id' => 'tag_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEntryitems()
    {
        return $this->hasMany(Entryitems::className(), ['entry_id' => 'id']);
    }
	
	public function getCreateEntries($Entrytypeid,$amount,$remark,$PONo,$creditLedger,$debitLedger)
	{
		$this->entrytype_id     = $Entrytypeid;
        $this->date             = date('Y-m-d');
        $this->dr_total         = $this->cr_total = $amount;
        $this->narration        = $remark;
        $this->reference        = $PONo;
        //------------------------
        $max = Entries::find()
                ->where(['number' => Entries::find()->where(['entrytype_id'=>$Entrytypeid])->max('number')])
                ->one();
		 if($max == null){
			 $this->number;
		 }else{
			$this->number = $max->number + 1;
		 }

        //--------------------------------------------------------------

         $transaction = \Yii::$app->db->beginTransaction();
                    try {
                            if($flag = $this->save(false))
                            {
                                    $modelsEntryitemsCredit     = new Entryitems();
                                    $modelsEntryitemsDebit      = new Entryitems();

                                    //$modelsEntryitemsCredit->getCreateEntryItem($this->id,$creditLedger,$amount,"C");
                                    //$modelsEntryitemsDebit->getCreateEntryItem($this->id,$debitLedger,$amount,"D");
                                    $modelsEntryitemsCredit->entry_id     = $this->id;
                                    $modelsEntryitemsCredit->ledger_id    = $creditLedger;
                                    $modelsEntryitemsCredit->amount       = $amount;
                                    $modelsEntryitemsCredit->dc           = "C";
                                    $modelsEntryitemsCredit->reconciliation_date = date('Y-m-d');

                                    if($flag = $modelsEntryitemsCredit->save(false))
                                    {
                                        $modelsEntryitemsDebit->entry_id     = $this->id;
                                        $modelsEntryitemsDebit->ledger_id    = $debitLedger;
                                        $modelsEntryitemsDebit->amount       = $amount;
                                        $modelsEntryitemsDebit->dc           = "D";
                                        $modelsEntryitemsDebit->reconciliation_date = date('Y-m-d');
                                            if(!($flag = $modelsEntryitemsDebit->save(false))){
                                                 $transaction->rollBack();
                                                 return "false";
                                            }
                                    }else{
                                        $transaction->rollBack();
                                        return "false";
                                    }
                            }else{
                                        $transaction->rollBack();
                                        return "false";
                                    }
                            if ($flag) {
                                $transaction->commit();
                                return "true";
                            }
                        } catch (Exception $e) 
                        {
                           $transaction->rollBack();
                            return "false";
                        }
	}
	public function insert_entries($Entrytypeid,$amount,$remark,$PONo)
	{
		$this->entrytype_id 	= $Entrytypeid;
        $max = Entries::find()
                ->where(['number' => Entries::find()->where(['entrytype_id'=>$Entrytypeid])->max('number')])
                ->one();
        $this->number           = $max->number + 1;
		$this->date 			= date('Y-m-d');
		$this->dr_total			= $this->cr_total = $amount;
		$this->narration		= $remark;
		$this->reference		= $PONo;
		$this->save();
	}

}
