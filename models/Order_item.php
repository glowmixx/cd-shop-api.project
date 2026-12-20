<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "order_item".
 *
 * @property int $id_order_item
 * @property int $order_id
 * @property int $disk_id
 * @property int $quantity
 * @property float $price
 *
 * @property Disk $disk
 * @property Order $order
 */
class Order_item extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'order_item';
    }

    /**
     * {@inheritdoc}
     */
        public function rules()
    {
        return [
            [['order_id', 'disk_id', 'quantity', 'price'], 'required'],
            [['order_id', 'disk_id', 'quantity'], 'integer'],
            [['price'], 'number'],
            [['quantity'], 'integer', 'min' => 1],
            [['disk_id'], 'exist', 'skipOnError' => true, 'targetClass' => Disk::class, 'targetAttribute' => ['disk_id' => 'id_disk']],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id_order']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_order_item' => 'Id Order Item',
            'order_id' => 'Order ID',
            'disk_id' => 'Disk ID',
            'quantity' => 'Quantity',
            'price' => 'Price',
        ];
    }

    /**
     * Gets query for [[Disk]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisk()
    {
        return $this->hasOne(Disk::class, ['id_disk' => 'disk_id']);
    }

    /**
     * Gets query for [[Order]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id_order' => 'order_id']);
    }
        public static function primaryKey()
    {
        return ['id_order_item'];    
    }

}
