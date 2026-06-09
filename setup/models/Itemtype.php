<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "item_type".
 *
 * @property integer $id
 * @property string $item_type
 * @property string $item_type_active_status
 * @property string $item_type_desc
 * @property string $item_type_updated_by
 * @property string $item_type_updated_on
 * @property string $item_type_update_ops
 * @property string $item_type_remarks
 *
 * @property Item[] $items
 * @property ItemTax[] $itemTaxes
 */
class Itemtype extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'item_type';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_type_desc','item_type'], 'required'],
            [['item_type_desc','item_type', 'hsn'], 'unique'],
            [['item_type_updated_on'], 'safe'],
            [['item_type'], 'string', 'max' => 15],
            [['item_type_active_status'], 'string', 'max' => 1],
            [['item_type_desc'], 'string', 'max' => 45],
            [['item_type_updated_by'], 'string', 'max' => 10],
			[['hsn'], 'string', 'max' => 20],
            [['item_type_update_ops'], 'string', 'max' => 3],
            [['item_type_remarks'], 'string', 'max' => 100],
			[['item_igst_value'], 'integer'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'item_type' => 'Item Type',
            'item_type_active_status' => 'Item Type Active Status',
            'item_type_desc' => 'Item Type Desc',
            'item_type_updated_by' => 'Item Type Updated By',
            'item_type_updated_on' => 'Item Type Updated On',
            'item_type_update_ops' => 'Item Type Update Ops',
            'item_type_remarks' => 'Item Type Remarks',
			'hsn' => 'HSN/SAC',
			'item_igst_value' => 'IGST Value',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItems()
    {
        return $this->hasMany(Item::className(), ['item_type_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemTaxes()
    {
        return $this->hasMany(ItemTax::className(), ['item_type_id' => 'id']);
    }
}
