<?php

/**
 * Unit Tests for InterventionRecommenderService
 * 
 * Tests the intervention recommendation engine — activity types,
 * plan generation, and recommendation structure.
 * 
 * Note: Methods that depend on database (getRecommendations, getInterventionsForWeakness,
 * checkPreviousSuccess, etc.) cannot be unit tested without DB. Those are covered
 * in Feature tests. Here we test the pure logic methods.
 */

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\InterventionRecommenderService;

/**
 * Testable subclass for methods that need database bypass
 */
class TestableInterventionRecommenderService extends InterventionRecommenderService
{
    /**
     * Expose generateInterventionPlan for testing with mock data
     * (The parent method accepts objects but we test structure generation)
     */
    public function publicGetActivityTypes(): array
    {
        return $this->getActivityTypes();
    }
}

class InterventionRecommenderServiceTest extends TestCase
{
    private TestableInterventionRecommenderService $service;

    protected function setUp(): void
    {
        $this->service = new TestableInterventionRecommenderService();
    }

    // ---------------------------------------------------------------
    // getActivityTypes tests
    // ---------------------------------------------------------------

    public function testGetActivityTypesReturnsExpectedTypes(): void
    {
        $types = $this->service->publicGetActivityTypes();

        $this->assertIsArray($types);
        $this->assertArrayHasKey('game', $types);
        $this->assertArrayHasKey('drill', $types);
        $this->assertArrayHasKey('reading', $types);
        $this->assertArrayHasKey('writing', $types);
        $this->assertArrayHasKey('audio', $types);
        $this->assertArrayHasKey('visual', $types);
    }

    public function testGetActivityTypesCount(): void
    {
        $types = $this->service->publicGetActivityTypes();
        $this->assertCount(6, $types);
    }

    public function testGetActivityTypesHasHumanReadableValues(): void
    {
        $types = $this->service->publicGetActivityTypes();

        $this->assertEquals('Interactive Game', $types['game']);
        $this->assertEquals('Practice Drill', $types['drill']);
        $this->assertEquals('Reading Activity', $types['reading']);
        $this->assertEquals('Writing Activity', $types['writing']);
        $this->assertEquals('Audio-Based', $types['audio']);
        $this->assertEquals('Visual Activity', $types['visual']);
    }

    // ---------------------------------------------------------------
    // generateInterventionPlan structure tests
    // ---------------------------------------------------------------

    public function testGenerateInterventionPlanStructure(): void
    {
        // Use actual Learner model
        $learner = new \App\Models\Learner([
            'first_name' => 'Juan',
            'last_name' => 'Dela Cruz',
            'grade_level' => 3,
            'reading_level' => 'instructional',
        ]);
        $learner->id = 1;

        $recommendations = [
            [
                'intervention' => [
                    'id' => 1,
                    'name' => 'Phonics Drill',
                    'description' => 'Practice letter sounds',
                    'estimated_duration' => 15,
                    'materials_needed' => 'Flash cards',
                ],
                'priority' => 'high',
                'reason' => 'Primary weakness in phonemic awareness',
                'estimated_impact' => 80,
            ],
            [
                'intervention' => [
                    'id' => 2,
                    'name' => 'Sight Word Game',
                    'description' => 'Match common sight words',
                    'estimated_duration' => 10,
                    'materials_needed' => 'Word cards',
                ],
                'priority' => 'medium',
                'reason' => 'Secondary weakness in decoding',
                'estimated_impact' => 60,
            ],
        ];

        $plan = $this->service->generateInterventionPlan($learner, $recommendations, 4);

        // Check plan structure
        $this->assertArrayHasKey('learner', $plan);
        $this->assertArrayHasKey('created_at', $plan);
        $this->assertArrayHasKey('duration_weeks', $plan);
        $this->assertArrayHasKey('weekly_schedule', $plan);
    }

    public function testGenerateInterventionPlanLearnerInfo(): void
    {
        $learner = new \App\Models\Learner([
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'grade_level' => 5,
            'reading_level' => 'frustration',
        ]);
        $learner->id = 1;

        $plan = $this->service->generateInterventionPlan($learner, [], 2);

        $this->assertEquals('Maria Santos', $plan['learner']['name']);
        $this->assertEquals('frustration', $plan['learner']['reading_level']);
    }

    public function testGenerateInterventionPlanDuration(): void
    {
        $learner = new \App\Models\Learner([
            'first_name' => 'Test',
            'last_name' => 'User',
            'grade_level' => 1,
            'reading_level' => 'instructional',
        ]);
        $learner->id = 1;

        $plan = $this->service->generateInterventionPlan($learner, [], 6);

        $this->assertEquals(6, $plan['duration_weeks']);
        $this->assertCount(6, $plan['weekly_schedule']);
    }

