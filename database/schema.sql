CREATE DATABASE IF NOT EXISTS student_teacher_booking
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE student_teacher_booking;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS teachers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  department VARCHAR(100) NOT NULL,
  subject VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_teacher_search (name, department, subject),
  INDEX idx_teacher_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_student_email (email),
  INDEX idx_student_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointment_slots (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  teacher_id INT UNSIGNED NOT NULL,
  slot_date DATE NOT NULL,
  slot_time TIME NOT NULL,
  status ENUM('available', 'booked') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_slot_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
  UNIQUE KEY uq_teacher_slot (teacher_id, slot_date, slot_time),
  INDEX idx_slot_status_date (status, slot_date),
  INDEX idx_slot_teacher (teacher_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS appointments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id INT UNSIGNED NOT NULL,
  teacher_id INT UNSIGNED NOT NULL,
  slot_id INT UNSIGNED NOT NULL,
  date DATE NOT NULL,
  time TIME NOT NULL,
  status ENUM('pending', 'approved', 'cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_appointment_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  CONSTRAINT fk_appointment_teacher FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
  CONSTRAINT fk_appointment_slot FOREIGN KEY (slot_id) REFERENCES appointment_slots(id) ON DELETE CASCADE,
  UNIQUE KEY uq_appointment_slot (slot_id),
  INDEX idx_appointment_teacher_status (teacher_id, status),
  INDEX idx_appointment_student_status (student_id, status),
  INDEX idx_appointment_schedule (date, time)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sender_id INT UNSIGNED NOT NULL,
  sender_role ENUM('student', 'teacher') NOT NULL,
  receiver_id INT UNSIGNED NOT NULL,
  receiver_role ENUM('student', 'teacher') NOT NULL,
  message TEXT NOT NULL,
  timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_message_receiver (receiver_role, receiver_id, timestamp),
  INDEX idx_message_sender (sender_role, sender_id, timestamp)
) ENGINE=InnoDB;
