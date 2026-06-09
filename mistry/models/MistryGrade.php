<?php

namespace app\modules\mistry\models;

use Yii;

/**
 * This is the model class for table "mistry_grade".
 *
 * @property integer $id
 * @property string $name
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Mistry[] $mistries
 * @property MistryProductPointSetting[] $mistryProductPointSettings
 */
class MistryGrade extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_grade';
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
            [['name'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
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
            'name' => 'Grade Name',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistries()
    {
        return $this->hasMany(Mistry::className(), ['mistry_grade_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryProductPointSettings()
    {
        return $this->hasMany(MistryProductPointSetting::className(), ['mistry_grade_id' => 'id']);
    }
}
