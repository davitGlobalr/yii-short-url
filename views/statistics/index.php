<?php

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

use app\models\UrlStatistic;
use yii\bootstrap5\Html;
use yii\grid\GridView;

$this->title = 'Statistics';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="statistics-index">
    <h1><?= Html::encode($this->title) ?></h1>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'tableOptions' => ['class' => 'table table-striped table-bordered'],
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'id',
            [
                'attribute' => 'url_id',
                'label' => 'URL',
                'format' => 'raw',
                'value' => function (UrlStatistic $model) {
                    $url = $model->url;
                    if (!$url) {
                        return $model->url_id;
                    }
                    return Html::encode($url->code) . ' — ' . Html::tag('small', Html::encode(mb_strimwidth($url->original_url, 0, 50, '…')));
                },
            ],
            'ip_address',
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
