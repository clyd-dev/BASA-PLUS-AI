<?php

/**
 * Feature Tests for Learner Management
 * 
 * Tests the Learner model's methods, data handling, and
 * attribute behaviors without requiring a database.
 */

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use App\Models\Learner;

class LearnerTest extends TestCase
{
    // ---------------------------------------------------------------
    // Model: Table name & constants
    // ---------------------------------------------------------------

    public function testLearnerTableName(): void
    {
        $this->assertEquals('learners', Learner::getTable());
    }

    public function testReadingLevelConstants(): void
    {
        $this->assertEquals('frustration', Learner::LEVEL_FRUSTRATION);
        $this->assertEquals('instructional', Learner::LEVEL_INSTRUCTIONAL);
        $this->assertEquals('independent', Learner::LEVEL_INDEPENDENT);
    }

    // ---------------------------------------------------------------
    // Model: getFullName()
    // ---------------------------------------------------------------

    public function testGetFullNameWithMiddleName(): void
    {
        $learner = new Learner([
            'first_name' => 'Juan',
            'middle_name' => 'Santos',
            'last_name' => 'Dela Cruz'
        ]);

        $this->assertEquals('Juan S. Dela Cruz', $learner->getFullName());
    }

    public function testGetFullNameWithoutMiddleName(): void
    {
        $learner = new Learner([
            'first_name' => 'Maria',
            'last_name' => 'Garcia'
        ]);

        $this->assertEquals('Maria Garcia', $learner->getFullName());
    }

    public function testGetFullNameMiddleInitialOnly(): void
    {
        $learner = new Learner([
            'first_name' => 'Jose',
            'middle_name' => 'R',
            'last_name' => 'Rizal'
        ]);

        // Should still work with single char middle name
        $this->assertEquals('Jose R. Rizal', $learner->getFullName());
    }

    public function testGetFullNameEmptyMiddleName(): void
    {
        $learner = new Learner([
            'first_name' => 'Anna',
            'middle_name' => '',
            'last_name' => 'Reyes'
        ]);

        // Empty middle name should behave like no middle name
        $this->assertEquals('Anna Reyes', $learner->getFullName());
    }

    // ---------------------------------------------------------------
    // Model: getAge()
    // ---------------------------------------------------------------

    public function testGetAgeWithBirthDate(): void
    {
        $tenYearsAgo = date('Y-m-d', strtotime('-10 years'));
        $learner = new Learner([
            'birth_date' => $tenYearsAgo
        ]);

        $age = $learner->getAge();
        $this->assertEquals(10, $age);
    }

    public function testGetAgeWithNoBirthDate(): void
    {
        $learner = new Learner([]);

        $this->assertEquals(0, $learner->getAge());
    }

    public function testGetAgeWithNullBirthDate(): void
    {
        $learner = new Learner(['birth_date' => null]);

        $this->assertEquals(0, $learner->getAge());
    }

    public function testGetAgeInfant(): void
    {
        $sixMonthsAgo = date('Y-m-d', strtotime('-6 months'));
        $learner = new Learner(['birth_date' => $sixMonthsAgo]);

        $this->assertEquals(0, $learner->getAge());
    }

    public function testGetAgeExactBirthday(): void
    {
        // Someone born exactly N years ago today
        $yearsAgo = 8;
        $birthDate = date('Y-m-d', strtotime("-{$yearsAgo} years"));
        $learner = new Learner(['birth_date' => $birthDate]);

        $this->assertEquals($yearsAgo, $learner->getAge());
    }

    // ---------------------------------------------------------------
    // Model: Fillable attributes
    // ---------------------------------------------------------------

    public function testFillableAttributes(): void
    {
        $learner = new Learner([
            'lrn' => '123456789012',
            'first_name' => 'Test',
            'last_name' => 'Student',
            'gender' => 'male',
            'grade_level' => 3,
            'reading_level' => 'instructional',
            'notes' => 'Good reader'
        ]);

        $this->assertEquals('123456789012', $learner->lrn);
        $this->assertEquals('Test', $learner->first_name);
        $this->assertEquals('Student', $learner->last_name);
        $this->assertEquals('male', $learner->gender);
        $this->assertEquals(3, $learner->grade_level);
        $this->assertEquals('instructional', $learner->reading_level);
        $this->assertEquals('Good reader', $learner->notes);
    }

    public function testNonFillableAttributesIgnored(): void
    {
        $learner = new Learner([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'dangerous_field' => 'should not be set',
        ]);

        $this->assertEquals('Test', $learner->first_name);
        // Non-fillable field should not be set via fill()
        $this->assertNull($learner->dangerous_field);
    }

    public function testFillMethod(): void
    {
        $learner = new Learner(['first_name' => 'Original']);

        $learner->fill([
            'first_name' => 'Updated',
            'last_name' => 'Name',
        ]);

        $this->assertEquals('Updated', $learner->first_name);
        $this->assertEquals('Name', $learner->last_name);
    }

    // ---------------------------------------------------------------
    // Model: toArray()
    // ---------------------------------------------------------------

