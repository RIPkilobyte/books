<?php

namespace app\controllers;

use Yii;
use app\models\Author;
use app\models\Subscription;
use yii\data\ActiveDataProvider;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;

class AuthorController extends Controller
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
                        'actions' => ['index', 'view', 'subscribe'],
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
     * Список всех авторов.
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Author::find(),
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['full_name' => SORT_ASC]],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Просмотр автора и его книг + форма подписки.
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $subscription = new Subscription();

        return $this->render('view', [
            'model' => $model,
            'subscription' => $subscription,
        ]);
    }

    /**
     * Создание нового автора.
     */
    public function actionCreate()
    {
        $model = new Author();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Автор успешно добавлен.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Редактирование автора.
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Автор обновлён.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Удаление автора.
     * При удалении автора также удаляются связи book_author и подписки (каскадно).
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Автор удалён.');
        return $this->redirect(['index']);
    }

    /**
     * Подписка гостя на автора.
     */
    public function actionSubscribe($id)
    {
        $model = $this->findModel($id);
        $subscription = new Subscription();

        if ($subscription->load(Yii::$app->request->post())) {
            $subscription->author_id = $model->id;
            if ($subscription->save()) {
                Yii::$app->session->setFlash('success', 'Вы успешно подписались на автора.');
            } else {
                Yii::$app->session->setFlash('error', 'Не удалось оформить подписку. Возможно, этот номер уже подписан.');
            }
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * Поиск модели по первичному ключу.
     */
    protected function findModel($id)
    {
        if (($model = Author::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Запрашиваемый автор не найден.');
    }
}