<?php
class RepositoryUser extends Repository
{
    public function __construct()
    {
        $this->table = 'user';
    }

    protected function toObject(array $row): User
    {
        $obj = new User();
        $obj->setId((int)$row['id']);
        $obj->setName((string)$row['name']);
        $obj->setPhone((string)$row['phone']);
        $obj->setEmail((string)$row['email']);
        $obj->setPassword((string)$row['password']);
        if (isset($row['created_at'])) {
            $obj->setCreatedAt((string)$row['created_at']);
        }
        return $obj;
    }

    protected function toArray(object $object): array
    {

        return [
            'id' => $object->getId(),
            'name' => $object->getName(),
            'phone' => $object->getPhone(),
            'email' => $object->getEmail(),
            'password' => $object->getPassword(),
        ];
    }

    public function getByEmail(string $email): ?User
    {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
            $resultset = MyConnection::getInstance()->query($sql, ['email' => strtolower(trim($email))]);
            if (empty($resultset)) {
                return null;
            }
            return $this->toObject($resultset[0]);
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar getByEmail', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }
}
?>
