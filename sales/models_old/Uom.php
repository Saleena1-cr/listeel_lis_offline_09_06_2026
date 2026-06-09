<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "uom".
 *
 * @property integer $uom_id
 * @property string $uom_code
 * @property string $uom_desc
 *
 * @property Item[] $items
 * @property Item[] $items0
 */
class Uom extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'uom';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['uom_id'], 'required'],
            [['uom_id'], 'integer'],
            [['uom_code'], 'string', 'max' => 3],
            [['uom_desc'], 'string', 'max' => 45]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'uom_id' => 'Uom ID',
            'uom_code' => 'Uom Code',
            'uom_desc' => 'Uom Desc',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItems()
    {
        return $this->hasMany(Item::className(), ['item_alt_uom' => 'uom_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItems0()
    {
        return $this->hasMany(Item::className(), ['item_def_uom' => 'uom_id']);
    }
}
