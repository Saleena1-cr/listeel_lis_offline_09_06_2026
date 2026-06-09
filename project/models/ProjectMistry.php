<?php

namespace app\modules\project\models;

use Yii;

/**
 * This is the model class for table "project_mistry".
 *
 * @property integer $id
 * @property integer $mistry_id
 * @property integer $client_details_project_id
 * @property string $start_date
 * @property string $end_date
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property Mistry $mistry
 * @property ClientDetailsMistryProject $clientDetailsProject
 */
class ProjectMistry extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public $otp;
    public static function tableName()
    {
        return 'project_mistry';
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
            [['mistry_id', 'client_details_project_id', 'start_date'], 'required'],
            [['mistry_id', 'client_details_project_id', 'otp'], 'integer'],
            [['start_date', 'end_date', 'created_at', 'updated_at'], 'safe'],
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
            'mistry_id' => 'Mistry ID',
            'client_details_project_id' => 'Client Details Project ID',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'status' => 'Status',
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
    public function getClientDetailsProject()
    {
        return $this->hasOne(ClientDetailsMistryProject::className(), ['id' => 'client_details_project_id']);
    }
}
