<?php

namespace app\controllers;

use app\models\LoginForm;
use Yii;
use yii\web\Controller;
use app\models\Author;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * Главная страница
     */
    public function actionIndex()
    {
        return $this->redirect(['book/index']);
    }

    /**
     * Отчёт ТОП-10 авторов за указанный год.
     */
    public function actionTop($year = null)
    {
        if (!$year) {
            $year = date('Y');
        }

        $authors = Author::find()
            ->select(['author.*', 'COUNT(book.id) as booksCount'])
            ->joinWith('books')
            ->where(['book.year' => $year])
            ->groupBy('author.id')
            ->orderBy(['booksCount' => SORT_DESC])
            ->limit(10)
            ->all();

        return $this->render('top', [
            'authors' => $authors,
            'year' => $year,
        ]);
    }

    public function actionSignup()
    {
        $model = new \app\models\SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->setFlash('success', 'Регистрация выполнена. Теперь вы можете войти.');
            return $this->goHome();
        }
        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}
