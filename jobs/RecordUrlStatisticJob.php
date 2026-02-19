<?php

namespace app\jobs;

use app\models\Url;
use app\models\UrlStatistic;
use yii\base\BaseObject;
use yii\db\Exception;
use yii\queue\JobInterface;
use yii\queue\Queue;

/**
 * Job: запись статистики перехода по короткой ссылке.
 */
class RecordUrlStatisticJob extends BaseObject implements JobInterface
{
    public int $url_id;
    public string $ip_address;


    /**
     * @param $queue
     * @return void
     * @throws Exception
     * @throws \Throwable
     */
    public function execute($queue): void
    {

        $db = \Yii::$app->db;
        $tx = $db->beginTransaction();

        try {
            $affected = Url::updateAllCounters(['redirect_count' => 1], ['id' => $this->url_id]);
            if ($affected !== 1) {
                throw new \RuntimeException('Url not found or counter not updated');
            }

            $statistic = new UrlStatistic([
                'url_id' => $this->url_id,
                'ip_address' => $this->ip_address,
            ]);

            if (!$statistic->save(false)) {
                throw new \RuntimeException('Statistic not saved');
            }

            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }
    }
}
