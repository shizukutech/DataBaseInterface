<?php

namespace JasonIsHandSomeBoy;

use JasonIsHandSomeBoy\Main;
use JasonIsHandSomeBoy\abstracts\ModelAnnounce;
use JasonIsHandSomeBoy\thread\ConnectionPool;
use JasonIsHandSomeBoy\model\ModelOperand;

class DefaultTableGenerator extends ModelAnnounce{

    private $main;

    public function __construct(Main $main){
        $this->main = $main;
    }

    /**
     * 生成默认的数据表
     * @param mixed $options
     * @return void
     */
    public function generateTable($options) {
        $this->main->getLogger()->info("[DataBaseInterface] 接口信息--开始生成默认数据表!");
        parent::$options_pdo = $options;
        foreach (self::$database as $connectionName => $config) {
            $conn_pool = new ConnectionPool($this->main);
            $conn_pool->CreateConnectionTask(
    parent::Init(
                $this->main,
                $config["dsn"],
                $config["username"],
                $config["pwd"],
                $connectionName 
            ));

            // Get Connection, Create Default Table
            $conn = parent::getConnection($connectionName);
            $conn_pool->CollectConnectionGarbage($conn);
            $model_operand = new ModelOperand(
                $this->main, 
                $conn
            );

            $model_operand->CreateTable(
                "users",
                "id INT PRIMARY KEY AUTO_INCREMENT, 
                username VARCHAR(50) NOT NULL UNIQUE, 
                email VARCHAR(100) CHECK(email LIKE '%@%.%'),
                level INT DEFAULT 0 NOT NULL",
                "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
            );
    
            // New shop table
            $model_operand->CreateTable(
                "shop",
                "id INT PRIMARY KEY AUTO_INCREMENT,
                item_name VARCHAR(100) NOT NULL,
                price DECIMAL(10,2) NOT NULL,
                stock INT DEFAULT 0",
                "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
    
            // New breaklist table
            $model_operand->CreateTable(
                "breaklist",
                "id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                reason TEXT,
                FOREIGN KEY (user_id) REFERENCES users(id)",
                "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
    
            // New vip table
            $model_operand->CreateTable(
                "vip",
                "id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL UNIQUE,
                vip_level INT DEFAULT 1,
                expires_at DATETIME,
                FOREIGN KEY (user_id) REFERENCES users(id)",
                "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
    
            // New friends table
            $model_operand->CreateTable(
                "friends",
                "id INT PRIMARY KEY AUTO_INCREMENT,
                user_id INT NOT NULL,
                friend_id INT NOT NULL,
                UNIQUE(user_id, friend_id),
                FOREIGN KEY (user_id) REFERENCES users(id),
                FOREIGN KEY (friend_id) REFERENCES users(id)",
                "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
        }
    }

    
}