<?php

class Validator
{
    protected array $data;
    protected array $rules;
    protected array $errors = [];

    public static function make(array $data, array $rules): self
    {
        return new self($data, $rules);
    }

    public function __construct(array $data, array $rules)
    {
        $this->data  = $data;
        $this->rules = $rules;

        $this->validate();
    }

    protected function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);

            foreach ($rules as $rule) {
                $this->applyRule($field, $rule);
            }
        }
    }

    protected function applyRule(string $field, string $rule): void
    {
        $value = $this->data[$field] ?? null;

        if ($rule === 'required') {
            if ($value === null || $value === '') {
                $this->addError($field, 'The field is required.');
            }
        }

        if ($rule === 'email' && $value !== null) {
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->addError($field, 'Must be a valid email address.');
            }
        }

        if (str_starts_with($rule, 'min:')) {
            $min = (int) explode(':', $rule)[1];
            if (strlen((string) $value) < $min) {
                $this->addError($field, "Must be at least {$min} characters.");
            }
        }
    }

    protected function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    public function fails(): bool
    {
        return !empty($this->errors);
    }

    public function errors(): array
    {
        return $this->errors;
    }
}
