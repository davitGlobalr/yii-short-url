<?php

namespace app\controllers;

use app\jobs\RecordUrlStatisticJob;
use app\models\Url;
use Enums\Status;
use Services\UrlService;
use Yii;
use yii\db\Exception;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Контроллер редиректа по коротким ссылкам.
 */
class RedirectController extends Controller
{

    /**
     * @param string $code
     * @param UrlService $urlService
     * @return Response
     * @throws Exception
     * @throws NotFoundHttpException
     */
    public function actionIndex(string $code, UrlService $urlService): Response
    {
        $url = $urlService->getUrlByConditions(['code' => $code, 'status' => Status::APPROVED->value]);

        if (!$url) {
            throw new NotFoundHttpException('Url not found');
        }

        Yii::$app->queue->push(new RecordUrlStatisticJob([
            'url_id' => $url->id,
            'ip_address' => Yii::$app->request->userIP,
        ]));

        return $this->redirect($url->original_url);
    }
}
