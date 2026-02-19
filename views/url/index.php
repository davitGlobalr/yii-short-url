<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\Url;
use Enums\Status;
use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'URLs';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="url-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            [
                'attribute' => 'original_url',
                'format' => 'raw',
                'value' => function (Url $model) {
                    return Html::a(Html::encode($model->original_url), $model->original_url, ['target' => '_blank', 'rel' => 'noopener']);
                },
            ],
            'code',
            [
                'label' => 'Short URL',
                'format' => 'raw',
                'value' => function (Url $model) {
                    $short = $model->getShortUrl();
                    return Html::a(Html::encode($short), $short, ['target' => '_blank', 'rel' => 'noopener']);
                },
            ],
            [
                'attribute' => 'status',
                'label' => 'Status',
                'value' => function (Url $model) {
                    return Status::getLabel((int) $model->status);
                },
            ],
            [
                'attribute' => 'redirect_count',
                'label' => 'Redirects',
            ],
            [
                'attribute' => 'created_at',
                'format' => ['date', 'php:d.m.Y H:i'],
            ],
        ],
        'pager' => [
            'class' => 'yii\bootstrap5\LinkPager',
        ],
    ]) ?>
</div>
