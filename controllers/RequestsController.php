<?php

namespace app\controllers;

use app\forms\requests\CreateForm;
use Yii;
use yii\rest\Controller;

class RequestsController extends Controller
{
    /**
     * POST /request/create
     * Создаёт новую заявку
     *
     * @return array
     */
    public function actionCreate(): array
    {
        $form = new CreateForm();
        $form->load(Yii::$app->request->post(), '');

        if (!$model = $form->save()) {
            Yii::$app->response->statusCode = 400;

            return ['result' => false];
        }

        Yii::$app->response->statusCode = 201;

        return [
            'result' => true,
            'id' => $model->id,
        ];
    }
}
