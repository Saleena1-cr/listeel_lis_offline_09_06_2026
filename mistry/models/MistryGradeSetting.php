<?php

namespace app\modules\mistry\models;

use Yii;

/**
 * This is the model class for table "mistry_grade_setting".
 *
 * @property integer $id
 * @property integer $mistry_grade_id
 * @property integer $product_type_id
 * @property integer $no_of_unit
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 *
 * @property ProductType $productType
 * @property MistryGrade $mistryGrade
 */
class MistryGradeSetting extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_grade_setting';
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
            [['mistry_grade_id', 'product_type_id', 'no_of_unit'], 'required'],
            [['mistry_grade_id', 'no_of_unit'], 'integer'],
            [['created_at', 'updated_at', 'product_type_id'], 'safe'],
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
            'mistry_grade_id' => 'Mistry Grade',
            'product_type_id' => 'Product Type',
            'no_of_unit' => 'Points',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getProductType()
    {
        return $this->hasOne(ProductType::className(), ['id' => 'product_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistryGrade()
    {
        return $this->hasOne(MistryGrade::className(), ['id' => 'mistry_grade_id']);
    }
}
