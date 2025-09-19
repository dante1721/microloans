<?php

namespace app\forms\requests;

use app\models\Request;
use app\models\User;
use yii\base\Model;

class CreateForm extends Model
{
    public ?int $user_id = null;
    public ?int $term = null;
    public ?int $amount = null;

    public function rules(): array
    {
        return [
            [['user_id', 'term', 'amount'], 'required'],
            [['term', 'amount', 'user_id'], 'integer'],
            ['user_id', 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
//            ['term', 'integer', 'min' => 10],
//            ['amount', 'integer', 'min' => 100],
        ];
    }

    /**
     * @return Request|null
     */
    public function save(): ?Request
    {
        if (!$this->validate()) {
            return null;
        }

        $request = new Request();
        $request->user_id = $this->user_id;
        $request->term = $this->term;
        $request->amount = $this->amount;

        try {
            if ($request->save()) {
                return $request;
            }
        } catch (\Throwable $e) {
            return null;
        }

        return null;
    }
}
