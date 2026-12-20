<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "category".
 *
 * @property int $id_category
 * @property string $name
 *
 * @property Disk[] $disks
 */
class category extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_category' => 'Id Category',
            'name' => 'Name',
        ];
    }

    /**
     * Gets query for [[Disks]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisks()
    {
        return $this->hasMany(Disk::class, ['category_id' => 'id_category']);
    }
    public static function primaryKey()
    {
        return ['id_category'];
    }

}
