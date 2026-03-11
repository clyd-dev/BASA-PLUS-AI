<?php

/**
 * BASA-PLUS-AI Request Handler
 * 
 * Handles HTTP request data extraction and sanitization.
 */

namespace Core;

class Request
{
    private array $routeParams = [];

    /**
     * Get the request path
     */
    public function getPath(): string
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        $position = strpos($path, '?');
        
        if ($position === false) {
            return $path;
        }
        
        return substr($path, 0, $position);
    }

    /**
     * Get the request method
     */
    public function getMethod(): string
    {
        // Support method override via _method field (for PUT/DELETE from forms)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $override = $_POST['_method'] ?? null;
            if (in_array(strtolower($override), ['put', 'delete', 'patch'])) {
                return strtolower($override);
            }
        }
        
        return strtolower($_SERVER['REQUEST_METHOD']);
    }

    /**
     * Check if request is GET
     */
    public function isGet(): bool
    {
        return $this->getMethod() === 'get';
    }

    /**
     * Check if request is POST
     */
    public function isPost(): bool
    {
        return $this->getMethod() === 'post';
    }

    /**
     * Check if request is AJAX
     */
    public function isAjax(): bool
    {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    /**
     * Get all request body data (sanitized)
     */
    public function getBody(): array
    {
        $body = [];
        
        if ($this->getMethod() === 'get') {
            foreach ($_GET as $key => $value) {
                $body[$key] = $this->sanitize($value);
            }
        }
        
        if ($this->getMethod() === 'post') {
            foreach ($_POST as $key => $value) {
                $body[$key] = $this->sanitize($value);
            }
        }
        
        // Handle JSON body
        if ($this->isJson()) {
            $json = json_decode(file_get_contents('php://input'), true);
            if (is_array($json)) {
                foreach ($json as $key => $value) {
                    $body[$key] = $this->sanitize($value);
                }
            }
        }
        
        return $body;
    }

    /**
     * Get specific input value
     */
    public function input(string $key, $default = null)
    {
        $body = $this->getBody();
        return $body[$key] ?? $default;
    }

    /**
     * Check if request expects JSON
     */
    public function isJson(): bool
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        return strpos($contentType, 'application/json') !== false;
    }

    /**
     * Get uploaded file
     */
    public function file(string $key): ?array
    {
        return $_FILES[$key] ?? null;
    }

    /**
     * Check if file was uploaded
     */
    public function hasFile(string $key): bool
    {
        return isset($_FILES[$key]) && $_FILES[$key]['error'] === UPLOAD_ERR_OK;
    }

    /**
     * Get all uploaded files
     */
    public function files(): array
    {
        return $_FILES;
    }

    /**
     * Set route parameters
     */
    public function setRouteParams(array $params): self
    {
        $this->routeParams = $params;
        return $this;
    }

    /**
     * Get route parameters
     */
    public function getRouteParams(): array
    {
        return $this->routeParams;
    }

    /**
     * Get specific route parameter
     */
    public function getRouteParam(string $key, $default = null)
    {
        return $this->routeParams[$key] ?? $default;
    }

    /**
     * Get authorization header
     */
    public function bearerToken(): ?string
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/Bearer\s(\S+)/', $header, $matches)) {
            return $matches[1];
        }
        return null;
    }

    /**
     * Get client IP address
     */
    public function ip(): string
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        }
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    /**
     * Sanitize input value
     */
    protected function sanitize($value)
    {
        if (is_array($value)) {
            return array_map([$this, 'sanitize'], $value);
        }
        
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate request data
     */
    public function validate(array $rules): array
    {
        $body = $this->getBody();
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $ruleList = is_array($rule) ? $rule : explode('|', $rule);
            
            foreach ($ruleList as $singleRule) {
                $error = $this->validateField($field, $body[$field] ?? null, $singleRule);
                if ($error) {
                    $errors[$field][] = $error;
                }
            }
        }
        
        return $errors;
    }

    /**
     * Validate single field against rule
     */
    protected function validateField(string $field, $value, string $rule): ?string
    {
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $ruleParam = $ruleParts[1] ?? null;
        
        switch ($ruleName) {
            case 'required':
                if (empty($value)) {
                    return ucfirst($field) . ' is required.';
                }
                break;
                
            case 'email':
                if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    return ucfirst($field) . ' must be a valid email address.';
                }
                break;
                
            case 'min':
                if ($value && strlen($value) < (int)$ruleParam) {
                    return ucfirst($field) . " must be at least {$ruleParam} characters.";
                }
                break;
                
            case 'max':
                if ($value && strlen($value) > (int)$ruleParam) {
                    return ucfirst($field) . " must not exceed {$ruleParam} characters.";
                }
                break;
                
            case 'numeric':
                if ($value && !is_numeric($value)) {
                    return ucfirst($field) . ' must be a number.';
                }
                break;
                
            case 'confirmed':
                $confirmField = $field . '_confirmation';
                $confirmValue = $this->input($confirmField);
                if ($value !== $confirmValue) {
                    return ucfirst($field) . ' confirmation does not match.';
                }
                break;
        }
        
        return null;
    }
}
