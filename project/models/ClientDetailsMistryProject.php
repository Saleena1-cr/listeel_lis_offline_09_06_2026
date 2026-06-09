<?php

namespace app\modules\project\models;

use Yii;

/**
 * This is the model class for table "client_details_mistry_project".
 *
 * @property integer $id
 * @property integer $client_details_id
 * @property integer $customer_id
 * @property string $name
 * @property string $start_date
 * @property string $end_date
 * @property string $project_status
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ClientDetails $clientDetails
 * @property MistryPoint[] $mistryPoints
 * @property ProjectMistry[] $projectMistries
 */
class ClientDetailsMistryProject extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'client_details_mistry_project';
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
            [['client_details_id', 'customer_id'], 'integer'],
            [['customer_id', 'name', 'start_date'], 'required'],
            [['start_date', 'end_date', 'created_at', 'updated_at'], 'safe'],
            [['project_status'], 'string'],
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
            'client_details_id' => 'Client Details ID',
            'customer_id' => 'Customer ID',
            'name' => 'Name',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'project_status' => 'Project Status',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    // public function getClientDetails()
    // {
    //     return $this->hasOne(ClientDetails::className(), ['id' => 'client_details_id']);
    // }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryPoints()
    {
        return $this->hasMany(MistryPoint::className(), ['client_details_project_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProjectMistries()
    {
        return $this->hasMany(ProjectMistry::className(), ['client_details_project_id' => 'id']);
    }
}
