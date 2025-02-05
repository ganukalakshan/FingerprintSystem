CREATE DATABASE IF NOT EXISTS fba_system;
USE fba_system;

CREATE TABLE `degree_program` (
  `degree_id` VARCHAR(20) NOT NULL,
  `degree_name` VARCHAR(60) NOT NULL,
  PRIMARY KEY (`degree_id`)
);

CREATE TABLE `student` (
  `student_id` VARCHAR(20) NOT NULL,
  `initial_with_name` VARCHAR(60) NOT NULL,
  `degree_id` VARCHAR(20),
  `batch` INT NOT NULL,
  `DOB` DATE NOT NULL,
  `gender` VARCHAR(10) NOT NULL,
  `email` VARCHAR(60),
  `password` VARCHAR(60),
  PRIMARY KEY (`student_id`),
  INDEX `degree_id_idx` (`degree_id` ASC),
  CONSTRAINT `fk_degree_id`
    FOREIGN KEY (`degree_id`)
    REFERENCES `degree_program` (`degree_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT
);

CREATE TABLE `student_contact` (
  `student_id` VARCHAR(20) NOT NULL,
  `phone_number` INT NOT NULL,
  INDEX `student_id_idx` (`student_id` ASC),
  CONSTRAINT `fk_student_id_contact`
    FOREIGN KEY (`student_id`)
    REFERENCES `student` (`student_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT
);

CREATE TABLE `lecture` (
  `lecture_id` VARCHAR(20) NOT NULL,
  `initial_with_name` VARCHAR(60) NOT NULL,
  `DOB` DATE NOT NULL,
  `gender` VARCHAR(10) NOT NULL,
  `email` VARCHAR(60) NOT NULL,
  `password` VARCHAR(60) NOT NULL,
  PRIMARY KEY (`lecture_id`)
);

CREATE TABLE `lecture_contact` (
  `lecture_id` VARCHAR(20) NOT NULL,
  `phone_number` INT NOT NULL,
  INDEX `lecture_id_idx` (`lecture_id` ASC),
  CONSTRAINT `fk_lecture_id_contact`
    FOREIGN KEY (`lecture_id`)
    REFERENCES `lecture` (`lecture_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT
);

CREATE TABLE `session` (
  `session_number` VARCHAR(10) NOT NULL,
  `date` DATE NOT NULL,
  `time` TIME NOT NULL,
  PRIMARY KEY (`session_number`)
);

CREATE TABLE `module` (
  `module_id` VARCHAR(20) NOT NULL,
  `module_name` VARCHAR(60) NOT NULL,
  `degree_id` VARCHAR(20) NOT NULL,
  `year` INT NOT NULL,
  `semester` INT NOT NULL,
  PRIMARY KEY (`module_id`),
  CONSTRAINT `fk_degree_id_module`
    FOREIGN KEY (`degree_id`)
    REFERENCES `degree_program` (`degree_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT
);

CREATE TABLE `attendance` (
  `biometric_id` VARBINARY(100) NOT NULL,
  `student_id` VARCHAR(20) NOT NULL,
  `date` DATE NOT NULL,
  `time` TIME NOT NULL,
  CONSTRAINT `fk_student_id_attendance`
    FOREIGN KEY (`student_id`)
    REFERENCES `student` (`student_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT
);

CREATE TABLE `lecture_module` (
  `module_id` VARCHAR(20) NOT NULL,
  `lecture_id` VARCHAR(20) NOT NULL,
  CONSTRAINT `fk_module_id_lecture_module`
    FOREIGN KEY (`module_id`)
    REFERENCES `module` (`module_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT,
  CONSTRAINT `fk_lecture_id_lecture_module`
    FOREIGN KEY (`lecture_id`)
    REFERENCES `lecture` (`lecture_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT
);

CREATE TABLE `student_session_module` (
  `session_number` VARCHAR(10) NOT NULL,
  `module_id` VARCHAR(20) NOT NULL,
  `student_id` VARCHAR(20) NOT NULL,
  `status` INT NOT NULL,
  CONSTRAINT `fk_session_number_ssm`
    FOREIGN KEY (`session_number`)
    REFERENCES `session` (`session_number`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT,
  CONSTRAINT `fk_module_id_ssm`
    FOREIGN KEY (`module_id`)
    REFERENCES `module` (`module_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT,
  CONSTRAINT `fk_student_id_ssm`
    FOREIGN KEY (`student_id`)
    REFERENCES `student` (`student_id`)
    ON DELETE RESTRICT
    ON UPDATE RESTRICT
);
