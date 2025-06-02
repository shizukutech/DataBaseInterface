<?php

namespace JasonIsHandSomeBoy;

use PDO;
use JasonIsHandSomeBoy\DefaultTableGenerator;

class Config{

    
    /** @var DefaultTableGenerator */
    private $default_table;

    public $connection_config;

    public $pdo_opt;

    public function __construct(Main $main){
        $this->default_table = new DefaultTableGenerator($main);
        /**$this->pdo_opt = [            
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,  
        ];
        $this->connection_config = [            
            "default_connection" => [ // Primary connection
                "dsn" => 'mysql:host=localhost;dbname=JasonTestDatabase;charset=utf8',
                "username" => 'JasonTestDatabase',
                "pwd" => 'ds0ATxIFSfDi'
            ]    
        ]; Example **/
        $this->default_table::$database = $this->connection_config;
       
        $this->pdo_opt = [];
        $this->connection_config = [];
        $this->default_table->generateTable($this->pdo_opt);
    }
}