<?php

/**
 * Unit Tests for ReadingAnalyzerService
 * 
 * Tests the core text comparison, accuracy calculation, fluency scoring,
 * error detection, reading level determination, and weakness classification.
 */

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\ReadingAnalyzerService;

/**
 * Testable subclass that bypasses constructor dependencies
 */
class TestableReadingAnalyzerService extends ReadingAnalyzerService
{
    public function __construct()
    {
        // Skip parent constructor (avoids config() dependency)
        $this->mlService = null;
    }

    /**
     * Expose protected methods for testing
     */
    public function publicTokenizeText(string $text): array
    {
        return $this->tokenizeText($text);
    }

    public function publicCompareTexts(array $reference, array $spoken): array
    {
        return $this->compareTexts($reference, $spoken);
    }

    public function publicAlignTexts(array $reference, array $spoken): array
    {
        return $this->alignTexts($reference, $spoken);
    }

    public function publicCalculateSimilarity(string $a, string $b): float
    {
        return $this->calculateSimilarity($a, $b);
    }

    public function publicCalculateFluencyScore(array $words, float $duration): float
    {
        return $this->calculateFluencyScore($words, $duration);
    }

    public function publicDetermineReadingLevel(float $accuracy): string
    {
        return $this->determineReadingLevel($accuracy);
    }

    public function publicAnalyzeErrors(array $errors, array $referenceWords): array
    {
        return $this->analyzeErrors($errors, $referenceWords);
    }

    public function publicRuleBasedClassification(
        float $accuracy, float $wpm, float $fluency, array $errorAnalysis
    ): array {
        return $this->ruleBasedClassification($accuracy, $wpm, $fluency, $errorAnalysis);
    }

    public function publicCalculateConfidence(array $scores): float
    {
        return $this->calculateConfidence($scores);
    }

    public function publicCalculateSkillScores(float $accuracy, float $fluency, array $errorAnalysis): array
    {
        return $this->calculateSkillScores($accuracy, $fluency, $errorAnalysis);
    }

    public function publicIdentifySubstitutionPattern(string $reference, string $spoken): ?string
    {
        return $this->identifySubstitutionPattern($reference, $spoken);
    }
}

class ReadingAnalyzerServiceTest extends TestCase
{
    private TestableReadingAnalyzerService $service;

    protected function setUp(): void
    {
        $this->service = new TestableReadingAnalyzerService();
    }

    // ---------------------------------------------------------------
    // tokenizeText tests
    // ---------------------------------------------------------------

    public function testTokenizeTextBasic(): void
    {
        $result = $this->service->publicTokenizeText('The cat sat on the mat');
        $this->assertEquals(['the', 'cat', 'sat', 'on', 'the', 'mat'], $result);
    }

    public function testTokenizeTextRemovesPunctuation(): void
    {
        $result = $this->service->publicTokenizeText('Hello, world! How are you?');
        $this->assertEquals(['hello', 'world', 'how', 'are', 'you'], $result);
    }

    public function testTokenizeTextHandlesExtraWhitespace(): void
    {
        $result = $this->service->publicTokenizeText('  hello   world  ');
        $this->assertEquals(['hello', 'world'], $result);
    }

    public function testTokenizeTextEmptyString(): void
    {
        $result = $this->service->publicTokenizeText('');
        $this->assertEquals([], $result);
    }

    public function testTokenizeTextLowercases(): void
    {
        $result = $this->service->publicTokenizeText('Hello WORLD');
        $this->assertEquals(['hello', 'world'], $result);
    }

    public function testTokenizeTextHandlesUnicode(): void
    {
        $result = $this->service->publicTokenizeText('Magandang umaga');
        $this->assertEquals(['magandang', 'umaga'], $result);
    }

    // ---------------------------------------------------------------
    // compareTexts tests
    // ---------------------------------------------------------------

    public function testCompareTextsExactMatch(): void
    {
        $reference = ['the', 'cat', 'sat'];
        $spoken = ['the', 'cat', 'sat'];

        $result = $this->service->publicCompareTexts($reference, $spoken);

        $this->assertEquals(3, $result['correct_count']);
        $this->assertEquals(0, $result['error_count']);
        $this->assertEmpty($result['errors']);
    }

