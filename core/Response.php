<?php

/**
 * BASA-PLUS-AI Response Handler
 * 
 * Handles HTTP response generation.
 */

namespace Core;

class Response
{
    /**
     * Set HTTP status code
     */
    public function setStatusCode(int $code): void
    {
        http_response_code($code);
    }

    /**
     * Redirect to another URL
     */
    public function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Redirect back to previous page
     */
    public function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }

    /**
     * Return JSON response
     */
    public function json(array $data, int $statusCode = 200): string
    {
        $this->setStatusCode($statusCode);
        header('Content-Type: application/json');
        return json_encode($data);
    }

    /**
     * Return success JSON response
     */
    public function success(array $data = [], string $message = 'Success'): string
    {
        return $this->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    /**
     * Return error JSON response
     */
    public function error(string $message, int $statusCode = 400, array $errors = []): string
    {
        return $this->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }

    /**
     * Set response header
     */
    public function setHeader(string $name, string $value): self
    {
        header("{$name}: {$value}");
        return $this;
    }

    /**
     * Set content type
     */
    public function setContentType(string $type): self
    {
        return $this->setHeader('Content-Type', $type);
    }

    /**
     * Download file
     */
    public function download(string $filePath, ?string $fileName = null): void
    {
        if (!file_exists($filePath)) {
            throw new \Exception('File not found', 404);
        }

        $fileName = $fileName ?? basename($filePath);
        $mimeType = mime_content_type($filePath);
        $fileSize = filesize($filePath);

        header('Content-Description: File Transfer');
        header("Content-Type: {$mimeType}");
        header("Content-Disposition: attachment; filename=\"{$fileName}\"");
        header('Content-Transfer-Encoding: binary');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header("Content-Length: {$fileSize}");

        readfile($filePath);
        exit;
    }

    /**
     * Send file inline (for viewing)
     */
    public function file(string $filePath): void
    {
        if (!file_exists($filePath)) {
            throw new \Exception('File not found', 404);
        }

        $mimeType = mime_content_type($filePath);
        $fileSize = filesize($filePath);

        header("Content-Type: {$mimeType}");
        header("Content-Length: {$fileSize}");

        readfile($filePath);
        exit;
    }

    /**
     * Set CORS headers
     */
    public function cors(string $origin = '*'): self
    {
        header("Access-Control-Allow-Origin: {$origin}");
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        return $this;
    }
}
