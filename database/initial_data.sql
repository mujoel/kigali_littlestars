-- Insert sample staff user
INSERT INTO users (email, password, role, full_name, phone) VALUES 
('staff@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff', 'Jane Smith', '+250788111111');

-- Insert sample classes
INSERT INTO classes (name, teacher_id) VALUES 
('Baby Class (2-3 years)', 1),
('Preschool (3-4 years)', 1),
('Top Class (4-5 years)', 1);

-- Insert sample parent user
INSERT INTO users (email, password, role, full_name, phone) VALUES 
('parent@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'John Doe', '+250788000000');

-- Insert sample student
INSERT INTO students (full_name, date_of_birth, parent_id, class_id) VALUES 
('Sarah Johnson', '2020-05-15', 2, 1);

-- Insert sample attendance
INSERT INTO attendance (student_id, date, status) VALUES 
(1, '2025-08-01', 'present'),
(1, '2025-08-02', 'present'),
(1, '2025-08-03', 'late');

-- Insert sample progress report
INSERT INTO progress_reports (student_id, date, academic_performance, behavior, teacher_comments) VALUES 
(1, '2025-07-31', 'Sarah is showing great progress in counting and recognizing numbers.', 'Very well-behaved in class.', 'Keep up the good work!');
