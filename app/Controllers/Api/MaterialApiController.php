<?php

/**
 * MaterialApiController
 * 
 * API endpoints for reading materials.
 */

namespace App\Controllers\Api;

use Core\Controller;
use App\Models\ReadingMaterial;
use App\Models\User;

class MaterialApiController extends Controller
{
    /**
     * List materials with optional filters
     */
    public function index(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $filters = [];
        if ($lang = $this->input('language')) $filters['language'] = $lang;
        if ($grade = $this->input('grade_level')) $filters['grade_level'] = (int) $grade;
        if ($diff = $this->input('difficulty')) $filters['difficulty'] = $diff;

        $materials = !empty($filters)
            ? ReadingMaterial::filter($filters)
            : ReadingMaterial::where('is_active', 1)->orderBy('grade_level', 'ASC')->orderBy('title', 'ASC')->get();

        $data = array_map(function ($m) {
            return $this->formatMaterial($m, false);
        }, $materials);

        return $this->success(['materials' => $data]);
    }

    /**
     * Show material details (includes full content)
     */
    public function show(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        $material = ReadingMaterial::find($id);
        if (!$material) {
            return $this->error('Material not found', 404);
        }

        return $this->success([
            'material' => $this->formatMaterial($material, true),
            'usage_stats' => $material->getUsageStats()
        ]);
    }

    /**
     * Create new material
     */
    public function store(): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        if (!in_array($user->role, ['admin', 'teacher'])) {
            return $this->error('Unauthorized', 403);
        }

        $errors = $this->validateApi([
            'title' => 'required|min:3',
            'content' => 'required|min:10',
            'language' => 'required',
            'grade_level' => 'required|numeric'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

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
            'created_by' => $user->getId()
        ]);

        return $this->json([
            'success' => true,
            'message' => 'Material created successfully',
            'data' => ['material' => $this->formatMaterial($material, true)]
        ], 201);
    }

    /**
     * Update material
     */
    public function update(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        if (!in_array($user->role, ['admin', 'teacher'])) {
            return $this->error('Unauthorized', 403);
        }

        $material = ReadingMaterial::find($id);
        if (!$material) {
            return $this->error('Material not found', 404);
        }

        $errors = $this->validateApi([
            'title' => 'required|min:3',
            'content' => 'required|min:10',
            'language' => 'required',
            'grade_level' => 'required|numeric'
        ]);

        if ($errors) {
            return $this->error('Validation failed', 422, $errors);
        }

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

        return $this->success([
            'material' => $this->formatMaterial($material, true)
        ], 'Material updated successfully');
    }

    /**
     * Delete (deactivate) material
     */
    public function destroy(string $id): string
    {
        $user = $this->getApiUser();
        if (!$user) return $this->error('Unauthenticated', 401);

        if ($user->role !== 'admin') {
            return $this->error('Unauthorized', 403);
        }

        $material = ReadingMaterial::find($id);
        if (!$material) {
            return $this->error('Material not found', 404);
        }

        $material->is_active = 0;
        $material->save();

        return $this->success([], 'Material deactivated successfully');
    }

    /**
     * Format material for API response
     */
    private function formatMaterial($m, bool $includeContent = false): array
    {
        $data = [
            'id' => $m->id,
            'title' => $m->title,
            'language' => $m->language,
            'grade_level' => $m->grade_level,
            'difficulty' => $m->difficulty,
            'category' => $m->category,
            'word_count' => $m->word_count,
            'source' => $m->source,
            'created_at' => $m->created_at
        ];

        if ($includeContent) {
            $data['content'] = $m->content;
        }

        return $data;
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
