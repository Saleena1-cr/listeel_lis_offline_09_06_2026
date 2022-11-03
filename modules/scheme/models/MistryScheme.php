<?php

namespace app\modules\scheme\models;

use Yii;

/**
 * This is the model class for table "mistry_scheme".
 *
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property string $start_date
 * @property string $end_date
 * @property integer $point
 * @property integer $max_eligibility_point
 * @property string $next_lottery_date
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property MistryLotteryResult[] $mistryLotteryResults
 * @property MistrySchemeEnrollment[] $mistrySchemeEnrollments
 */
class MistryScheme extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_scheme';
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
            [['name', 'start_date', 'end_date', 'point', 'cash_reward'], 'required'],
            [['description'], 'string'],
            [['start_date', 'end_date', 'next_lottery_date', 'created_at', 'updated_at'], 'safe'],
            [['point'], 'integer'],
            [['cash_reward'], 'number'],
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
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'point' => 'Credit Point',
            'cash_reward' => 'Cash Reward',
            'next_lottery_date' => 'Next Lottery Date',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryLotteryResults()
    {
        return $this->hasMany(MistryLotteryResult::className(), ['mistry_scheme_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistrySchemeEnrollments()
    {
        return $this->hasMany(MistrySchemeEnrollment::className(), ['mistry_scheme_id' => 'id']);
    }

    public function getMistrySchemeRewards()
    {
        return $this->hasMany(MistrySchemeReward::className(), ['mistry_scheme_id' => 'id']);
    }
}
