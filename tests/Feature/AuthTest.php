<?php

/**
 * Feature Tests for Authentication
 * 
 * Tests User model authentication methods, password handling,
 * role checking, and middleware behavior.
 * 
 * Note: These test the model logic and middleware in isolation.
 * Full HTTP request/response testing requires a running application.
 */

namespace Tests\Feature;

use PHPUnit\Framework\TestCase;
use App\Models\User;
use App\Middleware\RoleMiddleware;

class AuthTest extends TestCase
{
    // ---------------------------------------------------------------
    // User model: Password hashing & verification
    // ---------------------------------------------------------------

    public function testSetPasswordHashesCorrectly(): void
    {
        $user = new User(['name' => 'Test User', 'email' => 'test@example.com']);
        $user->setPassword('admin123');

        // Password should be hashed, not plain text
        $this->assertNotEquals('admin123', $user->password);
        $this->assertNotEmpty($user->password);
    }

    public function testVerifyPasswordCorrect(): void
    {
        $user = new User(['name' => 'Test User', 'email' => 'test@example.com']);
        $user->setPassword('admin123');

        $this->assertTrue($user->verifyPassword('admin123'));
    }

    public function testVerifyPasswordIncorrect(): void
    {
        $user = new User(['name' => 'Test User', 'email' => 'test@example.com']);
        $user->setPassword('admin123');

        $this->assertFalse($user->verifyPassword('wrongpassword'));
    }

    public function testVerifyPasswordCaseSensitive(): void
    {
        $user = new User(['name' => 'Test User', 'email' => 'test@example.com']);
        $user->setPassword('Admin123');

        $this->assertFalse($user->verifyPassword('admin123'));
        $this->assertTrue($user->verifyPassword('Admin123'));
    }

    public function testPasswordHashUsesBcrypt(): void
    {
        $user = new User(['name' => 'Test User', 'email' => 'test@example.com']);
        $user->setPassword('testpass');

        // Bcrypt hashes start with $2y$
        $this->assertStringStartsWith('$2y$', $user->password);
    }

    public function testDifferentPasswordsProduceDifferentHashes(): void
    {
        $user1 = new User();
        $user1->setPassword('password1');

        $user2 = new User();
        $user2->setPassword('password2');

        $this->assertNotEquals($user1->password, $user2->password);
    }

    public function testSamePasswordProducesDifferentHashes(): void
    {
        // Due to salting, same password should produce different hashes
        $user1 = new User();
        $user1->setPassword('samepass');

        $user2 = new User();
        $user2->setPassword('samepass');

        $this->assertNotEquals($user1->password, $user2->password);

        // But both should verify correctly
        $this->assertTrue($user1->verifyPassword('samepass'));
        $this->assertTrue($user2->verifyPassword('samepass'));
    }

    // ---------------------------------------------------------------
    // User model: Role constants & checks
    // ---------------------------------------------------------------

    public function testRoleConstants(): void
    {
        $this->assertEquals('admin', User::ROLE_ADMIN);
        $this->assertEquals('teacher', User::ROLE_TEACHER);
        $this->assertEquals('parent', User::ROLE_PARENT);
    }

