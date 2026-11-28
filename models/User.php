<?php

namespace app\models;

use Yii;
use yii\base\BaseObject;
use yii\web\IdentityInterface;
/**
 * This is the model class for table "User".
 *
 * @property int $id
 * @property string $FIO
 * @property string $email
 * @property string $username
 * @property string $phone
 * @property string $password
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'User';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['FIO', 'email', 'username', 'phone', 'password'], 'required'],
            [['FIO', 'email', 'username', 'password'], 'string', 'max' => 255],
            [['phone'], 'string', 'max' => 25],
            [['username'], 'unique'],
            ['email', 'email'],
            ['password', 'string', 'min' => 6],
            ['username', 'match', 'pattern' => '/^[А-яЁё/s]*$/u']

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'FIO' => 'ФИО',
            'email' => 'Электронная почта',
            'username' => 'Логин',
            'phone' => 'Номер телефона',
            'password' => 'Пароль',
        ];
    }

    public static function findIdentity($id): static|null
    {
        return static::findOne($id);

    }

    /**
     * {@inheritdoc}
     */
    public static function findIdentityByAccessToken($token, $type = null): static|null
    {
        return null;
    }

    /**
     * Finds user by username
     *
     * @param string $username
     * @return static|null
     */
    public static function findByUsername(string $username): static|null
    {
        return static::findOne(['username' => $username]);
    }

    /**
     * {@inheritdoc}
     */
    public function getId(): int|string
    {
        return $this->id;
    }

    /**
     * {@inheritdoc}
     */
    public function getAuthKey(): string|null
    {
        return null;
    }

    /**
     * {@inheritdoc}
     */
    public function validateAuthKey($authKey): bool
    {
        return null;
    }

    public function validatePassword($password){
        return $this->password === md5($password);
    }

    public function beforeSafe($insert){
        $this->password === md5($password);
        return parent::beforeSafe($insert);
    }
}
