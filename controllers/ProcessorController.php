<?php

namespace app\controllers;

use app\components\requests\exceptions\AccessDeniedException;
use app\components\requests\exceptions\AlreadyApprovedException;
use app\components\requests\tasks\SkipTask;
use app\components\requests\tasks\DecisionTask;
use app\components\requests\tasks\SleepTask;
use app\enums\RequestStatus;
use app\models\Request;
use RuntimeException;
use Yii;
use yii\db\Exception;
use yii\rest\Controller;

class ProcessorController extends Controller
{
    /**
     * GET /processor/index
     * Обработчик заявок
     *
     * @param int $delay
     * @return array
     * @throws Exception
     */
    public function actionIndex(int $delay = 5): array
    {
        $requests = Request::find()->where(['status' => RequestStatus::NEW])->all();

        $pipeline = Yii::$app->requestsPipeline;

        foreach ($requests as $request) {
            $pipeline->addTask(new SkipTask());
            $pipeline->addTask(new SleepTask($delay));
            $pipeline->addTask(new DecisionTask());

            try {
                $pipeline->process($request);
            } catch (AlreadyApprovedException $e) {
                //При одобренной заявки у юзера, оставшиеся его заявки убираются из обработки
                $requests = array_filter($requests, fn($r) => $r->user_id !== $request->user_id);
            } catch (AccessDeniedException $e) {
                //Заявка в обратоке другим процессом
            } catch (\Throwable $e) {
                $request->savePendingError($e);
            }

            $pipeline->clearTasks();
        }

        Yii::$app->response->statusCode = 200;

        return [
            'result' => true,
        ];
    }
}