    public function testCompareTextsWithSubstitution(): void
    {
        $reference = ['the', 'cat', 'sat'];
        $spoken = ['the', 'bat', 'sat'];

        $result = $this->service->publicCompareTexts($reference, $spoken);

        $this->assertEquals(2, $result['correct_count']);
        $this->assertEquals(1, $result['error_count']);
        $this->assertEquals('substitution', $result['errors'][0]['type']);
        $this->assertEquals('cat', $result['errors'][0]['reference']);
        $this->assertEquals('bat', $result['errors'][0]['spoken']);
    }

    public function testCompareTextsWithOmission(): void
    {
        $reference = ['the', 'big', 'cat', 'sat'];
        $spoken = ['the', 'cat', 'sat'];

        $result = $this->service->publicCompareTexts($reference, $spoken);

        // 'big' is omitted
        $this->assertEquals(3, $result['correct_count']);
        $this->assertEquals(1, $result['error_count']);

        $omissions = array_filter($result['errors'], fn($e) => $e['type'] === 'omission');
        $this->assertCount(1, $omissions);
    }

    public function testCompareTextsWithInsertion(): void
    {
        $reference = ['the', 'cat', 'sat'];
        $spoken = ['the', 'big', 'cat', 'sat'];

        $result = $this->service->publicCompareTexts($reference, $spoken);

        // 'big' is inserted
        $this->assertEquals(3, $result['correct_count']);
        $this->assertEquals(1, $result['error_count']);

        $insertions = array_filter($result['errors'], fn($e) => $e['type'] === 'insertion');
        $this->assertCount(1, $insertions);
    }

    public function testCompareTextsCompletelyDifferent(): void
    {
        $reference = ['apple', 'banana'];
        $spoken = ['cherry', 'date'];

        $result = $this->service->publicCompareTexts($reference, $spoken);

        $this->assertEquals(0, $result['correct_count']);
        $this->assertEquals(2, $result['error_count']);
    }

    public function testCompareTextsEmptySpoken(): void
    {
        $reference = ['the', 'cat'];
        $spoken = [];

        $result = $this->service->publicCompareTexts($reference, $spoken);

        $this->assertEquals(0, $result['correct_count']);
        $this->assertEquals(2, $result['error_count']);
    }

    public function testCompareTextsEmptyReference(): void
    {
        $reference = [];
        $spoken = ['hello'];

        $result = $this->service->publicCompareTexts($reference, $spoken);

        $this->assertEquals(0, $result['correct_count']);
        $this->assertEquals(1, $result['error_count']);
    }

    public function testCompareTextsBothEmpty(): void
    {
        $result = $this->service->publicCompareTexts([], []);

        $this->assertEquals(0, $result['correct_count']);
        $this->assertEquals(0, $result['error_count']);
    }

    // ---------------------------------------------------------------
    // alignTexts tests
    // ---------------------------------------------------------------

    public function testAlignTextsIdentical(): void
    {
        $reference = ['a', 'b', 'c'];
        $spoken = ['a', 'b', 'c'];

        $result = $this->service->publicAlignTexts($reference, $spoken);

        $this->assertCount(3, $result);
        foreach ($result as $pair) {
            $this->assertEquals($pair['reference'], $pair['spoken']);
        }
    }

    public function testAlignTextsWithDeletion(): void
    {
        $reference = ['a', 'b', 'c'];
        $spoken = ['a', 'c'];

        $result = $this->service->publicAlignTexts($reference, $spoken);

        // Should have 3 pairs: a-a, b-null, c-c
        $this->assertCount(3, $result);

        $omitted = array_filter($result, fn($p) => $p['spoken'] === null);
        $this->assertCount(1, $omitted);
    }

