<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "disk".
 *
 * @property int $id_disk
 * @property string $title
 * @property int $artist_id
 * @property int $category_id
 * @property int $year
 * @property float $price
 * @property string $image_path
 * @property string $date_added
 *
 * @property Artist $artist
 * @property Category $category
 * @property Order_item[] $orderItems
 */
class Disk extends \yii\db\ActiveRecord
{
public $imageFile;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'disk';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'artist_id', 'category_id', 'year', 'price', 'date_added'], 'required'], // без image_path!
            [['artist_id', 'category_id', 'year'], 'integer'],
            [['price'], 'number'],
            [['date_added'], 'safe'],
            [['title', 'image_path'], 'string', 'max' => 255],
            [['artist_id'], 'exist', 'skipOnError' => true, 'targetClass' => Artist::class, 'targetAttribute' => ['artist_id' => 'id_artist']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id_category']],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 5], // до 5 МБ
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_disk' => 'Id Disk',
            'title' => 'Title',
            'artist_id' => 'Artist ID',
            'category_id' => 'Category ID',
            'year' => 'Year',
            'price' => 'Price',
            'image_path' => 'Image Path',
            'date_added' => 'Date Added',
        ];
    }

    /**
     * Gets query for [[Artist]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArtist()
    {
        return $this->hasOne(Artist::class, ['id_artist' => 'artist_id']);
    }

    /**
     * Gets query for [[Category]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id_category' => 'category_id']);
    }

    /**
     * Gets query for [[OrderItems]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getOrderItems()
    {
        return $this->hasMany(Order_item::class, ['disk_id' => 'id_disk']);
    }
        public static function primaryKey()
    {
        return ['id_disk'];
    }

}
