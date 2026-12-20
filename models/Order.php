<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order".
 *
 * @property int $id_order
 * @property int $user_id
 * @property string $status
 * @property float $total_price
 * @property string $date_created
 *
 * @property Order_item[] $orderItems
 * @property User $user
 */
class Order extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order';
    }

    /**
     * {@inheritdoc}
     */
        public function rules()
    {
        return [
            [['user_id', 'status', 'date_created'], 'required'],
            [['user_id'], 'integer'],
            [['total_price'], 'number'],
            [['date_created'], 'safe'],
            [['status'], 'in', 'range' => ['cart', 'new', 'paid', 'shipped']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id_user']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_order' => 'Id Order',
            'user_id' => 'User ID',
            'status' => 'Status',
            'total_price' => 'Total Price',
            'date_created' => 'Date Created',
        ];
    }

    /**
     * Gets query for [[OrderItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(Order_item::class, ['order_id' => 'id_order']);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id_user' => 'user_id']);
    }
        public static function primaryKey()
    {
        return ['id_order'];
    }
    
        public static function getCart($userId)
    {
        return self::find()
            ->where(['user_id' => $userId, 'status' => 'cart'])
            ->one();
    }

}
