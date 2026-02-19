<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $model app\models\Author */
/* @var $subscription app\models\Subscription */

$this->title = $model->full_name;
$this->params['breadcrumbs'][] = ['label' => 'Авторы', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="author-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить этого автора?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <div class="row">
        <div class="col-md-6">
            <h3>Книги автора</h3>
            <?php if ($model->books): ?>
                <ul>
                    <?php foreach ($model->books as $book): ?>
                        <li>
                            <?= Html::a(Html::encode($book->title), ['book/view', 'id' => $book->id]) ?>
                            (<?= $book->year ?>)
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>У этого автора пока нет книг.</p>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <h3>Подписаться на новые книги этого автора</h3>
            <?php $form = ActiveForm::begin(['action' => ['author/subscribe', 'id' => $model->id]]); ?>

            <?= $form->field($subscription, 'phone')->textInput(['placeholder' => 'Номер телефона в формате +79991234567']) ?>

            <div class="form-group">
                <?= Html::submitButton('Подписаться', ['class' => 'btn btn-success']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>

</div>