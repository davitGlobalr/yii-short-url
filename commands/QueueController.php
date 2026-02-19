<?php

namespace app\commands;

use Yii;
use yii\queue\redis\Command as RedisQueueCommand;


/**
 *
 */
class QueueController extends RedisQueueCommand
{
    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();
        if ($this->queue === null || is_string($this->queue)) {
            $this->queue = Yii::$app->get('queue');
        }
    }
}
