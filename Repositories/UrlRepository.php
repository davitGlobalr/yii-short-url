<?php

namespace Repositories;

use app\models\Url;

readonly class UrlRepository
{
    public function getUrlByOriginalUrl(string $originalUrl)
    {
        return Url::getDb()->cache(fn() => Url::find()->where(['original_url' => $originalUrl])->one());
    }

    public function getUrlByCode(string $code)
    {
        return Url::getDb()->cache(fn() => Url::find()->where(['code' => $code])->one());
    }

    public function getUrlByConditions(array $conditions)
    {
        return Url::getDb()->cache(fn() => Url::find()->where($conditions)->one());
    }

}