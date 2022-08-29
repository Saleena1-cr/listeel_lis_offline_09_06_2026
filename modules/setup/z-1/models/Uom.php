<?php

namespace app\modules\setup\models;

use Yii;

/**
 * This is the model class for table "uom".
 *
 * @property integer $id
 * @property string $uom_active_status
 * @property string $uom_code
 * @property string $uom_desc
 *
 * @property DeliveredItem[] $deliveredItems
 * @property DistributedItem[] $distributedItems
 * @property Item[] $items
 * @property ItemUom[] $itemUoms
 * @property SalesItem[] $salesItems
 */
class Uom extends \yii\db\ActiveRecord
{
    
	public function behaviors()
    {
        return [
            'AuditTrailBehavior' => [
                'class' => 'bedezign\yii2\audit\AuditTrailBehavior',
                // Array with fields to save. You don't need to configure both `allowed` and `ignored`
                // 'allowed' => ['some_field'],
                // Array with fields to ignore. You don't need to configure both `allowed` and `ignored`
                //'ignored' => ['another_field'],
                // Array with classes to ignore
                // 'ignoredClasses' => ['common\models\Model'],
                // Is the behavior is active or not
                'active' => true,
                // Date format to use in stamp - set to "Y-m-d H:i:s" for datetime or "U" for timestamp
                'dateFormat' => 'Y-m-d H:i:s',
            ]
        ];
    }

	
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
            [['uom_active_status'], 'string', 'max' => 1],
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
            'id' => 'ID',
            'uom_active_status' => 'Uom Active Status',
            'uom_code' => 'Uom Code',
            'uom_desc' => 'Uom Desc',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDeliveredItems()
    {
        return $this->hasMany(DeliveredItem::className(), ['item_uom' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDistributedItems()
    {
        return $this->hasMany(DistributedItem::className(), ['item_uom' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItems()
    {
        return $this->hasMany(Item::className(), ['item_def_uom' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItemUoms()
    {
        return $this->hasMany(ItemUom::className(), ['uom_id' => 'id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSalesItems()
    {
        return $this->hasMany(SalesItem::className(), ['sales_item_uom' => 'id']);
    }
}
