-- Check current table structure
DESC students;

-- If level column is missing, run this:
ALTER TABLE students ADD COLUMN level VARCHAR(50) NOT NULL AFTER program_of_study;

-- Verify it was added
DESC students;
