<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName()
    {
        return 'user';
    }

    public static function primaryKey()
    {
        return ['id_user'];
    }

    public function rules()
    {
        return [
            // Обязательные поля
            [['username', 'first_name', 'last_name', 'password', 'date_added'], 'required'],

            // Безопасные поля
            [['date_added', 'role'], 'safe'],

            // Длина и формат
            [['username'], 'string', 'min' => 3, 'max' => 50],
            [['first_name', 'last_name'], 'string', 'max' => 255],
            [['email'], 'email'],
            [['email'], 'string', 'max' => 255],
            [['password'], 'string', 'min' => 6, 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['access_token'], 'string', 'max' => 255],

            // Уникальность
            [['username'], 'unique'],
            [['email'], 'unique'],

            // Username: только латиница, цифры и подчёркивание
            [['username'], 'match', 'pattern' => '/^[a-zA-Z0-9_]+$/'],

            // Пароль: минимум 6 символов, хотя бы одна буква, одна цифра и один спецсимвол
            [['password'], 'match', 'pattern' => '/^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).{6,}$/'],

            // Роль: только user или admin
            [['role'], 'in', 'range' => ['user', 'admin']],
        ];
    }

    // ==========================================
    // МЕТОДЫ ДЛЯ АВТОРИЗАЦИИ (IdentityInterface)
    // ==========================================

    public static function findIdentity($id)
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token]);
    }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function getId()
    {
        return $this->id_user;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password);
    }

    public function setPassword($password)
    {
        $this->password = Yii::$app->security->generatePasswordHash($password);
    }

    // ==========================================
    // ПРОВЕРКА РОЛИ АДМИНИСТРАТОРА
    // ==========================================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}