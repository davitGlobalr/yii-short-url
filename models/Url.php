<?php

namespace app\models;

use Da\QrCode\QrCode;
use Random\RandomException;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "urls".
 *
 * @property int $id
 * @property string $original_url
 * @property string $code
 * @property int $status
 * @property string $created_at
 */
class Url extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%urls}}';
    }

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => date('Y-m-d H:i:s'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['original_url'], 'required'],

            [['original_url'], 'url', 'validSchemes' => ['http', 'https'], 'enableIDN' => true],
            [['original_url'], 'string', 'max' => 2048],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'original_url' => 'Original Url',
            'code' => 'Code',
            'status' => 'Status',
            'redirect_count' => 'Redirect Count',
            'created_at' => 'Created At',
        ];
    }

    public function getUrlStatistics(): ActiveQuery
    {
        return $this->hasMany(UrlStatistic::class, ['url_id' => 'id']);
    }

    /**
     * Generate unique code
     * @param int $length
     * @return string
     * @throws RandomException
     */
    public static function generateUniqueCode(int $length = 8): string
    {
        do {
            $code = self::generateRandomString($length);
        } while (self::find()->where(['code' => $code])->exists());

        return $code;
    }

    /**
     * Get short URL
     * @return string
     */
    public function getShortUrl(): string
    {
        $domain = Yii::$app->request->hostInfo;
        return $domain . '/r/' . $this->code;
    }

    /**
     * @param int $length
     * @return string
     * @throws RandomException
     */
    public static function generateRandomString(int $length = 8): string
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    public function getGeneratedQrCode(): string
    {
        try {
            $qrCode = (new QrCode($this->getShortUrl()))
                ->setSize(250)
                ->setMargin(5);

            return $qrCode->writeDataUri();
        } catch (\Exception $e) {
            Yii::error('QR code generation error: ' . $e->getMessage());
            return '';
        }
    }
}
