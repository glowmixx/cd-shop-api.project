<?php

namespace app\controllers;

use Yii;
use yii\rest\ActiveController;
use yii\web\UploadedFile;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use app\models\Disk;
use app\filters\AdminFilter;

class DiskController extends ActiveController
{
    public $modelClass = 'app\models\Disk';

    public function actions()
    {
        $actions = parent::actions();
        unset($actions['create'], $actions['delete']);
        return $actions;
    }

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

    public function actionCreate()
    {
        $model = new Disk();
        $model->load(Yii::$app->request->post(), '');

        if (isset($_FILES['imageFile']) && $_FILES['imageFile']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['imageFile']['tmp_name'];
            $fileName = time() . '_' . basename($_FILES['imageFile']['name']);
            $uploadPath = Yii::getAlias('@webroot/uploads/');
            $destPath = $uploadPath . $fileName;

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $model->image_path = '/uploads/' . $fileName;
            } else {
                return ['error' => 'Не удалось сохранить файл в папку uploads'];
            }
        }

        if ($model->validate()) {
            if ($model->save(false)) {
                return $model;
            }
        }

        return $model;
    }

    public function actionDelete($id)
    {
        $model = Disk::findOne($id);
        if ($model) {
            if ($model->image_path) {
                $filePath = Yii::getAlias('@webroot') . $model->image_path;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            $model->delete();
            Yii::$app->response->statusCode = 204;
            return null;
        }
        throw new \yii\web\NotFoundHttpException("Disk not found");
    }
}