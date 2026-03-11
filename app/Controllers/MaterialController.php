<?php

/**
 * MaterialController
 * 
 * Handles reading material CRUD operations.
 */

namespace App\Controllers;

use Core\Controller;
use App\Models\ReadingMaterial;

class MaterialController extends Controller
{
    /**
     * List all materials
     */
    public function index(): string
    {
        $this->requireAuth();

        $filters = [];
        if ($lang = $this->input('language')) $filters['language'] = $lang;
        if ($grade = $this->input('grade_level')) $filters['grade_level'] = (int) $grade;
        if ($diff = $this->input('difficulty')) $filters['difficulty'] = $diff;

        $materials = !empty($filters)
            ? ReadingMaterial::filter($filters)
            : ReadingMaterial::where('is_active', 1)->orderBy('grade_level', 'ASC')->orderBy('title', 'ASC')->get();

        return $this->render('materials.index', [
            'pageTitle' => 'Reading Materials',
            'materials' => $materials,
            'filters' => $filters
        ]);
    }

    /**
     * Show create form
     */
    public function create(): string
    {
        $this->requireRole(['admin', 'teacher']);

        return $this->render('materials.create', [
            'pageTitle' => 'Add Reading Material',
            'gradeLevels' => config('app.grade_levels', [])
        ]);
    }

    /**
     * Store new material
     */
    public function store(): void
    {
        $this->requireRole(['admin', 'teacher']);

        $this->validate([
            'title' => 'required|min:3',
            'content' => 'required|min:10',
            'language' => 'required',
            'grade_level' => 'required|numeric'
        ]);

        $content = trim($this->input('content'));
        $wordCount = count(preg_split('/\s+/', $content, -1, PREG_SPLIT_NO_EMPTY));

        $material = ReadingMaterial::create([
            'title' => $this->input('title'),
            'content' => $content,
            'language' => $this->input('language'),
            'grade_level' => (int) $this->input('grade_level'),
            'difficulty' => $this->input('difficulty', 'medium'),
            'category' => $this->input('category', 'narrative'),
            'word_count' => $wordCount,
            'source' => $this->input('source'),
            'is_active' => 1,
            'created_by' => $this->user()->getId()
        ]);

        $this->flash('success', 'Reading material "' . $material->title . '" has been added.');
        $this->redirect('/materials/' . $material->id);
    }

    /**
     * Show material details
     */
    public function show(string $id): string
    {
        $this->requireAuth();

        $material = ReadingMaterial::find($id);
        if (!$material) {
            $this->flash('error', 'Material not found.');
            $this->redirect('/materials');
            return '';
        }

        $usageStats = $material->getUsageStats();

        return $this->render('materials.show', [
            'pageTitle' => $material->title,
            'material' => $material,
            'usageStats' => $usageStats
        ]);
    }

    /**
     * Show edit form
     */
    public function edit(string $id): string
    {
        $this->requireRole(['admin', 'teacher']);

        $material = ReadingMaterial::find($id);
        if (!$material) {
            $this->flash('error', 'Material not found.');
            $this->redirect('/materials');
            return '';
        }

        return $this->render('materials.edit', [
            'pageTitle' => 'Edit ' . $material->title,
            'material' => $material,
            'gradeLevels' => config('app.grade_levels', [])
        ]);
    }

    /**
     * Update material
     */
    public function update(string $id): void
    {
        $this->requireRole(['admin', 'teacher']);

        $material = ReadingMaterial::find($id);
        if (!$material) {
            $this->flash('error', 'Material not found.');
            $this->redirect('/materials');
            return;
        }

        $this->validate([
            'title' => 'required|min:3',
            'content' => 'required|min:10',
            'language' => 'required',
            'grade_level' => 'required|numeric'
        ]);

        $content = trim($this->input('content'));
        $wordCount = count(preg_split('/\s+/', $content, -1, PREG_SPLIT_NO_EMPTY));

        $material->fill([
            'title' => $this->input('title'),
            'content' => $content,
            'language' => $this->input('language'),
            'grade_level' => (int) $this->input('grade_level'),
            'difficulty' => $this->input('difficulty', 'medium'),
            'category' => $this->input('category', 'narrative'),
            'word_count' => $wordCount,
            'source' => $this->input('source')
        ]);
        $material->save();

        $this->flash('success', 'Material updated successfully.');
        $this->redirect('/materials/' . $material->id);
    }

    /**
     * Delete material
     */
    public function destroy(string $id): void
    {
        $this->requireRole(['admin']);

        $material = ReadingMaterial::find($id);
        if (!$material) {
            $this->flash('error', 'Material not found.');
            $this->redirect('/materials');
            return;
        }

        $title = $material->title;
        $material->is_active = 0;
        $material->save();

        $this->flash('success', 'Material "' . $title . '" has been deactivated.');
        $this->redirect('/materials');
    }
}
