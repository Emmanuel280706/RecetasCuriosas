<?php
abstract class Repository
{
    protected string $table;

    public function getAll(): array
    {
        try {
            $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
            $resultset = MyConnection::getInstance()->query($sql, []);
            $array = [];
            foreach ($resultset as $row) {
                $array[] = $this->toObject($row);
            }
            return $array;
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar getAll', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public function getById(int $id): ?object
    {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE id = :id";
            $resultset = MyConnection::getInstance()->query($sql, ['id' => $id]);
            if (empty($resultset)) {
                return null;
            }
            return $this->toObject($resultset[0]);
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar getById', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public function save(object $object): bool
    {
        try {
            $data = $this->toArray($object);
            $id = (int)($data['id'] ?? 0);
            unset($data['id']);

            if ($id === 0) {
                $columns = array_keys($data);
                $colsSql = implode(', ', $columns);
                $placeholders = implode(', ', array_map(fn($c) => ':' . $c, $columns));
                $sql = "INSERT INTO {$this->table} ({$colsSql}) VALUES ({$placeholders})";
                $affected = MyConnection::getInstance()->execute($sql, $data);
                SimpleLogger::getInstance()->info('Registro insertado correctamente', [
                    'tabla' => $this->table,
                    'clase' => static::class
                ]);
                return $affected > 0;
            } else {
                $setParts = [];
                foreach (array_keys($data) as $col) {
                    $setParts[] = "{$col} = :{$col}";
                }
                $setSql = implode(', ', $setParts);
                $data['id'] = $id;
                $sql = "UPDATE {$this->table} SET {$setSql} WHERE id = :id";
                MyConnection::getInstance()->execute($sql, $data);
                SimpleLogger::getInstance()->info('Registro actualizado correctamente', [
                    'tabla' => $this->table,
                    'id' => $id,
                    'clase' => static::class
                ]);
                return true;
            }
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar save', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public function delete(int $id): bool
    {
        try {
            $sql = "DELETE FROM {$this->table} WHERE id = :id";
            $response = MyConnection::getInstance()->execute($sql, ['id' => $id]);
            SimpleLogger::getInstance()->info('Registro eliminado', [
                'tabla' => $this->table,
                'id' => $id,
                'eliminados' => $response
            ]);
            return $response > 0;
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar delete', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public function countAll(): int
    {
        try {
            $sql = "SELECT COUNT(*) AS total FROM {$this->table}";
            $rows = MyConnection::getInstance()->query($sql, []);
            return (int)($rows[0]['total'] ?? 0);
        } catch (Throwable $ex) {
            return 0;
        }
    }

    abstract protected function toObject(array $row): object;
    abstract protected function toArray(object $object): array;
}
?>
