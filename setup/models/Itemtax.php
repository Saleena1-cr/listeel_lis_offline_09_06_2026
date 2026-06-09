<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "item_tax".
 *
 * @property integer $id
 * @property string $item_tax_active_status
 * @property integer $item_type_id
 * @property integer $item_tax_id
 * @property string $item_tax_value
 * @property string $item_tax_updated_by
 * @property string $item_tax_updated_on
 * @property string $item_tax_update_ops
 * @property string $item_tax_remarks
 *
 * @property ItemType $itemType
 * @property Tax $itemTax
 */
class Itemtax extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'item_tax';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_type_id','item_tax_value','item_tax_active_status'], 'required'],
            [['item_type_id', 'item_tax_id'], 'integer'],
            [['item_tax_value'], 'number'],
            [['item_tax_updated_on'], 'safe'],
            [['item_tax_active_status'], 'string', 'max' => 1],
            [['item_tax_updated_by'], 'string', 'max' => 10],
            [['item_tax_update_ops'], 'string', 'max' => 3],
            [['item_tax_remarks'], 'string', 'max' => 100]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'item_tax_active_status' => 'Item Tax Active Status',
            'item_type_id' => 'Item Type ID',
            'item_tax_id' => 'Item Tax ID',
            'item_tax_value' => 'Item Tax Value',
            'item_tax_updated_by' => 'Item Tax Updated By',
            'item_tax_updated_on' => 'Item Tax Updated On',
            'item_tax_update_ops' => 'Item Tax Update Ops',
            'item_tax_remarks' => 'Item Tax Remarks',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemType()
    {
        return $this->hasOne(ItemType::className(), ['id' => 'item_type_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemTax()
    {
        return $this->hasOne(Tax::className(), ['id' => 'item_tax_id']);
    }
}
