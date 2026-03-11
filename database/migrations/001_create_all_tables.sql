-- ============================================================
-- BASA-PLUS-AI Database Schema
-- Complete MySQL Migration
-- ============================================================

-- Create database
CREATE DATABASE IF NOT EXISTS basa_plus_ai
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE basa_plus_ai;

-- ============================================================
-- 1. SCHOOLS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS schools (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    school_id_number VARCHAR(50) NULL UNIQUE,
    address TEXT NULL,
    district VARCHAR(100) NULL DEFAULT 'Sagay City',
    division VARCHAR(100) NULL DEFAULT 'Negros Occidental',
    region VARCHAR(100) NULL DEFAULT 'Region VI - Western Visayas',
    contact_number VARCHAR(20) NULL,
    email VARCHAR(255) NULL,
    principal_name VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_schools_district (district),
    INDEX idx_schools_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 2. USERS TABLE (Teachers, Parents, Admins)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'parent') NOT NULL DEFAULT 'teacher',
    school_id INT UNSIGNED NULL,
    phone VARCHAR(20) NULL,
    avatar VARCHAR(255) NULL,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    last_login_at TIMESTAMP NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE SET NULL,
    INDEX idx_users_email (email),
    INDEX idx_users_role (role),
    INDEX idx_users_school (school_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 3. PASSWORD RESETS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_password_resets_email (email),
    INDEX idx_password_resets_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 4. CLASSES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS classes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    school_id INT UNSIGNED NOT NULL,
    teacher_id INT UNSIGNED NULL,
    grade_level TINYINT UNSIGNED NOT NULL,
    section VARCHAR(100) NOT NULL,
    school_year VARCHAR(20) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_classes_grade (grade_level),
    INDEX idx_classes_school_year (school_year),
    UNIQUE KEY uk_class_section (school_id, grade_level, section, school_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. LEARNERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS learners (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lrn VARCHAR(20) NULL UNIQUE COMMENT 'Learner Reference Number (DepEd)',
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100) NULL,
    birth_date DATE NULL,
    gender ENUM('male', 'female') NULL,
    class_id INT UNSIGNED NULL,
    school_id INT UNSIGNED NULL,
    grade_level TINYINT UNSIGNED NOT NULL DEFAULT 1,
    reading_level ENUM('frustration', 'instructional', 'independent') NULL DEFAULT NULL,
    mother_tongue VARCHAR(50) NULL DEFAULT 'Hiligaynon',
    notes TEXT NULL,
    avatar VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE SET NULL,
    INDEX idx_learners_grade (grade_level),
    INDEX idx_learners_level (reading_level),
    INDEX idx_learners_school (school_id),
    INDEX idx_learners_name (last_name, first_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 6. LEARNER-USER PIVOT TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS learner_user (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    learner_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    relationship ENUM('teacher', 'parent', 'guardian', 'tutor') NOT NULL DEFAULT 'teacher',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uk_learner_user (learner_id, user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 7. READING MATERIALS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS reading_materials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    language ENUM('en', 'fil', 'hil') NOT NULL DEFAULT 'en',
    grade_level TINYINT UNSIGNED NOT NULL DEFAULT 1,
    difficulty ENUM('easy', 'medium', 'hard') NOT NULL DEFAULT 'medium',
    word_count INT UNSIGNED NOT NULL DEFAULT 0,
    category ENUM('narrative', 'expository', 'poetry', 'dialogue') NOT NULL DEFAULT 'narrative',
    source VARCHAR(255) NULL COMMENT 'Where the material came from',
    audio_guide VARCHAR(255) NULL COMMENT 'Filename of model reading audio',
    image VARCHAR(255) NULL,
    genre VARCHAR(100) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_materials_lang (language),
    INDEX idx_materials_grade (grade_level),
    INDEX idx_materials_difficulty (difficulty),
    INDEX idx_materials_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 8. COMPREHENSION QUESTIONS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS comprehension_questions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    material_id INT UNSIGNED NOT NULL,
    question TEXT NOT NULL,
    question_type ENUM('literal', 'inferential', 'evaluative', 'applied') NOT NULL DEFAULT 'literal',
    correct_answer TEXT NOT NULL,
    option_a VARCHAR(255) NULL,
    option_b VARCHAR(255) NULL,
    option_c VARCHAR(255) NULL,
    option_d VARCHAR(255) NULL,
    sort_order TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (material_id) REFERENCES reading_materials(id) ON DELETE CASCADE,
    INDEX idx_questions_material (material_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 9. ASSESSMENTS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS assessments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    learner_id INT UNSIGNED NOT NULL,
    material_id INT UNSIGNED NOT NULL,
    assessor_id INT UNSIGNED NOT NULL COMMENT 'Teacher or parent who administered',
    audio_file VARCHAR(255) NULL COMMENT 'Recorded audio filename',
    transcription JSON NULL COMMENT 'Speech-to-text result JSON',
    language ENUM('en', 'fil', 'hil') NOT NULL DEFAULT 'en',
    status ENUM('pending', 'recording', 'processing', 'completed', 'failed') NOT NULL DEFAULT 'pending',
    assessed_at TIMESTAMP NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE,
    FOREIGN KEY (material_id) REFERENCES reading_materials(id) ON DELETE RESTRICT,
    FOREIGN KEY (assessor_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_assessments_learner (learner_id),
    INDEX idx_assessments_assessor (assessor_id),
    INDEX idx_assessments_status (status),
    INDEX idx_assessments_date (assessed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 10. ASSESSMENT RESULTS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS assessment_results (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assessment_id INT UNSIGNED NOT NULL UNIQUE,

    -- Reading metrics
    accuracy_rate DECIMAL(5,2) NOT NULL DEFAULT 0 COMMENT 'Percentage 0-100',
    words_per_minute DECIMAL(6,1) NOT NULL DEFAULT 0,
    error_count INT UNSIGNED NOT NULL DEFAULT 0,

    -- Error breakdown
    substitutions INT UNSIGNED NOT NULL DEFAULT 0,
    omissions INT UNSIGNED NOT NULL DEFAULT 0,
    insertions INT UNSIGNED NOT NULL DEFAULT 0,
    repetitions INT UNSIGNED NOT NULL DEFAULT 0,
    self_corrections INT UNSIGNED NOT NULL DEFAULT 0,

    -- Scores
    fluency_score DECIMAL(4,1) NULL COMMENT '0-10 scale',
    prosody_score DECIMAL(4,1) NULL COMMENT '0-10 scale',
    comprehension_score DECIMAL(5,2) NULL COMMENT '0-100 percentage',

    -- Classification
    reading_level ENUM('frustration', 'instructional', 'independent') NOT NULL DEFAULT 'frustration',
    primary_weakness TINYINT UNSIGNED NULL COMMENT '1=Phonemic, 2=Decoding, 3=Fluency, 4=Comprehension',
    secondary_weakness TINYINT UNSIGNED NULL,
    confidence_score DECIMAL(3,2) NOT NULL DEFAULT 0.50 COMMENT '0.00-1.00',

    -- Full ML analysis JSON
    ml_analysis_json JSON NULL COMMENT 'Complete ML output for detailed views',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
    INDEX idx_results_level (reading_level),
    INDEX idx_results_weakness (primary_weakness)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 11. INTERVENTIONS TABLE (Library of activities)
-- ============================================================
CREATE TABLE IF NOT EXISTS interventions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    target_weakness TINYINT UNSIGNED NOT NULL COMMENT '1=Phonemic, 2=Decoding, 3=Fluency, 4=Comprehension',
    activity_type ENUM('game', 'drill', 'reading', 'writing', 'audio', 'visual') NOT NULL DEFAULT 'drill',
    materials_needed TEXT NULL,
    instructions TEXT NOT NULL,
    for_teacher TINYINT(1) NOT NULL DEFAULT 1,
    for_parent TINYINT(1) NOT NULL DEFAULT 1,
    grade_level_min TINYINT UNSIGNED NOT NULL DEFAULT 1,
    grade_level_max TINYINT UNSIGNED NOT NULL DEFAULT 6,
    estimated_duration INT UNSIGNED NOT NULL DEFAULT 15 COMMENT 'Minutes',
    effectiveness_score DECIMAL(3,1) NOT NULL DEFAULT 5.0 COMMENT '0-10 rating',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_interventions_weakness (target_weakness),
    INDEX idx_interventions_type (activity_type),
    INDEX idx_interventions_grade (grade_level_min, grade_level_max)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 12. INTERVENTION LOGS TABLE (Assigned interventions)
-- ============================================================
CREATE TABLE IF NOT EXISTS intervention_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    assessment_result_id INT UNSIGNED NULL,
    intervention_id INT UNSIGNED NOT NULL,
    learner_id INT UNSIGNED NOT NULL,
    assigned_by INT UNSIGNED NOT NULL,
    status ENUM('pending', 'in_progress', 'completed', 'skipped') NOT NULL DEFAULT 'pending',
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    effectiveness_rating TINYINT UNSIGNED NULL COMMENT '1-10 teacher/parent rating',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assessment_result_id) REFERENCES assessment_results(id) ON DELETE SET NULL,
    FOREIGN KEY (intervention_id) REFERENCES interventions(id) ON DELETE RESTRICT,
    FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_intlogs_learner (learner_id),
    INDEX idx_intlogs_status (status),
    INDEX idx_intlogs_intervention (intervention_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 13. PRACTICE SESSIONS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS practice_sessions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    learner_id INT UNSIGNED NOT NULL,
    material_id INT UNSIGNED NULL,
    session_type ENUM('phonemic', 'sight_words', 'guided_reading', 'comprehension') NOT NULL,
    score DECIMAL(5,2) NULL COMMENT 'Percentage 0-100',
    time_spent INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Seconds',
    details JSON NULL COMMENT 'Session-specific data',
    completed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE,
    FOREIGN KEY (material_id) REFERENCES reading_materials(id) ON DELETE SET NULL,
    INDEX idx_practice_learner (learner_id),
    INDEX idx_practice_type (session_type),
    INDEX idx_practice_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 14. PROGRESS SNAPSHOTS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS progress_snapshots (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    learner_id INT UNSIGNED NOT NULL,
    snapshot_date DATE NOT NULL,
    overall_score DECIMAL(5,2) NULL,
    phonemic_awareness_score DECIMAL(5,2) NULL,
    decoding_score DECIMAL(5,2) NULL,
    fluency_score DECIMAL(5,2) NULL,
    comprehension_score DECIMAL(5,2) NULL,
    reading_level ENUM('frustration', 'instructional', 'independent') NULL,
    words_per_minute DECIMAL(6,1) NULL,
    assessments_count INT UNSIGNED NOT NULL DEFAULT 0,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (learner_id) REFERENCES learners(id) ON DELETE CASCADE,
    UNIQUE KEY uk_snapshot (learner_id, snapshot_date),
    INDEX idx_snapshot_date (snapshot_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 15. ACTIVITY LOG TABLE (Audit trail)
-- ============================================================
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT NULL,
    subject_type VARCHAR(100) NULL COMMENT 'e.g. assessment, learner',
    subject_id INT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_activity_user (user_id),
    INDEX idx_activity_action (action),
    INDEX idx_activity_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 16. SYSTEM SETTINGS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS system_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    setting_type ENUM('string', 'number', 'boolean', 'json') NOT NULL DEFAULT 'string',
    description VARCHAR(255) NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 17. MIGRATIONS TABLE (for framework tracking)
-- ============================================================
CREATE TABLE IF NOT EXISTS migrations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    migration VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
