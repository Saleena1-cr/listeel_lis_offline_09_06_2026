<?php

namespace app\modules\distribution\models;

use Yii;

/**
 * This is the model class for table "distributed_item".
 *
 * @property integer $id
 * @property integer $stock_distribution_id
 * @property integer $item_id
 * @property integer $def_uom
 * @property string $def_qty
 * @property integer $alt_uom
 * @property string $alt_qty
 * @property string $distributed_item_updated_by
 * @property string $distributed_item_updated_on
 * @property string $distributed_item_update_ops
 *
 * @property Item $item
 * @property Uom $defUom
 */
class DistributedItem extends \yii\db\ActiveRecord
{

 	public $itemtype;

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'distributed_item';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_id', 'def_uom', 'def_qty'], 'required'],
            [['id', 'stock_distribution_id', 'item_id', 'def_uom', 'alt_uom'], 'integer'],
            [['def_qty'], 'number'],
            [['distributed_item_updated_on'], 'safe'],
            [['alt_qty'], 'string', 'max' => 45],
            [['distributed_item_updated_by'], 'string', 'max' => 10],
            [['distributed_item_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'stock_distribution_id' => 'Stock Distribution ID',
            'item_id' => 'Item ID',
            'def_uom' => 'Def Uom',
            'def_qty' => 'Def Qty',
            'alt_uom' => 'Alt Uom',
            'alt_qty' => 'Alt Qty',
            'distributed_item_updated_by' => 'Distributed Item Updated By',
            'distributed_item_updated_on' => 'Distributed Item Updated On',
            'distributed_item_update_ops' => 'Distributed Item Update Ops',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getItem()
    {
        return $this->hasOne(Item::className(), ['id' => 'item_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDefUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'def_uom']);
    }

	 public function getAltUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'alt_uom']);
    }
}
