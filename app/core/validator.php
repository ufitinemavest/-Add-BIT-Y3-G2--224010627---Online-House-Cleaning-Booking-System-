<?php
class Validator
{
    private array $errors = [];

    public function required(string $field, $value, string $label): self
    {
        if (trim((string)$value) === '') $this->errors[$field] = "$label is required.";
        return $this;
    }

    public function length(string $field, $value, string $label, int $min, int $max): self
    {
        $len = mb_strlen(trim((string)$value));
        if (!isset($this->errors[$field]) && ($len < $min || $len > $max)) {
            $this->errors[$field] = "$label must be between $min and $max characters.";
        }
        return $this;
    }

    public function email(string $field, $value): self
    {
        if (!isset($this->errors[$field]) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = 'Enter a valid email address.';
        }
        return $this;
    }

    public function phone(string $field, $value): self
    {
        if (!isset($this->errors[$field]) && !preg_match('/^\+?[0-9]{9,15}$/', (string)$value)) {
            $this->errors[$field] = 'Phone must be 9-15 digits (optional leading +).';
        }
        return $this;
    }

    public function numberBetween(string $field, $value, string $label, float $min, float $max): self
    {
        if (!isset($this->errors[$field]) && (!is_numeric($value) || $value < $min || $value > $max)) {
            $this->errors[$field] = "$label must be a number between $min and $max.";
        }
        return $this;
    }

    public function inList(string $field, $value, array $allowed, string $label): self
    {
        if (!isset($this->errors[$field]) && !in_array($value, $allowed, true)) {
            $this->errors[$field] = "$label is invalid.";
        }
        return $this;
    }

    public function password(string $field, $value): self
    {
        if (!isset($this->errors[$field]) &&
            (strlen($value) < 8 || !preg_match('/[A-Za-z]/', $value) || !preg_match('/[0-9]/', $value))) {
            $this->errors[$field] = 'Password must be at least 8 characters with letters and numbers.';
        }
        return $this;
    }

    public function add(string $field, string $message): self
    {
        $this->errors[$field] = $message;
        return $this;
    }

    public function fails(): bool  { return !empty($this->errors); }
    public function errors(): array { return $this->errors; }
}