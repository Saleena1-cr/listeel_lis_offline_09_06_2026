<?php

namespace app\modules\mistry\models;

use Yii;

/**
 * This is the model class for table "mistry_type".
 *
 * @property integer $id
 * @property string $name
 * @property string $can_enroll_scheme
 * @property string $status
 *
 * @property Mistry[] $mistries
 */
class MistryType extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_type';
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
            [['name'], 'string', 'max' => 255],
            [['product_type_ids'], 'safe'],
            [['can_enroll_scheme', 'status'], 'string', 'max' => 1]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Type Name',
            'product_type_ids' => 'Product Type',
            'can_enroll_scheme' => 'Can Enroll Scheme',
            'status' => 'Status',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMistries()
    {
        return $this->hasMany(Mistry::className(), ['mistry_type_id' => 'id']);
    }
}