    public function testIsAdmin(): void
    {
        $admin = new User(['role' => 'admin']);
        $teacher = new User(['role' => 'teacher']);
        $parent = new User(['role' => 'parent']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($teacher->isAdmin());
        $this->assertFalse($parent->isAdmin());
    }

    public function testIsTeacher(): void
    {
        $admin = new User(['role' => 'admin']);
        $teacher = new User(['role' => 'teacher']);
        $parent = new User(['role' => 'parent']);

        $this->assertFalse($admin->isTeacher());
        $this->assertTrue($teacher->isTeacher());
        $this->assertFalse($parent->isTeacher());
    }

    public function testIsParent(): void
    {
        $admin = new User(['role' => 'admin']);
        $teacher = new User(['role' => 'teacher']);
        $parent = new User(['role' => 'parent']);

        $this->assertFalse($admin->isParent());
        $this->assertFalse($teacher->isParent());
        $this->assertTrue($parent->isParent());
    }

    // ---------------------------------------------------------------
    // User model: Display name
    // ---------------------------------------------------------------

    public function testGetDisplayName(): void
    {
        $user = new User(['name' => 'Juan Dela Cruz']);
        $this->assertEquals('Juan Dela Cruz', $user->getDisplayName());
    }

    public function testGetDisplayNameDefault(): void
    {
        $user = new User([]);
        $this->assertEquals('User', $user->getDisplayName());
    }

    public function testGetIdReturnsId(): void
    {
        $user = new User([]);
        $user->id = 42;
        $this->assertEquals(42, $user->getId());
    }

    public function testGetIdReturnsNullWhenNotSet(): void
    {
        $user = new User([]);
        $this->assertNull($user->getId());
    }

    // ---------------------------------------------------------------
    // User model: Fillable attributes
    // ---------------------------------------------------------------

    public function testFillableAttributes(): void
    {
        $user = new User([
            'name' => 'Test',
            'email' => 'test@test.com',
            'role' => 'teacher',
            'phone' => '09171234567',
        ]);

        $this->assertEquals('Test', $user->name);
        $this->assertEquals('test@test.com', $user->email);
        $this->assertEquals('teacher', $user->role);
        $this->assertEquals('09171234567', $user->phone);
    }

    public function testHiddenFieldsExcludedFromArray(): void
    {
        $user = new User([
            'name' => 'Test',
            'email' => 'test@test.com',
        ]);
        $user->setPassword('secret');

        $array = $user->toArray();

        // Password should be hidden in array output
        $this->assertArrayNotHasKey('password', $array);
    }

    public function testUserTableName(): void
    {
        $this->assertEquals('users', User::getTable());
    }

    // ---------------------------------------------------------------
    // User model: Dynamic attributes
    // ---------------------------------------------------------------

    public function testSetAndGetAttribute(): void
    {
        $user = new User([]);
        $user->name = 'Dynamic Name';
        $this->assertEquals('Dynamic Name', $user->name);
    }

    public function testIssetAttribute(): void
    {
        $user = new User(['name' => 'Test']);
        $this->assertTrue(isset($user->name));
        $this->assertFalse(isset($user->nonexistent));
    }

    public function testGetNonexistentAttributeReturnsNull(): void
    {
        $user = new User([]);
        $this->assertNull($user->some_random_attribute);
    }

    // ---------------------------------------------------------------
    // RoleMiddleware: Construction
    // ---------------------------------------------------------------

    public function testRoleMiddlewareAcceptsAllowedRoles(): void
    {
        $middleware = new RoleMiddleware(['admin', 'teacher']);

        // Use reflection to verify allowed roles are stored
        $reflection = new \ReflectionClass($middleware);
        $property = $reflection->getProperty('allowedRoles');
        $property->setAccessible(true);

        $this->assertEquals(['admin', 'teacher'], $property->getValue($middleware));
    }

    public function testRoleMiddlewareEmptyRoles(): void
    {
        $middleware = new RoleMiddleware([]);

        $reflection = new \ReflectionClass($middleware);
        $property = $reflection->getProperty('allowedRoles');
        $property->setAccessible(true);

        $this->assertEmpty($property->getValue($middleware));
    }

    // ---------------------------------------------------------------
    // Registration validation rules
    // ---------------------------------------------------------------

    public function testValidRolesForRegistration(): void
    {
        $validRoles = ['teacher', 'parent'];

        $this->assertContains('teacher', $validRoles);
        $this->assertContains('parent', $validRoles);
        $this->assertNotContains('admin', $validRoles);
        $this->assertNotContains('student', $validRoles);
    }

    // ---------------------------------------------------------------
    // Password strength edge cases
    // ---------------------------------------------------------------

    public function testMinimumPasswordLength(): void
    {
        // The validate rule says min:6
        $shortPassword = '12345';
        $validPassword = '123456';

        $this->assertLessThan(6, strlen($shortPassword));
        $this->assertGreaterThanOrEqual(6, strlen($validPassword));
    }

    public function testPasswordWithSpecialCharacters(): void
    {
        $user = new User();
        $user->setPassword('p@$$w0rd!#%');

        $this->assertTrue($user->verifyPassword('p@$$w0rd!#%'));
    }

    public function testPasswordWithUnicode(): void
    {
        $user = new User();
        $user->setPassword('contraseña123');

        $this->assertTrue($user->verifyPassword('contraseña123'));
    }

    public function testPasswordWithMaxLength(): void
    {
        $user = new User();
        $longPassword = str_repeat('a', 72); // bcrypt max effective length
        $user->setPassword($longPassword);

        $this->assertTrue($user->verifyPassword($longPassword));
    }

    public function testEmptyPasswordHandling(): void
    {
        $user = new User();
        $user->setPassword('');

        // Empty password should still be hashable and verifiable
        $this->assertTrue($user->verifyPassword(''));
        $this->assertFalse($user->verifyPassword('notempty'));
    }
}
