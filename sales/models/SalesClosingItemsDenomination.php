<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_closing_items_denomination".
 *
 * @property integer $id
 * @property integer $sales_closing_denomination_id
 * @property integer $sales_closing_type_denomination_id
 * @property string $amount
 * @property integer $created_by
 * @property string $created_date
 * @property string $record_status
 */
class SalesClosingItemsDenomination extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_closing_items_denomination';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sales_closing_denomination_id', 'sales_closing_type_denomination_id', 'amount', 'created_by'], 'required'],
            [['sales_closing_denomination_id', 'sales_closing_type_denomination_id', 'created_by'], 'integer'],
            [['amount'], 'integer'],
            [['created_date'], 'safe'],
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
            'sales_closing_denomination_id' => 'Cash Closing ID',
            'sales_closing_type_denomination_id' => 'Cash Closing Type ID',
            'amount' => 'Amount',
            'created_by' => 'Created By',
            'created_date' => 'Created Date',
            'record_status' => 'Record Status',
        ];
    }

    public function getSalesClosingTypeDenomination()
    {
        return $this->hasOne(SalesClosingTypeDenomination::className(), ['id' => 'sales_closing_type_denomination_id']);
    }
}
