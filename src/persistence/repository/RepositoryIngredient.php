<?php
class RepositoryIngredient extends Repository
{
    public function __construct()
    {
        $this->table = 'ingredient';
    }

    protected function toObject(array $row): Ingredient
    {
        $obj = new Ingredient();
        $obj->setId((int)$row['id']);
        $obj->setName((string)$row['name']);
        $obj->setUnit((string)$row['unit']);
        $obj->setFoodGroup((string)$row['food_group']);
        $obj->setDescription((string)$row['description']);
        return $obj;
    }

    protected function toArray(object $object): array
    {
        return [
            'id' => $object->getId(),
            'name' => $object->getName(),
            'unit' => $object->getUnit(),
            'food_group' => $object->getFoodGroup(),
            'description' => $object->getDescription(),
        ];
    }
}
?>
