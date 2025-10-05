-- Enhanced Result Management Schema

-- Students table for tracking individual students
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    class_level VARCHAR(20) NOT NULL,
    section VARCHAR(10) NULL,
    roll_number VARCHAR(20) NULL,
    parent_name VARCHAR(100) NULL,
    parent_phone VARCHAR(20) NULL,
    parent_email VARCHAR(100) NULL,
    admission_date DATE NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admin_users(id)
);

-- Exams table for organizing exam schedules
CREATE TABLE IF NOT EXISTS exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_name VARCHAR(100) NOT NULL,
    exam_type ENUM('terminal', 'half_yearly', 'annual', 'board', 'unit_test', 'monthly') NOT NULL,
    class_level VARCHAR(20) NOT NULL,
    exam_date DATE NOT NULL,
    total_marks INT DEFAULT 100,
    passing_marks INT DEFAULT 40,
    academic_year VARCHAR(10) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admin_users(id)
);

-- Subjects table for organizing subjects
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) UNIQUE NOT NULL,
    class_level VARCHAR(20) NOT NULL,
    is_mandatory BOOLEAN DEFAULT TRUE,
    credit_hours INT DEFAULT 1,
    is_active BOOLEAN DEFAULT TRUE,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES admin_users(id)
);

-- Individual student exam results
CREATE TABLE IF NOT EXISTS student_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    exam_id INT NOT NULL,
    subject_id INT NOT NULL,
    marks_obtained DECIMAL(5,2) NOT NULL,
    total_marks DECIMAL(5,2) NOT NULL,
    percentage DECIMAL(5,2) GENERATED ALWAYS AS ((marks_obtained / total_marks) * 100) STORED,
    grade ENUM('A+', 'A', 'B+', 'B', 'C+', 'C', 'D', 'E', 'F') NULL,
    is_absent BOOLEAN DEFAULT FALSE,
    remarks TEXT NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES admin_users(id),
    UNIQUE KEY unique_student_exam_subject (student_id, exam_id, subject_id)
);

-- Overall student performance summary
CREATE TABLE IF NOT EXISTS student_performance_summary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    exam_id INT NOT NULL,
    total_marks_obtained DECIMAL(8,2) NOT NULL,
    total_marks_possible DECIMAL(8,2) NOT NULL,
    overall_percentage DECIMAL(5,2) GENERATED ALWAYS AS ((total_marks_obtained / total_marks_possible) * 100) STORED,
    overall_grade ENUM('A+', 'A', 'B+', 'B', 'C+', 'C', 'D', 'E', 'F') NULL,
    class_rank INT NULL,
    status ENUM('pass', 'fail', 'promoted', 'detained') DEFAULT 'pass',
    attendance_percentage DECIMAL(5,2) NULL,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES admin_users(id),
    UNIQUE KEY unique_student_exam (student_id, exam_id)
);

-- Insert sample subjects
INSERT INTO subjects (subject_name, subject_code, class_level, is_mandatory) VALUES
('Mathematics', 'MATH', 'Grade 10', TRUE),
('Science', 'SCI', 'Grade 10', TRUE),
('English', 'ENG', 'Grade 10', TRUE),
('Social Studies', 'SOC', 'Grade 10', TRUE),
('Nepali', 'NEP', 'Grade 10', TRUE),
('Computer Science', 'COMP', 'Grade 10', FALSE),
('Mathematics', 'MATH', 'Grade 9', TRUE),
('Science', 'SCI', 'Grade 9', TRUE),
('English', 'ENG', 'Grade 9', TRUE),
('Social Studies', 'SOC', 'Grade 9', TRUE),
('Nepali', 'NEP', 'Grade 9', TRUE);

