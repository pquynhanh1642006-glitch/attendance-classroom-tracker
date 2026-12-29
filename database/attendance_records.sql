
USE attendance_tracker;

CREATE TABLE IF NOT EXISTS attendance_records (
    id INT AUTO_INCREMENT PRIMARY KEY,

    student_id INT NOT NULL,
    class_session_id INT NOT NULL,
    attendance_method_id INT NULL,

    status ENUM('present', 'late', 'absent')
        NOT NULL,

    checked_in_at DATETIME NULL,

    CONSTRAINT uq_attendance_student_session
        UNIQUE (student_id, class_session_id),

    CONSTRAINT fk_attendance_student
        FOREIGN KEY (student_id)
        REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_attendance_session
        FOREIGN KEY (class_session_id)
        REFERENCES class_sessions(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    CONSTRAINT fk_attendance_method
        FOREIGN KEY (attendance_method_id)
        REFERENCES attendance_methods(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
