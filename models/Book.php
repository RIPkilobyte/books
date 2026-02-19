<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

class Book extends ActiveRecord
{
    public $authorIds = [];
    public $photoFile;

    public static function tableName() { return 'book'; }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['title', 'year'], 'required'],
            [['year'], 'integer', 'min' => 1000, 'max' => date('Y')],
            [['description'], 'string'],
            [['isbn'], 'string', 'max' => 20],
            [['photoFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
            [['authorIds'], 'safe'],
        ];
    }

    public function getAuthors()
    {
        return $this->hasMany(Author::class, ['id' => 'author_id'])
            ->viaTable('book_author', ['book_id' => 'id']);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        BookAuthor::deleteAll(['book_id' => $this->id]);
        if (!empty($this->authorIds)) {
            foreach ($this->authorIds as $authorId) {
                $ba = new BookAuthor();
                $ba->book_id = $this->id;
                $ba->author_id = $authorId;
                $ba->save();
            }
        }
    }

    public function uploadPhoto()
    {
        if ($this->photoFile) {
            $path = 'uploads/' . uniqid() . '.' . $this->photoFile->extension;
            if ($this->photoFile->saveAs($path)) {
                $this->photo = $path;
                return true;
            }
        }
        return false;
    }
}