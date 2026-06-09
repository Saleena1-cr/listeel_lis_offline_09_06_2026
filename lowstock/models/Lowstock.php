<?php

namespace app\modules\lowstock\models;

use Yii;

use app\modules\setup\models\Branch;
use app\modules\setup\models\Warehouse;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;

/**
 * This is the model class for table "lowstock".
 *
 * @property integer $id
 * @property integer $item_id
 * @property integer $uom_id
 * @property integer $warehouse_id
 * @property string $quantity
 * @property string $item_reorder_qty
 * @property integer $branch_id
 */
class Lowstock extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'lowstock';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'item_id', 'uom_id', 'warehouse_id', 'branch_id'], 'integer'],
            [['quantity', 'item_reorder_qty'], 'number']
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'item_id' => 'Item ID',
            'uom_id' => 'Uom ID',
            'warehouse_id' => 'Warehouse ID',
            'quantity' => 'Quantity',
            'item_reorder_qty' => 'Item Reorder Qty',
            'branch_id' => 'Branch ID',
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
    public function getUom()
    {
        return $this->hasOne(Uom::className(), ['id' => 'uom_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getWarehouse()
    {
        return $this->hasOne(Warehouse::className(), ['id' => 'warehouse_id']);
    }

    public function getBranch()
    {
        return $this->hasOne(Branch::className(), ['id' => 'branch_id']);
    }
}
