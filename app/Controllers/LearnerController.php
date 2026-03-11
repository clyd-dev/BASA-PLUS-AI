<?php

/**
 * LearnerController
 * 
 * Handles learner CRUD operations and progress viewing.
 */

namespace App\Controllers;

use Core\Controller;
use Core\Application;
use App\Models\Learner;
use App\Models\Assessment;

class LearnerController extends Controller
{
    /**
     * List all learners for current user
     */
    public function index(): string
    {
        $this->requireAuth();

        $user = $this->user();
        $learners = $user->getLearners();

        return $this->render('learners.index', [
            'pageTitle' => 'Learners',
            'learners' => $learners
        ]);
    }

    /**
     * Show create learner form
     */
    public function create(): string
    {
        $this->requireAuth();

        return $this->render('learners.create', [
            'pageTitle' => 'Add Learner',
            'gradeLevels' => config('app.grade_levels', [])
        ]);
    }

    /**
     * Store new learner
     */
    public function store(): void
    {
        $this->requireAuth();

        $this->validate([
            'first_name' => 'required|min:2',
            'last_name' => 'required|min:2',
            'grade_level' => 'required|numeric'
        ]);

        $learner = Learner::create([
            'lrn' => $this->input('lrn') ?: null,
            'first_name' => $this->input('first_name'),
            'last_name' => $this->input('last_name'),
            'middle_name' => $this->input('middle_name'),
            'birth_date' => $this->input('birth_date') ?: null,
            'gender' => $this->input('gender'),
            'grade_level' => (int) $this->input('grade_level'),
            'school_id' => $this->user()->school_id,
            'mother_tongue' => $this->input('mother_tongue', 'Hiligaynon'),
            'notes' => $this->input('notes')
        ]);

        // Link learner to current user
        $relationship = $this->user()->isTeacher() ? 'teacher' : 'parent';
        $learner->attachUser($this->user()->getId(), $relationship);

        $this->flash('success', 'Learner "' . $learner->getFullName() . '" has been added.');
        $this->redirect('/learners/' . $learner->id);
    }

    /**
     * Show learner profile
     */
    public function show(string $id): string
    {
        $this->requireAuth();

        $learner = Learner::find($id);
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/learners');
            return '';
        }

        $assessments = $learner->getAssessments(10);
        $stats = $learner->getStats();
        $pendingInterventions = $learner->getPendingInterventions();
        $skillBreakdown = $learner->getSkillBreakdown();

        return $this->render('learners.show', [
            'pageTitle' => $learner->getFullName(),
            'learner' => $learner,
            'assessments' => $assessments,
            'stats' => $stats,
            'pendingInterventions' => $pendingInterventions,
            'skillBreakdown' => $skillBreakdown
        ]);
    }

    /**
     * Show edit learner form
     */
    public function edit(string $id): string
    {
        $this->requireAuth();

        $learner = Learner::find($id);
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/learners');
            return '';
        }

        return $this->render('learners.edit', [
            'pageTitle' => 'Edit ' . $learner->getFullName(),
            'learner' => $learner,
            'gradeLevels' => config('app.grade_levels', [])
        ]);
    }

    /**
     * Update learner
     */
    public function update(string $id): void
    {
        $this->requireAuth();

        $learner = Learner::find($id);
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/learners');
            return;
        }

        $this->validate([
            'first_name' => 'required|min:2',
            'last_name' => 'required|min:2',
            'grade_level' => 'required|numeric'
        ]);

        $learner->fill([
            'lrn' => $this->input('lrn') ?: null,
            'first_name' => $this->input('first_name'),
            'last_name' => $this->input('last_name'),
            'middle_name' => $this->input('middle_name'),
            'birth_date' => $this->input('birth_date') ?: null,
            'gender' => $this->input('gender'),
            'grade_level' => (int) $this->input('grade_level'),
            'mother_tongue' => $this->input('mother_tongue', 'Hiligaynon'),
            'notes' => $this->input('notes')
        ]);
        $learner->save();

        $this->flash('success', 'Learner updated successfully.');
        $this->redirect('/learners/' . $learner->id);
    }

    /**
     * Delete learner
     */
    public function destroy(string $id): void
    {
        $this->requireAuth();

        $learner = Learner::find($id);
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/learners');
            return;
        }

        $name = $learner->getFullName();
        $learner->delete();

        $this->flash('success', 'Learner "' . $name . '" has been removed.');
        $this->redirect('/learners');
    }

    /**
     * Show learner progress page
     */
    public function progress(string $id): string
    {
        $this->requireAuth();

        $learner = Learner::find($id);
        if (!$learner) {
            $this->flash('error', 'Learner not found.');
            $this->redirect('/learners');
            return '';
        }

        $progressData = $learner->getProgressData();
        $assessmentResults = $learner->getAssessmentResults();
        $interventionLogs = $learner->getInterventionLogs();
        $stats = $learner->getStats();
        $skillBreakdown = $learner->getSkillBreakdown();

        return $this->render('learners.progress', [
            'pageTitle' => $learner->getFullName() . ' - Progress',
            'learner' => $learner,
            'progressData' => $progressData,
            'assessmentResults' => $assessmentResults,
            'interventionLogs' => $interventionLogs,
            'stats' => $stats,
            'skillBreakdown' => $skillBreakdown
        ]);
    }
}
