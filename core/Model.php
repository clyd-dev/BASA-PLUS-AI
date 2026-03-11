<?php

/**
 * BASA-PLUS-AI Base Model
 * 
 * Active Record pattern implementation.
 * Designed for easy Laravel Eloquent migration.
 */

namespace Core;

abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';
    protected array $attributes = [];
    protected array $original = [];
    protected array $fillable = [];
    protected array $hidden = ['password'];
    protected bool $exists = false;

    public function __construct(array $attributes = [])
    {
        $this->fill($attributes);
    }

    /**
     * Get table name
     */
    public static function getTable(): string
    {
        if (static::$table) {
            return static::$table;
        }
        
        // Convert class name to table name (e.g., User -> users)
        $className = (new \ReflectionClass(static::class))->getShortName();
        return strtolower($className) . 's';
    }

    /**
     * Fill model with attributes
     */
    public function fill(array $attributes): self
    {
        foreach ($attributes as $key => $value) {
            if (empty($this->fillable) || in_array($key, $this->fillable)) {
                $this->attributes[$key] = $value;
            }
        }
        return $this;
    }

    /**
     * Get attribute value
     */
    public function __get(string $name)
    {
        return $this->attributes[$name] ?? null;
    }

    /**
     * Set attribute value
     */
    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }

    /**
     * Check if attribute exists
     */
    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }

    /**
     * Get primary key value
     */
    public function getId()
    {
        return $this->attributes[static::$primaryKey] ?? null;
    }

    /**
     * Get all attributes
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * Convert to array (excluding hidden fields)
     */
    public function toArray(): array
    {
        $array = $this->attributes;
        foreach ($this->hidden as $field) {
            unset($array[$field]);
        }
        return $array;
    }

    /**
     * Find record by primary key
     */
    public static function find($id): ?static
    {
        return static::findOne([static::$primaryKey => $id]);
    }

    /**
     * Find single record by conditions
     */
    public static function findOne(array $conditions): ?static
    {
        $db = Application::$app->db;
        $table = static::getTable();
        
        $whereClauses = [];
        $params = [];
        
        foreach ($conditions as $column => $value) {
            $whereClauses[] = "{$column} = ?";
            $params[] = $value;
        }
        
        $whereString = implode(' AND ', $whereClauses);
        $sql = "SELECT * FROM {$table} WHERE {$whereString} LIMIT 1";
        
        $result = $db->fetchOne($sql, $params);
        
        if ($result) {
            $model = new static($result);
            $model->exists = true;
            $model->original = $result;
            return $model;
        }
        
        return null;
    }

    /**
     * Find all records matching conditions
     */
    public static function findAll(array $conditions = [], array $orderBy = [], ?int $limit = null): array
    {
        $db = Application::$app->db;
        $table = static::getTable();
        
        $sql = "SELECT * FROM {$table}";
        $params = [];
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $column => $value) {
                $whereClauses[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        if (!empty($orderBy)) {
            $orderClauses = [];
            foreach ($orderBy as $column => $direction) {
                $orderClauses[] = "{$column} {$direction}";
            }
            $sql .= " ORDER BY " . implode(', ', $orderClauses);
        }
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        $results = $db->fetchAll($sql, $params);
        
        return array_map(function ($row) {
            $model = new static($row);
            $model->exists = true;
            $model->original = $row;
            return $model;
        }, $results);
    }

    /**
     * Get all records
     */
    public static function all(): array
    {
        return static::findAll();
    }

    /**
     * Save model (insert or update)
     */
    public function save(): bool
    {
        $db = Application::$app->db;
        $table = static::getTable();
        
        // Add timestamps
        $now = date('Y-m-d H:i:s');
        
        if ($this->exists) {
            // Update existing record
            $this->attributes['updated_at'] = $now;
            
            $data = array_diff_assoc($this->attributes, $this->original);
            unset($data[static::$primaryKey]);
            
            if (empty($data)) {
                return true; // Nothing to update
            }
            
            $affected = $db->update($table, $data, [
                static::$primaryKey => $this->getId()
            ]);
            
            if ($affected) {
                $this->original = $this->attributes;
            }
            
            return $affected > 0;
        } else {
            // Insert new record
            $this->attributes['created_at'] = $now;
            $this->attributes['updated_at'] = $now;
            
            $id = $db->insert($table, $this->attributes);
            
            if ($id) {
                $this->attributes[static::$primaryKey] = $id;
                $this->exists = true;
                $this->original = $this->attributes;
            }
            
            return $id > 0;
        }
    }

    /**
     * Delete model
     */
    public function delete(): bool
    {
        if (!$this->exists) {
            return false;
        }
        
        $db = Application::$app->db;
        $table = static::getTable();
        
        $affected = $db->delete($table, [
            static::$primaryKey => $this->getId()
        ]);
        
        if ($affected) {
            $this->exists = false;
        }
        
        return $affected > 0;
    }

    /**
     * Create and save a new model
     */
    public static function create(array $attributes): static
    {
        $model = new static($attributes);
        $model->save();
        return $model;
    }

    /**
     * Update record by primary key
     */
    public static function updateById($id, array $attributes): bool
    {
        $model = static::find($id);
        if ($model) {
            $model->fill($attributes);
            return $model->save();
        }
        return false;
    }

    /**
     * Delete record by primary key
     */
    public static function destroy($id): bool
    {
        $model = static::find($id);
        return $model ? $model->delete() : false;
    }

    /**
     * Count records
     */
    public static function count(array $conditions = []): int
    {
        $db = Application::$app->db;
        $table = static::getTable();
        
        $sql = "SELECT COUNT(*) FROM {$table}";
        $params = [];
        
        if (!empty($conditions)) {
            $whereClauses = [];
            foreach ($conditions as $column => $value) {
                $whereClauses[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        return (int) $db->fetchColumn($sql, $params);
    }

    /**
     * Check if record exists
     */
    public static function exists(array $conditions): bool
    {
        return static::count($conditions) > 0;
    }

    /**
     * Query builder - WHERE
     */
    public static function where(string $column, $operator, $value = null): QueryBuilder
    {
        return (new QueryBuilder(static::class))->where($column, $operator, $value);
    }

    /**
     * Begin a query
     */
    public static function query(): QueryBuilder
    {
        return new QueryBuilder(static::class);
    }
}

/**
 * Simple Query Builder
 */
class QueryBuilder
{
    protected string $modelClass;
    protected array $wheres = [];
    protected array $orderBy = [];
    protected ?int $limit = null;
    protected ?int $offset = null;

    public function __construct(string $modelClass)
    {
        $this->modelClass = $modelClass;
    }

    public function where(string $column, $operator, $value = null): self
    {
        if ($value === null) {
            $value = $operator;
            $operator = '=';
        }
        
        $this->wheres[] = [
            'column' => $column,
            'operator' => $operator,
            'value' => $value
        ];
        
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orderBy[$column] = strtoupper($direction);
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function offset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }

    public function get(): array
    {
        $db = Application::$app->db;
        $table = $this->modelClass::getTable();
        
        $sql = "SELECT * FROM {$table}";
        $params = [];
        
        if (!empty($this->wheres)) {
            $whereClauses = [];
            foreach ($this->wheres as $where) {
                $whereClauses[] = "{$where['column']} {$where['operator']} ?";
                $params[] = $where['value'];
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        if (!empty($this->orderBy)) {
            $orderClauses = [];
            foreach ($this->orderBy as $column => $direction) {
                $orderClauses[] = "{$column} {$direction}";
            }
            $sql .= " ORDER BY " . implode(', ', $orderClauses);
        }
        
        if ($this->limit) {
            $sql .= " LIMIT {$this->limit}";
        }
        
        if ($this->offset) {
            $sql .= " OFFSET {$this->offset}";
        }
        
        $results = $db->fetchAll($sql, $params);
        $modelClass = $this->modelClass;
        
        return array_map(function ($row) use ($modelClass) {
            $model = new $modelClass($row);
            $model->exists = true;
            $model->original = $row;
            return $model;
        }, $results);
    }

    public function first(): ?Model
    {
        $results = $this->limit(1)->get();
        return $results[0] ?? null;
    }

    public function count(): int
    {
        $db = Application::$app->db;
        $table = $this->modelClass::getTable();
        
        $sql = "SELECT COUNT(*) FROM {$table}";
        $params = [];
        
        if (!empty($this->wheres)) {
            $whereClauses = [];
            foreach ($this->wheres as $where) {
                $whereClauses[] = "{$where['column']} {$where['operator']} ?";
                $params[] = $where['value'];
            }
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }
        
        return (int) $db->fetchColumn($sql, $params);
    }
}
