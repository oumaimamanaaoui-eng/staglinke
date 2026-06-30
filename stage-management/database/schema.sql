-- ============================================================
-- StageLink - Base de données complète
-- Importer dans phpMyAdmin DANS CET ORDRE : schema.sql puis seed.sql
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `stagelink`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `stagelink`;

-- Table users (comptes de connexion)
CREATE TABLE IF NOT EXISTS `users` (
  `id`         INT          AUTO_INCREMENT PRIMARY KEY,
  `email`      VARCHAR(191) NOT NULL UNIQUE,
  `password`   VARCHAR(255) NOT NULL,
  `role`       ENUM('student','company','admin') NOT NULL DEFAULT 'student',
  `is_active`  TINYINT(1)   NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table students (profil étudiant)
CREATE TABLE IF NOT EXISTS `students` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`       INT NOT NULL UNIQUE,
  `first_name`    VARCHAR(100) NOT NULL DEFAULT '',
  `last_name`     VARCHAR(100) NOT NULL DEFAULT '',
  `phone`         VARCHAR(20)  DEFAULT NULL,
  `city`          VARCHAR(100) DEFAULT NULL,
  `university`    VARCHAR(200) DEFAULT NULL,
  `field_of_study`VARCHAR(200) DEFAULT NULL,
  `bio`           TEXT         DEFAULT NULL,
  `skills`        TEXT         DEFAULT NULL,
  `avatar`        VARCHAR(255) DEFAULT NULL,
  `cv_path`       VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table companies (profil entreprise)
CREATE TABLE IF NOT EXISTS `companies` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`     INT NOT NULL UNIQUE,
  `name`        VARCHAR(200) NOT NULL DEFAULT '',
  `sector`      VARCHAR(100) DEFAULT NULL,
  `description` TEXT         DEFAULT NULL,
  `city`        VARCHAR(100) DEFAULT NULL,
  `website`     VARCHAR(255) DEFAULT NULL,
  `phone`       VARCHAR(20)  DEFAULT NULL,
  `logo`        VARCHAR(255) DEFAULT NULL,
  `is_verified` TINYINT(1)   NOT NULL DEFAULT 0,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table internships (offres de stage)
CREATE TABLE IF NOT EXISTS `internships` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `company_id`   INT NOT NULL,
  `title`        VARCHAR(200) NOT NULL,
  `description`  TEXT         DEFAULT NULL,
  `requirements` TEXT         DEFAULT NULL,
  `city`         VARCHAR(100) DEFAULT NULL,
  `duration`     VARCHAR(50)  DEFAULT NULL,
  `type`         ENUM('stage','alternance','cdi','cdd') NOT NULL DEFAULT 'stage',
  `skills`       TEXT         DEFAULT NULL,
  `salary`       VARCHAR(50)  DEFAULT NULL,
  `deadline`     DATE         DEFAULT NULL,
  `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
  `views`        INT          NOT NULL DEFAULT 0,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`company_id`) REFERENCES `companies`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table applications (candidatures)
CREATE TABLE IF NOT EXISTS `applications` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `internship_id`INT NOT NULL,
  `student_id`   INT NOT NULL,
  `cv_path`      VARCHAR(255) DEFAULT NULL,
  `cover_letter` TEXT         DEFAULT NULL,
  `status`       ENUM('pending','accepted','rejected','interview') NOT NULL DEFAULT 'pending',
  `applied_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_app` (`internship_id`,`student_id`),
  FOREIGN KEY (`internship_id`) REFERENCES `internships`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`student_id`)    REFERENCES `students`(`id`)    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table notifications
CREATE TABLE IF NOT EXISTS `notifications` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `title`      VARCHAR(200) NOT NULL,
  `message`    TEXT         DEFAULT NULL,
  `type`       ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `is_read`    TINYINT(1)   NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
