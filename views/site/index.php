<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Button;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

$this->title = 'Generate short url';
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Paste the URL to be shortened.</h1>
    </div>

    <div class="">

        <div class="row">
            <div class="col-lg-5">

                <?= Html::beginForm() ?>

                <div class="form-group">
                    <?= Html::label('Origin url', 'url', ['class' => 'form-label']) ?>
                    <?= Html::input('text', 'username', null, ['class' => 'form-control']) ?>
                </div>

                <div class="form-group">
                    <?= Html::label('Verification Code', 'verify', ['class' => 'form-label']) ?>
                    <?= Captcha::widget([
                            'name' => 'captcha',
                            'template' => '<div class="row"><div class="col-lg-3">{image}</div><div class="col-lg-6">{input}</div></div>',
                    ]); ?>
                </div>

                <?= Html::submitButton('Generate', ['class' => 'btn btn-primary']) ?>

                <?= Html::endForm() ?>

            </div>
        </div>

    </div>
</div>
