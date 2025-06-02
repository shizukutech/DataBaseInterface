<?php

namespace JasonIsHandSomeBoy\model;

use PDO;
use InvalidArgumentException;
use PDOStatement;
use JasonIsHandSomeBoy\Main;
use pocketmine\event\Event;

class ModelOperand{

    private $pdo_object;

    private $main;

    public function __construct(Main $main, PDO $pdo_object){
        $this->main = $main;
        $this->pdo_object = $pdo_object;
    }

    /**
     * 获取数据行
     * @param $select string
     * @param $from string
     * @param $where string
     */
    public function FetchDataInRow(string $select, string $from, string $where = null){
        $sql = "SELECT $select FROM $from";
        $params = [];

        if ($where !== null) {
            $sql .= " WHERE role = :role";
            $params[':role'] = $where;
        }

        return $this->BaseQuery($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 获取数据列
     * @param string $column 要获取的列名
     * @param string $table 目标表名
     * @param string|null $where 可选WHERE条件（需包含参数绑定占位符）
     * @param array $params 绑定参数数组
     * @return array
     */
    public function FetchDataInColumn(string $column, string $table, string $where = null, array $params = [])
    {
        $sql = "SELECT $column FROM $table";

        if ($where !== null) {
            $sql .= " WHERE $where";
        }

        return $this->BaseQuery($sql, $params)->fetchAll(PDO::FETCH_COLUMN, 0);
    }

    /**
     * Query data with flexible conditions
     * @param string $select Columns to select
     * @param string $from Table name
     * @param string|null $where WHERE clause (without keyword)
     * @param array $params Bind parameters
     * @param string|null $order ORDER BY clause
     * @param int|null $limit LIMIT value
     * @return array
     */
    public function QueryData(string $select, string $from, string $where = null, array $params = [], string $order = null, int $limit = null)
    {
        $sql = "SELECT $select FROM $from";
        
        if ($where !== null) {
            $sql .= " WHERE $where";
        }
        
        if ($order !== null) {
            $sql .= " ORDER BY $order";
        }
        
        if ($limit !== null) {
            $sql .= " LIMIT :limit";
            $params[':limit'] = $limit;
        }
        
        return $this->BaseQuery($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Delete data from table
     * @param string $table Table name
     * @param string $where WHERE clause (without keyword)
     * @param array $params Bind parameters
     * @return int Number of affected rows
     */
    public function DeleteData(string $table, string $where, array $params = [])
    {
        if (empty($where)) {
            throw new InvalidArgumentException("WHERE clause cannot be empty for DELETE operation");
        }
        
        $sql = "DELETE FROM $table WHERE $where";
        $stmt = $this->BaseQuery($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Drop a table
     * @param string $tableName Table to drop
     * @return bool True on success
     */
    public function DropTable(string $tableName)
    {
        $sql = "DROP TABLE $tableName";
        $stmt = $this->BaseQuery($sql);
        return $stmt->execute();
    }
    /**
     * 检验数据合法性
     * @param string $data 
     */
    public function CheckData(string $data){
        if (!preg_match('/^[a-zA-Z0-9_(),\-\.\'" ]+$/', $data)) {
            throw new InvalidArgumentException("Invalid fields: $data");
        }
    }

    /**
     * 创建表
     * @param string $tableName 要创建的表名
     * @param string $columns 列定义（包含数据类型和约束）
     * @param string|null $options 可选表选项（ENGINE, CHARSET等）
     * @param bool $ifNotExists 是否添加IF NOT EXISTS条件
     * @return bool True on success
     */
    public function CreateTable(string $tableName, string $columns, string $options = null, bool $ifNotExists = true)
    {
        if ($ifNotExists && $this->tableExists($tableName)) {
            $this->main->getLogger()->debug("[DataBaseInterface] 表 $tableName 已存在，跳过创建");
            return true;
        }

        $this->main->getLogger()->debug("[DataBaseInterface] 创建表中...");
        
        $sql = "CREATE TABLE " . ($ifNotExists ? "IF NOT EXISTS " : "") . "$tableName ($columns)";
        
        if ($options !== null) {
            $sql .= " $options";
        }
        
        $stmt = $this->BaseQuery($sql);
        return $stmt->execute();
    }


    /**
     * 基础执行方法
     * @param string $sql SQL statement with placeholders
     * @param array $params Parameters to bind
     * @return PDOStatement
     */
    public function BaseQuery(string $sql, array $params = [])
    {
        $stmt = $this->pdo_object->prepare($sql);
        
        foreach ($params as $key => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue(is_string($key) ? ":".ltrim($key, ':') : $key + 1, $value, $type);
        }
        
        $stmt->execute();
        return $stmt;
    }

    /**
     * 事件执行
     * @param string $sql
     * @param object $events
     */
    public function EventQuery($sql, $events) {
        if ($events instanceof Event){
            $this->BaseQuery($sql);
        }
    }


    /**
    * 检查表存在
    * @param string $tableName 要检查的表名
    * @return bool
    */
    public function tableExists(string $tableName): bool 
    {
        $sql = "SHOW TABLES LIKE :table";
        $stmt = $this->pdo_object->prepare($sql);
        $stmt->execute([':table' => $tableName]);
        return $stmt->rowCount() > 0;
    }
}

