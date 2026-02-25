<?php
declare(strict_types=1);

namespace App\Helpers;

class Validator
{
    private array $errors = [];
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public static function make(array $data): self
    {
        return new self($data);
    }

    public function required(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        if (!isset($this->data[$field]) || trim((string)$this->data[$field]) === '') {
            $this->errors[$field] = "{$label} zorunludur";
        }
        return $this;
    }

    public function email(string $field, string $label = 'E-posta'): self
    {
        if (isset($this->data[$field]) && $this->data[$field] !== '') {
            if (!filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
                $this->errors[$field] = "Geçerli bir {$label} adresi girin";
            }
        }
        return $this;
    }

    public function minLength(string $field, int $min, string $label = ''): self
    {
        $label = $label ?: $field;
        $val = $this->data[$field] ?? '';
        if (mb_strlen((string)$val) < $min) {
            $this->errors[$field] = "{$label} en az {$min} karakter olmalıdır";
        }
        return $this;
    }

    public function maxLength(string $field, int $max, string $label = ''): self
    {
        $label = $label ?: $field;
        $val = $this->data[$field] ?? '';
        if (mb_strlen((string)$val) > $max) {
            $this->errors[$field] = "{$label} en fazla {$max} karakter olabilir";
        }
        return $this;
    }

    public function numeric(string $field, string $label = ''): self
    {
        $label = $label ?: $field;
        if (isset($this->data[$field]) && $this->data[$field] !== '') {
            if (!is_numeric($this->data[$field])) {
                $this->errors[$field] = "{$label} sayısal olmalıdır";
            }
        }
        return $this;
    }

    public function range(string $field, float $min, float $max, string $label = ''): self
    {
        $label = $label ?: $field;
        $val = (float)($this->data[$field] ?? 0);
        if ($val < $min || $val > $max) {
            $this->errors[$field] = "{$label} {$min} ile {$max} arasında olmalıdır";
        }
        return $this;
    }

    public function in(string $field, array $allowed, string $label = ''): self
    {
        $label = $label ?: $field;
        if (isset($this->data[$field]) && $this->data[$field] !== '') {
            if (!in_array($this->data[$field], $allowed, true)) {
                $this->errors[$field] = "Geçersiz {$label} değeri";
            }
        }
        return $this;
    }

    public function regex(string $field, string $pattern, string $message): self
    {
        if (isset($this->data[$field]) && $this->data[$field] !== '') {
            if (!preg_match($pattern, (string)$this->data[$field])) {
                $this->errors[$field] = $message;
            }
        }
        return $this;
    }

    public function username(string $field): self
    {
        return $this->regex(
            $field,
            '/^[a-zA-Z0-9_]{3,30}$/',
            'Kullanıcı adı 3-30 karakter, sadece harf/rakam/alt çizgi içerebilir'
        );
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }

    public function firstError(): string
    {
        return reset($this->errors) ?: '';
    }
}
