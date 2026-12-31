# Attendance & Classroom Engagement Tracker — ERD

Draft for team review. Database: `attendance_tracker`.

This version uses ten tables. The additional `course_enrollments` table records which students are enrolled in each course, so the system can determine the expected attendance roster for every class session.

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
    course_enrollments {
        INT id PK
        INT student_id FK
        INT course_id FK
        DATETIME enrolled_at
        ENUM status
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
    users ||--o{ course_enrollments : enrolls
    courses ||--o{ course_enrollments : has_students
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

- All IDs: `INT AUTO_INCREMENT PRIMARY KEY`. Foreign keys use matching `INT` types.
- `users`: `full_name VARCHAR(100)`, `email VARCHAR(150)`, `password_hash VARCHAR(255)`, `role ENUM('admin','lecturer','student')`.
- `courses`: `course_code VARCHAR(30)`, `course_name VARCHAR(150)`.
- `course_enrollments`: `enrolled_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP`; `status ENUM('active','completed','dropped')`; `UNIQUE(student_id, course_id)`. The referenced user must have role `student`; validate this in the application layer.
- `class_sessions`: `title VARCHAR(150)`, `status ENUM('scheduled','active','completed')`.
- `attendance_methods`: `method_type ENUM('qr','code','manual')`, `token VARCHAR(255)`, nullable for manual methods.
- `attendance_records`: `status ENUM('present','late','absent')`, `UNIQUE(student_id, class_session_id)`; `attendance_method_id` and `checked_in_at` nullable for absence. Method must belong to the same session.
- `interaction_logs`: `interaction_type ENUM('question','answer','discussion')`, `points` nonnegative.
- `quiz_sessions`: `title VARCHAR(150)`, `max_score DECIMAL(6,2)` positive.
- `quiz_submissions`: `score DECIMAL(6,2)`, nullable until graded, between zero and `max_score`; `UNIQUE(quiz_session_id, student_id)` if one attempt is allowed.
- `engagement_scores`: all score fields `DECIMAL(5,2)`, normalized to 0–100; `UNIQUE(student_id, course_id)`.
- Validate user roles and start/end times. Use `password_hash()` and `password_verify()`.

## Course enrollment and attendance roster

For a class session, the expected student roster is obtained by joining `class_sessions.course_id` to `course_enrollments.course_id` and selecting enrollments with `status = 'active'`.

After the session, the application can create an `attendance_records` row with `status = 'absent'` for each enrolled student who has no attendance record for that session. The unique constraint on `(student_id, class_session_id)` prevents duplicate attendance records.

The `course_enrollments` table therefore allows the system to distinguish students who are expected to attend from users who are not enrolled in that course.

## Naming decision

- Use `engagement_scores` as the canonical table name for calculated attendance, quiz, interaction, and total scores at course level.
- Use `interaction_logs` for individual participation events and their raw points.
- Do not use `interaction_scores` as a table name. `interaction_score` remains the name of the score component stored in `engagement_scores`.

## Open decisions

Alert thresholds, score weights, and quiz retry policy still require team approval. This ERD is not an executable SQL schema.

## Ownership

- Quỳnh Anh: `users`, `courses`
- `course_enrollments`: to be assigned by the team
- Huân: `class_sessions`, `attendance_methods`
- Hiếu: `quiz_sessions`, `quiz_submissions`
- Hải: `attendance_records`, `interaction_logs`, `engagement_scores`
