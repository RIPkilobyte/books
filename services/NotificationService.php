<?php

namespace app\services;

use app\models\Book;
use app\models\Subscription;
use Yii;

class NotificationService
{
    /**
     * Уведомляет всех подписчиков авторов книги о выходе новой книги.
     *
     * @param Book $book
     */
    public static function notifyNewBook(Book $book)
    {
        $authors = $book->authors;
        foreach ($authors as $author) {
            $subscriptions = Subscription::find()
                ->where(['author_id' => $author->id])
                ->all();

            foreach ($subscriptions as $subscription) {
                $message = "Вышла новая книга автора {$author->full_name}: {$book->title}";
                self::sendSms($subscription->phone, $message);
            }
        }
    }

    /**
     * Имитация отправки SMS.
     *
     * @param string $phone
     * @param string $message
     */
    private static function sendSms($phone, $message)
    {
        Yii::info("SMS to $phone: $message", 'sms');
    }
}