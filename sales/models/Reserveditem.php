<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "reserved_item".
 *
 * @property integer $id
 * @property integer $reserved_id
 * @property integer $item_id
 * @property integer $uom_id
 * @property string $quantity
 * @property string $reserved_item_updated_by
 * @property string $reserved_item_updated_on
 * @property string $reserved_item_update_ops
 *
 * @property Reserve $reserved
 * @property Item $item
 * @property Uom $uom
 */
class Reserveditem extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'reserved_item';
    }
	public $sub_total;
	public $stock;
	public $reserve;
	public $price;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['quantity','item_id','uom_id'], 'required'],
            [['id', 'reserved_id', 'item_id', 'uom_id'], 'integer'],
            [['quantity'], 'number'],
            [['reserved_item_updated_on'], 'safe'],
            [['reserved_item_updated_by'], 'string', 'max' => 10],
            [['reserved_item_update_ops'], 'string', 'max' => 3]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'reserved_id' => 'Reserved ID',
            'item_id' => 'Item ID',
            'uom_id' => 'Uom ID',
            'quantity' => 'Quantity',
            'reserved_item_updated_by' => 'Reserved Item Updated By',
            'reserved_item_updated_on' => 'Reserved Item Updated On',
            'reserved_item_update_ops' => 'Reserved Item Update Ops',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReserved()
    {
        return $this->hasOne(Reserve::className(), ['id' => 'reserved_id']);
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
    public function getUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'uom_id']);
    }
}