-- Insert sample students
INSERT INTO students (student_id, full_name, class_level, section, roll_number, parent_name, parent_phone) VALUES
('STU001', 'Aakash Sharma', 'Grade 10', 'A', '001', 'Ramesh Sharma', '+977-9841234567'),
('STU002', 'Bimala Thapa', 'Grade 10', 'A', '002', 'Sita Thapa', '+977-9841234568'),
('STU003', 'Chandra Bahadur Rai', 'Grade 10', 'A', '003', 'Dil Bahadur Rai', '+977-9841234569'),
('STU004', 'Deepika Gurung', 'Grade 10', 'B', '004', 'Krishna Gurung', '+977-9841234570'),
('STU005', 'Eshwar Pandey', 'Grade 10', 'B', '005', 'Govinda Pandey', '+977-9841234571'),
('STU006', 'Fulmaya Magar', 'Grade 9', 'A', '006', 'Tek Bahadur Magar', '+977-9841234572'),
('STU007', 'Gita Shrestha', 'Grade 9', 'A', '007', 'Madhav Shrestha', '+977-9841234573'),
('STU008', 'Hari Prasad Joshi', 'Grade 9', 'B', '008', 'Bishnu Joshi', '+977-9841234574'),
('STU009', 'Indira Khatri', 'Grade 9', 'B', '009', 'Surya Khatri', '+977-9841234575'),
('STU010', 'Janak Adhikari', 'Grade 9', 'C', '010', 'Naresh Adhikari', '+977-9841234576');

-- Insert sample exams
INSERT INTO exams (exam_name, exam_type, class_level, exam_date, total_marks, academic_year) VALUES
('First Terminal Exam', 'terminal', 'Grade 10', '2024-06-15', 500, '2024-2025'),
('Half Yearly Exam', 'half_yearly', 'Grade 10', '2024-09-15', 500, '2024-2025'),
('Annual Exam', 'annual', 'Grade 10', '2024-12-15', 500, '2024-2025'),
('First Terminal Exam', 'terminal', 'Grade 9', '2024-06-15', 500, '2024-2025'),
('Half Yearly Exam', 'half_yearly', 'Grade 9', '2024-09-15', 500, '2024-2025'),
('Annual Exam', 'annual', 'Grade 9', '2024-12-15', 500, '2024-2025');

-- Insert sample student results for demonstration
-- Grade 10 First Terminal Exam Results
INSERT INTO student_results (student_id, exam_id, subject_id, marks_obtained, total_marks, grade) VALUES
-- Aakash Sharma (top performer)
(1, 1, 1, 95, 100, 'A+'), -- Mathematics
(1, 1, 2, 92, 100, 'A+'), -- Science
(1, 1, 3, 88, 100, 'A'),  -- English
(1, 1, 4, 90, 100, 'A+'), -- Social Studies
(1, 1, 5, 85, 100, 'A'),  -- Nepali

-- Bimala Thapa
(2, 1, 1, 82, 100, 'A'),  -- Mathematics
(2, 1, 2, 85, 100, 'A'),  -- Science
(2, 1, 3, 90, 100, 'A+'), -- English
(2, 1, 4, 88, 100, 'A'),  -- Social Studies
(2, 1, 5, 87, 100, 'A'),  -- Nepali

-- Chandra Bahadur Rai
(3, 1, 1, 78, 100, 'B+'), -- Mathematics
(3, 1, 2, 80, 100, 'A'),  -- Science
(3, 1, 3, 75, 100, 'B+'), -- English
(3, 1, 4, 82, 100, 'A'),  -- Social Studies
(3, 1, 5, 79, 100, 'B+'), -- Nepali

-- Deepika Gurung
(4, 1, 1, 88, 100, 'A'),  -- Mathematics
(4, 1, 2, 91, 100, 'A+'), -- Science
(4, 1, 3, 85, 100, 'A'),  -- English
(4, 1, 4, 89, 100, 'A'),  -- Social Studies
(4, 1, 5, 86, 100, 'A'),  -- Nepali

-- Eshwar Pandey
(5, 1, 1, 72, 100, 'B+'), -- Mathematics
(5, 1, 2, 74, 100, 'B+'), -- Science
(5, 1, 3, 71, 100, 'B'),  -- English
(5, 1, 4, 76, 100, 'B+'), -- Social Studies
(5, 1, 5, 73, 100, 'B+'); -- Nepali

-- Calculate and insert performance summaries
INSERT INTO student_performance_summary (student_id, exam_id, total_marks_obtained, total_marks_possible, overall_grade, class_rank, status) VALUES
(1, 1, 450, 500, 'A+', 1, 'pass'),
(2, 1, 432, 500, 'A', 2, 'pass'),
(4, 1, 439, 500, 'A', 3, 'pass'),
(3, 1, 394, 500, 'B+', 4, 'pass'),
(5, 1, 366, 500, 'B+', 5, 'pass');
