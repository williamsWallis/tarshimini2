-- Fix: Add the level column if it doesn't exist
-- Run this in phpMyAdmin if you already have the students table

ALTER TABLE students ADD COLUMN level VARCHAR(50) NOT NULL AFTER program_of_study;
