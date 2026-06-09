<?php

namespace app\modules\expenditure\models;

use Yii;

/**
 * This is the model class for table "ledgers".
 *
 * @property string $id
 * @property string $group_id
 * @property string $name
 * @property string $code
 * @property string $op_balance
 * @property string $op_balance_dc
 * @property integer $type
 * @property integer $reconciliation
 * @property string $notes
 *
 * @property Entryitems[] $entryitems
 * @property Groups $group
 */
class Ledgers extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'ledgers';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['group_id', 'name', 'op_balance_dc', 'notes'], 'required'],
            [['group_id', 'type', 'reconciliation'], 'integer'],
            [['op_balance'], 'number'],
            [['name', 'code'], 'string', 'max' => 255],
            [['op_balance_dc'], 'string', 'max' => 1],
            [['notes'], 'string', 'max' => 500],
            [['name'], 'unique'],
            [['code'], 'unique']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'group_id' => 'Group ID',
            'name' => 'Name',
            'code' => 'Code',
            'op_balance' => 'Op Balance',
            'op_balance_dc' => 'Op Balance Dc',
            'type' => 'Type',
            'reconciliation' => 'Reconciliation',
            'notes' => 'Notes',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEntryitems()
    {
        return $this->hasMany(Entryitems::className(), ['ledger_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGroup()
    {
        return $this->hasOne(Groups::className(), ['id' => 'group_id']);
    }
}
