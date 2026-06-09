<?php

namespace app\modules\lottery\models;

use Yii;

/**
 * This is the model class for table "mistry_lottery_enrollment".
 *
 * @property integer $id
 * @property integer $mistry_id
 * @property integer $mistry_lottery_id
 * @property string $win
 * @property string $reward_amount
 * @property string $lottery_date
 * @property string $status
 * @property string $created_at
 *
 * @property Mistry $mistry
 * @property MistryLottery $mistryLottery
 */
class MistryLotteryEnrollment extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public $spin_member_count;
    public static function tableName()
    {
        return 'mistry_lottery_enrollment';
    }

    /**
     * @return \yii\db\Connection the database connection used by this AR class.
     */
    public static function getDb()
    {
        return Yii::$app->get('db2');
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['mistry_id', 'mistry_lottery_id'], 'required'],
            [['mistry_id', 'mistry_lottery_id', 'phase', 'spin_member_count'], 'integer'],
            [['reward_amount'], 'number'],
            [['lottery_date', 'created_at'], 'safe'],
            [['win', 'status'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'mistry_id' => 'Mistry',
            'mistry_lottery_id' => 'Mistry Lottery',
            'win' => 'Win',
            'phase' => 'Phase',
            'spin_member_count' => 'Number of Winner',
            'reward_amount' => 'Reward Point (Prize)',
            'lottery_date' => 'Lottery Date',
            'status' => 'Status',
            'created_at' => 'Created At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistry()
    {
        return $this->hasOne(Mistry::className(), ['id' => 'mistry_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryLottery()
    {
        return $this->hasOne(MistryLottery::className(), ['id' => 'mistry_lottery_id']);
    }
}
