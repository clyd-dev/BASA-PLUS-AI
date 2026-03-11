<?php

/**
 * Feature Tests for Assessment Workflow
 * 
 * Tests the assessment models, result structures, and related
 * data handling without requiring a live database connection.
 */

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use App\Models\Assessment;
use App\Models\AssessmentResult;
use App\Models\ReadingMaterial;

class AssessmentTest extends TestCase
{
    // ---------------------------------------------------------------
    // Assessment Model: Table & structure
    // ---------------------------------------------------------------

    public function testAssessmentTableName(): void
    {
        $this->assertEquals('assessments', Assessment::getTable());
    }

    public function testAssessmentResultTableName(): void
    {
        $this->assertEquals('assessment_results', AssessmentResult::getTable());
    }

    public function testReadingMaterialTableName(): void
    {
        $this->assertEquals('reading_materials', ReadingMaterial::getTable());
    }

    // ---------------------------------------------------------------
    // Assessment: Attribute handling
    // ---------------------------------------------------------------

    public function testAssessmentAttributes(): void
    {
        $assessment = new Assessment([
            'learner_id' => 1,
            'assessor_id' => 2,
            'material_id' => 3,
            'language' => 'english',
            'status' => 'pending',
        ]);

        $this->assertEquals(1, $assessment->learner_id);
        $this->assertEquals(2, $assessment->assessor_id);
        $this->assertEquals(3, $assessment->material_id);
        $this->assertEquals('english', $assessment->language);
        $this->assertEquals('pending', $assessment->status);
    }

    public function testAssessmentStatusValues(): void
    {
        $validStatuses = ['pending', 'in_progress', 'completed', 'cancelled'];

        foreach ($validStatuses as $status) {
            $assessment = new Assessment(['status' => $status]);
            $this->assertEquals($status, $assessment->status);
        }
    }

    public function testAssessmentLanguageValues(): void
    {
        $validLanguages = ['english', 'filipino', 'hiligaynon'];

        foreach ($validLanguages as $language) {
            $assessment = new Assessment(['language' => $language]);
            $this->assertEquals($language, $assessment->language);
        }
    }

    // ---------------------------------------------------------------
    // AssessmentResult: Attribute handling
    // ---------------------------------------------------------------

    public function testAssessmentResultAttributes(): void
    {
        $result = new AssessmentResult([
            'assessment_id' => 1,
            'accuracy_rate' => 92.5,
            'words_per_minute' => 85.3,
            'fluency_score' => 7.2,
            'reading_level' => 'instructional',
            'error_count' => 5,
            'substitutions' => 2,
            'omissions' => 1,
            'insertions' => 2,
            'primary_weakness' => 2,
            'secondary_weakness' => 3,
            'confidence_score' => 0.78,
        ]);

        $this->assertEquals(1, $result->assessment_id);
        $this->assertEquals(92.5, $result->accuracy_rate);
        $this->assertEquals(85.3, $result->words_per_minute);
        $this->assertEquals(7.2, $result->fluency_score);
        $this->assertEquals('instructional', $result->reading_level);
        $this->assertEquals(5, $result->error_count);
        $this->assertEquals(2, $result->substitutions);
        $this->assertEquals(1, $result->omissions);
        $this->assertEquals(2, $result->insertions);
        $this->assertEquals(2, $result->primary_weakness);
        $this->assertEquals(3, $result->secondary_weakness);
        $this->assertEquals(0.78, $result->confidence_score);
    }

    public function testAssessmentResultReadingLevels(): void
    {
        $levels = ['frustration', 'instructional', 'independent'];

        foreach ($levels as $level) {
            $result = new AssessmentResult(['reading_level' => $level]);
            $this->assertEquals($level, $result->reading_level);
        }
    }

    public function testAssessmentResultWeaknessCategories(): void
    {
        // 1=Phonemic Awareness, 2=Decoding, 3=Fluency, 4=Comprehension
        $categories = [1, 2, 3, 4];

        foreach ($categories as $cat) {
            $result = new AssessmentResult(['primary_weakness' => $cat]);
            $this->assertEquals($cat, $result->primary_weakness);
            $this->assertContains($result->primary_weakness, $categories);
        }
    }

    public function testAssessmentResultNullWeakness(): void
    {
        $result = new AssessmentResult([]);
        $this->assertNull($result->primary_weakness);
        $this->assertNull($result->secondary_weakness);
    }

    // ---------------------------------------------------------------
    // ReadingMaterial: Attribute handling
    // ---------------------------------------------------------------

    public function testReadingMaterialAttributes(): void
    {
        $material = new ReadingMaterial([
            'title' => 'Ang Munting Prinsipe',
            'content' => 'Noong unang panahon...',
            'language' => 'filipino',
            'grade_level' => 3,
            'difficulty' => 'intermediate',
            'word_count' => 150,
            'is_active' => 1,
        ]);

        $this->assertEquals('Ang Munting Prinsipe', $material->title);
        $this->assertEquals('Noong unang panahon...', $material->content);
        $this->assertEquals('filipino', $material->language);
        $this->assertEquals(3, $material->grade_level);
        $this->assertEquals('intermediate', $material->difficulty);
        $this->assertEquals(150, $material->word_count);
        $this->assertEquals(1, $material->is_active);
    }

    public function testReadingMaterialDifficultyLevels(): void
    {
        $difficulties = ['beginner', 'intermediate', 'advanced'];

        foreach ($difficulties as $difficulty) {
            $material = new ReadingMaterial(['difficulty' => $difficulty]);
            $this->assertEquals($difficulty, $material->difficulty);
        }
    }

