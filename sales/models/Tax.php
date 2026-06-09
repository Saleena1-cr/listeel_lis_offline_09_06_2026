<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "tax".
 *
 * @property integer $id
 * @property string $tax_code
 * @property string $tax_active_status
 * @property string $tax_desc
 * @property string $tax_updated_by
 * @property string $tax_updated_on
 * @property string $tax_update_ops
 *
 * @property ItemTax[] $itemTaxes
 * @property SalesItemTax[] $salesItemTaxes
 */
class Tax extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tax';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id'], 'integer'],
            [['tax_updated_on'], 'safe'],
            [['tax_code'], 'string', 'max' => 5],
            [['tax_active_status'], 'string', 'max' => 1],
            [['tax_desc'], 'string', 'max' => 45],
            [['tax_updated_by'], 'string', 'max' => 10],
            [['tax_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tax_code' => 'Tax Code',
            'tax_active_status' => 'Tax Active Status',
            'tax_desc' => 'Tax Desc',
            'tax_updated_by' => 'Tax Updated By',
            'tax_updated_on' => 'Tax Updated On',
            'tax_update_ops' => 'Tax Update Ops',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemTaxes()
    {
        return $this->hasMany(ItemTax::className(), ['item_tax_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItemTaxes()
    {
        return $this->hasMany(SalesItemTax::className(), ['tax_id' => 'id']);
    }
}
