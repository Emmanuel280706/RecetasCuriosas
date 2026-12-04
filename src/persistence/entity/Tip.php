<?php
class Tip
{
    private int $id;
    private string $title;
    private string $area;
    private string $level;
    private string $content;
    private ?int $userId;
    private string $authorName;

    public function __construct()
    {
        $this->id = 0;
        $this->title = '';
        $this->area = '';
        $this->level = 'Básico';
        $this->content = '';
        $this->userId = null;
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

    public function getArea(): string
    {
        return $this->area;
    }

    public function setArea(string $value): void
    {
        $this->area = trim($value);
    }

    public function getLevel(): string
    {
        return $this->level;
    }

    public function setLevel(string $value): void
    {
        $allowed = ['Básico', 'Intermedio', 'Avanzado'];
        $this->level = in_array($value, $allowed, true) ? $value : 'Básico';
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $value): void
    {
        $this->content = trim($value);
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $value): void
    {
        $this->userId = $value;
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
