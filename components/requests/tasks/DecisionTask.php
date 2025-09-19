<?php

namespace app\components\requests\tasks;

use app\enums\RequestStatus;
use app\models\Request;
use Yii;
use yii\db\Expression;

class DecisionTask implements TaskInterface
{
    public function handle(Request $request): void
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $approved = random_int(1, 100) <= 10;

            $success = $approved
                ? $this->approved($request)
                : $this->declined($request);

            if ($success) {
                $transaction->commit();
                return;
            }

            $transaction->rollBack();
        } catch (\Throwable $e) {
            if ($transaction->isActive) {
                $transaction->rollBack();
            }
            throw $e;
        }
    }

    private function approved(Request $request): bool
    {
        $request->status = RequestStatus::APPROVED;
        $result = $request->save(false);

        Request::updateAll(
            ['status' => RequestStatus::DECLINED, 'updated_at' => new Expression('NOW()')],
            [
                'and',
                ['user_id' => $request->user_id],
                ['!=', 'id', $request->id]
            ],
        );

        return $result;
    }

    private function declined(Request $request): bool
    {
        $request->status = RequestStatus::DECLINED;
        $request->updated_at = time();

        return $request->save(false);
    }
}
