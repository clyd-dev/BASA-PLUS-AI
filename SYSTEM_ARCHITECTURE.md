# BASA-PLUS-AI: System Architecture Document

## An AI and ML Assisted Reading Progress Assessment and Intervention System

**Version:** 1.0  
**Target Users:** Elementary & Secondary School Teachers, Parents/Guardians  
**Context:** Public Schools of Sagay City, Philippines  

---

## Table of Contents

1. [Executive Summary](#1-executive-summary)
2. [Problem Analysis](#2-problem-analysis)
3. [System Objectives](#3-system-objectives)
4. [Conceptual Framework](#4-conceptual-framework)
5. [System Architecture](#5-system-architecture)
6. [AI/ML Components](#6-aiml-components)
7. [Database Design](#7-database-design)
8. [Module Specifications](#8-module-specifications)
9. [Technology Stack](#9-technology-stack)
10. [Implementation Roadmap](#10-implementation-roadmap)

---

## 1. Executive Summary

**BASA-PLUS-AI** (Bantay at Suporta sa Angkop na Pagbasa - Plus Artificial Intelligence) is a web-based reading assessment and intervention system designed to support teachers and parents in identifying and addressing reading difficulties among elementary and secondary learners in Philippine public schools.

### Key Value Propositions

| Stakeholder | Value Delivered |
|-------------|-----------------|
| **Teachers** | Automated assessment, reduced manual evaluation time, data-driven intervention recommendations |
| **Parents** | Easy-to-understand progress reports, guided home practice activities |
| **Learners** | Personalized reading practice, immediate feedback, gamified learning experience |
| **School Administrators** | Aggregate analytics, intervention effectiveness tracking |

---

## 2. Problem Analysis

### 2.1 Current Challenges

```
┌─────────────────────────────────────────────────────────────────┐
│                    READING DIFFICULTY SPECTRUM                   │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  Level 1: Phonemic Awareness                                     │
│  ├── Cannot identify letter sounds                               │
│  ├── Cannot blend sounds to form words                           │
│  └── Cannot segment words into sounds                            │
│                                                                  │
│  Level 2: Decoding Accuracy                                      │
│  ├── Misreads common words                                       │
│  ├── Struggles with syllable patterns                            │
│  └── Cannot decode unfamiliar words                              │
│                                                                  │
│  Level 3: Oral Reading Fluency                                   │
│  ├── Reads word-by-word (no phrasing)                           │
│  ├── Ignores punctuation                                         │
│  └── Inappropriate reading speed                                 │
│                                                                  │
│  Level 4: Reading Comprehension                                  │
│  ├── Cannot answer literal questions                             │
│  ├── Cannot make inferences                                      │
│  └── Cannot identify main ideas                                  │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

### 2.2 Root Causes

1. **Large class sizes** - Teachers cannot provide individualized attention
2. **Lack of diagnostic tools** - No systematic way to identify specific weaknesses
3. **Limited intervention resources** - Teachers unsure which activities to recommend
4. **No progress tracking** - Difficult to measure intervention effectiveness
5. **Parent involvement gap** - Parents don't know how to help at home

---

## 3. System Objectives

### Primary Objectives

| # | Objective | Success Metric |
|---|-----------|----------------|
| 1 | Assess oral reading performance | Automated accuracy rate ≥ 85% vs. manual assessment |
| 2 | Identify specific reading weaknesses | Categorize into 4 skill areas with confidence scores |
| 3 | Generate AI-guided interventions | Provide 3-5 targeted activities per identified weakness |
| 4 | Monitor learner progress | Track improvement across assessment sessions |

### Secondary Objectives

- Support English, Filipino, and Hiligaynon reading materials
- Enable offline assessment data collection (sync when online)
- Generate printable reports for school records
- Provide parent-friendly mobile interface

---

## 4. Conceptual Framework

### 4.1 Theoretical Foundation

```
┌────────────────────────────────────────────────────────────────────────┐
│                    BASA-PLUS-AI CONCEPTUAL FRAMEWORK                    │
├────────────────────────────────────────────────────────────────────────┤
│                                                                         │
│  ┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐     │
│  │   INPUT LAYER   │───▶│ PROCESSING LAYER│───▶│  OUTPUT LAYER   │     │
│  └─────────────────┘    └─────────────────┘    └─────────────────┘     │
│                                                                         │
│  ┌─────────────────────────────────────────────────────────────────┐   │
│  │                        INPUT COMPONENTS                          │   │
│  ├─────────────────────────────────────────────────────────────────┤   │
│  │  • Audio Recording (learner's oral reading)                      │   │
│  │  • Reference Text (grade-level passages)                         │   │
│  │  • Learner Profile (age, grade, previous assessments)            │   │
│  │  • Teacher/Parent Observations (optional annotations)            │   │
│  └─────────────────────────────────────────────────────────────────┘   │
│                                                                         │
│  ┌─────────────────────────────────────────────────────────────────┐   │
│  │                     PROCESSING COMPONENTS                        │   │
│  ├─────────────────────────────────────────────────────────────────┤   │
│  │  • Speech-to-Text Transcription (Cloud API)                      │   │
│  │  • Text Comparison Algorithm (Levenshtein + custom rules)        │   │
│  │  • Reading Metrics Calculator (WCPM, accuracy, prosody)          │   │
│  │  • ML Classification Model (weakness identification)             │   │
│  │  • Intervention Recommendation Engine (rule-based + ML)          │   │
│  └─────────────────────────────────────────────────────────────────┘   │
│                                                                         │
│  ┌─────────────────────────────────────────────────────────────────┐   │
│  │                       OUTPUT COMPONENTS                          │   │
│  ├─────────────────────────────────────────────────────────────────┤   │
│  │  • Reading Performance Score (0-100 scale)                       │   │
│  │  • Skill-Area Breakdown (4 categories with scores)               │   │
│  │  • Intervention Recommendations (prioritized list)               │   │
│  │  • Progress Visualization (charts, trends)                       │   │
│  │  • Printable Assessment Report                                   │   │
│  └─────────────────────────────────────────────────────────────────┘   │
│                                                                         │
└────────────────────────────────────────────────────────────────────────┘
```

### 4.2 Reading Assessment Model (Phil-IRI Aligned)

The system aligns with the **Philippine Informal Reading Inventory (Phil-IRI)** framework:

```
┌───────────────────────────────────────────────────────────────┐
│              READING PERFORMANCE LEVELS                        │
├───────────────────────────────────────────────────────────────┤
│                                                                │
│  FRUSTRATION LEVEL (Below 90% accuracy)                        │
│  ├── Reading material too difficult                            │
│  ├── Requires intensive intervention                           │
│  └── System Response: Recommend lower-level materials          │
│                                                                │
│  INSTRUCTIONAL LEVEL (90-96% accuracy)                         │
│  ├── Appropriate for guided reading                            │
│  ├── Teacher support beneficial                                │
│  └── System Response: Provide targeted scaffolding             │
│                                                                │
│  INDEPENDENT LEVEL (97-100% accuracy)                          │
│  ├── Can read independently                                    │
│  ├── Ready for next level challenge                            │
│  └── System Response: Recommend advancement activities         │
│                                                                │
└───────────────────────────────────────────────────────────────┘
```

---

## 5. System Architecture

### 5.1 High-Level Architecture

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                         BASA-PLUS-AI SYSTEM ARCHITECTURE                     │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                              │
│  ┌─────────────────────────────────────────────────────────────────────┐    │
│  │                         PRESENTATION LAYER                           │    │
│  │  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐               │    │
│  │  │   Teacher    │  │   Parent     │  │   Admin      │               │    │
│  │  │   Portal     │  │   Portal     │  │   Dashboard  │               │    │
│  │  └──────────────┘  └──────────────┘  └──────────────┘               │    │
│  │                    Responsive Web Interface (HTML/CSS/JS)            │    │
│  └─────────────────────────────────────────────────────────────────────┘    │
│                                      │                                       │
│                                      ▼                                       │
│  ┌─────────────────────────────────────────────────────────────────────┐    │
│  │                         APPLICATION LAYER                            │    │
│  │  ┌─────────────────────────────────────────────────────────────┐    │    │
│  │  │                    PHP MVC Framework (Custom/Laravel)        │    │    │
│  │  ├─────────────────────────────────────────────────────────────┤    │    │
│  │  │  Controllers    │  Models       │  Views       │  Services  │    │    │
│  │  │  ─────────────  │  ───────────  │  ──────────  │  ────────  │    │    │
│  │  │  • Auth         │  • User       │  • Dashboard │  • Audio   │    │    │
│  │  │  • Assessment   │  • Learner    │  • Assess    │  • Speech  │    │    │
│  │  │  • Intervention │  • Assessment │  • Reports   │  • ML      │    │    │
│  │  │  • Reports      │  • Reading    │  • Practice  │  • Email   │    │    │
│  │  │  • Practice     │  • Interv.    │  • Settings  │  • PDF     │    │    │
│  │  └─────────────────────────────────────────────────────────────┘    │    │
│  └─────────────────────────────────────────────────────────────────────┘    │
│                                      │                                       │
│                                      ▼                                       │
│  ┌─────────────────────────────────────────────────────────────────────┐    │
│  │                           AI/ML LAYER                                │    │
│  │  ┌───────────────┐  ┌───────────────┐  ┌───────────────────────┐    │    │
│  │  │  Speech-to-   │  │   Reading     │  │    Intervention       │    │    │
│  │  │  Text API     │  │   Analyzer    │  │    Recommender        │    │    │
│  │  │  (Google/     │  │   (Custom ML) │  │    (Rule-based + ML)  │    │    │
│  │  │   OpenAI)     │  │               │  │                       │    │    │
│  │  └───────────────┘  └───────────────┘  └───────────────────────┘    │    │
│  └─────────────────────────────────────────────────────────────────────┘    │
│                                      │                                       │
│                                      ▼                                       │
│  ┌─────────────────────────────────────────────────────────────────────┐    │
│  │                           DATA LAYER                                 │    │
│  │  ┌──────────────────────────────────────────────────────────────┐   │    │
│  │  │                    MySQL Database                             │   │    │
│  │  │  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────────────┐ │   │    │
│  │  │  │  Users   │ │ Learners │ │ Assess-  │ │  Reading         │ │   │    │
│  │  │  │          │ │          │ │ ments    │ │  Materials       │ │   │    │
│  │  │  └──────────┘ └──────────┘ └──────────┘ └──────────────────┘ │   │    │
│  │  │  ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────────────┐ │   │    │
│  │  │  │ Interv.  │ │ Progress │ │ Practice │ │  System          │ │   │    │
│  │  │  │ Records  │ │ Logs     │ │ Sessions │ │  Settings        │ │   │    │
│  │  │  └──────────┘ └──────────┘ └──────────┘ └──────────────────┘ │   │    │
│  │  └──────────────────────────────────────────────────────────────┘   │    │
│  │                                                                      │    │
│  │  ┌──────────────────────────────────────────────────────────────┐   │    │
│  │  │                    File Storage                               │   │    │
│  │  │  • Audio recordings (MP3/WAV)                                 │   │    │
│  │  │  • Generated reports (PDF)                                    │   │    │
│  │  │  • Reading material assets (images, audio guides)             │   │    │
│  │  └──────────────────────────────────────────────────────────────┘   │    │
│  └─────────────────────────────────────────────────────────────────────┘    │
│                                                                              │
└─────────────────────────────────────────────────────────────────────────────┘
```

### 5.2 MVC Architecture (Laravel-Ready)

```
basa-plus-ai/
├── app/
│   ├── Controllers/           # Handle HTTP requests
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── AssessmentController.php
│   │   ├── InterventionController.php
│   │   ├── ReportController.php
│   │   ├── PracticeController.php
│   │   ├── LearnerController.php
│   │   └── AdminController.php
│   │
│   ├── Models/                # Database models (ORM)
│   │   ├── User.php
│   │   ├── Learner.php
│   │   ├── Assessment.php
│   │   ├── ReadingMaterial.php
│   │   ├── Intervention.php
│   │   ├── ProgressLog.php
│   │   └── PracticeSession.php
│   │
│   ├── Services/              # Business logic services
│   │   ├── SpeechToTextService.php
│   │   ├── ReadingAnalyzerService.php
│   │   ├── InterventionRecommenderService.php
│   │   ├── ProgressTrackerService.php
│   │   └── ReportGeneratorService.php
│   │
│   ├── Helpers/               # Utility functions
│   │   ├── AudioHelper.php
│   │   ├── TextComparisonHelper.php
│   │   └── ScoringHelper.php
│   │
│   └── Middleware/            # Request filters
│       ├── AuthMiddleware.php
│       └── RoleMiddleware.php
│
├── config/                    # Configuration files
│   ├── app.php
│   ├── database.php
│   └── services.php
│
├── core/                      # Framework core (custom MVC)
│   ├── Application.php
│   ├── Controller.php
│   ├── Model.php
│   ├── View.php
│   ├── Router.php
│   ├── Database.php
│   └── Request.php
│
├── database/
│   ├── migrations/            # Database schema
│   └── seeds/                 # Sample data
│
├── public/                    # Web root
│   ├── index.php              # Entry point
│   ├── css/
│   ├── js/
│   ├── images/
│   └── uploads/
│
├── resources/
│   ├── views/                 # HTML templates
│   │   ├── layouts/
│   │   ├── auth/
│   │   ├── dashboard/
│   │   ├── assessment/
│   │   ├── intervention/
│   │   ├── practice/
│   │   └── reports/
│   │
│   └── reading-materials/     # Grade-level passages
│       ├── english/
│       ├── filipino/
│       └── hiligaynon/
│
├── storage/
│   ├── audio/                 # Recorded audio files
│   ├── reports/               # Generated PDFs
│   ├── logs/                  # Application logs
│   └── cache/                 # Cached data
│
├── ml/                        # Machine Learning components
│   ├── models/                # Trained ML models
│   ├── training/              # Training scripts
│   └── api/                   # Python ML API (if needed)
│
├── tests/                     # Unit and integration tests
├── vendor/                    # Composer dependencies
├── .env                       # Environment variables
└── composer.json              # PHP dependencies
```

---

## 6. AI/ML Components

### 6.1 AI/ML Architecture Overview

```
┌─────────────────────────────────────────────────────────────────────────┐
│                      AI/ML PROCESSING PIPELINE                           │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│   ┌─────────────┐                                                        │
│   │   AUDIO     │                                                        │
│   │   INPUT     │                                                        │
│   │ (Recording) │                                                        │
│   └──────┬──────┘                                                        │
│          │                                                               │
│          ▼                                                               │
│   ┌─────────────────────────────────────────────────────────────┐       │
│   │           STAGE 1: SPEECH-TO-TEXT TRANSCRIPTION              │       │
│   │   ┌─────────────────────────────────────────────────────┐   │       │
│   │   │  Google Cloud Speech-to-Text API                     │   │       │
│   │   │  - Supports Filipino and English                     │   │       │
│   │   │  - Returns timestamped words                         │   │       │
│   │   │  - Confidence scores per word                        │   │       │
│   │   └─────────────────────────────────────────────────────┘   │       │
│   └─────────────────────────────────────────────────────────────┘       │
│          │                                                               │
│          ▼                                                               │
│   ┌─────────────────────────────────────────────────────────────┐       │
│   │           STAGE 2: TEXT COMPARISON & ANALYSIS                │       │
│   │   ┌─────────────────────────────────────────────────────┐   │       │
│   │   │  Custom Algorithms (PHP)                             │   │       │
│   │   │  - Levenshtein distance for word matching            │   │       │
│   │   │  - Phonetic similarity (Soundex/Metaphone)           │   │       │
│   │   │  - Error type classification                         │   │       │
│   │   │  - Words per minute calculation                      │   │       │
│   │   └─────────────────────────────────────────────────────┘   │       │
│   └─────────────────────────────────────────────────────────────┘       │
│          │                                                               │
│          ▼                                                               │
│   ┌─────────────────────────────────────────────────────────────┐       │
│   │           STAGE 3: READING WEAKNESS CLASSIFICATION           │       │
│   │   ┌─────────────────────────────────────────────────────┐   │       │
│   │   │  Decision Tree / Random Forest Classifier            │   │       │
│   │   │  - Input: Error patterns, timing, accuracy scores    │   │       │
│   │   │  - Output: Weakness category (1 of 4 areas)          │   │       │
│   │   │  - Implementation: scikit-learn model via PHP exec   │   │       │
│   │   └─────────────────────────────────────────────────────┘   │       │
│   └─────────────────────────────────────────────────────────────┘       │
│          │                                                               │
│          ▼                                                               │
│   ┌─────────────────────────────────────────────────────────────┐       │
│   │           STAGE 4: INTERVENTION RECOMMENDATION               │       │
│   │   ┌─────────────────────────────────────────────────────┐   │       │
│   │   │  Rule-Based Engine + Collaborative Filtering         │   │       │
│   │   │  - Match weakness to intervention database           │   │       │
│   │   │  - Consider learner profile (age, grade, history)    │   │       │
│   │   │  - Prioritize by effectiveness ratings               │   │       │
│   │   └─────────────────────────────────────────────────────┘   │       │
│   └─────────────────────────────────────────────────────────────┘       │
│          │                                                               │
│          ▼                                                               │
│   ┌─────────────┐                                                        │
│   │   OUTPUT    │                                                        │
│   │  - Scores   │                                                        │
│   │  - Report   │                                                        │
│   │  - Interv.  │                                                        │
│   └─────────────┘                                                        │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

### 6.2 Component Details

#### Component 1: Speech-to-Text Service

```php
// Implementation approach
class SpeechToTextService {
    // Primary: Google Cloud Speech-to-Text API
    // Fallback: OpenAI Whisper API (better for Filipino)
    
    public function transcribe($audioFile, $language = 'en-PH') {
        // 1. Upload audio to cloud storage
        // 2. Call Speech-to-Text API
        // 3. Return timestamped transcription
    }
}
```

**API Options (Cost Comparison):**

| Provider | Cost | Filipino Support | Accuracy |
|----------|------|------------------|----------|
| Google Cloud Speech | $0.006/15 sec | Yes (fil-PH) | High |
| OpenAI Whisper | $0.006/minute | Yes | Very High |
| Azure Speech | $1/audio hour | Yes | High |

**Recommendation:** Use **OpenAI Whisper API** for better multilingual support and simpler implementation.

#### Component 2: Reading Analyzer Service

```php
class ReadingAnalyzerService {
    
    // Analyze transcribed text against reference
    public function analyze($transcription, $referenceText, $audioDuration) {
        return [
            'accuracy_rate' => $this->calculateAccuracy(),
            'words_per_minute' => $this->calculateWPM(),
            'error_analysis' => $this->classifyErrors(),
            'fluency_score' => $this->assessFluency(),
            'reading_level' => $this->determineLevel()
        ];
    }
    
    // Error types detected:
    // - Substitution: "house" read as "horse"
    // - Omission: word skipped
    // - Insertion: extra word added
    // - Mispronunciation: phonetic error
    // - Repetition: word repeated
    // - Self-correction: error corrected
}
```

#### Component 3: ML Classification Model

**Model Type:** Decision Tree / Random Forest (lightweight, interpretable)

**Features (Input):**
```
┌────────────────────────────────────────────────────────┐
│                  ML MODEL FEATURES                      │
├────────────────────────────────────────────────────────┤
│  Accuracy Features:                                     │
│  - overall_accuracy_rate (0-100%)                       │
│  - substitution_error_rate                              │
│  - omission_error_rate                                  │
│  - insertion_error_rate                                 │
│                                                         │
│  Fluency Features:                                      │
│  - words_per_minute                                     │
│  - pauses_per_sentence                                  │
│  - average_pause_duration                               │
│                                                         │
│  Pattern Features:                                      │
│  - consonant_blend_errors (e.g., "bl", "str")          │
│  - vowel_pattern_errors                                 │
│  - sight_word_accuracy                                  │
│  - multisyllabic_word_accuracy                         │
│                                                         │
│  Comprehension Indicators:                              │
│  - prosody_score (expression/intonation)               │
│  - self_correction_rate                                │
│  - punctuation_awareness                                │
└────────────────────────────────────────────────────────┘
```

**Labels (Output):**
```
PRIMARY_WEAKNESS:
  1 = Phonemic Awareness Issues
  2 = Decoding Accuracy Issues
  3 = Oral Reading Fluency Issues
  4 = Comprehension Issues

CONFIDENCE_SCORE: 0.0 - 1.0
```

#### Component 4: Intervention Recommender

```
┌─────────────────────────────────────────────────────────────────┐
│              INTERVENTION RECOMMENDATION LOGIC                   │
├─────────────────────────────────────────────────────────────────┤
│                                                                  │
│  IF primary_weakness = PHONEMIC_AWARENESS:                       │
│    ├── Recommend: Sound-letter matching activities               │
│    ├── Recommend: Rhyming word games                             │
│    ├── Recommend: Syllable clapping exercises                    │
│    └── Recommend: Phoneme isolation practice                     │
│                                                                  │
│  IF primary_weakness = DECODING:                                 │
│    ├── Recommend: Word family activities                         │
│    ├── Recommend: Sight word flash cards                         │
│    ├── Recommend: Syllable division practice                     │
│    └── Recommend: Phonics pattern drills                         │
│                                                                  │
│  IF primary_weakness = FLUENCY:                                  │
│    ├── Recommend: Repeated reading exercises                     │
│    ├── Recommend: Echo reading with audio                        │
│    ├── Recommend: Phrase-cued reading                            │
│    └── Recommend: Reader's theater scripts                       │
│                                                                  │
│  IF primary_weakness = COMPREHENSION:                            │
│    ├── Recommend: Before-during-after reading strategies         │
│    ├── Recommend: Story mapping activities                       │
│    ├── Recommend: Question-Answer relationships                  │
│    └── Recommend: Visualization exercises                        │
│                                                                  │
│  ADDITIONAL FACTORS:                                             │
│    • Learner grade level → age-appropriate materials             │
│    • Previous intervention effectiveness → prioritize successful │
│    • Parent vs Teacher → home-friendly vs classroom activities   │
│                                                                  │
└─────────────────────────────────────────────────────────────────┘
```

---

## 7. Database Design

### 7.1 Entity-Relationship Diagram

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                        DATABASE SCHEMA (ERD)                                 │
├─────────────────────────────────────────────────────────────────────────────┤
│                                                                              │
│  ┌───────────────┐         ┌───────────────┐         ┌───────────────┐      │
│  │    USERS      │         │   SCHOOLS     │         │   CLASSES     │      │
│  ├───────────────┤         ├───────────────┤         ├───────────────┤      │
│  │ id (PK)       │    ┌───▶│ id (PK)       │◀───┐    │ id (PK)       │      │
│  │ name          │    │    │ name          │    │    │ school_id(FK) │──────┤
│  │ email         │    │    │ address       │    │    │ grade_level   │      │
│  │ password      │    │    │ district      │    │    │ section       │      │
│  │ role          │    │    │ region        │    │    │ teacher_id(FK)│      │
│  │ school_id(FK) │────┘    └───────────────┘    │    │ school_year   │      │
│  │ phone         │                               │    └───────────────┘      │
│  │ created_at    │                               │           │               │
│  └───────────────┘                               │           │               │
│         │                                        │           ▼               │
│         │ (teacher/parent)                       │    ┌───────────────┐      │
│         │                                        │    │   LEARNERS    │      │
│         ▼                                        │    ├───────────────┤      │
│  ┌───────────────┐                               │    │ id (PK)       │      │
│  │ LEARNER_USER  │                               │    │ lrn (unique)  │      │
│  │   (pivot)     │                               │    │ first_name    │      │
│  ├───────────────┤                               │    │ last_name     │      │
│  │ learner_id    │───────────────────────────────┼───▶│ birth_date    │      │
│  │ user_id       │                               │    │ gender        │      │
│  │ relationship  │                               │    │ class_id (FK) │◀─────┘
│  └───────────────┘                               │    │ school_id(FK) │
│                                                  │    │ reading_level │
│                                                  │    │ created_at    │
│                                                  │    └───────────────┘
│                                                  │           │
│         ┌────────────────────────────────────────┘           │
│         │                                                    │
│         ▼                                                    ▼
│  ┌───────────────┐    ┌───────────────┐    ┌─────────────────────────┐
│  │ READING_      │    │ ASSESSMENTS   │    │    ASSESSMENT_RESULTS   │
│  │ MATERIALS     │    ├───────────────┤    ├─────────────────────────┤
│  ├───────────────┤    │ id (PK)       │    │ id (PK)                 │
│  │ id (PK)       │◀───│ material_id   │◀───│ assessment_id (FK)      │
│  │ title         │    │ learner_id    │    │ accuracy_rate           │
│  │ content       │    │ assessor_id   │    │ words_per_minute        │
│  │ language      │    │ audio_file    │    │ error_count             │
│  │ grade_level   │    │ transcription │    │ substitutions           │
│  │ difficulty    │    │ status        │    │ omissions               │
│  │ word_count    │    │ assessed_at   │    │ insertions              │
│  │ category      │    └───────────────┘    │ fluency_score           │
│  └───────────────┘                         │ reading_level           │
│                                            │ primary_weakness        │
│                                            │ confidence_score        │
│                                            │ ml_analysis_json        │
│                                            └─────────────────────────┘
│                                                       │
│                                                       ▼
│  ┌───────────────────────┐         ┌──────────────────────────────┐
│  │ INTERVENTIONS         │         │ INTERVENTION_LOGS            │
│  ├───────────────────────┤         ├──────────────────────────────┤
│  │ id (PK)               │◀────────│ id (PK)                      │
│  │ name                  │         │ assessment_result_id (FK)    │
│  │ description           │         │ intervention_id (FK)         │
│  │ target_weakness       │         │ learner_id (FK)              │
│  │ activity_type         │         │ assigned_by (FK)             │
│  │ materials_needed      │         │ status                       │
│  │ instructions          │         │ started_at                   │
│  │ for_teacher           │         │ completed_at                 │
│  │ for_parent            │         │ effectiveness_rating         │
│  │ grade_level_min       │         │ notes                        │
│  │ grade_level_max       │         └──────────────────────────────┘
│  │ estimated_duration    │
│  └───────────────────────┘
│
│  ┌───────────────────────┐         ┌──────────────────────────────┐
│  │ PRACTICE_SESSIONS     │         │ PROGRESS_SNAPSHOTS           │
│  ├───────────────────────┤         ├──────────────────────────────┤
│  │ id (PK)               │         │ id (PK)                      │
│  │ learner_id (FK)       │         │ learner_id (FK)              │
│  │ material_id (FK)      │         │ snapshot_date                │
│  │ session_type          │         │ overall_score                │
│  │ score                 │         │ phonemic_awareness_score     │
│  │ time_spent            │         │ decoding_score               │
│  │ completed_at          │         │ fluency_score                │
│  └───────────────────────┘         │ comprehension_score          │
│                                    │ reading_level                │
│                                    │ assessments_count            │
│                                    └──────────────────────────────┘
│
└─────────────────────────────────────────────────────────────────────────────┘
```

### 7.2 Key Tables Description

| Table | Purpose |
|-------|---------|
| `users` | Teachers, parents, admins with authentication |
| `schools` | School information for multi-school support |
| `learners` | Student profiles with LRN (Learner Reference Number) |
| `reading_materials` | Grade-level passages for assessment |
| `assessments` | Individual assessment sessions with audio |
| `assessment_results` | ML-generated scores and analysis |
| `interventions` | Library of intervention activities |
| `intervention_logs` | Track which interventions were assigned/completed |
| `practice_sessions` | Learner self-practice activity logs |
| `progress_snapshots` | Periodic progress summaries for tracking |

---

## 8. Module Specifications

### 8.1 Core Modules Overview

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         SYSTEM MODULES                                   │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │  MODULE 1: AUTHENTICATION & USER MANAGEMENT                      │    │
│  │  ─────────────────────────────────────────────────────────────── │    │
│  │  • User registration (teacher, parent, admin)                    │    │
│  │  • Login/logout with session management                          │    │
│  │  • Password reset via email                                      │    │
│  │  • Role-based access control (RBAC)                              │    │
│  │  • Profile management                                            │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                          │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │  MODULE 2: LEARNER MANAGEMENT                                    │    │
│  │  ─────────────────────────────────────────────────────────────── │    │
│  │  • Add/edit/view learner profiles                                │    │
│  │  • Link learners to teachers and parents                         │    │
│  │  • Import learners via CSV                                       │    │
│  │  • View learner reading history                                  │    │
│  │  • Assign learners to classes                                    │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                          │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │  MODULE 3: READING ASSESSMENT (Core AI Module)                   │    │
│  │  ─────────────────────────────────────────────────────────────── │    │
│  │  • Select reading material (by grade/language)                   │    │
│  │  • Display passage for reading                                   │    │
│  │  • Record audio of learner reading                               │    │
│  │  • Submit recording for AI analysis                              │    │
│  │  • View real-time transcription comparison                       │    │
│  │  • Display assessment results and scores                         │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                          │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │  MODULE 4: AI ANALYSIS ENGINE                                    │    │
│  │  ─────────────────────────────────────────────────────────────── │    │
│  │  • Speech-to-text transcription                                  │    │
│  │  • Text comparison and error detection                           │    │
│  │  • Reading metrics calculation                                   │    │
│  │  • ML weakness classification                                    │    │
│  │  • Confidence scoring                                            │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                          │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │  MODULE 5: INTERVENTION MANAGEMENT                               │    │
│  │  ─────────────────────────────────────────────────────────────── │    │
│  │  • View AI-recommended interventions                             │    │
│  │  • Assign interventions to learners                              │    │
│  │  • Track intervention completion                                 │    │
│  │  • Rate intervention effectiveness                               │    │
│  │  • Browse intervention library                                   │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                          │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │  MODULE 6: PRACTICE CENTER (Learner-Facing)                      │    │
│  │  ─────────────────────────────────────────────────────────────── │    │
│  │  • Phonemic awareness games                                      │    │
│  │  • Sight word flashcards                                         │    │
│  │  • Guided reading practice                                       │    │
│  │  • Self-assessment recordings                                    │    │
│  │  • Progress badges/rewards                                       │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                          │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │  MODULE 7: REPORTS & ANALYTICS                                   │    │
│  │  ─────────────────────────────────────────────────────────────── │    │
│  │  • Individual learner progress reports                           │    │
│  │  • Class-wide analytics dashboard                                │    │
│  │  • Comparative charts over time                                  │    │
│  │  • PDF report generation                                         │    │
│  │  • Export data for school records                                │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                          │
│  ┌─────────────────────────────────────────────────────────────────┐    │
│  │  MODULE 8: ADMIN & SETTINGS                                      │    │
│  │  ─────────────────────────────────────────────────────────────── │    │
│  │  • Manage schools and classes                                    │    │
│  │  • Manage reading materials library                              │    │
│  │  • Manage intervention database                                  │    │
│  │  • System configuration                                          │    │
│  │  • User management                                               │    │
│  └─────────────────────────────────────────────────────────────────┘    │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

### 8.2 User Flow Diagrams

#### Assessment Flow

```
┌──────────────────────────────────────────────────────────────────────────┐
│                     READING ASSESSMENT USER FLOW                          │
├──────────────────────────────────────────────────────────────────────────┤
│                                                                           │
│  ┌─────────────┐                                                          │
│  │   START     │                                                          │
│  └──────┬──────┘                                                          │
│         │                                                                 │
│         ▼                                                                 │
│  ┌─────────────────────┐                                                  │
│  │  Select Learner     │   Teacher/Parent selects from their              │
│  │  from list          │   assigned learners                              │
│  └──────────┬──────────┘                                                  │
│             │                                                             │
│             ▼                                                             │
│  ┌─────────────────────┐                                                  │
│  │  Choose Reading     │   Filter by: grade level, language,              │
│  │  Material           │   difficulty, category                           │
│  └──────────┬──────────┘                                                  │
│             │                                                             │
│             ▼                                                             │
│  ┌─────────────────────┐                                                  │
│  │  Display Passage    │   Show text on screen for learner                │
│  │  + Audio Controls   │   to read aloud                                  │
│  └──────────┬──────────┘                                                  │
│             │                                                             │
│             ▼                                                             │
│  ┌─────────────────────┐      ┌─────────────────────────┐                │
│  │  Start Recording    │─────▶│  Learner reads aloud    │                │
│  │  (Click/Tap)        │      │  (60-120 seconds)       │                │
│  └─────────────────────┘      └───────────┬─────────────┘                │
│                                           │                               │
│             ┌─────────────────────────────┘                               │
│             │                                                             │
│             ▼                                                             │
│  ┌─────────────────────┐                                                  │
│  │  Stop Recording     │   Audio saved as MP3/WAV                         │
│  │  + Submit           │                                                  │
│  └──────────┬──────────┘                                                  │
│             │                                                             │
│             ▼                                                             │
│  ┌─────────────────────┐                                                  │
│  │  Processing...      │   1. Upload audio to cloud                       │
│  │  (10-30 seconds)    │   2. Speech-to-Text API call                     │
│  │                     │   3. Text comparison                             │
│  │  [████████░░] 80%   │   4. ML classification                           │
│  │                     │   5. Generate recommendations                    │
│  └──────────┬──────────┘                                                  │
│             │                                                             │
│             ▼                                                             │
│  ┌───────────────────────────────────────────────────────────────┐       │
│  │                     RESULTS DISPLAY                            │       │
│  │  ┌─────────────────────────────────────────────────────────┐  │       │
│  │  │  READING PERFORMANCE SCORE: 78/100                       │  │       │
│  │  │  Level: INSTRUCTIONAL                                    │  │       │
│  │  └─────────────────────────────────────────────────────────┘  │       │
│  │                                                                │       │
│  │  ┌───────────────┬───────────────┬───────────────┐            │       │
│  │  │ Accuracy      │ Fluency       │ Comprehension │            │       │
│  │  │ 85%           │ 72 WPM        │ 75%           │            │       │
│  │  └───────────────┴───────────────┴───────────────┘            │       │
│  │                                                                │       │
│  │  PRIMARY WEAKNESS DETECTED: Oral Reading Fluency              │       │
│  │  Confidence: 87%                                               │       │
│  │                                                                │       │
│  │  RECOMMENDED INTERVENTIONS:                                    │       │
│  │  1. Repeated Reading Practice (15 min/day)                    │       │
│  │  2. Echo Reading with Audio Model                              │       │
│  │  3. Phrase-Cued Text Reading                                   │       │
│  │                                                                │       │
│  │  [View Details] [Assign Intervention] [Print Report]          │       │
│  └───────────────────────────────────────────────────────────────┘       │
│             │                                                             │
│             ▼                                                             │
│  ┌─────────────┐                                                          │
│  │    END      │                                                          │
│  └─────────────┘                                                          │
│                                                                           │
└──────────────────────────────────────────────────────────────────────────┘
```

---

## 9. Technology Stack

### 9.1 Recommended Stack

```
┌─────────────────────────────────────────────────────────────────────────┐
│                        TECHNOLOGY STACK                                  │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  FRONTEND                                                                │
│  ────────────────────────────────────────────────────────────────────   │
│  • HTML5 + CSS3 + JavaScript (ES6+)                                      │
│  • Bootstrap 5 (responsive UI framework)                                 │
│  • Chart.js (progress charts and analytics)                              │
│  • Web Audio API (audio recording)                                       │
│  • AJAX/Fetch API (async communication)                                  │
│                                                                          │
│  BACKEND                                                                 │
│  ────────────────────────────────────────────────────────────────────   │
│  • PHP 8.1+ (custom MVC framework → Laravel migration path)              │
│  • Composer (dependency management)                                      │
│  • PDO (database abstraction)                                            │
│  • PHPMailer (email notifications)                                       │
│  • TCPDF/DOMPDF (PDF report generation)                                  │
│                                                                          │
│  DATABASE                                                                │
│  ────────────────────────────────────────────────────────────────────   │
│  • MySQL 8.0 (primary database)                                          │
│  • Redis (optional: session/cache management)                            │
│                                                                          │
│  AI/ML SERVICES                                                          │
│  ────────────────────────────────────────────────────────────────────   │
│  • OpenAI Whisper API (speech-to-text)                                   │
│  • Python 3.10 + scikit-learn (ML classification model)                  │
│  • Flask API (Python ML service endpoint)                                │
│                                                                          │
│  INFRASTRUCTURE                                                          │
│  ────────────────────────────────────────────────────────────────────   │
│  • Apache/Nginx (web server)                                             │
│  • XAMPP/Laragon (local development)                                     │
│  • Git (version control)                                                 │
│  • Shared hosting / VPS (production)                                     │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

### 9.2 Development Environment Setup

```bash
# Required software
- PHP 8.1+
- MySQL 8.0+
- Composer
- Python 3.10+ (for ML component)
- Node.js 18+ (for frontend tooling, optional)
- Git
- XAMPP or Laragon (Windows) / MAMP (Mac)
```

---

## 10. Implementation Roadmap

### 10.1 Phase Overview (12 Weeks)

```
┌─────────────────────────────────────────────────────────────────────────┐
│                    IMPLEMENTATION ROADMAP                                │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  PHASE 1: FOUNDATION (Weeks 1-3)                                         │
│  ═══════════════════════════════════════════════════════════════════    │
│  Week 1: Project Setup & Core Framework                                  │
│  ├── Set up development environment                                      │
│  ├── Create custom PHP MVC framework                                     │
│  ├── Database schema creation                                            │
│  └── Basic routing and request handling                                  │
│                                                                          │
│  Week 2: Authentication & User Management                                │
│  ├── User registration (teacher, parent, admin)                          │
│  ├── Login/logout functionality                                          │
│  ├── Role-based access control                                           │
│  └── Password reset                                                      │
│                                                                          │
│  Week 3: Learner Management                                              │
│  ├── CRUD operations for learners                                        │
│  ├── Link learners to users                                              │
│  ├── Class management                                                    │
│  └── Dashboard layouts                                                   │
│                                                                          │
│  PHASE 2: ASSESSMENT ENGINE (Weeks 4-6)                                  │
│  ═══════════════════════════════════════════════════════════════════    │
│  Week 4: Reading Materials & Recording                                   │
│  ├── Reading materials CRUD                                              │
│  ├── Audio recording interface (Web Audio API)                           │
│  ├── Audio file storage and management                                   │
│  └── Assessment session creation                                         │
│                                                                          │
│  Week 5: Speech-to-Text Integration                                      │
│  ├── OpenAI Whisper API integration                                      │
│  ├── Transcription processing                                            │
│  ├── Error handling and retry logic                                      │
│  └── Language detection (EN/FIL)                                         │
│                                                                          │
│  Week 6: Text Analysis & Scoring                                         │
│  ├── Text comparison algorithm                                           │
│  ├── Error classification logic                                          │
│  ├── Accuracy and fluency calculations                                   │
│  └── Assessment results storage                                          │
│                                                                          │
│  PHASE 3: AI/ML INTEGRATION (Weeks 7-9)                                  │
│  ═══════════════════════════════════════════════════════════════════    │
│  Week 7: ML Model Development                                            │
│  ├── Prepare training dataset                                            │
│  ├── Train Decision Tree classifier                                      │
│  ├── Create Python Flask ML API                                          │
│  └── PHP to Python API integration                                       │
│                                                                          │
│  Week 8: Intervention Recommender                                        │
│  ├── Intervention database setup                                         │
│  ├── Rule-based recommendation engine                                    │
│  ├── Recommendation display interface                                    │
│  └── Intervention assignment workflow                                    │
│                                                                          │
│  Week 9: Results & Reports                                               │
│  ├── Assessment results visualization                                    │
│  ├── Progress tracking charts                                            │
│  ├── PDF report generation                                               │
│  └── Print-friendly layouts                                              │
│                                                                          │
│  PHASE 4: PRACTICE & POLISH (Weeks 10-12)                                │
│  ═══════════════════════════════════════════════════════════════════    │
│  Week 10: Practice Center                                                │
│  ├── Phonemic awareness activities                                       │
│  ├── Sight word flashcards                                               │
│  ├── Guided reading practice                                             │
│  └── Gamification elements                                               │
│                                                                          │
│  Week 11: Testing & Refinement                                           │
│  ├── User acceptance testing                                             │
│  ├── Bug fixes and optimizations                                         │
│  ├── Mobile responsiveness                                               │
│  └── Performance tuning                                                  │
│                                                                          │
│  Week 12: Documentation & Deployment                                     │
│  ├── User manual creation                                                │
│  ├── Technical documentation                                             │
│  ├── Deployment to production                                            │
│  └── Final presentation preparation                                      │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

### 10.2 Deliverables Checklist

| Week | Deliverable | Priority |
|------|-------------|----------|
| 1 | Custom MVC framework with routing | Critical |
| 2 | Working authentication system | Critical |
| 3 | Learner CRUD with dashboard | Critical |
| 4 | Audio recording functionality | Critical |
| 5 | Speech-to-text integration | Critical |
| 6 | Text analysis with scoring | Critical |
| 7 | ML classification model | Critical |
| 8 | Intervention recommendations | High |
| 9 | Reports and analytics | High |
| 10 | Practice center | Medium |
| 11 | Full testing and fixes | Critical |
| 12 | Documentation and deployment | Critical |

---

## Appendix A: API Endpoints

```
┌─────────────────────────────────────────────────────────────────────────┐
│                         REST API ENDPOINTS                               │
├─────────────────────────────────────────────────────────────────────────┤
│                                                                          │
│  AUTHENTICATION                                                          │
│  POST   /api/auth/register        Register new user                      │
│  POST   /api/auth/login           User login                             │
│  POST   /api/auth/logout          User logout                            │
│  POST   /api/auth/forgot-password Password reset request                 │
│                                                                          │
│  LEARNERS                                                                │
│  GET    /api/learners             List learners (filtered by user)       │
│  POST   /api/learners             Create new learner                     │
│  GET    /api/learners/{id}        Get learner details                    │
│  PUT    /api/learners/{id}        Update learner                         │
│  DELETE /api/learners/{id}        Delete learner                         │
│                                                                          │
│  READING MATERIALS                                                       │
│  GET    /api/materials            List materials (with filters)          │
│  GET    /api/materials/{id}       Get material content                   │
│                                                                          │
│  ASSESSMENTS                                                             │
│  GET    /api/assessments          List assessments                       │
│  POST   /api/assessments          Start new assessment                   │
│  POST   /api/assessments/{id}/audio   Upload audio recording             │
│  POST   /api/assessments/{id}/analyze  Trigger AI analysis               │
│  GET    /api/assessments/{id}/results  Get assessment results            │
│                                                                          │
│  INTERVENTIONS                                                           │
│  GET    /api/interventions        List interventions                     │
│  POST   /api/intervention-logs    Assign intervention to learner         │
│  PUT    /api/intervention-logs/{id}  Update intervention status          │
│                                                                          │
│  REPORTS                                                                 │
│  GET    /api/learners/{id}/progress   Get progress data                  │
│  GET    /api/learners/{id}/report     Generate PDF report                │
│                                                                          │
└─────────────────────────────────────────────────────────────────────────┘
```

---

## Appendix B: Sample Reading Materials

```
Grade 1 English Sample:
────────────────────────────────────────────────────
Title: "My Pet Dog"
Word Count: 52
────────────────────────────────────────────────────
I have a dog. His name is Max. Max is brown. He 
has a long tail. Max likes to run. He runs in 
the park. I play with Max. We play catch. Max 
catches the ball. He brings it back to me. I 
love my dog Max.
────────────────────────────────────────────────────

Grade 1 Filipino Sample:
────────────────────────────────────────────────────
Title: "Ang Pusa Ko"
Word Count: 48
────────────────────────────────────────────────────
Ako ay may pusa. Ang pangalan niya ay Muning. 
Si Muning ay puti. Mahaba ang buntot niya. 
Mahilig siyang matulog. Natutulog siya sa ilalim 
ng mesa. Pinapakain ko siya. Binibigyan ko siya 
ng gatas. Mahal ko ang pusa ko.
────────────────────────────────────────────────────
```

---

**Document Version:** 1.0
**Created:** February 2026
**Author:** BASA-PLUS-AI Development Team

https://opncd.ai/share/TGOG9he2