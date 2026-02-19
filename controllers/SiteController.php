<?php

namespace app\controllers;

use app\models\UrlStatistic;
use Random\RandomException;
use Services\UrlService;
use Yii;
use yii\db\Exception;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use app\models\Url;
use Da\QrCode\QrCode;
use Enums\Status;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                    'shorten' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('index');
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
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

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }


    /**
     * @param UrlService $urlService
     * @return array|Response
     * @throws NotFoundHttpException
     */
    public function actionShorten(UrlService $urlService)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        
        if (!Yii::$app->request->isAjax) {
            return [
                'success' => false,
                'error' => 'Access Denied'
            ];
        }

        $model = new Url();

        $model->load(Yii::$app->request->post(), '');

        if (!$model->validate()) {
            return [
                'success' => false,
                'error' => 'Not valid URL'
            ];
        }

        $url = Yii::$app->request->post('original_url');

        if (!$urlService->isValidUrl($url)) {
            return [
                'success' => false,
                'error' => 'URL is unavailable',
            ];
        }

        $existingUrl = $urlService->getUrlByOriginUrl($url);
        if ($existingUrl) {
            $shortUrl = $existingUrl->getShortUrl();
            $qrCode = $existingUrl->getGeneratedQrCode();
            return [
                'success' => true,
                'shortUrl' => $shortUrl,
                'qr' => $qrCode
            ];
        }

        $urlModel = $urlService->saveUrl($url);

        if ($urlModel) {
            $shortUrl = $urlModel->getShortUrl();
            $qrCode = $urlModel->getGeneratedQrCode();

            return [
                'success' => true,
                'shortUrl' => $shortUrl,
                'qr' => $qrCode
            ];
        } else {
            return [
                'success' => false,
                'error' => 'Fail to generated URL',
            ];
        }
    }

    /**
     * Redirect action for short URLs
     *
     * @param string $code
     * @return Response
     * @throws Exception
     */
    public function actionR($code)
    {
        $url = Url::find()->where(['code' => $code, 'status' => Status::APPROVED->value])->one();

        if (!$url) {
            throw new NotFoundHttpException('Url not found');
        }

        $statistic = new UrlStatistic();
        $statistic->url_id = $url->id;
        $statistic->ip_address = Yii::$app->request->userIP;
        $statistic->count = 1;
        $statistic->save();

        return $this->redirect($url->original_url);
    }


}
