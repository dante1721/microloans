<?php

namespace app\components\requests\exceptions;

use yii\base\UserException;

/**
 * Исключение AlreadyApprovedException
 *
 * Выбрасывается, если у пользователя уже есть одобренная заявка
 */
class AlreadyApprovedException extends UserException
{

}