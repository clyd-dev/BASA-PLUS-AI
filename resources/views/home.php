<?php
/**
 * Home/Landing Page View
 * Public page shown before login.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BASA-PLUS-AI - Reading Progress Assessment System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background: transparent; position: absolute; width: 100%; z-index: 10;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-book-half me-2"></i>BASA-PLUS-AI
        </a>
        <div class="ms-auto">
            <a href="/login" class="btn btn-outline-light me-2">Login</a>
            <a href="/register" class="btn btn-light text-primary fw-semibold">Register</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section text-center" style="padding-top: 7rem;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mb-3">
                    <span class="badge bg-white text-primary px-3 py-2 fs-6">
                        <i class="bi bi-cpu me-1"></i> AI-Powered Reading Assessment
                    </span>
                </div>
                <h1 class="display-4 fw-bold mb-3">Bantay at Suporta sa<br>Angkop na Pagbasa</h1>
                <p class="lead mb-4">
                    An AI and Machine Learning assisted reading progress assessment and intervention system
                    for elementary and secondary school teachers and parents in public schools of Sagay City.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="/register" class="btn btn-light btn-lg text-primary fw-bold px-4">
                        <i class="bi bi-person-plus me-2"></i>Get Started
                    </a>
                    <a href="#features" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-arrow-down-circle me-2"></i>Learn More
                    </a>
                </div>
                <div class="mt-4 pt-2">
                    <small class="text-white-50">
                        <i class="bi bi-shield-check me-1"></i>
                        Aligned with Phil-IRI Standards &bull; DepEd Region VI &bull; Sagay City Division
                    </small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">How BASA-PLUS-AI Helps</h2>
            <p class="text-muted">Comprehensive reading assessment with AI-powered insights</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body">
                        <div class="feature-icon bg-primary bg-opacity-10 text-primary mx-auto">
                            <i class="bi bi-mic-fill"></i>
                        </div>
                        <h5 class="fw-bold mt-3">Record & Assess</h5>
                        <p class="text-muted small">
                            Record learners reading aloud. Our AI transcribes and analyzes their reading performance automatically.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body">
                        <div class="feature-icon bg-success bg-opacity-10 text-success mx-auto">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h5 class="fw-bold mt-3">Identify Weaknesses</h5>
                        <p class="text-muted small">
                            ML classification detects weaknesses in phonemic awareness, decoding, fluency, and comprehension.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body">
                        <div class="feature-icon bg-warning bg-opacity-10 text-warning mx-auto">
                            <i class="bi bi-lightbulb-fill"></i>
                        </div>
                        <h5 class="fw-bold mt-3">Get Interventions</h5>
                        <p class="text-muted small">
                            Receive AI-recommended intervention activities tailored to each learner's specific reading difficulties.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card feature-card shadow-sm h-100">
                    <div class="card-body">
                        <div class="feature-icon bg-info bg-opacity-10 text-info mx-auto">
                            <i class="bi bi-bar-chart-line-fill"></i>
                        </div>
                        <h5 class="fw-bold mt-3">Track Progress</h5>
                        <p class="text-muted small">
                            Monitor reading progress over time with detailed reports, charts, and Phil-IRI level tracking.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Phil-IRI Levels Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Phil-IRI Reading Levels</h2>
            <p class="text-muted">Based on the Philippine Informal Reading Inventory standards</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc3545 !important;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-exclamation-triangle-fill text-danger fs-3"></i>
                        </div>
                        <h5 class="fw-bold">Frustration Level</h5>
                        <p class="display-6 fw-bold text-danger">Below 90%</p>
                        <p class="text-muted small">Reading material is too difficult. The learner needs easier materials and intensive support.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #ffc107 !important;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-book-fill text-warning fs-3"></i>
                        </div>
                        <h5 class="fw-bold">Instructional Level</h5>
                        <p class="display-6 fw-bold text-warning">90% - 96%</p>
                        <p class="text-muted small">Appropriate for guided reading with teacher support. Learner benefits from instruction.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #28a745 !important;">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-check-circle-fill text-success fs-3"></i>
                        </div>
                        <h5 class="fw-bold">Independent Level</h5>
                        <p class="display-6 fw-bold text-success">97% - 100%</p>
                        <p class="text-muted small">Learner can read this material independently without difficulty.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Languages Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-3">Multilingual Support</h2>
                <p class="text-muted mb-4">
                    BASA-PLUS-AI supports assessment in three languages used in Sagay City schools, 
                    ensuring accurate reading evaluation in the learner's mother tongue.
                </p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-primary bg-opacity-10 p-2 me-3">
                            <i class="bi bi-translate text-primary fs-5"></i>
                        </div>
                        <div>
                            <strong>English</strong>
                            <br><small class="text-muted">Standard English reading materials</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-success bg-opacity-10 p-2 me-3">
                            <i class="bi bi-translate text-success fs-5"></i>
                        </div>
                        <div>
                            <strong>Filipino (Tagalog)</strong>
                            <br><small class="text-muted">National language reading materials</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-warning bg-opacity-10 p-2 me-3">
                            <i class="bi bi-translate text-warning fs-5"></i>
                        </div>
                        <div>
                            <strong>Hiligaynon</strong>
                            <br><small class="text-muted">Local dialect of Sagay City, Negros Occidental</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3"><i class="bi bi-cpu me-2"></i>AI/ML Technology</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span><strong>Speech-to-Text</strong> — OpenAI Whisper for accurate audio transcription</span>
                            </li>
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span><strong>ML Classification</strong> — Scikit-learn models identify reading weaknesses</span>
                            </li>
                            <li class="mb-3 d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span><strong>Text Analysis</strong> — Word-by-word comparison with error classification</span>
                            </li>
                            <li class="d-flex">
                                <i class="bi bi-check-circle-fill text-success me-2 mt-1"></i>
                                <span><strong>Smart Interventions</strong> — AI-driven activity recommendations</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Start Assessing Reading Progress Today</h2>
        <p class="mb-4 opacity-75">Join teachers and parents across Sagay City in improving reading outcomes.</p>
        <a href="/register" class="btn btn-light btn-lg text-primary fw-bold px-5">
            <i class="bi bi-person-plus me-2"></i>Create Free Account
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h6 class="fw-bold"><i class="bi bi-book-half me-2"></i>BASA-PLUS-AI</h6>
                <small class="text-white-50">
                    Bantay at Suporta sa Angkop na Pagbasa<br>
                    AI &amp; ML Assisted Reading Progress Assessment
                </small>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <small class="text-white-50">
                    &copy; <?= date('Y') ?> Sagay City Division<br>
                    DepEd Region VI &mdash; Western Visayas
                </small>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
