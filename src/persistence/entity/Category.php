<?php
class Category
{
    private int $id;
    private string $name;
    private string $description;
    private string $cuisineType;
    private string $icon;
    private int $recipeCount;

    public function __construct()
    {
        $this->id = 0;
        $this->name = '';
        $this->description = '';
        $this->cuisineType = '';
        $this->icon = 'fa-utensils';
        $this->recipeCount = 0;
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $value): void
    {
        $this->description = trim($value);
    }

    public function getCuisineType(): string
    {
        return $this->cuisineType;
    }

    public function setCuisineType(string $value): void
    {
        $this->cuisineType = trim($value);
    }

    public function getIcon(): string
    {
        return $this->icon;
    }

    public function setIcon(string $value): void
    {
        $this->icon = trim($value) !== '' ? trim($value) : 'fa-utensils';
    }

    public function getRecipeCount(): int
    {
        return $this->recipeCount;
    }

    public function setRecipeCount(int $value): void
    {
        $this->recipeCount = $value;
    }

    public function __toString(): string
    {
        return "[{$this->id}] {$this->name}";
    }
}
?>
