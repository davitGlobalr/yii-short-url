<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Url is the model behind the url.
 */
class UrlStatistic extends Model
{
    public $url_id;
    public $ip_address;
    public $count;
}
