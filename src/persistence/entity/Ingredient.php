<?php
class Ingredient
{
    private int $id;
    private string $name;
    private string $unit;
    private string $foodGroup;
    private string $description;

    public function __construct()
    {
        $this->id = 0;
        $this->name = '';
        $this->unit = '';
        $this->foodGroup = '';
        $this->description = '';
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $value): void
    {
        $this->name = trim($value);
    }

    public function getUnit(): string
    {
        return $this->unit;
    }

    public function setUnit(string $value): void
    {
        $this->unit = trim($value);
    }

    public function getFoodGroup(): string
    {
        return $this->foodGroup;
    }

    public function setFoodGroup(string $value): void
    {
        $this->foodGroup = trim($value);
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $value): void
    {
        $this->description = trim($value);
    }

    public function __toString(): string
    {
        return "[{$this->id}] {$this->name}";
    }
}
?>
