<?php

namespace app\modules\project\models;

use Yii;

/**
 * This is the model class for table "mistry_otp".
 *
 * @property integer $id
 * @property string $phone
 * @property string $otp
 * @property boolean $verified
 * @property string $created_at
 */
class MistryOtp extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'mistry_otp';
    }

    /**
     * @return \yii\db\Connection the database connection used by this AR class.
     */
    public static function getDb()
    {
        return Yii::$app->get('db2');
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['phone', 'otp'], 'required'],
            [['verified'], 'boolean'],
            [['created_at'], 'safe'],
            [['phone'], 'string', 'max' => 10],
            [['otp'], 'string', 'max' => 6]
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'phone' => 'Phone',
            'otp' => 'Otp',
            'verified' => 'Verified',
            'created_at' => 'Created At',
        ];
    }

    public function sendSms($mobile,$text)
    {

            $url = 'http://sms.bulksmsserviceproviders.com/api/send_http.php';
            $myvars = 'authkey=396db3bf62b49896deab60a4eab59ee7&mobiles='.$mobile.'&message='.urlencode($text).'&sender=LISONS&route=B';

            $ch = curl_init( $url );
            curl_setopt( $ch, CURLOPT_POST, 1);
            curl_setopt( $ch, CURLOPT_POSTFIELDS, $myvars);
            curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt( $ch, CURLOPT_HEADER, 0);
            curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);

            $response = curl_exec( $ch );
            $response = json_decode($response);
            return isset($response->status) && $response->status == 'Success' ? true : false;
    }
}
