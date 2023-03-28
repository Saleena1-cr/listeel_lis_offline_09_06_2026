<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "extra_time_request".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $remark
 * @property string $status
 * @property integer $extra_time
 * @property string $created_on
 *
 * @property User $user
 */
class ExtraTimeRequest extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'extra_time_request';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'extra_time'], 'required'],
            [['user_id', 'extra_time'], 'integer'],
            [['created_on'], 'safe'],
            [['remark'], 'string', 'max' => 255],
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
            'user_id' => 'User',
            'remark' => 'Remark',
            'status' => 'Reason',
            'extra_time' => 'Extra Time',
            'created_on' => 'Created On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::className(), ['id' => 'user_id']);
    }
}
