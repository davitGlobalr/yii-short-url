<?php

namespace Services;

use app\models\Url;
use Enums\Status;
use Random\RandomException;
use Repositories\UrlRepository;
use yii\db\Exception;

readonly class UrlService
{
    public function __construct(private UrlRepository $repository)
    {

    }

    /**
     * @param string $url
     * @return bool
     */
    public function isValidUrl(string $url): bool
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_NOBODY => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; URL Shortener Bot)',
        ]);

        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($result === false || !empty($curlError) || ($httpCode < 200 || $httpCode >= 400)) {
            return false;
        }

        return true;
    }

    /**
     * @param string $url
     * @return mixed
     */
    public function getUrlByOriginUrl(string $url): mixed
    {
        return $this->repository->getUrlByOriginalUrl($url);
    }

    /**
     * @param string $url
     * @return Url|null
     * @throws RandomException
     * @throws Exception
     */
    public function saveUrl(string $url): ?Url
    {
        $model = new Url();
        $model->original_url = $url;
        $model->code = Url::generateUniqueCode();
        $model->status = Status::APPROVED->value;

        if ($model->save()) {
            return $model;
        }

        return null;
    }

    public function getUrlByConditions(array $conditions): ?Url
    {
        return $this->repository->getUrlByConditions($conditions);
    }

}