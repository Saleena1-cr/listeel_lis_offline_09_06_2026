<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "sales_item_tax".
 *
 * @property integer $id
 * @property integer $sales_item_id
 * @property integer $tax_id
 * @property string $tax_amount
 *
 * @property SalesItem $salesItem
 * @property Tax $tax
 */
class Salesitemtax extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sales_item_tax';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'sales_item_id', 'tax_id', 'tax_amount'], 'required'],
            [['id', 'sales_item_id', 'tax_id'], 'integer'],
            [['tax_amount'], 'number']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sales_item_id' => 'Sales Item ID',
            'tax_id' => 'Tax ID',
            'tax_amount' => 'Tax Amount',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItem()
    {
        return $this->hasOne(SalesItem::className(), ['id' => 'sales_item_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTax()
    {
        return $this->hasOne(Tax::className(), ['id' => 'tax_id']);
    }
}
