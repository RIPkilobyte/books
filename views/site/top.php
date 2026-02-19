<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $authors app\models\Author[] */
/* @var $year integer */

$this->title = "ТОП-10 авторов за $year год";
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-top">

    <h1><?= Html::encode($this->title) ?></h1>

    <form method="get" class="form-inline" style="margin-bottom:20px;">
        <div class="form-group">
            <label for="year">Выберите год:</label>
            <input type="number" id="year" name="year" class="form-control" value="<?= $year ?>" min="1900" max="<?= date('Y') ?>">
        </div>
        <button type="submit" class="btn btn-primary">Показать</button>
    </form>

    <?php if (empty($authors)): ?>
        <p>Нет данных за этот год.</p>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>#</th>
                <th>Автор</th>
                <th>Количество книг</th>
            </tr>
            </thead>
            <tbody>
            <?php $i = 1; ?>
            <?php foreach ($authors as $author): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= Html::a(Html::encode($author->full_name), ['author/view', 'id' => $author->id]) ?></td>
                    <td><?= $author->booksCount ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p><?= Html::a('Вернуться к списку книг', ['book/index']) ?></p>

</div>