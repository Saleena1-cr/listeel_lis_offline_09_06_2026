<?php

namespace app\modules\sales\models;

use Yii;

/**
 * This is the model class for table "stock_audit".
 *
 * @property integer $id
 * @property integer $item_id
 * @property integer $warehouse_id
 * @property string $quantity_before_update
 * @property string $quantity_added
 * @property string $updated_date
 */
class StockAudit extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'stock_audit';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['item_id', 'warehouse_id', 'quantity_before_update'], 'required'],
            [['item_id', 'warehouse_id'], 'integer'],
            [['quantity_before_update', 'quantity_added'], 'number'],
            [['updated_date'], 'safe']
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
            'warehouse_id' => 'Warehouse ID',
            'quantity_before_update' => 'Quantity Before Update',
            'quantity_added' => 'Quantity Added',
            'updated_date' => 'Updated Date',
        ];
    }
}