    public function testReadingMaterialLanguages(): void
    {
        $languages = ['english', 'filipino', 'hiligaynon'];

        foreach ($languages as $lang) {
            $material = new ReadingMaterial(['language' => $lang]);
            $this->assertEquals($lang, $material->language);
        }
    }

    // ---------------------------------------------------------------
    // Assessment workflow data structure validation
    // ---------------------------------------------------------------

    public function testAssessmentResultStructureMatchesAnalyzerOutput(): void
    {
        // The ReadingAnalyzerService returns these keys.
        // AssessmentResult should store all of them.
        $analyzerOutput = [
            'accuracy_rate' => 92.5,
            'words_per_minute' => 85.0,
            'fluency_score' => 7.5,
            'reading_level' => 'instructional',
            'error_count' => 3,
            'substitutions' => 1,
            'omissions' => 1,
            'insertions' => 1,
            'repetitions' => 0,
            'self_corrections' => 0,
            'primary_weakness' => 2,
            'secondary_weakness' => 3,
            'confidence_score' => 0.75,
        ];

        $result = new AssessmentResult($analyzerOutput);

        $this->assertEquals(92.5, $result->accuracy_rate);
        $this->assertEquals(85.0, $result->words_per_minute);
        $this->assertEquals(7.5, $result->fluency_score);
        $this->assertEquals('instructional', $result->reading_level);
        $this->assertEquals(3, $result->error_count);
        $this->assertEquals(1, $result->substitutions);
        $this->assertEquals(1, $result->omissions);
        $this->assertEquals(1, $result->insertions);
        $this->assertEquals(0, $result->repetitions);
        $this->assertEquals(0, $result->self_corrections);
        $this->assertEquals(2, $result->primary_weakness);
        $this->assertEquals(3, $result->secondary_weakness);
        $this->assertEquals(0.75, $result->confidence_score);
    }

    // ---------------------------------------------------------------
    // Phil-IRI reading level boundaries
    // ---------------------------------------------------------------

    public function testPhilIriFrustrationLevel(): void
    {
        // < 90% accuracy = frustration
        $result = new AssessmentResult(['accuracy_rate' => 85.0, 'reading_level' => 'frustration']);
        $this->assertEquals('frustration', $result->reading_level);
        $this->assertLessThan(90, $result->accuracy_rate);
    }

    public function testPhilIriInstructionalLevel(): void
    {
        // 90-96% accuracy = instructional
        $result = new AssessmentResult(['accuracy_rate' => 93.0, 'reading_level' => 'instructional']);
        $this->assertEquals('instructional', $result->reading_level);
        $this->assertGreaterThanOrEqual(90, $result->accuracy_rate);
        $this->assertLessThan(97, $result->accuracy_rate);
    }

    public function testPhilIriIndependentLevel(): void
    {
        // >= 97% accuracy = independent
        $result = new AssessmentResult(['accuracy_rate' => 98.0, 'reading_level' => 'independent']);
        $this->assertEquals('independent', $result->reading_level);
        $this->assertGreaterThanOrEqual(97, $result->accuracy_rate);
    }

    // ---------------------------------------------------------------
    // Model: toArray output
    // ---------------------------------------------------------------

    public function testAssessmentToArray(): void
    {
        $assessment = new Assessment([
            'learner_id' => 1,
            'status' => 'completed',
        ]);

        $array = $assessment->toArray();
        $this->assertIsArray($array);
        $this->assertEquals(1, $array['learner_id']);
        $this->assertEquals('completed', $array['status']);
    }

    public function testAssessmentResultToArray(): void
    {
        $result = new AssessmentResult([
            'accuracy_rate' => 95.5,
            'reading_level' => 'instructional',
        ]);

        $array = $result->toArray();
        $this->assertIsArray($array);
        $this->assertEquals(95.5, $array['accuracy_rate']);
    }

    // ---------------------------------------------------------------
    // Edge cases
    // ---------------------------------------------------------------

    public function testZeroAccuracyRate(): void
    {
        $result = new AssessmentResult(['accuracy_rate' => 0.0]);
        $this->assertEquals(0.0, $result->accuracy_rate);
    }

    public function testPerfectAccuracyRate(): void
    {
        $result = new AssessmentResult(['accuracy_rate' => 100.0]);
        $this->assertEquals(100.0, $result->accuracy_rate);
    }

    public function testZeroWordsPerMinute(): void
    {
        $result = new AssessmentResult(['words_per_minute' => 0.0]);
        $this->assertEquals(0.0, $result->words_per_minute);
    }

    public function testHighWordsPerMinute(): void
    {
        $result = new AssessmentResult(['words_per_minute' => 250.0]);
        $this->assertEquals(250.0, $result->words_per_minute);
    }

    public function testFluencyScoreBounds(): void
    {
        // Fluency score should be 0-10
        $resultMin = new AssessmentResult(['fluency_score' => 0.0]);
        $resultMax = new AssessmentResult(['fluency_score' => 10.0]);

        $this->assertEquals(0.0, $resultMin->fluency_score);
        $this->assertEquals(10.0, $resultMax->fluency_score);
    }

    public function testConfidenceScoreBounds(): void
    {
        // Confidence score should be 0-1
        $resultMin = new AssessmentResult(['confidence_score' => 0.0]);
        $resultMax = new AssessmentResult(['confidence_score' => 1.0]);

        $this->assertEquals(0.0, $resultMin->confidence_score);
        $this->assertEquals(1.0, $resultMax->confidence_score);
    }

    public function testReadingMaterialWordCount(): void
    {
        $material = new ReadingMaterial(['word_count' => 0]);
        $this->assertEquals(0, $material->word_count);

        $material2 = new ReadingMaterial(['word_count' => 500]);
        $this->assertEquals(500, $material2->word_count);
    }
}
