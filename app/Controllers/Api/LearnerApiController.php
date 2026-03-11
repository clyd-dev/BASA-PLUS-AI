<?php

/**
 * LearnerApiController
 * 
 * API endpoints for learner management.
 */

namespace App\Controllers\Api;

use Core\Controller;
use App\Models\Learner;
use App\Models\User;

class LearnerApiController extends Controller
{
    /**
     * List learners for authenticated user
     */
    public function index(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $learners = $user->getLearners();

        $data = array_map(function ($learner) {
            return $this->formatLearner($learner);
        }, $learners);

        return $this->success(['learners' => $data]);
    }

    /**
     * Create a new learner
     */
    public function store(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $errors = $this->validateApi([
            'first_name' => 'required|min:2',
            'last_name' => 'required|min:2',
            'grade_level' => 'required|numeric'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $learner = Learner::create([
            'first_name' => $this->input('first_name'),
            'last_name' => $this->input('last_name'),
            'middle_name' => $this->input('middle_name'),
            'grade_level' => (int) $this->input('grade_level'),
            'gender' => $this->input('gender'),
            'birth_date' => $this->input('birth_date'),
            'lrn' => $this->input('lrn'),
            'mother_tongue' => $this->input('mother_tongue'),
            'school_id' => $this->input('school_id', $user->school_id),
            'class_id' => $this->input('class_id'),
            'teacher_id' => $user->role === 'teacher' ? $user->id : null,
            'parent_id' => $user->role === 'parent' ? $user->id : null,
            'reading_level' => null,
            'is_active' => 1
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Learner created successfully',
            'data' => ['learner' => $this->formatLearner($learner)]
        ], 201);
    }

    /**
     * Show learner details
     */
    public function show(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $learner = Learner::find($id);
        if (!$learner) {
            return $this->error('Learner not found', 404);
        }

        return $this->success([
            'learner' => $this->formatLearner($learner),
            'stats' => $learner->getStats()
        ]);
    }

    /**
     * Update learner
     */
    public function update(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $learner = Learner::find($id);
        if (!$learner) {
            return $this->error('Learner not found', 404);
        }

        $errors = $this->validateApi([
            'first_name' => 'required|min:2',
            'last_name' => 'required|min:2',
            'grade_level' => 'required|numeric'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

        $learner->fill([
            'first_name' => $this->input('first_name'),
            'last_name' => $this->input('last_name'),
            'middle_name' => $this->input('middle_name'),
            'grade_level' => (int) $this->input('grade_level'),
            'gender' => $this->input('gender'),
            'birth_date' => $this->input('birth_date'),
            'lrn' => $this->input('lrn'),
            'mother_tongue' => $this->input('mother_tongue')
        ]);
        $learner->save();

        return $this->success([
            'learner' => $this->formatLearner($learner)
        ], 'Learner updated successfully');
    }

    /**
     * Delete (deactivate) learner
     */
    public function destroy(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $learner = Learner::find($id);
        if (!$learner) {
            return $this->error('Learner not found', 404);
        }

        $learner->is_active = 0;
        $learner->save();

        return $this->success([], 'Learner deactivated successfully');
    }

    /**
     * Get learner progress data
     */
    public function progress(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $learner = Learner::find($id);
        if (!$learner) {
            return $this->error('Learner not found', 404);
        }

        return $this->success([
            'learner_id' => $learner->id,
            'progress' => $learner->getProgressData(),
            'skill_breakdown' => $learner->getSkillBreakdown(),
            'stats' => $learner->getStats()
        ]);
    }

    /**
     * Get learner's assessments
     */
    public function assessments(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $learner = Learner::find($id);
        if (!$learner) {
            return $this->error('Learner not found', 404);
        }

        $results = $learner->getAssessmentResults();

        return $this->success([
            'learner_id' => $learner->id,
            'assessments' => $results
        ]);
    }

    /**
     * Format learner for API response
     */
    private function formatLearner($learner): array
    {
        return [
            'id' => $learner->id,
            'first_name' => $learner->first_name,
            'last_name' => $learner->last_name,
            'middle_name' => $learner->middle_name,
            'full_name' => $learner->getFullName(),
            'grade_level' => $learner->grade_level,
            'grade_level_name' => $learner->getGradeLevelName(),
            'gender' => $learner->gender,
            'birth_date' => $learner->birth_date,
            'age' => $learner->getAge(),
            'lrn' => $learner->lrn,
            'mother_tongue' => $learner->mother_tongue,
            'reading_level' => $learner->reading_level,
            'created_at' => $learner->created_at
        ];
    }

    /**
     * Get authenticated user from Bearer token
     */
    protected function getApiUser(): ?User
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/Bearer\s+(.+)$/i', $header, $matches)) {
            $tokenHash = hash('sha256', $matches[1]);
            return User::where('api_token', $tokenHash)->first();
        }
        return null;
    }
}
