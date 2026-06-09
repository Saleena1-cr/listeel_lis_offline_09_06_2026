<?php

namespace app\modules\mistry\models;

use Yii;

/**
 * This is the model class for table "product_type".
 *
 * @property integer $id
 * @property string $name
 * @property string $description
 * @property string $status
 * @property string $photo
 *
 * @property ClientDetails[] $clientDetails
 * @property MistryGradeSetting[] $mistryGradeSettings
 * @property MistryProductTypeSale[] $mistryProductTypeSales
 * @property Planning[] $plannings
 */
class ProductType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'product_type';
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
            [['name', 'description'], 'string', 'max' => 45],
            [['status'], 'string', 'max' => 1],
            [['photo'], 'string', 'max' => 200]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'description' => 'Description',
            'status' => 'Status',
            'photo' => 'Photo',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getClientDetails()
    {
        return $this->hasMany(ClientDetails::className(), ['project_type_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryGradeSettings()
    {
        return $this->hasMany(MistryGradeSetting::className(), ['product_type_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryProductTypeSales()
    {
        return $this->hasMany(MistryProductTypeSale::className(), ['product_type_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPlannings()
    {
        return $this->hasMany(Planning::className(), ['product_type_id' => 'id']);
    }
}
