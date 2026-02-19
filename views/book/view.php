<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\models\Book */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Книги', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="book-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
                'class' => 'btn btn-danger',
                'data' => [
                    'confirm' => 'Вы уверены, что хотите удалить эту книгу?',
                    'method' => 'post',
                ],
            ]) ?>
        <?php endif; ?>
    </p>

    <div class="row">
        <?php if ($model->photo): ?>
        <div class="col-md-3">
            <?= Html::img('/' . $model->photo, ['class' => 'img-thumbnail', 'style' => 'max-width:100%']) ?>
        </div>
        <div class="col-md-9">
            <?php else: ?>
            <div class="col-md-12">
                <?php endif; ?>

                <table class="table table-bordered table-striped">
                    <tr>
                        <th>Год выпуска</th>
                        <td><?= Html::encode($model->year) ?></td>
                    </tr>
                    <tr>
                        <th>ISBN</th>
                        <td><?= Html::encode($model->isbn ?: '—') ?></td>
                    </tr>
                    <tr>
                        <th>Описание</th>
                        <td><?= nl2br(Html::encode($model->description)) ?></td>
                    </tr>
                    <tr>
                        <th>Авторы</th>
                        <td>
                            <?php foreach ($model->authors as $author): ?>
                                <?= Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]) ?><br>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                </table>

            </div>
        </div>

    </div>