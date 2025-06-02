<?php

namespace JasonIsHandSomeBoy\thread;

use JasonIsHandSomeBoy\Main;
use pocketmine\Thread;
use pocketmine\ThreadManager;

class ConnectionPool{

    private $main;
    
    public function __construct(Main $main){
        $this->main = $main;
        $this->main->getLogger()->info("[DataBaseInterface] 创建连接池...");
    }

    /**
     * 创建连接任务
     * @return void
     */
    public function CreateConnectionTask($object){
        ThreadManager::getInstance()->add($object);
    }

    /**
     * 回收已经关闭的连接任务(在异常状态)
     * @param object $connection
     * @return void
     */
    public function CollectConnectionGarbage($connection){
        if ($connection == null) ThreadManager::getInstance()->remove($connection);
    }
}