<?php
class User
{
    private int $id;
    private string $name;
    private string $phone;
    private string $email;
    private string $password;
    private string $createdAt;

    public function __construct()
    {
        $this->id = 0;
        $this->name = '';
        $this->phone = '';
        $this->email = '';
        $this->password = '';
        $this->createdAt = '';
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

    public function getPhone(): string
    {
        return $this->phone;
    }

    public function setPhone(string $value): void
    {
        $this->phone = trim($value);
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $value): void
    {
        $this->email = strtolower(trim($value));
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $value): void
    {
        $this->password = $value;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(string $value): void
    {
        $this->createdAt = $value;
    }

    public function __toString(): string
    {
        return "[{$this->id}] {$this->name} ({$this->email})";
    }
}
?>
