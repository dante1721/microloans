<?php

namespace app\components\requests\tasks;

use app\models\Request;

class SleepTask implements TaskInterface
{
    private int $seconds;

    public function __construct(int $seconds = 0)
    {
        $this->seconds = $seconds;
    }

    public function handle(Request $request): void
    {
        sleep($this->seconds);
    }
}
