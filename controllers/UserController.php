<?php

namespace app\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use app\models\User;

class UserController extends ActiveController
{
    public $modelClass = 'app\models\User';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = ['class' => Cors::class];

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['register', 'login', 'options'],
        ];

        return $behaviors;
    }

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['update'], $actions['delete']);
        return $actions;
    }

    public function actionRegister()
    {
        $model = new User();
        $model->load(Yii::$app->request->post(), '');

        // Устанавливаем роль по умолчанию
        if (!$model->role) {
            $model->role = 'user';
        }

        if ($model->validate()) {
            $model->setPassword($model->password);
            $model->auth_key = Yii::$app->security->generateRandomString();
            $model->access_token = Yii::$app->security->generateRandomString() . '_' . time();
            $model->date_added = date('Y-m-d H:i:s');

            if ($model->save(false)) {
                Yii::$app->response->statusCode = 204;
                return null;
            }
        }

        Yii::$app->response->statusCode = 422;
        return [
            'error' => [
                'code' => 422,
                'message' => 'Validation error',
                'errors' => $model->getErrors(),
            ]
        ];
    }

    public function actionLogin()
    {
        $username = Yii::$app->request->post('username');
        $password = Yii::$app->request->post('password');

        $user = User::findByUsername($username);

        if ($user && $user->validatePassword($password)) {
            $user->access_token = Yii::$app->security->generateRandomString() . '_' . time();
            $user->save(false);

            return ['access_token' => $user->access_token];
        }

        Yii::$app->response->statusCode = 401;
        return ['error' => 'Incorrect username or password'];
    }
}