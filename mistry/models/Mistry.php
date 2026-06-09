<?php

namespace app\modules\mistry\models;

use Yii;

/**
 * This is the model class for table "mistry".
 *
 * @property integer $id
 * @property string $auth_key
 * @property integer $mistry_type_id
 * @property string $name
 * @property string $phone
 * @property integer $mistry_grade_id
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property MistryType $mistryType
 * @property MistryGrade $mistryGrade
 * @property MistryLotteryResult[] $mistryLotteryResults
 * @property MistryPoint[] $mistryPoints
 * @property MistrySchemeEnrollment[] $mistrySchemeEnrollments
 * @property ProjectMistry[] $projectMistries
 */
class Mistry extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry';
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
            [['auth_key', 'mistry_type_id', 'name', 'phone', 'mistry_grade_id'], 'required'],
            [['mistry_type_id', 'mistry_grade_id'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['auth_key', 'name'], 'string', 'max' => 255],
            [['product_type_ids'], 'safe'],
            [['phone'], 'string', 'max' => 10],
            [['phone'], 'match', 'pattern'=>"/^\d{10}$/", 'message' => 'Please enter a valid 10-digit mobile number'],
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
            'auth_key' => 'Auth Key',
            'mistry_type_id' => 'Mistry Type',
            'name' => 'Name',
            'phone' => 'Phone',
            'mistry_grade_id' => 'Mistry Grade',
            'product_type_ids' => 'Product Type',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryType()
    {
        return $this->hasOne(MistryType::className(), ['id' => 'mistry_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryGrade()
    {
        return $this->hasOne(MistryGrade::className(), ['id' => 'mistry_grade_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryLotteryResults()
    {
        return $this->hasMany(MistryLotteryResult::className(), ['mistry_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryPoints()
    {
        return $this->hasMany(MistryPoint::className(), ['mistry_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistrySchemeEnrollments()
    {
        return $this->hasMany(MistrySchemeEnrollment::className(), ['mistry_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProjectMistries()
    {
        return $this->hasMany(ProjectMistry::className(), ['mistry_id' => 'id']);
    }
}
