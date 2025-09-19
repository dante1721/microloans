<?php

namespace app\models;

use app\enums\RequestStatus;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "requests".
 *
 * @property int $id
 * @property int $user_id
 * @property int $term
 * @property int $amount
 * @property string $pending_errors
 * @property int $retry_cnt
 * @property string $status
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property User $user
 */
class Request extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'requests';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function getStatusEnum(): ?RequestStatus
    {
        return RequestStatus::tryFrom($this->status);
    }

    public function setStatusEnum(RequestStatus $status): void
    {
        $this->status = $status->value;
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['user_id', 'term', 'amount'], 'required'],
            [['user_id', 'term', 'amount'], 'integer'],
            ['status', 'in', 'range' => RequestStatus::getValues()],
            [['status'], 'default', 'value' => RequestStatus::NEW->value],
            [['created_at', 'updated_at'], 'safe'],
            ['user_id', 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * Gets the user related to this request
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function savePendingError(\Throwable $e)
    {
        $this->status = RequestStatus::PENDING_FAILED;
        $this->pending_errors = [
            'time' => date('c'),
            'message' => $e->getMessage(),
        ];
        ++$this->retry_cnt;

        $this->save(false);
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'user_id' => 'User',
            'term' => 'Term (days)',
            'amount' => 'Amount',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
