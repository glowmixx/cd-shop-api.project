<?php

namespace app\controllers;

use Yii;
use yii\rest\Controller;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use app\models\Order;
use app\models\Order_item;
use app\models\Disk;

class CartController extends Controller
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['corsFilter'] = ['class' => Cors::class];
        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['options'],
        ];
        return $behaviors;
    }

    // Получить корзину текущего пользователя
    public function actionIndex()
    {
        $userId = Yii::$app->user->identity->id_user;
        $order = Order::getCart($userId);

        if (!$order) {
            return ['items' => [], 'total' => 0];
        }

        $items = Order_item::find()->where(['order_id' => $order->id_order])->all();
        $total = 0;
        $result = [];

        foreach ($items as $item) {
            $disk = Disk::findOne($item->disk_id);
            $total += $item->price * $item->quantity;
            $result[] = [
                'id_order_item' => $item->id_order_item,
                'disk_id' => $item->disk_id,
                'title' => $disk ? $disk->title : null,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'sum' => $item->price * $item->quantity,
            ];
        }

        return ['items' => $result, 'total' => $total];
    }

    // Добавить диск в корзину
    public function actionAdd()
    {
        $userId = Yii::$app->user->identity->id_user;
        $diskId = Yii::$app->request->post('disk_id');
        $quantity = Yii::$app->request->post('quantity', 1);

        $disk = Disk::findOne($diskId);
        if (!$disk) {
            Yii::$app->response->statusCode = 404;
            return ['error' => 'Disk not found'];
        }

        // Ищем корзину или создаём новую
        $order = Order::getCart($userId);
        if (!$order) {
            $order = new Order();
            $order->user_id = $userId;
            $order->status = 'cart';
            $order->date_created = date('Y-m-d H:i:s');
            $order->total_price = 0;
            $order->save(false);
        }

        // Проверяем, есть ли уже такой диск в корзине
        $item = Order_item::find()
            ->where(['order_id' => $order->id_order, 'disk_id' => $diskId])
            ->one();

        if ($item) {
            $item->quantity += $quantity;
        } else {
            $item = new Order_item();
            $item->order_id = $order->id_order;
            $item->disk_id = $diskId;
            $item->quantity = $quantity;
            $item->price = $disk->price;
        }

        if ($item->save()) {
            $this->recalculateTotal($order);
            Yii::$app->response->statusCode = 201;
            return ['message' => 'Added to cart'];
        }

        return $item;
    }

    // Изменить количество позиции в корзине
    public function actionUpdate($id)
    {
        $userId = Yii::$app->user->identity->id_user;
        $quantity = Yii::$app->request->post('quantity');

        $item = Order_item::findOne($id);
        if (!$item) {
            throw new \yii\web\NotFoundHttpException('Item not found');
        }

        $order = Order::findOne($item->order_id);
        if (!$order || $order->user_id !== $userId) {
            throw new \yii\web\ForbiddenHttpException('Not your cart');
        }

        $item->quantity = max(1, (int)$quantity);
        $item->save(false);
        $this->recalculateTotal($order);

        return ['message' => 'Updated'];
    }

    // Удалить позицию из корзины
    public function actionDelete($id)
    {
        $userId = Yii::$app->user->identity->id_user;

        $item = Order_item::findOne($id);
        if (!$item) {
            throw new \yii\web\NotFoundHttpException('Item not found');
        }

        $order = Order::findOne($item->order_id);
        if (!$order || $order->user_id !== $userId) {
            throw new \yii\web\ForbiddenHttpException('Not your cart');
        }

        $item->delete();
        $this->recalculateTotal($order);

        Yii::$app->response->statusCode = 204;
        return null;
    }

    // Оформить заказ (перевести корзину в статус "new")
    public function actionCheckout()
    {
        $userId = Yii::$app->user->identity->id_user;
        $order = Order::getCart($userId);

        if (!$order) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Cart is empty'];
        }

        $items = Order_item::find()->where(['order_id' => $order->id_order])->all();
        if (empty($items)) {
            Yii::$app->response->statusCode = 400;
            return ['error' => 'Cart is empty'];
        }

        $order->status = 'new';
        $order->save(false);

        return ['message' => 'Order created', 'order_id' => $order->id_order];
    }

    private function recalculateTotal($order)
    {
        $items = Order_item::find()->where(['order_id' => $order->id_order])->all();
        $total = 0;
        foreach ($items as $item) {
            $total += $item->price * $item->quantity;
        }
        $order->total_price = $total;
        $order->save(false);
    }
}