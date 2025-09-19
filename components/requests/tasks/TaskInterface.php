<?php

namespace app\components\requests\tasks;

use app\models\Request;

interface TaskInterface
{
    /**
     * @param Request $request заявка
     */
    public function handle(Request $request): void;
}