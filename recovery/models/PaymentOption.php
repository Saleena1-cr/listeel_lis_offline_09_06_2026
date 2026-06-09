<?php

namespace app\modules\recovery\models;

use Yii;

/**
 * This is the model class for table "payment_option".
 *
 * @property string $id
 * @property string $payment_option
 */
class PaymentOption extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'payment_option';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'payment_option'], 'required'],
            [['id'], 'string', 'max' => 5],
            [['payment_option'], 'string', 'max' => 15]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'payment_option' => 'Payment Option',
        ];
    }
}
