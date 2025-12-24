<?php
use yii\helpers\Html;
use yii\helpers\Url;

?>

<h1>Яблоки</h1>

<p>
    <?= Html::a('Добавить яблоки', ['generate'], ['class' => 'btn btn-success']) ?>
</p>

<?php foreach ($apples as $apple): ?>

    <hr>

    <p><b>ID:</b> <?= $apple->id ?></p>
    <p><b>Цвет:</b> <?= $apple->color ?></p>
    <p><b>Статус:</b> <?= $apple->status ?></p>
    <p><b>Съедено:</b> <?= $apple->eaten_percent ?>%</p>

    <?php if ($apple->isOnTree()): ?>
        <?= Html::a('Сорвать', ['fall', 'id' => $apple->id], ['class' => 'btn btn-warning']) ?>
    <?php endif; ?>

    <?php if ($apple->isFallen()): ?>
        <form method="post" action="<?= Url::to(['eat', 'id' => $apple->id]) ?>" style="margin-top: 10px">
            <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>"
                   value="<?= Yii::$app->request->getCsrfToken() ?>">
            <input type="number" name="percent" min="1" max="100" required>
            <button class="btn btn-primary">Съесть %</button>
        </form>
    <?php endif; ?>

<?php endforeach; ?>
