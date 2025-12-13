CREATE TABLE `users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('student', 'admin') DEFAULT 'student',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE `courses` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `title_en` VARCHAR(255) NOT NULL,
  `title_am` VARCHAR(255) NOT NULL,
  `description_en` TEXT NOT NULL,
  `description_am` TEXT NOT NULL,
  `grade_level` VARCHAR(50),
  `subject` VARCHAR(100),
  `language` VARCHAR(50),
  `price` DECIMAL(10, 2) DEFAULT 0.00,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE `lessons` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `course_id` INT,
  `title_en` VARCHAR(255) NOT NULL,
  `title_am` VARCHAR(255) NOT NULL,
  `video_url` VARCHAR(255),
  `pdf_resource` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
);

CREATE TABLE `enrollments` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT,
  `course_id` INT,
  `enrollment_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('active', 'completed') DEFAULT 'active',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
);

CREATE TABLE `subscriptions` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT,
  `start_date` DATE,
  `end_date` DATE,
  `status` ENUM('active', 'expired') DEFAULT 'active',
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

CREATE TABLE `payments` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT,
  `course_id` INT,
  `payment_method` VARCHAR(50),
  `amount` DECIMAL(10, 2),
  `status` VARCHAR(50),
  `transaction_id` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
);

CREATE TABLE `certificates` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT,
  `course_id` INT,
  `certificate_url` VARCHAR(255),
  `date_issued` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
);

CREATE TABLE `reviews` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT,
  `course_id` INT,
  `rating` INT,
  `comment` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`id`) ON DELETE CASCADE
);

-- Insert Sample Data
INSERT INTO `courses` (`id`, `title_en`, `title_am`, `description_en`, `description_am`, `grade_level`, `subject`, `language`, `price`) VALUES
(1, 'Physics', 'ፊዚክስ', 'A comprehensive course on Physics.', 'ስለ ፊዚክስ አጠቃላይ ትምህርት።', 'Grade 9', 'Physics', 'English', 150.00),
(2, 'Mathematics', 'ሒሳብ', 'Learn the fundamentals of Mathematics.', 'የሂሳብ መሰረታዊ መርሆችን ይማሩ።', 'Grade 10', 'Mathematics', 'Amharic', 150.00),
(3, 'Chemistry', 'ኬሚስትሪ', 'Explore the world of Chemistry.', 'የኬሚስትሪን ዓለም ያስሱ።', 'Grade 11', 'Chemistry', 'English', 200.00),
(4, 'Biology', 'ባዮሎጂ', 'Discover the wonders of Biology.', 'የባዮሎጂን አስደናቂ ነገሮች ያግኙ።', 'Grade 12', 'Biology', 'Amharic', 200.00),
(5, 'Python for Beginners', 'ለጀማሪዎች ፓይዘን', 'A beginner-friendly introduction to Python programming.', 'ለጀማሪዎች ተስማሚ የሆነ የፓይዘን ፕሮግራሚንግ መግቢያ።', 'University', 'Programming', 'English', 300.00);

INSERT INTO `lessons` (`course_id`, `title_en`, `title_am`, `video_url`, `pdf_resource`) VALUES
(1, 'Introduction to Mechanics', 'የሜካኒክስ መግቢያ', 'https://www.youtube.com/embed/dQw4w9WgXcQ', '/uploads/resources/physics-intro.pdf');
