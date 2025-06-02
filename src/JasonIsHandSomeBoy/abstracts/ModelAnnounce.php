<?php

namespace JasonIsHandSomeBoy\abstracts;

use PDO;
use PDOException;
use JasonIsHandSomeBoy\Main;

/**
 * 模型接口
 */
abstract class ModelAnnounce{

    /**
     * 定义数据库链接信息
     * @Object0 => DSN
     * @Object1 => 用户名
     * @Object2 => 密码
     * @var array
     */
    public static $database = [];
    
    /**
     * 定义数据库废弃字段
     * @var array
     */
    public static $discue = [];

    /**
     * 设置PDO数据库
     * @var array
     */
    public static $options_pdo = [];

     /** 
      * 连接的数据库名称
      * @var array 
      */
    protected static $connections = [];

    /**
     * 初始化模型
     * @return void
     */
    public static function Init($main, $dsn, $username, $pwd, $name) {
        try{
            $options = null;
            foreach (self::$options_pdo as $key){
                $options = [$key];
            }
            self::$connections[$name] = new PDO($dsn, $username, $pwd, $options);

            $main->getLogger()->info("[DataBaseInterface] 接口信息--数据库连接成功!");
        } catch (PDOException $e){
            $main->getLogger()->info("[DataBaseInterface] 接口信息--数据库连接失败!");
            $main->getLogger()->info("[DataBaseInterface] 接口信息--错误信息: ".$e->getMessage());
        }
    }

    public static function getConnection($name = 'default_connection') {
        return self::$connections[$name] ?? null;
    }
}