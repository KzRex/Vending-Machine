<?php

namespace App\Core;

/**
 * Validator Class
 * 
 * Provides server-side validation functionality
 */
class Validator
{
    private array $errors = [];
    private array $data = [];
    private array $rules = [];

    /**
     * Create a new validator instance
     */
    public function __construct(array $data, array $rules)
    {
        $this->data = $data;
        $this->rules = $rules;
    }

    /**
     * Validate the data against the rules
     */
    public function validate(): bool
    {
        foreach ($this->rules as $field => $fieldRules) {
            foreach ($fieldRules as $rule) {
                $this->applyRule($field, $rule);
            }
        }
        
        return empty($this->errors);
    }

    /**
     * Apply a validation rule to a field
     */
    private function applyRule(string $field, string $rule): void
    {
        $value = $this->data[$field] ?? null;
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $ruleParam = $ruleParts[1] ?? null;

        switch ($ruleName) {
            case 'required':
                if ($value === null || $value === '') {
                    $this->addError($field, "The {$field} field is required.");
                }
                break;

            case 'email':
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, "The {$field} must be a valid email address.");
                }
                break;

            case 'min':
                if (is_numeric($value) && $value < $ruleParam) {
                    $this->addError($field, "The {$field} must be at least {$ruleParam}.");
                } elseif (is_string($value) && strlen($value) < $ruleParam) {
                    $this->addError($field, "The {$field} must be at least {$ruleParam} characters.");
                }
                break;

            case 'max':
                if (is_numeric($value) && $value > $ruleParam) {
                    $this->addError($field, "The {$field} may not be greater than {$ruleParam}.");
                } elseif (is_string($value) && strlen($value) > $ruleParam) {
                    $this->addError($field, "The {$field} may not be greater than {$ruleParam} characters.");
                }
                break;

            case 'positive':
                if (is_numeric($value) && $value <= 0) {
                    $this->addError($field, "The {$field} must be a positive number.");
                }
                break;

            case 'nonnegative':
                if (is_numeric($value) && $value < 0) {
                    $this->addError($field, "The {$field} must be non-negative.");
                }
                break;

            case 'numeric':
                if (!is_numeric($value)) {
                    $this->addError($field, "The {$field} must be a number.");
                }
                break;

            case 'integer':
                if (!filter_var($value, FILTER_VALIDATE_INT)) {
                    $this->addError($field, "The {$field} must be an integer.");
                }
                break;

            case 'in':
                $allowed = explode(',', $ruleParam);
                if (!in_array($value, $allowed)) {
                    $this->addError($field, "The selected {$field} is invalid.");
                }
                break;

            case 'unique':
                // This would require database check - handled separately
                break;
        }
    }

    /**
     * Add an error message for a field
     */
    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }

    /**
     * Get all validation errors
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Get errors for a specific field
     */
    public function getFieldErrors(string $field): array
    {
        return $this->errors[$field] ?? [];
    }

    /**
     * Check if field has errors
     */
    public function hasErrors(?string $field = null): bool
    {
        if ($field === null) {
            return !empty($this->errors);
        }
        return isset($this->errors[$field]);
    }

    /**
     * Get the first error for a field
     */
    public function getFirstError(string $field): ?string
    {
        return $this->errors[$field][0] ?? null;
    }

    /**
     * Static factory method
     */
    public static function make(array $data, array $rules): self
    {
        return new self($data, $rules);
    }
}