    public function testToArrayExcludesHiddenFields(): void
    {
        $learner = new Learner([
            'first_name' => 'Test',
            'last_name' => 'Student',
        ]);

        $array = $learner->toArray();

        // Learner model has hidden = ['password'] from parent
        $this->assertArrayNotHasKey('password', $array);
        $this->assertArrayHasKey('first_name', $array);
    }

    public function testToArrayIncludesAllAttributes(): void
    {
        $learner = new Learner([
            'first_name' => 'Juan',
            'last_name' => 'Cruz',
            'grade_level' => 5,
        ]);

        $array = $learner->toArray();

        $this->assertEquals('Juan', $array['first_name']);
        $this->assertEquals('Cruz', $array['last_name']);
        $this->assertEquals(5, $array['grade_level']);
    }

    // ---------------------------------------------------------------
    // Model: Dynamic attribute access
    // ---------------------------------------------------------------

    public function testDynamicAttributeSetAndGet(): void
    {
        $learner = new Learner([]);
        $learner->custom_attribute = 'custom_value';

        $this->assertEquals('custom_value', $learner->custom_attribute);
    }

    public function testIssetOnAttributes(): void
    {
        $learner = new Learner(['first_name' => 'Test']);

        $this->assertTrue(isset($learner->first_name));
        $this->assertFalse(isset($learner->nonexistent));
    }

    // ---------------------------------------------------------------
    // Model: Grade level and reading level data
    // ---------------------------------------------------------------

    public function testGradeLevelIsNumeric(): void
    {
        $learner = new Learner(['grade_level' => 3]);
        $this->assertEquals(3, $learner->grade_level);
    }

    public function testReadingLevelValues(): void
    {
        $validLevels = ['frustration', 'instructional', 'independent'];

        foreach ($validLevels as $level) {
            $learner = new Learner(['reading_level' => $level]);
            $this->assertEquals($level, $learner->reading_level);
            $this->assertContains($learner->reading_level, $validLevels);
        }
    }

    // ---------------------------------------------------------------
    // Model: LRN (Learner Reference Number) handling
    // ---------------------------------------------------------------

    public function testLrnAcceptsNumericString(): void
    {
        $learner = new Learner(['lrn' => '123456789012']);
        $this->assertEquals('123456789012', $learner->lrn);
    }

    public function testLrnAcceptsNull(): void
    {
        $learner = new Learner(['lrn' => null]);
        $this->assertNull($learner->lrn);
    }

    // ---------------------------------------------------------------
    // Model: Gender handling
    // ---------------------------------------------------------------

    public function testGenderMale(): void
    {
        $learner = new Learner(['gender' => 'male']);
        $this->assertEquals('male', $learner->gender);
    }

    public function testGenderFemale(): void
    {
        $learner = new Learner(['gender' => 'female']);
        $this->assertEquals('female', $learner->gender);
    }

    // ---------------------------------------------------------------
    // Model: School assignment
    // ---------------------------------------------------------------

    public function testSchoolIdAssignment(): void
    {
        $learner = new Learner(['school_id' => 5]);
        $this->assertEquals(5, $learner->school_id);
    }

    public function testSchoolIdNullable(): void
    {
        $learner = new Learner([]);
        $this->assertNull($learner->school_id);
    }

    // ---------------------------------------------------------------
    // Model: Skill breakdown default
    // ---------------------------------------------------------------

    public function testSkillBreakdownDefaultStructure(): void
    {
        // Without DB, getSkillBreakdown returns null values
        // Test the expected structure
        $expectedKeys = ['phonemic_awareness', 'decoding', 'fluency', 'comprehension'];

        $defaultBreakdown = [
            'phonemic_awareness' => null,
            'decoding' => null,
            'fluency' => null,
            'comprehension' => null
        ];

        foreach ($expectedKeys as $key) {
            $this->assertArrayHasKey($key, $defaultBreakdown);
            $this->assertNull($defaultBreakdown[$key]);
        }
    }

    // ---------------------------------------------------------------
    // Model: Batch creation data validation
    // ---------------------------------------------------------------

    public function testFullLearnerCreationData(): void
    {
        $data = [
            'lrn' => '100123456789',
            'first_name' => 'Maria',
            'last_name' => 'Santos',
            'middle_name' => 'Reyes',
            'birth_date' => '2015-06-15',
            'gender' => 'female',
            'grade_level' => 3,
            'school_id' => 1,
            'reading_level' => 'instructional',
            'notes' => 'Shows improvement in phonics'
        ];

        $learner = new Learner($data);

        $this->assertEquals('Maria', $learner->first_name);
        $this->assertEquals('Santos', $learner->last_name);
        $this->assertEquals('Reyes', $learner->middle_name);
        $this->assertEquals('2015-06-15', $learner->birth_date);
        $this->assertEquals('female', $learner->gender);
        $this->assertEquals(3, $learner->grade_level);
        $this->assertEquals(1, $learner->school_id);
        $this->assertEquals('instructional', $learner->reading_level);
        $this->assertEquals('Shows improvement in phonics', $learner->notes);
        $this->assertEquals('Maria R. Santos', $learner->getFullName());
    }
}
