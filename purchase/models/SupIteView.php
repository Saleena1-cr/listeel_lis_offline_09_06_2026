<?php

namespace app\modules\purchase\models;

use Yii;

/**
 * This is the model class for table "sup_ite_view".
 *
 * @property integer $supplier_id
 * @property integer $item_id
 * @property integer $id
 * @property string $item_code
 */
class SupIteView extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'sup_ite_view';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['supplier_id', 'item_id', 'id'], 'integer'],
            [['item_code'], 'string', 'max' => 15]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'supplier_id' => 'Supplier ID',
            'item_id' => 'Item ID',
            'id' => 'ID',
            'item_code' => 'Item Code',
        ];
    }
}
