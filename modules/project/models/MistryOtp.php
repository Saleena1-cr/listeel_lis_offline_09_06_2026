<?php

namespace app\modules\project\models;

use Yii;

/**
 * This is the model class for table "mistry_otp".
 *
 * @property integer $id
 * @property string $phone
 * @property string $otp
 * @property boolean $verified
 * @property string $created_at
 */
class MistryOtp extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_otp';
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
            [['phone', 'otp'], 'required'],
            [['verified'], 'boolean'],
            [['created_at'], 'safe'],
            [['phone'], 'string', 'max' => 10],
            [['otp'], 'string', 'max' => 6]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'phone' => 'Phone',
            'otp' => 'Otp',
            'verified' => 'Verified',
            'created_at' => 'Created At',
        ];
    }
}
