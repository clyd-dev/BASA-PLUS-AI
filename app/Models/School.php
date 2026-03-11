<?php

/**
 * School Model
 * 
 * Represents schools in the Sagay City division.
 */

namespace App\Models;

use Core\Model;

class School extends Model
{
    protected static string $table = 'schools';
    
    protected array $fillable = [
        'name',
        'school_id_number',
        'address',
        'district',
        'division',
        'region',
        'contact_number',
        'email',
        'principal_name',
        'is_active'
    ];

    /**
     * Get all active schools
     */
    public static function getActive(): array
    {
        return self::where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->get();
    }

    /**
     * Get users (teachers/admin) belonging to this school
     */
    public function getUsers(): array
    {
        return User::where('school_id', $this->id)
            ->orderBy('name', 'ASC')
            ->get();
    }

    /**
     * Get teachers belonging to this school
     */
    public function getTeachers(): array
    {
        return User::where('school_id', $this->id)
            ->where('role', 'teacher')
            ->orderBy('name', 'ASC')
            ->get();
    }

    /**
     * Get learners belonging to this school
     */
    public function getLearners(): array
    {
        return Learner::where('school_id', $this->id)
            ->orderBy('last_name', 'ASC')
            ->get();
    }

    /**
     * Count learners
     */
    public function getLearnerCount(): int
    {
        return Learner::count(['school_id' => $this->id]);
    }

    /**
     * Count teachers
     */
    public function getTeacherCount(): int
    {
        return User::count(['school_id' => $this->id, 'role' => 'teacher']);
    }

    /**
     * Get school statistics
     */
    public function getStats(): array
    {
        $db = \Core\Application::$app->db;

        $learnerCount = $this->getLearnerCount();
        $teacherCount = $this->getTeacherCount();

        $assessmentCount = $db->fetchColumn(
            "SELECT COUNT(*) FROM assessments a
             JOIN learners l ON l.id = a.learner_id
             WHERE l.school_id = ?",
            [$this->id]
        );

        $frustrationCount = $db->fetchColumn(
            "SELECT COUNT(*) FROM learners 
             WHERE school_id = ? AND reading_level = 'frustration'",
            [$this->id]
        );

        return [
            'learners' => (int) $learnerCount,
            'teachers' => (int) $teacherCount,
            'assessments' => (int) $assessmentCount,
            'frustration_learners' => (int) $frustrationCount
        ];
    }

    /**
     * Get display name with district
     */
    public function getFullName(): string
    {
        return $this->name . ($this->district ? ' - ' . $this->district : '');
    }
}
