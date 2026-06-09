<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "mistry_product_point_setting".
 *
 * @property integer $id
 * @property integer $product_id
 * @property string $point
 * @property string $order_source
 * @property integer $mistry_grade_id
 * @property string $created_at
 * @property string $updated_at
 *
 * @property MistryGrade $mistryGrade
 * @property Product $product
 */
class MistryProductPointSetting extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_product_point_setting';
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
            [['product_id', 'point', 'ticket_point', 'order_source', 'mistry_grade_id'], 'required'],
            [['product_id', 'mistry_grade_id'], 'integer'],
            [['point', 'ticket_point'], 'number'],
            [['order_source'], 'string'],
            [['created_at', 'updated_at'], 'safe']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'product_id' => 'Product ID',
            'ticket_point' => 'Ticket Point',
            'point' => 'Point',
            'order_source' => 'Order Source',
            'mistry_grade_id' => 'Mistry Grade ID',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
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
    public function getProduct()
    {
        return $this->hasOne(Product::className(), ['id' => 'product_id']);
    }
}
