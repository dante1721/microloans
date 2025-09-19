<?php

namespace app\components\requests\tasks;

use app\components\requests\exceptions\AlreadyApprovedException;
use app\enums\RequestStatus;
use app\models\Request;

class SkipTask implements TaskInterface
{
    /**
     * @throws AlreadyApprovedException
     */
    public function handle(Request $request): void
    {
        $isAlreadyApproved = Request::find()
            ->where(['user_id' => $request->user_id])
            ->andWhere(['status' => RequestStatus::APPROVED])
            ->exists();

        if ($isAlreadyApproved) {
            throw new AlreadyApprovedException();
        }

    }
}
