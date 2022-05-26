<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "driver".
 *
 * @property integer $id
 * @property string $driver_id
 * @property string $driver_name
 * @property string $driver_address
 * @property string $mobile_no
 * @property string $password_hash
 * @property string $status
 */
class RewardPointSetting extends \yii\db\ActiveRecord
{
	/**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'reward_point_settings';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['percentage', 'validity'], 'required'],
            [['percentage'], 'number', 'min'=>0],
            [['validity'], 'integer', 'min'=>0],
        ];
    }
}
