<?php

namespace app\modules\scheme\models;

use Yii;

/**
 * This is the model class for table "mistry_scheme_enrollment".
 *
 * @property integer $id
 * @property integer $mistry_scheme_id
 * @property integer $mistry_id
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Mistry $mistry
 * @property MistryScheme $mistryScheme
 */
class MistrySchemeEnrollment extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_scheme_enrollment';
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
            [['mistry_scheme_id', 'mistry_id', 'mistry_scheme_reward_id'], 'required'],
            [['mistry_scheme_id', 'mistry_id', 'mistry_scheme_reward_id'], 'integer'],
            [['created_at', 'updated_at', 'reward_type', 'collected'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'mistry_scheme_id' => 'Mistry Scheme ID',
            'mistry_id' => 'Mistry',
            'mistry_scheme_reward_id' => 'Prize', 
            'reward_type' => 'Reward Type',
            'status' => 'Status',
            'collected' => 'Price Collected',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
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
    public function getMistryScheme()
    {
        return $this->hasOne(MistryScheme::className(), ['id' => 'mistry_scheme_id']);
    }

    public function getMistrySchemeReward()
    {
        return $this->hasOne(MistrySchemeReward::className(), ['id' => 'mistry_scheme_reward_id']);
    }
}
