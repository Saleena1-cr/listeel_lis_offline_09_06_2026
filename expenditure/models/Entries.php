<?php

namespace app\modules\expenditure\models;

use Yii;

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
            [['entrytype_id', 'date', 'narration'], 'required'],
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
}
