<?php

namespace app\components\requests;

use app\components\requests\exceptions\AccessDeniedException;
use app\components\requests\tasks\TaskInterface;
use app\models\Request;
use yii\base\Component;
use yii\di\Instance;

/**
 * Class Pipeline
 *
 * Компонент, реализующий обработку запросов через последовательность задач (pipeline).
 *
 * Основная идея — задать набор задач (`TaskInterface`), которые последовательно обрабатывают
 * входящий объект запроса (`Request`). Перед началом обработки устанавливается блокировка через
 * `CacheMutex`, чтобы предотвратить параллельное выполнение для одного и того же запроса.
 *
 * @property CacheMutex $cacheMutex Механизм синхронизации для предотвращения параллельной обработки.
 */
class Pipeline extends Component
{
    public $cacheMutex;
    /** @var TaskInterface[] */
    private array $tasks = [];

    public function init(): void
    {
        parent::init();
        $this->cacheMutex = Instance::ensure($this->cacheMutex, CacheMutex::class);
    }

    public function addTask(TaskInterface $task): self
    {
        $this->tasks[] = $task;
        return $this;
    }

    /**
     * @throws AccessDeniedException
     */
    public function process(Request $request): void
    {
        $this->cacheMutex->acquireLock($request);

        foreach ($this->tasks as $task) {
            $task->handle($request);
        }

        $this->cacheMutex->releaseLock($request);
    }

    public function clearTasks(): void
    {
        $this->tasks = [];
    }
}
