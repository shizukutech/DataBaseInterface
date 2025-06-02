<?php

namespace JasonIsHandSomeBoy;

/**
 * 入口文件
 * @Author JasonHan2009
 * @Date 2025.5.31
 * 很明显，只有帅哥才能写出来如此优雅的代码
 */

use pocketmine\plugin\PluginBase;
use pocketmine\event\Listener;
use JasonIsHandSomeBoy\Config;
use PDO;
use pocketmine\utils\TextFormat;

class Main extends PluginBase implements Listener{


    /**
     * 入口函数
     * @return void
     * @param none
     */
    public function onEnable()
    {
        new Config($this);
        $this->getServer()->getPluginManager()->registerEvents($this, $this);
        $this->getLogger()->info(TextFormat::GREEN . "[DB INTERFACE] Interface Enabled!");
    }

    /**
     * 关闭函数
     * @return void
     * @param none
     */
    public function onDisable()
    {
        $this->getLogger()->info(TextFormat::RED . "[DB INTERFACE] Interface Disabled!");
    }

}