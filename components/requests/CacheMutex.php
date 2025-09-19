<?php

namespace app\components\requests;

use app\components\requests\exceptions\AccessDeniedException;
use app\models\Request;
use yii\base\Component;
use yii\di\Instance;
use yii\caching\CacheInterface;

class CacheMutex extends Component
{
    /** @var CacheInterface|string */
    public string|CacheInterface $cache = 'redis';
    /** @var array<int, string> ключи блокировок рантайма */
    private array $locks = [];

    public function init(): void
    {
        parent::init();
        $this->cache = Instance::ensure($this->cache, CacheInterface::class);
    }

    /**
     * Устанавливаем блокировку
     *
     * @throws AccessDeniedException
     */
    public function acquireLock(Request $request, int $ttl = 30): void
    {
        $lockKey = "lock:user:{$request->user_id}:request:{$request->id}";

        // add = NX, только если ключ не существует
        $isLocked = $this->cache->add($lockKey, 1, $ttl);

        if (!$isLocked) {
            throw new AccessDeniedException("Request {$request->id} is locked by another process.");
        }

        $this->locks[$request->id] = $lockKey;
    }

    /**
     * Снимаем блокировку
     */
    public function releaseLock(Request $request): void
    {
        if (isset($this->locks[$request->id])) {
            $this->cache->delete($this->locks[$request->id]);
            unset($this->locks[$request->id]);
        }
    }
}
