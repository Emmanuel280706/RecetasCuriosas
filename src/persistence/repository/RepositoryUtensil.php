<?php
class RepositoryUtensil extends Repository
{
    public function __construct()
    {
        $this->table = 'utensil';
    }

    protected function toObject(array $row): Utensil
    {
        $obj = new Utensil();
        $obj->setId((int)$row['id']);
        $obj->setName((string)$row['name']);
        $obj->setMaterial((string)$row['material']);
        $obj->setUsageArea((string)$row['usage_area']);
        $obj->setDescription((string)$row['description']);
        return $obj;
    }

    protected function toArray(object $object): array
    {
        return [
            'id' => $object->getId(),
            'name' => $object->getName(),
            'material' => $object->getMaterial(),
            'usage_area' => $object->getUsageArea(),
            'description' => $object->getDescription(),
        ];
    }
}
?>
