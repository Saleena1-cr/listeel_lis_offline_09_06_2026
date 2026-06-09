<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_closing_type_denomination".
 *
 * @property integer $id
 * @property string $name
 * @property integer $created_by
 * @property string $created_date
 * @property string $record_status
 */
class SalesClosingTypeDenomination extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_closing_type_denomination';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'created_by'], 'required'],
            [['created_by'], 'integer'],
            [['created_date'], 'safe'],
            [['name'], 'string', 'max' => 255],
            [['record_status'], 'string', 'max' => 1]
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
            'created_by' => 'Created By',
            'created_date' => 'Created Date',
            'record_status' => 'Record Status',
        ];
    }

    public function getSalesClosingItemsDenomination()
    {
        return $this->hasMany(SalesClosingItems::className(), ['sales_closing_type_denomination_id' => 'id']);
    }
}
