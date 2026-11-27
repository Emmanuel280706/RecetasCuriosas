<?php
class RepositoryRecipe extends Repository
{
    public function __construct()
    {
        $this->table = 'recipe';
    }

    protected function toObject(array $row): Recipe
    {
        $obj = new Recipe();
        $obj->setId((int)$row['id']);
        $obj->setTitle((string)$row['title']);
        $obj->setDescription((string)$row['description']);
        $obj->setIngredients((string)$row['ingredients']);
        $obj->setInstructions((string)$row['instructions']);
        $obj->setPrepTime((int)$row['prep_time']);
        $obj->setServings((int)$row['servings']);
        $obj->setDifficulty((string)$row['difficulty']);
        $obj->setCategoryId((int)$row['category_id']);
        $obj->setUserId(isset($row['user_id']) ? (int)$row['user_id'] : null);
        if (isset($row['category_name'])) {
            $obj->setCategoryName((string)$row['category_name']);
        }
        if (isset($row['category_icon'])) {
            $obj->setCategoryIcon((string)$row['category_icon']);
        }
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
            'description' => $object->getDescription(),
            'ingredients' => $object->getIngredients(),
            'instructions' => $object->getInstructions(),
            'prep_time' => $object->getPrepTime(),
            'servings' => $object->getServings(),
            'difficulty' => $object->getDifficulty(),
            'category_id' => $object->getCategoryId(),
            'user_id' => $object->getUserId(),
        ];
    }

    public function getAllWithRelations(): array
    {
        try {
            $sql = "SELECT r.*,
                           c.name AS category_name,
                           c.icon AS category_icon,
                           COALESCE(u.name, 'Equipo Recetas Curiosas') AS author_name
                    FROM recipe r
                    INNER JOIN category c ON c.id = r.category_id
                    LEFT JOIN user u ON u.id = r.user_id
                    ORDER BY r.id DESC";
            $rows = MyConnection::getInstance()->query($sql, []);
            $list = [];
            foreach ($rows as $row) {
                $list[] = $this->toObject($row);
            }
            return $list;
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar getAllWithRelations', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public function getByIdWithRelations(int $id): ?Recipe
    {
        try {
            $sql = "SELECT r.*,
                           c.name AS category_name,
                           c.icon AS category_icon,
                           COALESCE(u.name, 'Equipo Recetas Curiosas') AS author_name
                    FROM recipe r
                    INNER JOIN category c ON c.id = r.category_id
                    LEFT JOIN user u ON u.id = r.user_id
                    WHERE r.id = :id
                    LIMIT 1";
            $rows = MyConnection::getInstance()->query($sql, ['id' => $id]);
            if (empty($rows)) {
                return null;
            }
            return $this->toObject($rows[0]);
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar getByIdWithRelations', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }
}
?>
