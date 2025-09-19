<?php

namespace app\components\api;

use Yii;
use yii\web\ErrorHandler;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ApiErrorHandler extends ErrorHandler
{
    protected function renderException($exception): void
    {
        $response = Yii::$app->getResponse();
        $response->format = Response::FORMAT_JSON;
        $response->data = ['result' => false];

        if ($exception instanceof NotFoundHttpException) {
            $response->statusCode = 404;
            $response->data['error'] = 'Resource not found';
        } else {
            $response->statusCode = 500;
            $response->data['error'] = YII_ENV === 'dev' ? $exception->getMessage() : 'Internal Server Error';
            Yii::error($exception, __METHOD__);
        }

        $response->send();
    }
}
