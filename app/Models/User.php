<?php

/**
 * User Model
 * 
 * Represents teachers, parents, and administrators.
 */

namespace App\Models;

use Core\Model;
use Core\UserInterface;

class User extends Model implements UserInterface
{
    protected static string $table = 'users';
    
    protected array $fillable = [
        'name',
        'email',
        'password',
        'role',
        'school_id',
        'phone',
        'avatar',
        'email_verified_at',
        'remember_token'
    ];
    
    protected array $hidden = ['password', 'remember_token'];

    // Role constants
    const ROLE_ADMIN = 'admin';
    const ROLE_TEACHER = 'teacher';
    const ROLE_PARENT = 'parent';

    /**
     * Get user ID (required by UserInterface)
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get display name (required by UserInterface)
     */
    public function getDisplayName(): string
    {
        return $this->name ?? 'User';
    }

    /**
     * Hash password before saving
     */
    public function setPassword(string $password): void
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    /**
     * Find user by email
     */
    public static function findByEmail(string $email): ?self
    {
        return self::findOne(['email' => $email]);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if user is teacher
     */
    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    /**
     * Check if user is parent
     */
    public function isParent(): bool
    {
        return $this->role === self::ROLE_PARENT;
    }

    /**
     * Get learners associated with this user
     */
    public function getLearners(): array
    {
        $db = \Core\Application::$app->db;
        
        $sql = "SELECT l.* FROM learners l
                JOIN learner_user lu ON l.id = lu.learner_id
                WHERE lu.user_id = ?
                ORDER BY l.last_name, l.first_name";
        
        $results = $db->fetchAll($sql, [$this->id]);
        
        return array_map(function($row) {
            $learner = new Learner($row);
            $learner->exists = true;
            return $learner;
        }, $results);
    }

    /**
     * Get the school this user belongs to
     */
    public function getSchool(): ?School
    {
        if (!$this->school_id) {
            return null;
        }
        return School::find($this->school_id);
    }

    /**
     * Get recent assessments conducted by this user
     */
    public function getRecentAssessments(int $limit = 10): array
    {
        return Assessment::where('assessor_id', $this->id)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->get();
    }

    /**
     * Create a remember token for "remember me" functionality
     */
    public function createRememberToken(): string
    {
        $token = bin2hex(random_bytes(32));
        $this->remember_token = hash('sha256', $token);
        $this->save();
        return $token;
    }

    /**
     * Find user by remember token
     */
    public static function findByRememberToken(string $token): ?self
    {
        $hashedToken = hash('sha256', $token);
        return self::findOne(['remember_token' => $hashedToken]);
    }

    /**
     * Create password reset token
     */
    public function createPasswordResetToken(): string
    {
        $token = bin2hex(random_bytes(32));
        
        $db = \Core\Application::$app->db;
        
        // Delete existing tokens for this user
        $db->delete('password_resets', ['email' => $this->email]);
        
        // Create new token
        $db->insert('password_resets', [
            'email' => $this->email,
            'token' => hash('sha256', $token),
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        return $token;
    }

    /**
     * Find user by password reset token
     */
    public static function findByPasswordResetToken(string $token): ?self
    {
        $db = \Core\Application::$app->db;
        $hashedToken = hash('sha256', $token);
        
        $result = $db->fetchOne(
            "SELECT email FROM password_resets 
             WHERE token = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)",
            [$hashedToken]
        );
        
        if ($result) {
            return self::findByEmail($result['email']);
        }
        
        return null;
    }

    /**
     * Get user statistics for dashboard
     */
    public function getStats(): array
    {
        $learners = $this->getLearners();
        $learnerIds = array_map(fn($l) => $l->id, $learners);
        
        if (empty($learnerIds)) {
            return [
                'total_learners' => 0,
                'total_assessments' => 0,
                'pending_interventions' => 0,
                'this_month_assessments' => 0
            ];
        }
        
        $db = \Core\Application::$app->db;
        $placeholders = implode(',', array_fill(0, count($learnerIds), '?'));
        
        $totalAssessments = $db->fetchColumn(
            "SELECT COUNT(*) FROM assessments WHERE learner_id IN ({$placeholders})",
            $learnerIds
        );
        
        $pendingInterventions = $db->fetchColumn(
            "SELECT COUNT(*) FROM intervention_logs 
             WHERE learner_id IN ({$placeholders}) AND status = 'pending'",
            $learnerIds
        );
        
        $thisMonthAssessments = $db->fetchColumn(
            "SELECT COUNT(*) FROM assessments 
             WHERE learner_id IN ({$placeholders}) 
             AND MONTH(created_at) = MONTH(CURRENT_DATE())
             AND YEAR(created_at) = YEAR(CURRENT_DATE())",
            $learnerIds
        );
        
        return [
            'total_learners' => count($learners),
            'total_assessments' => (int) $totalAssessments,
            'pending_interventions' => (int) $pendingInterventions,
            'this_month_assessments' => (int) $thisMonthAssessments
        ];
    }
}
