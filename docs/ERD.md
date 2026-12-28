# Attendance & Classroom Engagement Tracker — ERD

Draft for team review. Database: `attendance_tracker`.

```mermaid
erDiagram
    users {
        INT id PK
        VARCHAR full_name
        VARCHAR email UK
        VARCHAR password_hash
        ENUM role
        DATETIME created_at
    }
    courses {
        INT id PK
        VARCHAR course_code UK
        VARCHAR course_name
        INT lecturer_id FK
        TEXT description
    }
    class_sessions {
        INT id PK
        INT course_id FK
        VARCHAR title
        DATETIME start_time
        DATETIME end_time
        ENUM status
    }
    attendance_methods {
        INT id PK
        INT class_session_id FK
        ENUM method_type
        VARCHAR token
        DATETIME expires_at
        BOOLEAN is_active
    }
    attendance_records {
        INT id PK
        INT student_id FK
        INT class_session_id FK
        INT attendance_method_id FK
        ENUM status
        DATETIME checked_in_at
    }
    interaction_logs {
        INT id PK
        INT student_id FK
        INT class_session_id FK
        ENUM interaction_type
        INT points
        DATETIME created_at
    }
    quiz_sessions {
        INT id PK
        INT class_session_id FK
        VARCHAR title
        TEXT description
        DECIMAL max_score
        DATETIME start_time
        DATETIME end_time
    }
    quiz_submissions {
        INT id PK
        INT quiz_session_id FK
        INT student_id FK
        TEXT answer
        DECIMAL score
        DATETIME submitted_at
    }
    engagement_scores {
        INT id PK
        INT student_id FK
        INT course_id FK
        DECIMAL attendance_score
        DECIMAL quiz_score
        DECIMAL interaction_score
        DECIMAL total_score
        DATETIME calculated_at
    }
    users ||--o{ courses : teaches
    courses ||--o{ class_sessions : contains
    class_sessions ||--o{ attendance_methods : provides
    class_sessions ||--o{ attendance_records : records
    attendance_methods o|--o{ attendance_records : uses
    users ||--o{ attendance_records : checks_in
    users ||--o{ interaction_logs : interacts
    class_sessions ||--o{ interaction_logs : contains
    class_sessions ||--o{ quiz_sessions : contains
    quiz_sessions ||--o{ quiz_submissions : receives
    users ||--o{ quiz_submissions : submits
    users ||--o{ engagement_scores : receives
    courses ||--o{ engagement_scores : evaluates
```

## Proposed constraints
- All IDs: INT AUTO_INCREMENT PRIMARY KEY. Foreign keys use matching INT types.
- users: full_name VARCHAR(100), email VARCHAR(150), password_hash VARCHAR(255), role ENUM('admin','lecturer','student').
- courses: course_code VARCHAR(30), course_name VARCHAR(150).
- class_sessions: title VARCHAR(150), status ENUM('scheduled','active','completed').
- attendance_methods: method_type ENUM('qr','code','manual'), token VARCHAR(255), nullable for manual methods.
- attendance_records: status ENUM('present','late','absent'), UNIQUE(student_id,class_session_id); attendance_method_id and checked_in_at nullable for absence. Method must belong to the same session.
- interaction_logs: interaction_type ENUM('question','answer','discussion'), points nonnegative.
- quiz_sessions: title VARCHAR(150), max_score DECIMAL(6,2) positive.
- quiz_submissions: score DECIMAL(6,2), nullable until graded, between zero and max_score; UNIQUE(quiz_session_id,student_id) if one attempt is allowed.
- engagement_scores: all score fields DECIMAL(5,2), normalized to 0–100; UNIQUE(student_id,course_id).
- Validate role of referenced users and start/end times. Use password_hash() and password_verify().

## Open decisions
The nine-table design does not represent course enrollment. Confirm whether a tenth course_enrollments table is allowed; otherwise absence detection and course membership cannot be reliably determined. Alert thresholds, score weights and quiz retry policy require team approval. This ERD is not an executable SQL schema.

## Ownership
- Quỳnh Anh: users, courses
- Huân: class_sessions, attendance_methods
- Hiếu: quiz_sessions, quiz_submissions
- Hải: attendance_records, interaction_logs, engagement_scores
