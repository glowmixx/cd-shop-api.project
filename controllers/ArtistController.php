<?php

namespace app\controllers;

use yii\rest\ActiveController;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use app\filters\AdminFilter;

class ArtistController extends ActiveController
{
    public $modelClass = 'app\models\Artist';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = ['class' => Cors::class];

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['index', 'view', 'options'],
        ];

        $behaviors['adminFilter'] = [
            'class' => AdminFilter::class,
            'only' => ['create', 'update', 'delete'],
        ];

        return $behaviors;
    }
}