<?php
class Recipe
{
    private int $id;
    private string $title;
    private string $description;
    private string $ingredients;
    private string $instructions;
    private int $prepTime;
    private int $servings;
    private string $difficulty;
    private int $categoryId;
    private ?int $userId;
    private string $categoryName;
    private string $categoryIcon;
    private string $authorName;

    public function __construct()
    {
        $this->id = 0;
        $this->title = '';
        $this->description = '';
        $this->ingredients = '';
        $this->instructions = '';
        $this->prepTime = 30;
        $this->servings = 4;
        $this->difficulty = 'Media';
        $this->categoryId = 0;
        $this->userId = null;
        $this->categoryName = '';
        $this->categoryIcon = 'fa-utensils';
        $this->authorName = 'Equipo Recetas Curiosas';
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): void
    {
        $this->id = $value;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $value): void
    {
        $this->title = trim($value);
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $value): void
    {
        $this->description = trim($value);
    }

    public function getIngredients(): string
    {
        return $this->ingredients;
    }

    public function setIngredients(string $value): void
    {
        $this->ingredients = trim($value);
    }

    public function getInstructions(): string
    {
        return $this->instructions;
    }

    public function setInstructions(string $value): void
    {
        $this->instructions = trim($value);
    }

    public function getPrepTime(): int
    {
        return $this->prepTime;
    }

    public function setPrepTime(int $value): void
    {
        $this->prepTime = $value;
    }

    public function getServings(): int
    {
        return $this->servings;
    }

    public function setServings(int $value): void
    {
        $this->servings = $value;
    }

    public function getDifficulty(): string
    {
        return $this->difficulty;
    }

    public function setDifficulty(string $value): void
    {
        $allowed = ['Fácil', 'Media', 'Difícil'];
        $this->difficulty = in_array($value, $allowed, true) ? $value : 'Media';
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function setCategoryId(int $value): void
    {
        $this->categoryId = $value;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $value): void
    {
        $this->userId = $value;
    }

    public function getCategoryName(): string
    {
        return $this->categoryName;
    }

    public function setCategoryName(string $value): void
    {
        $this->categoryName = $value;
    }

    public function getCategoryIcon(): string
    {
        return $this->categoryIcon;
    }

    public function setCategoryIcon(string $value): void
    {
        $this->categoryIcon = $value !== '' ? $value : 'fa-utensils';
    }

    public function getAuthorName(): string
    {
        return $this->authorName;
    }

    public function setAuthorName(string $value): void
    {
        $this->authorName = $value !== '' ? $value : 'Equipo Recetas Curiosas';
    }

    public function __toString(): string
    {
        return "[{$this->id}] {$this->title}";
    }
}
?>
