<?php

namespace app\modules\project\models;

use Yii;

/**
 * This is the model class for table "client_details".
 *
 * @property integer $id
 * @property string $photo
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string $geo_location
 * @property string $leikai
 * @property string $landmark
 * @property integer $area_id
 * @property string $area
 * @property integer $district_id
 * @property integer $project_floor
 * @property integer $project_area_sq
 * @property integer $project_type_id
 * @property integer $previous_cement_id
 * @property integer $previous_steel_id
 * @property integer $commercial_type_id
 * @property string $term
 * @property integer $cement_id
 * @property integer $cement_requirement
 * @property integer $steel_id
 * @property integer $steel_requirement
 * @property string $architech_requirement
 * @property string $active_status
 * @property integer $status_id
 * @property string $created_by
 * @property string $created_date
 * @property string $update_mode
 * @property string $cod_mode
 * @property integer $staff_user_id
 *
 * @property Area $area0
 * @property Product $cement
 * @property CommercialType $commercialType
 * @property ProductType $projectType
 * @property ClientStatus $status
 * @property ClientDetailsMistryProject[] $clientDetailsMistryProjects
 * @property DeliveryAddress[] $deliveryAddresses
 * @property DeliveryFeedback[] $deliveryFeedbacks
 */
class ClientDetails extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'client_details';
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
            [['area_id', 'district_id', 'project_floor', 'project_area_sq', 'project_type_id', 'previous_cement_id', 'previous_steel_id', 'commercial_type_id', 'cement_id', 'cement_requirement', 'steel_id', 'steel_requirement', 'status_id', 'staff_user_id'], 'integer'],
            [['created_date'], 'safe'],
            [['photo', 'name', 'leikai', 'landmark', 'area', 'created_by'], 'string', 'max' => 100],
            [['phone', 'update_mode', 'cod_mode'], 'string', 'max' => 15],
            [['email', 'geo_location'], 'string', 'max' => 60],
            [['term'], 'string', 'max' => 45],
            [['architech_requirement'], 'string', 'max' => 10],
            [['active_status'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'photo' => 'Photo',
            'name' => 'Name',
            'phone' => 'Phone',
            'email' => 'Email',
            'geo_location' => 'Geo Location',
            'leikai' => 'Leikai',
            'landmark' => 'Landmark',
            'area_id' => 'Area ID',
            'area' => 'Area',
            'district_id' => 'District ID',
            'project_floor' => 'Project Floor',
            'project_area_sq' => 'Project Area Sq',
            'project_type_id' => 'Project Type ID',
            'previous_cement_id' => 'Previous Cement ID',
            'previous_steel_id' => 'Previous Steel ID',
            'commercial_type_id' => 'Commercial Type ID',
            'term' => 'Term',
            'cement_id' => 'Cement ID',
            'cement_requirement' => 'Cement Requirement',
            'steel_id' => 'Steel ID',
            'steel_requirement' => 'Steel Requirement',
            'architech_requirement' => 'Architech Requirement',
            'active_status' => 'Active Status',
            'status_id' => 'Status ID',
            'created_by' => 'Created By',
            'created_date' => 'Created Date',
            'update_mode' => 'Update Mode',
            'cod_mode' => 'Cod Mode',
            'staff_user_id' => 'Staff User ID',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getArea0()
    {
        return $this->hasOne(Area::className(), ['id' => 'area_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCement()
    {
        return $this->hasOne(Product::className(), ['id' => 'cement_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCommercialType()
    {
        return $this->hasOne(CommercialType::className(), ['id' => 'commercial_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProjectType()
    {
        return $this->hasOne(ProductType::className(), ['id' => 'project_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStatus()
    {
        return $this->hasOne(ClientStatus::className(), ['id' => 'status_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientDetailsMistryProjects()
    {
        return $this->hasMany(ClientDetailsMistryProject::className(), ['client_details_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDeliveryAddresses()
    {
        return $this->hasMany(DeliveryAddress::className(), ['client_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDeliveryFeedbacks()
    {
        return $this->hasMany(DeliveryFeedback::className(), ['client_id' => 'id']);
    }
}
