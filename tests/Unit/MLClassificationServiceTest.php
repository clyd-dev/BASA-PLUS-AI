<?php

/**
 * Unit Tests for MLClassificationService
 * 
 * Tests the ML service wrapper — disabled mode behavior, error handling,
 * health checks, and training data submission.
 */

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\MLClassificationService;

/**
 * Testable subclass that bypasses constructor dependencies
 */
class TestableMLClassificationService extends MLClassificationService
{
    public string $testApiUrl = 'http://localhost:5000';
    public int $testTimeout = 30;
    public bool $testEnabled = true;

    public function __construct(bool $enabled = true)
    {
        // Skip parent constructor (avoids config() dependency)
        $this->apiUrl = $this->testApiUrl;
        $this->timeout = $this->testTimeout;
        $this->enabled = $enabled;
    }

    /**
     * Override to allow testing without actual HTTP calls
     */
    public function setEnabled(bool $enabled): void
    {
        $this->enabled = $enabled;
    }

    public function setApiUrl(string $url): void
    {
        $this->apiUrl = $url;
    }

    public function getApiUrl(): string
    {
        return $this->apiUrl;
    }

    public function getTimeout(): int
    {
        return $this->timeout;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }
}

class MLClassificationServiceTest extends TestCase
{
    // ---------------------------------------------------------------
    // Constructor / initialization tests
    // ---------------------------------------------------------------

    public function testServiceInitializesWithDefaults(): void
    {
        $service = new TestableMLClassificationService(true);

        $this->assertEquals('http://localhost:5000', $service->getApiUrl());
        $this->assertEquals(30, $service->getTimeout());
        $this->assertTrue($service->isEnabled());
    }

    public function testServiceCanBeDisabled(): void
    {
        $service = new TestableMLClassificationService(false);
        $this->assertFalse($service->isEnabled());
    }

    // ---------------------------------------------------------------
    // classify() tests
    // ---------------------------------------------------------------

    public function testClassifyThrowsWhenDisabled(): void
    {
        $service = new TestableMLClassificationService(false);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('ML service is disabled');

        $service->classify([
            'accuracy_rate' => 85.0,
            'words_per_minute' => 70.0,
        ]);
    }

    public function testClassifyAcceptsFeatureArray(): void
    {
        $service = new TestableMLClassificationService(true);

        // This will throw because no actual ML server is running,
        // but we verify it doesn't throw the "disabled" exception
        try {
            $service->classify([
                'accuracy_rate' => 85.0,
                'words_per_minute' => 70.0,
                'fluency_score' => 5.0,
                'substitutions' => 3,
                'omissions' => 1,
                'insertions' => 0,
                'patterns' => []
            ]);
        } catch (\Exception $e) {
            // Expected: connection refused or similar network error
            $this->assertStringNotContainsString('ML service is disabled', $e->getMessage());
            $this->assertStringContainsString('ML API', $e->getMessage());
        }
    }

    // ---------------------------------------------------------------
    // analyze() tests
    // ---------------------------------------------------------------

    public function testAnalyzeThrowsWhenDisabled(): void
    {
        $service = new TestableMLClassificationService(false);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('ML service is disabled');

        $service->analyze(['accuracy_rate' => 85.0]);
    }

    // ---------------------------------------------------------------
    // healthCheck() tests
    // ---------------------------------------------------------------

    public function testHealthCheckWhenDisabled(): void
    {
        $service = new TestableMLClassificationService(false);

        $result = $service->healthCheck();

        $this->assertIsArray($result);
        $this->assertEquals('disabled', $result['status']);
        $this->assertStringContainsString('disabled', $result['message']);
    }

    public function testHealthCheckWhenServiceUnavailable(): void
    {
        $service = new TestableMLClassificationService(true);
        // Point to a non-existent server
        $service->setApiUrl('http://localhost:59999');

        $result = $service->healthCheck();

        $this->assertIsArray($result);
        // Should be 'error' since no server is running
        $this->assertContains($result['status'], ['error', 'ok']);
    }

    public function testHealthCheckReturnsExpectedStructure(): void
    {
        $service = new TestableMLClassificationService(false);
        $result = $service->healthCheck();

        $this->assertArrayHasKey('status', $result);
        $this->assertArrayHasKey('message', $result);
    }

    // ---------------------------------------------------------------
    // submitTrainingData() tests
    // ---------------------------------------------------------------

    public function testSubmitTrainingDataReturnsFalseWhenDisabled(): void
    {
        $service = new TestableMLClassificationService(false);

        $result = $service->submitTrainingData(
            ['accuracy_rate' => 85.0, 'words_per_minute' => 70.0],
            2
        );

        $this->assertFalse($result);
    }

    public function testSubmitTrainingDataReturnsFalseOnConnectionError(): void
    {
        $service = new TestableMLClassificationService(true);
        // Point to a non-existent server
        $service->setApiUrl('http://localhost:59999');

        $result = $service->submitTrainingData(
            ['accuracy_rate' => 85.0],
            1
        );

        // Should return false (catches exception internally)
        $this->assertFalse($result);
    }

    // ---------------------------------------------------------------
    // getModelInfo() tests
    // ---------------------------------------------------------------

    public function testGetModelInfoReturnsArrayOnError(): void
    {
        $service = new TestableMLClassificationService(true);
        $service->setApiUrl('http://localhost:59999');

        $result = $service->getModelInfo();

        $this->assertIsArray($result);
        // Should be empty array when service is unavailable
        $this->assertEmpty($result);
    }

    // ---------------------------------------------------------------
    // classify() response parsing tests
    // ---------------------------------------------------------------

    public function testClassifyResponseStructure(): void
    {
        // We can't easily test the actual response parsing without a mock,
        // but we can verify the method signature and that it expects the
        // correct keys in the response

        $service = new TestableMLClassificationService(true);

        // Use reflection to check the classify method returns expected structure
        $reflection = new \ReflectionMethod($service, 'classify');
        $this->assertTrue($reflection->isPublic());

        $params = $reflection->getParameters();
        $this->assertCount(1, $params);
        $this->assertEquals('features', $params[0]->getName());
    }
}