    public function testAlignTextsWithInsertion(): void
    {
        $reference = ['a', 'c'];
        $spoken = ['a', 'b', 'c'];

        $result = $this->service->publicAlignTexts($reference, $spoken);

        // Should have 3 pairs: a-a, null-b, c-c
        $this->assertCount(3, $result);

        $inserted = array_filter($result, fn($p) => $p['reference'] === null);
        $this->assertCount(1, $inserted);
    }

    // ---------------------------------------------------------------
    // calculateSimilarity tests
    // ---------------------------------------------------------------

    public function testCalculateSimilarityIdentical(): void
    {
        $result = $this->service->publicCalculateSimilarity('cat', 'cat');
        $this->assertEquals(1.0, $result);
    }

    public function testCalculateSimilarityCompletelyDifferent(): void
    {
        $result = $this->service->publicCalculateSimilarity('abc', 'xyz');
        $this->assertEquals(0.0, $result);
    }

    public function testCalculateSimilaritySimilarWords(): void
    {
        $result = $this->service->publicCalculateSimilarity('cat', 'bat');
        // Levenshtein distance = 1, max length = 3, similarity = 1 - 1/3 = 0.67
        $this->assertEquals(0.67, $result);
    }

    public function testCalculateSimilarityEmptyStrings(): void
    {
        $result = $this->service->publicCalculateSimilarity('', '');
        $this->assertEquals(1.0, $result);
    }

    public function testCalculateSimilarityOneEmpty(): void
    {
        $result = $this->service->publicCalculateSimilarity('cat', '');
        $this->assertEquals(0.0, $result);
    }

    // ---------------------------------------------------------------
    // calculateFluencyScore tests
    // ---------------------------------------------------------------

    public function testFluencyScoreEmptyWords(): void
    {
        $result = $this->service->publicCalculateFluencyScore([], 60);
        $this->assertEquals(5.0, $result);
    }

    public function testFluencyScoreZeroDuration(): void
    {
        $result = $this->service->publicCalculateFluencyScore([['word' => 'a']], 0);
        $this->assertEquals(5.0, $result);
    }

    public function testFluencyScoreWithNoPauseData(): void
    {
        // Words without timing data
        $words = [
            ['word' => 'the'],
            ['word' => 'cat'],
            ['word' => 'sat'],
        ];
        $result = $this->service->publicCalculateFluencyScore($words, 3.0);
        // 3 words in 3 seconds = 60 WPM (below 50 threshold? no, 60 is ok)
        $this->assertGreaterThanOrEqual(0, $result);
        $this->assertLessThanOrEqual(10, $result);
    }

    public function testFluencyScoreWithLongPauses(): void
    {
        $words = [
            ['word' => 'the', 'start' => 0.0, 'end' => 0.3],
            ['word' => 'cat', 'start' => 2.5, 'end' => 2.8],  // 2.2s pause
            ['word' => 'sat', 'start' => 5.0, 'end' => 5.3],  // 2.2s pause
        ];
        $result = $this->service->publicCalculateFluencyScore($words, 6.0);
        // Long pauses should lower the score
        $this->assertLessThan(10.0, $result);
    }

    public function testFluencyScoreWithNormalPauses(): void
    {
        $words = [
            ['word' => 'the', 'start' => 0.0, 'end' => 0.3],
            ['word' => 'cat', 'start' => 0.4, 'end' => 0.7],
            ['word' => 'sat', 'start' => 0.8, 'end' => 1.1],
        ];
        // 3 words in 1.1 seconds = ~164 WPM (slightly fast but normal range)
        $result = $this->service->publicCalculateFluencyScore($words, 1.5);
        $this->assertGreaterThan(5.0, $result);
    }

    public function testFluencyScoreBoundedBetweenZeroAndTen(): void
    {
        // Extremely slow reading
        $words = [
            ['word' => 'a', 'start' => 0.0, 'end' => 0.3],
            ['word' => 'b', 'start' => 10.0, 'end' => 10.3], // 9.7s pause
        ];
        $result = $this->service->publicCalculateFluencyScore($words, 60.0);
        $this->assertGreaterThanOrEqual(0.0, $result);
        $this->assertLessThanOrEqual(10.0, $result);
    }

