<?php

namespace app\filters;

use Yii;
use yii\base\ActionFilter;
use yii\web\ForbiddenHttpException;

class AdminFilter extends ActionFilter
{
    public function beforeAction($action): bool
    {
        $user = Yii::$app->user->identity;

        if (!$user || !$user->isAdmin()) {
            throw new ForbiddenHttpException('Доступ только для администратора');
        }

        return parent::beforeAction($action);
    }
}