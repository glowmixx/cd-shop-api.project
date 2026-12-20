<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "artist".
 *
 * @property int $id_artist
 * @property string $name
 *
 * @property Disk[] $disks
 */
class Artist extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'artist';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name'], 'required'],
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_artist' => 'Id Artist',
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
        return $this->hasMany(Disk::class, ['artist_id' => 'id_artist']);
    }
    public static function primaryKey()
    {
        return ['id_artist'];
    }

}
