<?php

namespace app\controllers;

use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use app\filters\AdminFilter;

class OrderItemController extends ActiveController
{
    public $modelClass = 'app\models\Order_item';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = ['class' => Cors::class];

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['options'],
        ];

        $behaviors['adminFilter'] = [
            'class' => AdminFilter::class,
            'only' => ['create', 'update', 'delete'],
        ];

        return $behaviors;
    }
}