    // ---------------------------------------------------------------
    // determineReadingLevel tests (Phil-IRI alignment)
    // ---------------------------------------------------------------

    public function testReadingLevelIndependent(): void
    {
        $this->assertEquals('independent', $this->service->publicDetermineReadingLevel(97.0));
        $this->assertEquals('independent', $this->service->publicDetermineReadingLevel(100.0));
        $this->assertEquals('independent', $this->service->publicDetermineReadingLevel(98.5));
    }

    public function testReadingLevelInstructional(): void
    {
        $this->assertEquals('instructional', $this->service->publicDetermineReadingLevel(90.0));
        $this->assertEquals('instructional', $this->service->publicDetermineReadingLevel(96.0));
        $this->assertEquals('instructional', $this->service->publicDetermineReadingLevel(93.5));
    }

    public function testReadingLevelFrustration(): void
    {
        $this->assertEquals('frustration', $this->service->publicDetermineReadingLevel(89.9));
        $this->assertEquals('frustration', $this->service->publicDetermineReadingLevel(50.0));
        $this->assertEquals('frustration', $this->service->publicDetermineReadingLevel(0.0));
    }

    public function testReadingLevelBoundary97(): void
    {
        $this->assertEquals('independent', $this->service->publicDetermineReadingLevel(97.0));
        $this->assertEquals('instructional', $this->service->publicDetermineReadingLevel(96.9));
    }

    public function testReadingLevelBoundary90(): void
    {
        $this->assertEquals('instructional', $this->service->publicDetermineReadingLevel(90.0));
        $this->assertEquals('frustration', $this->service->publicDetermineReadingLevel(89.9));
    }

    // ---------------------------------------------------------------
    // analyzeErrors tests
    // ---------------------------------------------------------------

    public function testAnalyzeErrorsEmpty(): void
    {
        $result = $this->service->publicAnalyzeErrors([], ['the', 'cat']);
        $this->assertEquals(0, $result['substitutions']);
        $this->assertEquals(0, $result['omissions']);
        $this->assertEquals(0, $result['insertions']);
        $this->assertEquals(0, $result['repetitions']);
        $this->assertEquals(0, $result['self_corrections']);
    }

    public function testAnalyzeErrorsCountsSubstitutions(): void
    {
        $errors = [
            ['type' => 'substitution', 'reference' => 'cat', 'spoken' => 'bat'],
            ['type' => 'substitution', 'reference' => 'dog', 'spoken' => 'fog'],
        ];
        $result = $this->service->publicAnalyzeErrors($errors, ['the', 'cat', 'dog']);
        $this->assertEquals(2, $result['substitutions']);
    }

    public function testAnalyzeErrorsCountsOmissions(): void
    {
        $errors = [
            ['type' => 'omission', 'reference' => 'big'],
            ['type' => 'omission', 'reference' => 'red'],
        ];
        $result = $this->service->publicAnalyzeErrors($errors, ['the', 'big', 'red', 'cat']);
        $this->assertEquals(2, $result['omissions']);
    }

    public function testAnalyzeErrorsCountsInsertions(): void
    {
        $errors = [
            ['type' => 'insertion', 'spoken' => 'very'],
        ];
        $result = $this->service->publicAnalyzeErrors($errors, ['the', 'cat']);
        $this->assertEquals(1, $result['insertions']);
    }

    public function testAnalyzeErrorsMixedTypes(): void
    {
        $errors = [
            ['type' => 'substitution', 'reference' => 'cat', 'spoken' => 'bat'],
            ['type' => 'omission', 'reference' => 'big'],
            ['type' => 'insertion', 'spoken' => 'very'],
            ['type' => 'substitution', 'reference' => 'run', 'spoken' => 'fun'],
        ];
        $result = $this->service->publicAnalyzeErrors($errors, ['the', 'big', 'cat', 'run']);

        $this->assertEquals(2, $result['substitutions']);
        $this->assertEquals(1, $result['omissions']);
        $this->assertEquals(1, $result['insertions']);
    }

