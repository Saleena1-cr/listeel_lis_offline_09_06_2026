<?php

namespace app\modules\lottery\models;

use Yii;

/**
 * This is the model class for table "mistry_lottery".
 *
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property integer $ticket_cost_point
 * @property string $amount
 * @property string $start_date
 * @property string $end_date
 * @property string $next_lottery_date
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property MistryLotteryEnrollment[] $mistryLotteryEnrollments
 */
class MistryLottery extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_lottery';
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
            [['name', 'ticket_cost_point', 'start_date', 'end_date'], 'required'],
            [['description'], 'string'],
            [['ticket_cost_point'], 'integer'],
            [['amount'], 'number'],
            [['start_date', 'end_date', 'next_lottery_date', 'created_at', 'updated_at'], 'safe'],
            [['name'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'description' => 'Description',
            'ticket_cost_point' => 'Ticket Cost',
            'amount' => 'Reward Point (Prize)',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'next_lottery_date' => 'Next Lottery Date',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryLotteryEnrollments()
    {
        return $this->hasMany(MistryLotteryEnrollment::className(), ['mistry_lottery_id' => 'id']);
    }
}
