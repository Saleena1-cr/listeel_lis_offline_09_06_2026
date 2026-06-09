<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "online_status".
 *
 * @property integer $id
 * @property string $status_name
 * @property integer $created_by
 * @property string $created_date
 */
class OnlineStatus extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'online_status';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['status_name', 'status'], 'required'],
            [['status_name'], 'string', 'max' => 30],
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
            'status_name' => 'Status Name',
			'status' => 'Status',
        ];
    }
}
