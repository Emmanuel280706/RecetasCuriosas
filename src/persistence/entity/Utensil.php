<?php
class Utensil
{
    private int $id;
    private string $name;
    private string $material;
    private string $usageArea;
    private string $description;

    public function __construct()
    {
        $this->id = 0;
        $this->name = '';
        $this->material = '';
        $this->usageArea = '';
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

    public function getMaterial(): string
    {
        return $this->material;
    }

    public function setMaterial(string $value): void
    {
        $this->material = trim($value);
    }

    public function getUsageArea(): string
    {
        return $this->usageArea;
    }

    public function setUsageArea(string $value): void
    {
        $this->usageArea = trim($value);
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
