<?php
class RepositoryCategory extends Repository
{
    public function __construct()
    {
        $this->table = 'category';
    }

    protected function toObject(array $row): Category
    {
        $obj = new Category();
        $obj->setId((int)$row['id']);
        $obj->setName((string)$row['name']);
        $obj->setDescription((string)$row['description']);
        $obj->setCuisineType((string)$row['cuisine_type']);
        $obj->setIcon((string)($row['icon'] ?? 'fa-utensils'));
        if (isset($row['recipe_count'])) {
            $obj->setRecipeCount((int)$row['recipe_count']);
        }
        return $obj;
    }

    protected function toArray(object $object): array
    {

        return [
            'id' => $object->getId(),
            'name' => $object->getName(),
            'description' => $object->getDescription(),
            'cuisine_type' => $object->getCuisineType(),
            'icon' => $object->getIcon(),
        ];
    }

    public function getAllWithRecipeCount(): array
    {
        try {
            $sql = "SELECT c.*, COUNT(r.id) AS recipe_count
                    FROM category c
                    LEFT JOIN recipe r ON r.category_id = c.id
                    GROUP BY c.id
                    ORDER BY c.name ASC";
            $rows = MyConnection::getInstance()->query($sql, []);
            $list = [];
            foreach ($rows as $row) {
                $list[] = $this->toObject($row);
            }
            return $list;
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al procesar getAllWithRecipeCount', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }

    public function countRecipes(int $categoryId): int
    {
        try {
            $sql = "SELECT COUNT(*) AS total FROM recipe WHERE category_id = :category_id";
            $rows = MyConnection::getInstance()->query($sql, ['category_id' => $categoryId]);
            return (int)($rows[0]['total'] ?? 0);
        } catch (Throwable $ex) {
            SimpleLogger::getInstance()->error('Error al contar recetas de la categoría', [
                'error' => $ex->getMessage(),
                'clase' => static::class
            ]);
            throw $ex;
        }
    }
}
?>
