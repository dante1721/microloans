<?php

namespace app\commands;

use app\commands\seeds\UsersSeed;
use yii\console\Controller;
use yii\helpers\BaseConsole;

class SeedController extends Controller
{
    /**
     * @return void
     */
    public function actionAll(): void
    {
        $seeds = [
            UsersSeed::class,
        ];

        foreach ($seeds as $seedClass) {
            try {
                $seedClass::run();
                $this->stdout("Seed " . $seedClass . " executed.\n", BaseConsole::FG_GREEN);
            } catch (\Exception $e) {
                $this->stdout("$seedClass failed: " . $e->getMessage() . PHP_EOL, BaseConsole::FG_RED);
            }
        }
    }
}
