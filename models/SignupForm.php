<?php
namespace app\models;

use app\models\User;
use yii\base\Model;
use Yii;

/**
 * Signup form
 */
class SignupForm extends Model
{
    public $biometric_id;
    public $first_name;
    public $last_name;
    public $address;
    public $username;
    public $email;
    public $password;
    public $finger;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['biometric_id'], 'required'],
            [['biometric_id'], 'integer'],
            ['username', 'filter', 'filter' => 'trim'],
            ['first_name','required'],
            ['finger', 'required'],
            ['last_name', 'required'],
            ['address', 'required'],
            ['username', 'required'],
            ['username', 'unique', 'targetClass' => '\app\models\User', 'message' => 'This username has already been taken.'],
            ['username', 'string', 'min' => 2, 'max' => 255],

            ['email', 'filter', 'filter' => 'trim'],
            ['email', 'required'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => '\app\models\User', 'message' => 'This email address has already been taken.'],

            ['password', 'required'],
            ['password', 'string', 'min' => 6],
        ];
    }

    /**
     * Signs user up.
     *
     * @return User|null the saved model or null if saving fails
     */
    public function signup()
    {
       if ($this->validate()) {
            $user = new User();
            $user->biometric_id = $this->biometric_id;
            $user->first_name = $this->first_name;
            $user->last_name = $this->last_name;
            $user->username = $this->username;
            $user->address = $this->address;
            $user->email = $this->email;
            $user->setPassword($this->password);
            $user->finger = $this->password;
            $user->generateAuthKey();
            if ($user->save()) {
		   		$finger = $this->password;
				$usernme = $this->username;
				$c = mysqli_connect('localhost','root','','lis');
			 	mysqli_query($c,"UPDATE USER set finger = '$finger' WHERE username = '$usernme'");
                return $user;
            }
        }

        return null;
    }
}
