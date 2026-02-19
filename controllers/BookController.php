<?php

namespace app\controllers;

use Yii;
use app\models\Book;
use app\models\BookAuthor;
use app\services\NotificationService;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use yii\web\UploadedFile;

class BookController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index', 'view'],
                        'roles' => ['?', '@'],
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'delete'],
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Список всех книг.
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Book::find(),
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Просмотр одной книги.
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Создание новой книги.
     */
    public function actionCreate()
    {
        $model = new Book();

        if ($model->load(Yii::$app->request->post())) {
            $model->photoFile = UploadedFile::getInstance($model, 'photoFile');
            if ($model->save()) {
                NotificationService::notifyNewBook($model);
                Yii::$app->session->setFlash('success', 'Книга успешно добавлена.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Редактирование книги.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $oldPhoto = $model->photo;

        if ($model->load(Yii::$app->request->post())) {
            $model->photoFile = UploadedFile::getInstance($model, 'photoFile');
            if ($model->photoFile) {
                if ($oldPhoto && file_exists($oldPhoto)) {
                    unlink($oldPhoto);
                }
                $model->uploadPhoto();
            } else {
                $model->photo = $oldPhoto;
            }

            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Книга обновлена.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        $model->authorIds = \yii\helpers\ArrayHelper::map($model->authors, 'id', 'id');

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Удаление книги.
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        if ($model->photo && file_exists($model->photo)) {
            unlink($model->photo);
        }
        $model->delete();

        Yii::$app->session->setFlash('success', 'Книга удалена.');
        return $this->redirect(['index']);
    }

    /**
     * Поиск модели по первичному ключу.
     */
    protected function findModel($id)
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Запрашиваемая книга не найдена.');
    }
}