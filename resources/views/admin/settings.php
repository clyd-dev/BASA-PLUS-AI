<?php
/**
 * Admin Settings View
 * System configuration settings.
 */
$settings = $settings ?? [];
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/admin">Admin</a></li>
        <li class="breadcrumb-item active">Settings</li>
    </ol>
</nav>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1"><i class="bi bi-sliders me-2"></i>System Settings</h3>
        <p class="page-subtitle mb-0">Configure system parameters and thresholds.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Phil-IRI Settings -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-sliders2 me-2"></i>Phil-IRI Reading Level Thresholds
            </div>
            <div class="card-body">
                <form action="/admin/settings" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="group" value="phil_iri">

                    <div class="mb-3">
                        <label class="form-label">Independent Level (minimum %)</label>
                        <input type="number" name="independent_threshold" class="form-control" 
                               value="<?= getSettingValue($settings, 'independent_threshold', '97') ?>"
                               min="0" max="100" step="1">
                        <div class="form-text">Accuracy >= this value = Independent level (default: 97%)</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Instructional Level (minimum %)</label>
                        <input type="number" name="instructional_threshold" class="form-control"
                               value="<?= getSettingValue($settings, 'instructional_threshold', '90') ?>"
                               min="0" max="100" step="1">
                        <div class="form-text">Accuracy >= this value = Instructional level (default: 90%)</div>
                    </div>

                    <div class="alert alert-info small mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Accuracy below the Instructional threshold = Frustration level.
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Save Thresholds
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- AI/ML Settings -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-cpu me-2"></i>AI/ML Configuration
            </div>
            <div class="card-body">
                <form action="/admin/settings" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="group" value="ai_ml">

                    <div class="mb-3">
                        <label class="form-label">OpenAI API Key</label>
                        <div class="input-group">
                            <input type="password" name="openai_api_key" class="form-control"
                                   value="<?= getSettingValue($settings, 'openai_api_key', '') ?>"
                                   placeholder="sk-...">
                            <button class="btn btn-outline-secondary" type="button"
                                    onclick="this.previousElementSibling.type = this.previousElementSibling.type === 'password' ? 'text' : 'password'">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div class="form-text">Required for Whisper speech-to-text. Leave blank for mock mode.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ML API URL</label>
                        <input type="url" name="ml_api_url" class="form-control"
                               value="<?= getSettingValue($settings, 'ml_api_url', 'http://localhost:5000') ?>"
                               placeholder="http://localhost:5000">
                        <div class="form-text">URL of the Python Flask ML classification API.</div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="use_ml_classification" id="useML"
                                   <?= getSettingValue($settings, 'use_ml_classification', '1') === '1' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="useML">Enable ML Classification</label>
                        </div>
                        <div class="form-text">When disabled, uses rule-based fallback classification.</div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Save AI/ML Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Speech-to-Text Settings -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-mic me-2"></i>Speech-to-Text Configuration
            </div>
            <div class="card-body">
                <form action="/admin/settings" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="group" value="speech">

                    <div class="mb-3">
                        <label class="form-label">Whisper Model</label>
                        <select name="whisper_model" class="form-select">
                            <?php $currentModel = getSettingValue($settings, 'whisper_model', 'whisper-1'); ?>
                            <option value="whisper-1" <?= $currentModel === 'whisper-1' ? 'selected' : '' ?>>whisper-1 (Default)</option>
                        </select>
                        <div class="form-text">OpenAI Whisper model to use for transcription.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Max Audio Duration (seconds)</label>
                        <input type="number" name="max_audio_duration" class="form-control"
                               value="<?= getSettingValue($settings, 'max_audio_duration', '300') ?>"
                               min="30" max="600">
                        <div class="form-text">Maximum recording length allowed (default: 300s / 5 min).</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Supported Languages</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked disabled>
                            <label class="form-check-label">English</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked disabled>
                            <label class="form-check-label">Filipino (Tagalog)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" checked disabled>
                            <label class="form-check-label">Hiligaynon</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>Save Speech Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">
                <i class="bi bi-info-circle me-2"></i>System Information
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <td class="fw-semibold">Application</td>
                            <td>BASA-PLUS-AI v1.0</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">PHP Version</td>
                            <td><?= phpversion() ?></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Server</td>
                            <td><?= $_SERVER['SERVER_SOFTWARE'] ?? 'N/A' ?></td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Framework</td>
                            <td>Custom MVC (Laravel-compatible)</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Database</td>
                            <td>MySQL</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">ML Engine</td>
                            <td>Python Flask + scikit-learn</td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">Speech API</td>
                            <td>OpenAI Whisper</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- All Settings (raw) -->
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-database me-2"></i>All System Settings</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($settings)): ?>
                <div class="text-center py-4">
                    <p class="text-muted mb-0">No custom settings configured. Using defaults.</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Key</th>
                                <th>Value</th>
                                <th>Updated</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($settings as $setting): ?>
                            <tr>
                                <td><code><?= e($setting->setting_key ?? '') ?></code></td>
                                <td>
                                    <?php if (str_contains($setting->setting_key ?? '', 'key') || str_contains($setting->setting_key ?? '', 'password')): ?>
                                        <span class="text-muted">********</span>
                                    <?php else: ?>
                                        <?= e($setting->setting_value ?? '') ?>
                                    <?php endif; ?>
                                </td>
                                <td><small class="text-muted"><?= isset($setting->updated_at) ? date('M j, Y H:i', strtotime($setting->updated_at)) : '--' ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
/**
 * Helper function to get a setting value by key from the settings array.
 */
function getSettingValue(array $settings, string $key, string $default = ''): string
{
    foreach ($settings as $setting) {
        if (($setting->setting_key ?? '') === $key) {
            return $setting->setting_value ?? $default;
        }
    }
    return $default;
}
?>
