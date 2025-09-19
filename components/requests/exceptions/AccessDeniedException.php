<?php

namespace app\components\requests\exceptions;

use yii\base\UserException;

/**
 * Исключение AccessDeniedException
 *
 * Выбрасывается, если какой-то процесс уже выполняет ту же работу
 */
class AccessDeniedException extends UserException
{

}