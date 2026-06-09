<?php

namespace app\modules\purchase\models;

use Yii;

/**
 * This is the model class for table "status".
 *
 * @property string $id
 * @property string $status_desc
 */
class Status extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'status';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id'], 'string', 'max' => 3],
            [['status_desc'], 'string', 'max' => 45]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'status_desc' => 'Status Desc',
        ];
    }
}