    public function testGenerateInterventionPlanWeeklySchedule(): void
    {
        $learner = new \App\Models\Learner([
            'first_name' => 'Test',
            'last_name' => 'User',
            'grade_level' => 3,
            'reading_level' => 'frustration',
        ]);
        $learner->id = 1;

        $recommendations = [
            [
                'intervention' => [
                    'id' => 1,
                    'name' => 'Phonics Drill',
                    'description' => 'Practice letter sounds',
                    'estimated_duration' => 15,
                    'materials_needed' => 'Flash cards',
                ],
                'priority' => 'high',
                'reason' => 'Test reason',
                'estimated_impact' => 80,
            ],
        ];

        $plan = $this->service->generateInterventionPlan($learner, $recommendations, 3);

        $this->assertCount(3, $plan['weekly_schedule']);

        // Each week should have activities
        foreach ($plan['weekly_schedule'] as $week) {
            $this->assertArrayHasKey('week', $week);
            $this->assertArrayHasKey('activities', $week);
            $this->assertIsArray($week['activities']);
        }
    }

    public function testGenerateInterventionPlanActivityStructure(): void
    {
        $learner = new \App\Models\Learner([
            'first_name' => 'Test',
            'last_name' => 'User',
            'grade_level' => 2,
            'reading_level' => 'instructional',
        ]);
        $learner->id = 1;

        $recommendations = [
            [
                'intervention' => [
                    'id' => 1,
                    'name' => 'Word Bingo',
                    'description' => 'Play bingo with sight words',
                    'estimated_duration' => 20,
                    'materials_needed' => 'Bingo cards',
                ],
                'priority' => 'high',
                'reason' => 'Primary weakness',
                'estimated_impact' => 75,
            ],
        ];

        $plan = $this->service->generateInterventionPlan($learner, $recommendations, 1);

        $activity = $plan['weekly_schedule'][0]['activities'][0];
        $this->assertEquals('Word Bingo', $activity['name']);
        $this->assertEquals('Play bingo with sight words', $activity['description']);
        $this->assertEquals('20 minutes', $activity['duration']);
        $this->assertEquals('Bingo cards', $activity['materials']);
        $this->assertEquals('Daily or as needed', $activity['frequency']);
    }

    public function testGenerateInterventionPlanEmptyRecommendations(): void
    {
        $learner = new \App\Models\Learner([
            'first_name' => 'Test',
            'last_name' => 'User',
            'grade_level' => 1,
            'reading_level' => 'independent',
        ]);
        $learner->id = 1;

        $plan = $this->service->generateInterventionPlan($learner, [], 4);

        $this->assertCount(4, $plan['weekly_schedule']);
        // Each week should have empty activities
        foreach ($plan['weekly_schedule'] as $week) {
            $this->assertEmpty($week['activities']);
        }
    }

    public function testGenerateInterventionPlanRotatesHighPriority(): void
    {
        $learner = new \App\Models\Learner([
            'first_name' => 'Test',
            'last_name' => 'User',
            'grade_level' => 3,
            'reading_level' => 'frustration',
        ]);
        $learner->id = 1;

        $recommendations = [
            [
                'intervention' => [
                    'id' => 1,
                    'name' => 'Activity A',
                    'description' => 'First activity',
                    'estimated_duration' => 10,
                    'materials_needed' => 'None',
                ],
                'priority' => 'high',
                'reason' => 'Test',
                'estimated_impact' => 90,
            ],
            [
                'intervention' => [
                    'id' => 2,
                    'name' => 'Activity B',
                    'description' => 'Second activity',
                    'estimated_duration' => 15,
                    'materials_needed' => 'None',
                ],
                'priority' => 'high',
                'reason' => 'Test',
                'estimated_impact' => 85,
            ],
        ];

        $plan = $this->service->generateInterventionPlan($learner, $recommendations, 4);

        // Week 1 and 3 should have Activity A, Week 2 and 4 should have Activity B
        $week1Activity = $plan['weekly_schedule'][0]['activities'][0]['name'];
        $week2Activity = $plan['weekly_schedule'][1]['activities'][0]['name'];

        $this->assertNotEquals($week1Activity, $week2Activity);
    }

    public function testGenerateInterventionPlanDateFormat(): void
    {
        $learner = new \App\Models\Learner([
            'first_name' => 'Test',
            'last_name' => 'User',
            'grade_level' => 1,
            'reading_level' => 'instructional',
        ]);
        $learner->id = 1;

        $plan = $this->service->generateInterventionPlan($learner, [], 1);

        // created_at should be a valid date
        $this->assertEquals(date('Y-m-d'), $plan['created_at']);
    }

    public function testGenerateInterventionPlanDefaultWeeks(): void
    {
        $learner = new \App\Models\Learner([
            'first_name' => 'Test',
            'last_name' => 'User',
            'grade_level' => 1,
            'reading_level' => 'instructional',
        ]);
        $learner->id = 1;

        // Default is 4 weeks
        $plan = $this->service->generateInterventionPlan($learner, []);

        $this->assertEquals(4, $plan['duration_weeks']);
        $this->assertCount(4, $plan['weekly_schedule']);
    }
}
