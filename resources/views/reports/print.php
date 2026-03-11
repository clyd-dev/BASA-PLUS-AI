<?php
/**
 * Print Report View
 * Print-friendly learner report (no layout wrapper).
 */
$learner = $learner ?? null;
$assessmentResults = $assessmentResults ?? [];
$stats = $stats ?? [];
$skillBreakdown = $skillBreakdown ?? [];

$levelColors = ['independent' => '#198754', 'instructional' => '#ffc107', 'frustration' => '#dc3545'];
$levelLabels = ['independent' => 'Independent', 'instructional' => 'Instructional', 'frustration' => 'Frustration'];
$weaknessLabels = [
    1 => 'Phonemic Awareness',
    2 => 'Decoding Accuracy',
    3 => 'Oral Reading Fluency',
    4 => 'Reading Comprehension'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($learner->getFullName()) ?> - Reading Assessment Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; font-size: 12pt; line-height: 1.5; color: #333; padding: 20mm; }
        .header { text-align: center; border-bottom: 3px solid #0d6efd; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { font-size: 18pt; color: #0d6efd; margin-bottom: 2px; }
        .header .subtitle { font-size: 10pt; color: #666; }
        .header .school-info { font-size: 9pt; color: #888; margin-top: 5px; }
        .section { margin-bottom: 20px; }
        .section-title { font-size: 13pt; font-weight: bold; color: #0d6efd; border-bottom: 1px solid #dee2e6; padding-bottom: 5px; margin-bottom: 10px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 10px; margin-bottom: 15px; }
        .info-item { background: #f8f9fa; padding: 10px; border-radius: 6px; text-align: center; }
        .info-item .label { font-size: 9pt; color: #666; text-transform: uppercase; }
        .info-item .value { font-size: 16pt; font-weight: bold; color: #333; }
        .learner-info { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px; }
        .learner-info .field { padding: 4px 0; }
        .learner-info .field-label { font-weight: bold; color: #555; font-size: 10pt; }
        .learner-info .field-value { color: #333; }
        .level-badge { display: inline-block; padding: 4px 16px; border-radius: 20px; font-weight: bold; color: #fff; font-size: 11pt; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table th { background: #f8f9fa; font-weight: bold; text-align: left; padding: 8px 10px; font-size: 10pt; border-bottom: 2px solid #dee2e6; }
        table td { padding: 7px 10px; border-bottom: 1px solid #eee; font-size: 10pt; }
        table tr:nth-child(even) { background: #fafafa; }
        .skill-bar { display: flex; align-items: center; margin-bottom: 8px; }
        .skill-bar .skill-name { width: 180px; font-weight: 600; font-size: 10pt; }
        .skill-bar .bar-container { flex: 1; background: #e9ecef; border-radius: 4px; height: 16px; margin: 0 10px; }
        .skill-bar .bar-fill { height: 16px; border-radius: 4px; }
        .skill-bar .score { width: 40px; text-align: right; font-weight: bold; font-size: 10pt; }
        .footer { text-align: center; border-top: 1px solid #dee2e6; padding-top: 10px; margin-top: 30px; font-size: 9pt; color: #888; }
        .print-btn { text-align: center; margin-bottom: 20px; }
        .print-btn button { padding: 8px 24px; font-size: 12pt; cursor: pointer; background: #0d6efd; color: #fff; border: none; border-radius: 6px; }
        @media print {
            body { padding: 10mm; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

<div class="print-btn">
    <button onclick="window.print()">Print Report</button>
</div>

<div class="header">
    <h1>BASA-PLUS-AI</h1>
    <div class="subtitle">Reading Progress Assessment Report</div>
    <div class="school-info">Sagay City Division &bull; DepEd Region VI &bull; Generated: <?= date('F j, Y') ?></div>
</div>

<!-- Learner Info -->
<div class="section">
    <div class="section-title">Learner Information</div>
    <div class="learner-info">
        <div class="field">
            <span class="field-label">Full Name:</span>
            <span class="field-value"><?= e($learner->getFullName()) ?></span>
        </div>
        <div class="field">
            <span class="field-label">Grade Level:</span>
            <span class="field-value"><?= e($learner->getGradeLevelName()) ?></span>
        </div>
        <?php if ($learner->lrn): ?>
        <div class="field">
            <span class="field-label">LRN:</span>
            <span class="field-value"><?= e($learner->lrn) ?></span>
        </div>
        <?php endif; ?>
        <?php if ($learner->gender): ?>
        <div class="field">
            <span class="field-label">Gender:</span>
            <span class="field-value"><?= ucfirst(e($learner->gender)) ?></span>
        </div>
        <?php endif; ?>
        <div class="field">
            <span class="field-label">Reading Level:</span>
            <span class="field-value">
                <span class="level-badge" style="background:<?= $levelColors[$learner->reading_level ?? ''] ?? '#6c757d' ?>">
                    <?= $levelLabels[$learner->reading_level ?? ''] ?? 'Not Assessed' ?>
                </span>
            </span>
        </div>
        <?php if ($learner->mother_tongue): ?>
        <div class="field">
            <span class="field-label">Mother Tongue:</span>
            <span class="field-value"><?= ucfirst(e($learner->mother_tongue)) ?></span>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Summary Stats -->
<div class="section">
    <div class="section-title">Assessment Summary</div>
    <div class="info-grid">
        <div class="info-item">
            <div class="label">Total Assessments</div>
            <div class="value"><?= $stats['total_assessments'] ?? 0 ?></div>
        </div>
        <div class="info-item">
            <div class="label">Avg Accuracy</div>
            <div class="value"><?= number_format($stats['avg_accuracy'] ?? 0, 1) ?>%</div>
        </div>
        <div class="info-item">
            <div class="label">Avg WPM</div>
            <div class="value"><?= number_format($stats['avg_wpm'] ?? 0, 0) ?></div>
        </div>
        <div class="info-item">
            <div class="label">Interventions</div>
            <div class="value"><?= $stats['completed_interventions'] ?? 0 ?></div>
        </div>
    </div>
</div>

<!-- Skill Breakdown -->
<?php if (!empty($skillBreakdown)): ?>
<div class="section">
    <div class="section-title">Skill Breakdown (Phil-IRI Categories)</div>
    <?php foreach ($weaknessLabels as $catId => $catName): ?>
    <?php
        $score = $skillBreakdown[$catId] ?? 0;
        $barColor = $score >= 80 ? '#198754' : ($score >= 60 ? '#ffc107' : '#dc3545');
    ?>
    <div class="skill-bar">
        <span class="skill-name"><?= $catName ?></span>
        <div class="bar-container">
            <div class="bar-fill" style="width:<?= $score ?>%;background:<?= $barColor ?>"></div>
        </div>
        <span class="score"><?= number_format($score, 0) ?>%</span>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<!-- Assessment History -->
<?php if (!empty($assessmentResults)): ?>
<div class="section">
    <div class="section-title">Assessment History</div>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Material</th>
                <th>Language</th>
                <th>Accuracy</th>
                <th>WPM</th>
                <th>Level</th>
                <th>Primary Weakness</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($assessmentResults as $result): ?>
            <tr>
                <td><?= date('M j, Y', strtotime($result->created_at)) ?></td>
                <td><?= e($result->material_title ?? 'N/A') ?></td>
                <td><?= ucfirst(e($result->language ?? '--')) ?></td>
                <td><?= number_format($result->accuracy_rate ?? 0, 1) ?>%</td>
                <td><?= number_format($result->words_per_minute ?? 0, 0) ?></td>
                <td><?= ucfirst($result->reading_level ?? '--') ?></td>
                <td><?= $weaknessLabels[$result->primary_weakness ?? 0] ?? '--' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<div class="footer">
    <strong>BASA-PLUS-AI</strong> &mdash; Bantay at Suporta sa Angkop na Pagbasa<br>
    AI &amp; ML Assisted Reading Progress Assessment &amp; Intervention System<br>
    Sagay City Division &bull; DepEd Region VI &bull; &copy; <?= date('Y') ?>
</div>

</body>
</html>
