<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Url is the model behind the url.
 */
class Url extends Model
{
    public $origin_url;
    public $code;
    public $status;


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['origin_url', 'code', 'status'], 'required'],
        ];
    }

}
