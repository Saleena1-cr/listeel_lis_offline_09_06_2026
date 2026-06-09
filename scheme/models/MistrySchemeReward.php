<?php

namespace app\modules\scheme\models;

use Yii;

/**
 * This is the model class for table "mistry_scheme_reward".
 *
 * @property integer $id
 * @property integer $mistry_scheme_id
 * @property string $name
 * @property string $photo
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
 */
class MistrySchemeReward extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_scheme_reward';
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
    public $old_photo;
    public function rules()
    {   
        return [
            [['mistry_scheme_id', 'name', 'quantity', 'cost_cp', 'value_in_cash'], 'required'],
            [['mistry_scheme_id','quantity'], 'integer'],
            [['cost_cp'], 'integer'],
            [['value_in_cash'], 'number'],
            [['created_at', 'updated_at', 'old_photo'], 'safe'],
            [['name', 'photo'], 'string', 'max' => 255],
            [['photo'], 'file', 'skipOnEmpty' => true, 'extensions' => 'jpg, jpeg, gif, png','maxSize' => 1024 * 1024 * 2 , 'maxFiles' => 0],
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
            'mistry_scheme_id' => 'Mistry Scheme ID',
            'name' => 'Name',
            'quantity' => 'Quantity',
            'photo' => 'Photo',
            'cost_cp' => 'Point',
            'value_in_cash' => 'Value in Cash',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
