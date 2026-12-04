<?php
class RepositoryTip extends Repository
{
    public function __construct()
    {
        $this->table = 'culinary_tip';
    }

    protected function toObject(array $row): Tip
    {
        $obj = new Tip();
        $obj->setId((int)$row['id']);
        $obj->setTitle((string)$row['title']);
        $obj->setArea((string)$row['area']);
        $obj->setLevel((string)$row['level']);
        $obj->setContent((string)$row['content']);
        $obj->setUserId(isset($row['user_id']) ? (int)$row['user_id'] : null);
        if (isset($row['author_name'])) {
            $obj->setAuthorName((string)$row['author_name']);
        }
        return $obj;
    }

    protected function toArray(object $object): array
    {
        return [
            'id' => $object->getId(),
            'title' => $object->getTitle(),
            'area' => $object->getArea(),
            'level' => $object->getLevel(),
            'content' => $object->getContent(),
            'user_id' => $object->getUserId(),
        ];
    }

    public function getAllWithAuthor(): array
    {
        try {
            $sql = "SELECT t.*, COALESCE(u.name, 'Equipo Recetas Curiosas') AS author_name
                    FROM culinary_tip t
                    LEFT JOIN user u ON u.id = t.user_id
                    ORDER BY t.id DESC";
            $rows = MyConnection::getInstance()->query($sql, []);
            $list = [];
            foreach ($rows as $row) {
                $list[] = $this->toObject($row);
            }
            return $list;
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar getAllWithAuthor', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }
}
?>
