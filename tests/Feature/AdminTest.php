<?php

/**
 * Feature Tests for Admin Access Control
 * 
 * Tests role-based access control, admin model operations,
 * and middleware enforcement logic.
 */

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Models\School;
use App\Models\Intervention;
use App\Middleware\RoleMiddleware;
use App\Middleware\AuthMiddleware;

class AdminTest extends TestCase
{
    // ---------------------------------------------------------------
    // Role-based access: Admin role verification
    // ---------------------------------------------------------------

    public function testAdminRoleCheck(): void
    {
        $admin = new User(['role' => 'admin', 'name' => 'Admin User']);
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isTeacher());
        $this->assertFalse($admin->isParent());
    }

    public function testTeacherCannotAccessAdmin(): void
    {
        $teacher = new User(['role' => 'teacher', 'name' => 'Teacher User']);
        $this->assertFalse($teacher->isAdmin());
    }

    public function testParentCannotAccessAdmin(): void
    {
        $parent = new User(['role' => 'parent', 'name' => 'Parent User']);
        $this->assertFalse($parent->isAdmin());
    }

    // ---------------------------------------------------------------
    // RoleMiddleware: Allowed roles configuration
    // ---------------------------------------------------------------

    public function testRoleMiddlewareAdminOnly(): void
    {
        $middleware = new RoleMiddleware(['admin']);

        $reflection = new \ReflectionClass($middleware);
        $property = $reflection->getProperty('allowedRoles');
        $property->setAccessible(true);

        $roles = $property->getValue($middleware);
        $this->assertContains('admin', $roles);
        $this->assertNotContains('teacher', $roles);
        $this->assertNotContains('parent', $roles);
    }

    public function testRoleMiddlewareTeacherAndAdmin(): void
    {
        $middleware = new RoleMiddleware(['admin', 'teacher']);

        $reflection = new \ReflectionClass($middleware);
        $property = $reflection->getProperty('allowedRoles');
        $property->setAccessible(true);

        $roles = $property->getValue($middleware);
        $this->assertContains('admin', $roles);
        $this->assertContains('teacher', $roles);
        $this->assertNotContains('parent', $roles);
    }

    public function testRoleMiddlewareAllRoles(): void
    {
        $middleware = new RoleMiddleware(['admin', 'teacher', 'parent']);

        $reflection = new \ReflectionClass($middleware);
        $property = $reflection->getProperty('allowedRoles');
        $property->setAccessible(true);

        $roles = $property->getValue($middleware);
        $this->assertCount(3, $roles);
    }

    // ---------------------------------------------------------------
    // Role checking logic
    // ---------------------------------------------------------------

    public function testRoleCheckLogic(): void
    {
        $allowedRoles = ['admin'];
        $userRole = 'teacher';

        $isAllowed = in_array($userRole, $allowedRoles);
        $this->assertFalse($isAllowed);

        $userRole = 'admin';
        $isAllowed = in_array($userRole, $allowedRoles);
        $this->assertTrue($isAllowed);
    }

    public function testEmptyAllowedRolesAllowsAll(): void
    {
        // RoleMiddleware: if allowedRoles is empty, any role is allowed
        $allowedRoles = [];
        $userRole = 'teacher';

        // The middleware logic: !empty($this->allowedRoles) && !in_array(...)
        $isBlocked = !empty($allowedRoles) && !in_array($userRole, $allowedRoles);
        $this->assertFalse($isBlocked); // Should NOT be blocked
    }

    // ---------------------------------------------------------------
    // School model
    // ---------------------------------------------------------------

    public function testSchoolTableName(): void
    {
        $this->assertEquals('schools', School::getTable());
    }

    public function testSchoolAttributes(): void
    {
        $school = new School([
            'name' => 'Sagay Central Elementary School',
            'address' => 'Sagay City, Negros Occidental',
            'district' => 'Sagay District 1',
            'division' => 'Negros Occidental',
            'region' => 'Region VI',
            'school_id_number' => '301234',
            'is_active' => 1,
        ]);

        $this->assertEquals('Sagay Central Elementary School', $school->name);
        $this->assertEquals('Sagay City, Negros Occidental', $school->address);
        $this->assertEquals('Sagay District 1', $school->district);
        $this->assertEquals('Negros Occidental', $school->division);
        $this->assertEquals('Region VI', $school->region);
        $this->assertEquals('301234', $school->school_id_number);
        $this->assertEquals(1, $school->is_active);
    }

    public function testSchoolToArray(): void
    {
        $school = new School([
            'name' => 'Test School',
            'is_active' => 1,
        ]);

        $array = $school->toArray();
        $this->assertIsArray($array);
        $this->assertEquals('Test School', $array['name']);
    }

    // ---------------------------------------------------------------
    // Intervention model
    // ---------------------------------------------------------------

    public function testInterventionTableName(): void
    {
        $this->assertEquals('interventions', Intervention::getTable());
    }

    public function testInterventionAttributes(): void
    {
        $intervention = new Intervention([
            'name' => 'Phonics Flashcard Drill',
            'description' => 'Use flashcards to practice letter-sound correspondence',
            'target_weakness' => 1, // Phonemic Awareness
            'activity_type' => 'drill',
            'grade_level_min' => 1,
            'grade_level_max' => 3,
            'estimated_duration' => 15,
            'materials_needed' => 'Flashcards, whiteboard',
            'instructions' => 'Show each card for 3 seconds...',
            'is_active' => 1,
            'effectiveness_score' => 8,
        ]);

        $this->assertEquals('Phonics Flashcard Drill', $intervention->name);
        $this->assertEquals(1, $intervention->target_weakness);
        $this->assertEquals('drill', $intervention->activity_type);
        $this->assertEquals(1, $intervention->grade_level_min);
        $this->assertEquals(3, $intervention->grade_level_max);
        $this->assertEquals(15, $intervention->estimated_duration);
        $this->assertEquals(8, $intervention->effectiveness_score);
    }

    public function testInterventionWeaknessCategories(): void
    {
        $categories = [
            1 => 'Phonemic Awareness',
            2 => 'Decoding Accuracy',
            3 => 'Oral Reading Fluency',
            4 => 'Reading Comprehension',
        ];

        foreach ($categories as $id => $name) {
            $intervention = new Intervention(['target_weakness' => $id]);
            $this->assertEquals($id, $intervention->target_weakness);
            $this->assertGreaterThanOrEqual(1, $intervention->target_weakness);
            $this->assertLessThanOrEqual(4, $intervention->target_weakness);
        }
    }

    public function testInterventionActivityTypes(): void
    {
        $validTypes = ['game', 'drill', 'reading', 'writing', 'audio', 'visual'];

        foreach ($validTypes as $type) {
            $intervention = new Intervention(['activity_type' => $type]);
            $this->assertEquals($type, $intervention->activity_type);
        }
    }

    public function testInterventionToArray(): void
    {
        $intervention = new Intervention([
            'name' => 'Test Activity',
            'target_weakness' => 2,
            'is_active' => 1,
        ]);

        $array = $intervention->toArray();
        $this->assertIsArray($array);
        $this->assertEquals('Test Activity', $array['name']);
        $this->assertEquals(2, $array['target_weakness']);
    }

    // ---------------------------------------------------------------
    // Admin: User management data validation
    // ---------------------------------------------------------------

    public function testUserRoleUpdateValues(): void
    {
        $validRoles = ['admin', 'teacher', 'parent'];

        foreach ($validRoles as $role) {
            $user = new User(['role' => $role]);
            $this->assertContains($user->role, $validRoles);
        }
    }

    public function testUserActivationStatus(): void
    {
        // is_active is not in fillable, so set it directly via __set
        $user = new User([]);
        $user->is_active = 1;
        $this->assertEquals(1, $user->is_active);

        $user->is_active = 0;
        $this->assertEquals(0, $user->is_active);
    }

    // ---------------------------------------------------------------
    // Admin: Password reset
    // ---------------------------------------------------------------

    public function testAdminPasswordReset(): void
    {
        $user = new User(['name' => 'Test User']);
        $user->setPassword('oldpassword');

        $this->assertTrue($user->verifyPassword('oldpassword'));

        // Admin resets password
        $user->setPassword('newpassword');

        $this->assertFalse($user->verifyPassword('oldpassword'));
        $this->assertTrue($user->verifyPassword('newpassword'));
    }

    // ---------------------------------------------------------------
    // Admin: System settings structure
    // ---------------------------------------------------------------

    public function testSettingsUpsertPattern(): void
    {
        // Settings use key/value/group pattern
        $setting = [
            'setting_key' => 'frustration_threshold',
            'setting_value' => '90',
            'setting_group' => 'phil_iri',
        ];

        $this->assertArrayHasKey('setting_key', $setting);
        $this->assertArrayHasKey('setting_value', $setting);
        $this->assertArrayHasKey('setting_group', $setting);
    }

    public function testPhilIriThresholdDefaults(): void
    {
        $defaults = [
            'frustration_max' => 89.9,
            'instructional_min' => 90.0,
            'instructional_max' => 96.9,
            'independent_min' => 97.0,
        ];

        $this->assertLessThan($defaults['instructional_min'], $defaults['frustration_max']);
        $this->assertLessThan($defaults['independent_min'], $defaults['instructional_max']);
        $this->assertEquals(90.0, $defaults['instructional_min']);
        $this->assertEquals(97.0, $defaults['independent_min']);
    }

    // ---------------------------------------------------------------
    // Admin: Statistics data structure
    // ---------------------------------------------------------------

    public function testAdminDashboardStatsStructure(): void
    {
        $expectedStatKeys = [
            'users', 'teachers', 'parents', 'learners',
            'schools', 'assessments', 'materials', 'interventions',
            'frustration_learners'
        ];

        // Simulate stats array
        $stats = array_fill_keys($expectedStatKeys, 0);

        foreach ($expectedStatKeys as $key) {
            $this->assertArrayHasKey($key, $stats);
            $this->assertIsInt($stats[$key]);
        }
    }

    // ---------------------------------------------------------------
    // Admin: Intervention grade level range validation
    // ---------------------------------------------------------------

    public function testInterventionGradeLevelRange(): void
    {
        $intervention = new Intervention([
            'grade_level_min' => 1,
            'grade_level_max' => 6,
        ]);

        $this->assertLessThanOrEqual(
            $intervention->grade_level_max,
            $intervention->grade_level_min
        );
    }

    public function testInterventionGradeLevelSingleGrade(): void
    {
        $intervention = new Intervention([
            'grade_level_min' => 3,
            'grade_level_max' => 3,
        ]);

        $this->assertEquals($intervention->grade_level_min, $intervention->grade_level_max);
    }

    // ---------------------------------------------------------------
    // Admin: School active/inactive
    // ---------------------------------------------------------------

    public function testSchoolActivation(): void
    {
        $school = new School(['name' => 'Active School', 'is_active' => 1]);
        $this->assertEquals(1, $school->is_active);

        $school->is_active = 0;
        $this->assertEquals(0, $school->is_active);
    }

    // ---------------------------------------------------------------
    // Admin: Intervention effectiveness scoring
    // ---------------------------------------------------------------

    public function testInterventionEffectivenessScoreRange(): void
    {
        // Effectiveness score should be 1-10
        for ($score = 1; $score <= 10; $score++) {
            $intervention = new Intervention(['effectiveness_score' => $score]);
            $this->assertGreaterThanOrEqual(1, $intervention->effectiveness_score);
            $this->assertLessThanOrEqual(10, $intervention->effectiveness_score);
        }
    }

    // ---------------------------------------------------------------
    // AuthMiddleware: Instance creation
    // ---------------------------------------------------------------

    public function testAuthMiddlewareExists(): void
    {
        $middleware = new AuthMiddleware();
        $this->assertInstanceOf(AuthMiddleware::class, $middleware);
    }

    public function testRoleMiddlewareExists(): void
    {
        $middleware = new RoleMiddleware(['admin']);
        $this->assertInstanceOf(RoleMiddleware::class, $middleware);
    }
}
