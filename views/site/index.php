<?php

/** @var yii\web\View $this */

use yii\bootstrap5\Html;
use yii\bootstrap5\Alert;

$this->title = 'Generate short url';
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
$js = <<<JS
jQuery(document).ready(function($) {
    function showAlert(message, type) {
        type = type || 'info';
        var alertClass = 'alert-' + (type === 'error' ? 'danger' : type);
        var alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">';
        alertHtml += message;
        alertHtml += '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        alertHtml += '</div>';
        
        $('#alert-container').html(alertHtml);
        
        if (type === 'success' || type === 'info') {
            setTimeout(function() {
                $('#alert-container .alert').fadeOut(function() {
                    $(this).remove();
                });
            }, 3500);
        }
    }
    
    $('#shorten-form').on('submit', function(e) {
        e.preventDefault();
        
        var url = $('#url-input').val().trim();
        var btn = $('#submit-btn');
        var resultDiv = $('#result');
        var alertContainer = $('#alert-container');
        
        resultDiv.html('');
        alertContainer.html('');
        btn.prop('disabled', true).text('Generating short url...');
        
        $.ajax({
            url: '/site/shorten',
            method: 'POST',
            data: {
                original_url: url,
                '{$csrfParam}': '{$csrfToken}'
            },
            dataType: 'json',
            success: function(response) {
                btn.prop('disabled', false).text('Generate');
                
                if (response.success === false) {
                    showAlert(response.error || 'Fail', 'error');
                } else {
                    
                    var html = '<div class="alert mt-3">';
                    html += '<div class="row mt-3">';
                    html += '<div class="col-md-4 text-center">';
                    if (response.qr) {
                        html += '<img src="' + response.qr + '" alt="QR Code" class="img-fluid" style="max-width: 200px;">';
                    }
                    html += '</div>';
                    html += '<div class="col-md-8">';
                    html += '<div class="input-group">';
                    html += '<input type="text" class="form-control" value="' + response.shortUrl + '" id="short-url-input" readonly>';
                    html += '<button class="btn btn-outline-secondary copy-btn" type="button" data-url="' + response.shortUrl + '">Copy</button>';
                    html += '</div>';
                    html += '<a href="' + response.shortUrl + '" target="_blank" class="btn btn-primary mt-2">Open link</a>';
                    html += '</div>';
                    html += '</div>';
                    html += '</div>';
                    resultDiv.html(html);
                }
            },
            error: function(xhr, status, error) {
                btn.prop('disabled', false).text('Generate');
                showAlert('Server fail', 'error');
            }
        });
    });
    
    $(document).on('click', '.copy-btn', function() {
        var input = $('#short-url-input');
        if (input.length) {
            input.select();
            input[0].setSelectionRange(0, 99999);  
            
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(input.val()).then(function() {
                    showAlert('Url copied!', 'info');
                }).catch(function() {
                    document.execCommand('copy');
                    showAlert('Url copied!', 'info');
                });
            } else {
                document.execCommand('copy');
                showAlert('Url copied!', 'info');
            }
        }
    });
});
JS;
$this->registerJs($js);
?>
<div class="site-index">

    <div class="jumbotron text-center bg-transparent mt-5 mb-5">
        <h1 class="display-4">Paste the URL to be shortened.</h1>
    </div>

    <div class="">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div id="alert-container"></div>

                <form id="shorten-form">
                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>

                    <div class="form-group mb-3">
                        <?= Html::label('URL', 'url-input', ['class' => 'form-label']) ?>
                        <?= Html::input('url', 'url', null, [
                                'id' => 'url-input',
                                'class' => 'form-control',
                                'placeholder' => 'https://example.com',
                                'required' => true
                        ]) ?>
                        <small class="form-text text-muted">URL, start with http:// or https://</small>
                    </div>

                    <div class="form-group">
                        <?= Html::submitButton('Generate', [
                                'id' => 'submit-btn',
                                'class' => 'btn btn-primary btn-lg'
                        ]) ?>
                    </div>
                </form>

                <div id="result"></div>
            </div>
        </div>
    </div>
</div>
