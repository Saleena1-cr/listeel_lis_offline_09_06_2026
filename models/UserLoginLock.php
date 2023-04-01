<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "user_login_lock".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $login_time
 * @property string $lock_menu
 * @property integer $extra_time
 */
class UserLoginLock extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'user_login_lock';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id', 'extra_time'], 'integer'],
            [['login_time'], 'safe'],
            [['lock_menu'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'login_time' => 'Login Time',
            'lock_menu' => 'Lock Menu',
            'extra_time' => 'Extra Time',
        ];
    }
}