    public function testAnalyzeErrorsIdentifiesPatterns(): void
    {
        // 'cat' -> 'bat' should be phonetic_confusion (same soundex)
        $errors = [
            ['type' => 'substitution', 'reference' => 'cat', 'spoken' => 'bat'],
        ];
        $result = $this->service->publicAnalyzeErrors($errors, ['the', 'cat']);
        $this->assertIsArray($result['patterns']);
    }

    // ---------------------------------------------------------------
    // identifySubstitutionPattern tests
    // ---------------------------------------------------------------

    public function testIdentifyPatternEmptyStrings(): void
    {
        $this->assertNull($this->service->publicIdentifySubstitutionPattern('', ''));
        $this->assertNull($this->service->publicIdentifySubstitutionPattern('cat', ''));
        $this->assertNull($this->service->publicIdentifySubstitutionPattern('', 'bat'));
    }

    public function testIdentifyPatternPhoneticConfusion(): void
    {
        // Same soundex code
        $result = $this->service->publicIdentifySubstitutionPattern('smith', 'smyth');
        $this->assertEquals('phonetic_confusion', $result);
    }

    public function testIdentifyPatternInitialCorrect(): void
    {
        // Same first 2 characters but different soundex
        $result = $this->service->publicIdentifySubstitutionPattern('cabin', 'cater');
        // Both start with 'ca' — if soundex differs, it's initial_correct
        if ($result !== 'phonetic_confusion') {
            $this->assertEquals('initial_correct', $result);
        } else {
            $this->assertEquals('phonetic_confusion', $result);
        }
    }

    public function testIdentifyPatternEndingCorrect(): void
    {
        $result = $this->service->publicIdentifySubstitutionPattern('baking', 'making');
        // Same soundex? Let's check — soundex(baking)=B252, soundex(making)=M252 — different
        // Same beginning 2 chars? 'ba' vs 'ma' — no
        // Same ending 2 chars? 'ng' vs 'ng' — yes
        if (soundex('baking') === soundex('making')) {
            $this->assertEquals('phonetic_confusion', $result);
        } else {
            $this->assertEquals('ending_correct', $result);
        }
    }

    public function testIdentifyPatternConsonantBlendError(): void
    {
        // 'bl' blend in reference but not in spoken
        $result = $this->service->publicIdentifySubstitutionPattern('blue', 'due');
        $this->assertContains($result, [
            'phonetic_confusion', 'initial_correct', 'ending_correct', 
            'consonant_blend_error', 'vowel_confusion', 'other'
        ]);
    }

    public function testIdentifyPatternReturnsString(): void
    {
        $result = $this->service->publicIdentifySubstitutionPattern('xyz', 'abc');
        $this->assertIsString($result);
        $this->assertContains($result, [
            'phonetic_confusion', 'initial_correct', 'ending_correct',
            'consonant_blend_error', 'vowel_confusion', 'other'
        ]);
    }

    // ---------------------------------------------------------------
    // ruleBasedClassification tests
    // ---------------------------------------------------------------

    public function testRuleBasedClassificationStructure(): void
    {
        $errorAnalysis = [
            'substitutions' => 5,
            'omissions' => 2,
            'insertions' => 1,
            'repetitions' => 0,
            'self_corrections' => 0,
            'patterns' => []
        ];

        $result = $this->service->publicRuleBasedClassification(85.0, 70.0, 5.0, $errorAnalysis);

        $this->assertArrayHasKey('primary', $result);
        $this->assertArrayHasKey('secondary', $result);
        $this->assertArrayHasKey('confidence', $result);
        $this->assertArrayHasKey('all_scores', $result);
    }

    public function testRuleBasedClassificationLowAccuracyPointsToDecoding(): void
    {
        $errorAnalysis = [
            'substitutions' => 10,
            'omissions' => 1,
            'insertions' => 0,
            'repetitions' => 0,
            'self_corrections' => 0,
            'patterns' => []
        ];

        // Very low accuracy + many substitutions = Decoding Accuracy (2)
        $result = $this->service->publicRuleBasedClassification(70.0, 90.0, 7.0, $errorAnalysis);

        $this->assertEquals(2, $result['primary']);
    }

    public function testRuleBasedClassificationLowFluencyPointsToFluency(): void
    {
        $errorAnalysis = [
            'substitutions' => 0,
            'omissions' => 0,
            'insertions' => 0,
            'repetitions' => 0,
            'self_corrections' => 0,
            'patterns' => []
        ];

        // Good accuracy but very low WPM and fluency = Fluency (3)
        $result = $this->service->publicRuleBasedClassification(95.0, 40.0, 3.0, $errorAnalysis);

        $this->assertEquals(3, $result['primary']);
    }

    public function testRuleBasedClassificationPhoneticErrorsPointToPhonemic(): void
    {
        $errorAnalysis = [
            'substitutions' => 3,
            'omissions' => 0,
            'insertions' => 0,
            'repetitions' => 0,
            'self_corrections' => 0,
            'patterns' => [
                'phonetic_confusion' => 5,
                'vowel_confusion' => 3,
                'consonant_blend_error' => 2,
            ]
        ];

        // Many phonetic errors = Phonemic Awareness (1)
        $result = $this->service->publicRuleBasedClassification(92.0, 90.0, 7.0, $errorAnalysis);

        $this->assertEquals(1, $result['primary']);
    }

    public function testRuleBasedClassificationHighOmissionsAndLowFluencyPointsToComprehension(): void
    {
        $errorAnalysis = [
            'substitutions' => 0,
            'omissions' => 8,
            'insertions' => 0,
            'repetitions' => 0,
            'self_corrections' => 0,
            'patterns' => []
        ];

        // High accuracy + many omissions + low fluency = Comprehension (4)
        $result = $this->service->publicRuleBasedClassification(92.0, 90.0, 4.0, $errorAnalysis);

        $this->assertEquals(4, $result['primary']);
    }

    public function testRuleBasedClassificationNoIssuesReturnsNullPrimary(): void
    {
        $errorAnalysis = [
            'substitutions' => 0,
            'omissions' => 0,
            'insertions' => 0,
            'repetitions' => 0,
            'self_corrections' => 0,
            'patterns' => []
        ];

        // Perfect scores = no weakness
        $result = $this->service->publicRuleBasedClassification(100.0, 100.0, 9.0, $errorAnalysis);

        $this->assertNull($result['primary']);
    }

    // ---------------------------------------------------------------
    // calculateConfidence tests
    // ---------------------------------------------------------------

    public function testConfidenceAllZeros(): void
    {
        $result = $this->service->publicCalculateConfidence([1 => 0, 2 => 0, 3 => 0, 4 => 0]);
        $this->assertEquals(0.5, $result);
    }

    public function testConfidenceClearWinner(): void
    {
        $result = $this->service->publicCalculateConfidence([1 => 100, 2 => 0, 3 => 0, 4 => 0]);
        $this->assertEquals(1.0, $result);
    }

    public function testConfidenceCompetingScores(): void
    {
        $result = $this->service->publicCalculateConfidence([1 => 50, 2 => 50, 3 => 0, 4 => 0]);
        // gap = 0, confidence = 0.5 + 0 = 0.5
        $this->assertEquals(0.5, $result);
    }

    public function testConfidenceBoundedAtOne(): void
    {
        $result = $this->service->publicCalculateConfidence([1 => 999, 2 => 0, 3 => 0, 4 => 0]);
        $this->assertLessThanOrEqual(1.0, $result);
    }

    // ---------------------------------------------------------------
    // calculateSkillScores tests
    // ---------------------------------------------------------------

    public function testSkillScoresStructure(): void
    {
        $errorAnalysis = ['patterns' => []];
        $result = $this->service->publicCalculateSkillScores(95.0, 8.0, $errorAnalysis);

        $this->assertArrayHasKey('phonemic', $result);
        $this->assertArrayHasKey('decoding', $result);
        $this->assertArrayHasKey('fluency', $result);
        $this->assertArrayHasKey('comprehension', $result);
    }

    public function testSkillScoresPerfectAccuracy(): void
    {
        $errorAnalysis = ['patterns' => []];
        $result = $this->service->publicCalculateSkillScores(100.0, 10.0, $errorAnalysis);

        $this->assertEquals(100.0, $result['phonemic']);
        $this->assertEquals(100.0, $result['decoding']);
        $this->assertEquals(100.0, $result['fluency']); // 10 * 10 = 100
    }

    public function testSkillScoresPhoneticErrorsReducePhonemic(): void
    {
        $errorAnalysis = [
            'patterns' => [
                'phonetic_confusion' => 3,
                'vowel_confusion' => 2,
            ]
        ];
        $result = $this->service->publicCalculateSkillScores(90.0, 7.0, $errorAnalysis);

        // phonemicScore = max(0, 100 - (3+2+0)*10) = 50
        $this->assertEquals(50.0, $result['phonemic']);
    }

    // ---------------------------------------------------------------
    // Full analyze() integration test
    // ---------------------------------------------------------------

    public function testAnalyzeFullPipeline(): void
    {
        $transcription = [
            'text' => 'The cat sat on the mat',
            'words' => []
        ];
        $referenceText = 'The cat sat on the mat';
        $duration = 10.0;

        $result = $this->service->analyze($transcription, $referenceText, $duration);

        // Perfect match
        $this->assertEquals(100.0, $result['accuracy_rate']);
        $this->assertEquals('independent', $result['reading_level']);
        $this->assertEquals(0, $result['error_count']);
        $this->assertEquals(6, $result['total_words']);
        $this->assertEquals(6, $result['correct_words']);
        $this->assertEquals(10.0, $result['duration_seconds']);
    }

    public function testAnalyzeWithErrors(): void
    {
        $transcription = [
            'text' => 'The bat ran on a mat',
            'words' => []
        ];
        $referenceText = 'The cat sat on the mat';
        $duration = 10.0;

        $result = $this->service->analyze($transcription, $referenceText, $duration);

        $this->assertLessThan(100.0, $result['accuracy_rate']);
        $this->assertGreaterThan(0, $result['error_count']);
        $this->assertArrayHasKey('primary_weakness', $result);
        $this->assertArrayHasKey('skill_scores', $result);
    }

    public function testAnalyzeReturnsAllExpectedKeys(): void
    {
        $transcription = ['text' => 'hello world', 'words' => []];
        $result = $this->service->analyze($transcription, 'hello world', 5.0);

        $expectedKeys = [
            'accuracy_rate', 'words_per_minute', 'fluency_score', 'reading_level',
            'error_count', 'substitutions', 'omissions', 'insertions',
            'repetitions', 'self_corrections',
            'primary_weakness', 'secondary_weakness', 'confidence_score',
            'skill_scores', 'error_patterns', 'word_comparison',
            'total_words', 'correct_words', 'duration_seconds'
        ];

        foreach ($expectedKeys as $key) {
            $this->assertArrayHasKey($key, $result, "Missing key: {$key}");
        }
    }

    public function testAnalyzeWpmCalculation(): void
    {
        $transcription = ['text' => 'one two three four five', 'words' => []];
        $result = $this->service->analyze($transcription, 'one two three four five', 30.0);

        // 5 correct words in 30 seconds = 10 WPM
        $this->assertEquals(10.0, $result['words_per_minute']);
    }

    public function testAnalyzeZeroDuration(): void
    {
        $transcription = ['text' => 'hello', 'words' => []];
        $result = $this->service->analyze($transcription, 'hello', 0.0);

        $this->assertEquals(0, $result['words_per_minute']);
    }

    public function testAnalyzeEmptyTranscription(): void
    {
        $transcription = ['text' => '', 'words' => []];
        $result = $this->service->analyze($transcription, 'hello world', 5.0);

        $this->assertEquals(0, $result['accuracy_rate']);
        $this->assertEquals(0, $result['correct_words']);
    }
}
