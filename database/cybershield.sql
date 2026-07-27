-- ============================================================
-- CyberShield - Complete MySQL Database Schema
-- Version: 1.0.0
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- ============================================================
-- Drop tables if exist (for clean reinstall)
-- ============================================================
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `certificates`;
DROP TABLE IF EXISTS `user_badges`;
DROP TABLE IF EXISTS `badges`;
DROP TABLE IF EXISTS `bookmarks`;
DROP TABLE IF EXISTS `leaderboard`;
DROP TABLE IF EXISTS `answers`;
DROP TABLE IF EXISTS `quiz_attempts`;
DROP TABLE IF EXISTS `results`;
DROP TABLE IF EXISTS `options`;
DROP TABLE IF EXISTS `questions`;
DROP TABLE IF EXISTS `quizzes`;
DROP TABLE IF EXISTS `videos`;
DROP TABLE IF EXISTS `articles`;
DROP TABLE IF EXISTS `learning_tips`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `settings`;

-- ============================================================
-- Table: roles
-- ============================================================
CREATE TABLE `roles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_role_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`name`, `description`) VALUES
('admin', 'Full system administrator'),
('user', 'Regular platform user');

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` INT UNSIGNED NOT NULL DEFAULT 2,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `full_name` VARCHAR(100) DEFAULT NULL,
  `avatar` VARCHAR(255) DEFAULT 'default.png',
  `bio` TEXT DEFAULT NULL,
  `xp` INT UNSIGNED NOT NULL DEFAULT 0,
  `level` INT UNSIGNED NOT NULL DEFAULT 1,
  `streak` INT UNSIGNED NOT NULL DEFAULT 0,
  `last_activity` DATE DEFAULT NULL,
  `email_verified` TINYINT(1) NOT NULL DEFAULT 0,
  `verify_token` VARCHAR(100) DEFAULT NULL,
  `reset_token` VARCHAR(100) DEFAULT NULL,
  `reset_expires` DATETIME DEFAULT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `theme` VARCHAR(20) NOT NULL DEFAULT 'dark',
  `language` VARCHAR(10) NOT NULL DEFAULT 'en',
  `notification_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`),
  UNIQUE KEY `uq_email` (`email`),
  KEY `fk_user_role` (`role_id`),
  CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin user: password = Admin@123
INSERT INTO `users` (`role_id`, `username`, `email`, `password`, `full_name`, `email_verified`, `is_active`) VALUES
(1, 'admin', 'admin@cybershield.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'CyberShield Admin', 1, 1),
(2, 'john_doe', 'john@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John Doe', 1, 1),
(2, 'jane_smith', 'jane@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane Smith', 1, 1),
(2, 'alice_wonder', 'alice@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Alice Wonder', 1, 1),
(2, 'bob_secure', 'bob@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bob Secure', 1, 1);

-- ============================================================
-- Table: categories
-- ============================================================
CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `icon` VARCHAR(100) NOT NULL DEFAULT 'fa-shield-alt',
  `color` VARCHAR(20) NOT NULL DEFAULT '#6366f1',
  `difficulty` ENUM('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cat_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`name`, `slug`, `description`, `icon`, `color`, `difficulty`, `sort_order`) VALUES
('Phishing Attacks', 'phishing', 'Learn to identify and avoid phishing emails, links, and fraudulent websites.', 'fa-fish', '#ef4444', 'beginner', 1),
('Malware & Viruses', 'malware', 'Understand different types of malware, how they spread, and how to protect yourself.', 'fa-bug', '#f97316', 'intermediate', 2),
('Ransomware', 'ransomware', 'Understand ransomware attacks, prevention strategies, and recovery techniques.', 'fa-lock', '#dc2626', 'advanced', 3),
('Password Security', 'passwords', 'Master strong password creation, password managers, and authentication best practices.', 'fa-key', '#8b5cf6', 'beginner', 4),
('Social Engineering', 'social-engineering', 'Recognize manipulation tactics used by cybercriminals to exploit human behavior.', 'fa-user-secret', '#ec4899', 'intermediate', 5),
('Email Security', 'email-security', 'Best practices for secure email communication and identifying email threats.', 'fa-envelope-open-text', '#06b6d4', 'beginner', 6),
('Cloud Security', 'cloud-security', 'Protecting data and applications in cloud environments.', 'fa-cloud', '#3b82f6', 'advanced', 7),
('WiFi Security', 'wifi-security', 'Stay safe on wireless networks, understand vulnerabilities and best practices.', 'fa-wifi', '#10b981', 'beginner', 8),
('Mobile Security', 'mobile-security', 'Securing smartphones and mobile devices against threats.', 'fa-mobile-alt', '#f59e0b', 'intermediate', 9),
('OTP & SMS Fraud', 'otp-fraud', 'Understand OTP scams, SIM swapping, and how to protect your accounts.', 'fa-sms', '#84cc16', 'beginner', 10),
('QR Code Scams', 'qr-scams', 'Identify malicious QR codes and quishing attacks.', 'fa-qrcode', '#a855f7', 'beginner', 11),
('Deepfake Threats', 'deepfake', 'Recognize AI-generated fake media used in cybercrime.', 'fa-robot', '#14b8a6', 'advanced', 12);

-- ============================================================
-- Table: quizzes
-- ============================================================
CREATE TABLE `quizzes` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `difficulty` ENUM('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
  `time_limit` INT UNSIGNED NOT NULL DEFAULT 600 COMMENT 'in seconds',
  `pass_score` INT UNSIGNED NOT NULL DEFAULT 60 COMMENT 'percentage',
  `xp_reward` INT UNSIGNED NOT NULL DEFAULT 50,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `attempts_allowed` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '0=unlimited',
  `show_answers` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_quiz_cat` (`category_id`),
  KEY `fk_quiz_user` (`created_by`),
  CONSTRAINT `fk_quiz_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_quiz_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `quizzes` (`category_id`, `title`, `description`, `difficulty`, `time_limit`, `pass_score`, `xp_reward`, `created_by`) VALUES
(1, 'Phishing Awareness Basics', 'Test your ability to identify phishing attempts in emails and websites.', 'beginner', 600, 60, 50, 1),
(1, 'Advanced Phishing Detection', 'Advanced scenarios including spear phishing and whaling attacks.', 'advanced', 900, 70, 100, 1),
(2, 'Malware Identification', 'Identify different types of malware and their behaviors.', 'intermediate', 720, 65, 75, 1),
(3, 'Ransomware Response', 'Learn proper ransomware prevention and incident response.', 'advanced', 900, 70, 100, 1),
(4, 'Password Security Mastery', 'Test your password creation and management knowledge.', 'beginner', 480, 60, 50, 1),
(5, 'Social Engineering Defense', 'Recognize social engineering tactics and manipulation strategies.', 'intermediate', 720, 65, 75, 1),
(6, 'Email Security Essentials', 'Email threats, SPF, DKIM, DMARC, and secure email practices.', 'beginner', 600, 60, 50, 1),
(7, 'Cloud Security Fundamentals', 'Securing cloud workloads, data, and IAM configurations.', 'advanced', 900, 70, 100, 1),
(8, 'WiFi Security Basics', 'Public WiFi risks, VPN usage, and wireless security protocols.', 'beginner', 480, 60, 50, 1),
(9, 'Mobile Device Security', 'App permissions, mobile threats, and device hardening.', 'intermediate', 600, 65, 75, 1),
(10, 'OTP Fraud Prevention', 'Understanding OTP scams, SIM swapping, and MFA bypass attacks.', 'beginner', 480, 60, 50, 1),
(11, 'QR Code Threat Awareness', 'Identifying malicious QR codes and quishing techniques.', 'beginner', 480, 60, 50, 1),
(12, 'Deepfake Detection', 'Using critical thinking to identify AI-generated fake media.', 'advanced', 720, 70, 100, 1);

-- ============================================================
-- Table: questions
-- ============================================================
CREATE TABLE `questions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `quiz_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `question_text` TEXT NOT NULL,
  `question_type` ENUM('single','multiple','image','case_study') NOT NULL DEFAULT 'single',
  `image_url` VARCHAR(255) DEFAULT NULL,
  `explanation` TEXT DEFAULT NULL,
  `difficulty` ENUM('easy','medium','hard') NOT NULL DEFAULT 'medium',
  `points` INT UNSIGNED NOT NULL DEFAULT 10,
  `risk_weight` TINYINT UNSIGNED NOT NULL DEFAULT 5 COMMENT '1-10 risk contribution',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_q_quiz` (`quiz_id`),
  KEY `fk_q_cat` (`category_id`),
  CONSTRAINT `fk_q_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_q_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: options
-- ============================================================
CREATE TABLE `options` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question_id` INT UNSIGNED NOT NULL,
  `option_text` TEXT NOT NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_opt_q` (`question_id`),
  CONSTRAINT `fk_opt_q` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Seed: Questions & Options for Quiz 1 (Phishing Basics)
-- ============================================================
INSERT INTO `questions` (`quiz_id`,`category_id`,`question_text`,`question_type`,`explanation`,`difficulty`,`points`,`risk_weight`) VALUES
(1,1,'You receive an email from "paypal-security@secure-paypal-login.com" asking you to verify your account. What should you do?','single','Legitimate companies use their official domain. Always verify the sender email domain carefully before clicking any links.','easy',10,8),
(1,1,'Which of the following is a common indicator of a phishing email?','multiple','Phishing emails often have multiple red flags: urgency, poor grammar, suspicious links, and unknown senders.','medium',15,7),
(1,1,'A link in an email shows "www.amazon.com" but when you hover over it, the URL shows "www.amaz0n-secure.ru". This is called:','single','URL masking or link spoofing is a common phishing technique where the displayed text differs from the actual hyperlink.','medium',10,8),
(1,1,'Your colleague sends you an email with a PDF attachment titled "Salary_Updates_2024.pdf". You were not expecting this. What do you do?','single','Even trusted colleagues can have compromised accounts. Verify through a secondary channel before opening unexpected attachments.','easy',10,6),
(1,1,'A website has a padlock icon (HTTPS) in the browser. Does this mean it is safe?','single','HTTPS only means the connection is encrypted. It does NOT guarantee the site is legitimate. Phishing sites also use HTTPS.','medium',10,9),
(1,1,'What is "spear phishing"?','single','Spear phishing is a targeted attack on specific individuals using personalized information to appear more credible.','medium',10,7),
(1,1,'You receive a text message claiming to be from your bank asking you to call a number urgently. What is this called?','single','Vishing (voice phishing) or smishing (SMS phishing) involves using phone/SMS to steal sensitive information.','easy',10,7),
(1,1,'Which action best protects you from phishing attacks?','multiple','Multi-factor authentication, email filtering, and security awareness training are the strongest defenses against phishing.','hard',15,8),
(1,1,'An email says "Your account will be suspended in 24 hours. Click here immediately!" This is an example of:','single','Creating urgency is a psychological manipulation tactic used in phishing to bypass rational thinking.','easy',10,6),
(1,1,'What should you check before entering credentials on any website?','multiple','Always verify the URL, look for HTTPS, check the domain spelling, and ensure the site looks legitimate before entering any credentials.','medium',15,9);

-- Options for Q1
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(1,'Click the link immediately to secure your account',0),
(1,'Report the email as phishing and delete it',1),
(1,'Reply asking for more details',0),
(1,'Forward it to friends as a warning',0);

-- Options for Q2
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(2,'Urgent request to act immediately',1),
(2,'Request from your official company domain',0),
(2,'Generic greeting like "Dear Customer"',1),
(2,'Suspicious link that does not match the sender domain',1),
(2,'Professional company letterhead',0),
(2,'Poor grammar or spelling mistakes',1);

-- Options for Q3
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(3,'Browser hijacking',0),
(3,'URL spoofing / Link masking',1),
(3,'DNS poisoning',0),
(3,'Cross-site scripting',0);

-- Options for Q4
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(4,'Open it immediately since it is from a trusted colleague',0),
(4,'Verify with your colleague via phone or a separate message before opening',1),
(4,'Save it to your desktop and scan it later',0),
(4,'Reply to the email asking if they sent it',0);

-- Options for Q5
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(5,'Yes, HTTPS guarantees the website is safe and legitimate',0),
(5,'No, HTTPS only encrypts the connection but does not verify the site is legitimate',1),
(5,'Yes, the padlock means the site is verified by the government',0),
(5,'Only if the padlock is green',0);

-- Options for Q6
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(6,'A phishing attack targeting random users',0),
(6,'A targeted phishing attack on specific individuals using personalized information',1),
(6,'A phishing attack using phone calls',0),
(6,'An attack that spreads via USB devices',0);

-- Options for Q7
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(7,'Phishing',0),
(7,'Vishing or Smishing',1),
(7,'Ransomware',0),
(7,'Man-in-the-middle attack',0);

-- Options for Q8
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(8,'Enable Multi-Factor Authentication (MFA)',1),
(8,'Use the same strong password everywhere',0),
(8,'Use email filtering and anti-phishing software',1),
(8,'Attend cybersecurity awareness training',1),
(8,'Click links only from mobile devices',0);

-- Options for Q9
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(9,'A legitimate bank notice',0),
(9,'Creating artificial urgency — a social engineering tactic',1),
(9,'A technical error notification',0),
(9,'A spam email about promotions',0);

-- Options for Q10
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(10,'The visual design of the page',0),
(10,'The exact URL in the address bar',1),
(10,'Whether the page loads fast',0),
(10,'The presence of HTTPS padlock',1),
(10,'The domain spelling and legitimacy',1),
(10,'Whether the page has a company logo',0);

-- ============================================================
-- Seed: Questions for Quiz 3 (Malware)
-- ============================================================
INSERT INTO `questions` (`quiz_id`,`category_id`,`question_text`,`question_type`,`explanation`,`difficulty`,`points`,`risk_weight`) VALUES
(3,2,'What type of malware disguises itself as legitimate software to trick users into installing it?','single','A Trojan horse appears as legitimate software but contains malicious code that executes after installation.','easy',10,7),
(3,2,'Which of the following can spread automatically across networks without user interaction?','single','A worm is self-replicating malware that spreads across networks without requiring a host file or user action.','medium',10,8),
(3,2,'What does spyware do?','single','Spyware secretly monitors user activity, collects data such as keystrokes, and sends it to attackers.','easy',10,7),
(3,2,'Which action is MOST effective in preventing malware infections?','multiple','Keeping software updated, using reputable antivirus software, and avoiding suspicious downloads are the best prevention methods.','medium',15,8),
(3,2,'A pop-up claims your computer is infected and asks you to call a number. What is this?','single','This is a scareware/tech support scam designed to trick users into paying for fake technical support.','easy',10,6),
(3,2,'What is a rootkit?','single','A rootkit is designed to gain privileged access and hide itself and other malware from the operating system and security software.','hard',10,9),
(3,2,'What is a botnet?','single','A botnet is a network of malware-infected computers controlled by an attacker to perform coordinated malicious activities.','medium',10,8),
(3,2,'Which file types are commonly used to deliver malware via email?','multiple','Malware is commonly delivered via executable files, Office documents with macros, and compressed archives containing malicious files.','medium',15,8);

-- Options for Malware Q1 (id=11)
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(11,'Virus',0),(11,'Trojan Horse',1),(11,'Worm',0),(11,'Ransomware',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(12,'Trojan',0),(12,'Spyware',0),(12,'Worm',1),(12,'Adware',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(13,'Deletes all your files',0),(13,'Secretly monitors and collects your data',1),(13,'Encrypts your hard drive',0),(13,'Blocks your internet connection',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(14,'Keep operating systems and software updated',1),(14,'Use reputable antivirus software',1),(14,'Download software only from trusted sources',1),(14,'Open all email attachments to check them',0),(14,'Disable Windows Firewall for better performance',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(15,'A legitimate antivirus warning',0),(15,'Scareware / Tech support scam',1),(15,'A Windows system notification',0),(15,'A real virus infection message',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(16,'Malware that displays advertisements',0),(16,'Malware that gains admin access and hides from security tools',1),(16,'Malware that encrypts your files',0),(16,'Malware that spreads through USB drives',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(17,'A single powerful hacking computer',0),(17,'A network of malware-infected machines controlled by an attacker',1),(17,'A type of firewall',0),(17,'A VPN network',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(18,'.exe and .bat files',1),(18,'.jpg and .png files',0),(18,'Word/Excel files with macros enabled',1),(18,'.zip and .rar archives containing malicious files',1),(18,'Plain .txt files',0);

-- ============================================================
-- Seed: Password Security Questions (Quiz 5)
-- ============================================================
INSERT INTO `questions` (`quiz_id`,`category_id`,`question_text`,`question_type`,`explanation`,`difficulty`,`points`,`risk_weight`) VALUES
(5,4,'Which of the following is the STRONGEST password?','single','Long passwords with a mix of uppercase, lowercase, numbers, and symbols that are not dictionary words are the strongest.','easy',10,9),
(5,4,'What is a password manager?','single','A password manager securely stores and generates strong, unique passwords for every website, so you only need to remember one master password.','easy',10,7),
(5,4,'How often should you change your passwords?','single','Modern guidance recommends changing passwords when there is evidence of compromise, not on a routine schedule. Use unique passwords everywhere instead.','medium',10,6),
(5,4,'What is Multi-Factor Authentication (MFA)?','single','MFA requires multiple verification factors (something you know + something you have/are), making accounts much harder to compromise.','easy',10,9),
(5,4,'Which of these passwords would take the LONGEST to crack?','single','Longer passwords with greater complexity exponentially increase the time required to crack them.','medium',10,9),
(5,4,'What is a credential stuffing attack?','single','Credential stuffing uses stolen username/password pairs from one breach to try to access other services, exploiting password reuse.','hard',10,8),
(5,4,'Which password practices are considered INSECURE?','multiple','Reusing passwords, writing them on paper, using personal info, and using short passwords are all insecure practices.','medium',15,9),
(5,4,'What is the recommended minimum length for a strong password?','single','Security experts now recommend passwords of at least 16 characters, with passphrases being an effective strategy.','easy',10,8);

-- Options for Password Questions
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(19,'P@ssw0rd',0),(19,'MyDog2024',0),(19,'tr0ub4dor&3horses!',1),(19,'12345678',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(20,'A tool that shows your password in plain text',0),(20,'Software that securely stores and generates unique passwords',1),(20,'A browser that remembers passwords in cookies',0),(20,'A two-factor authentication app',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(21,'Every 30 days',0),(21,'Every 90 days',0),(21,'When you have evidence of a breach or compromise',1),(21,'Every year on your birthday',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(22,'Using the same password everywhere',0),(22,'A security system requiring multiple verification factors to access an account',1),(22,'A complex password with special characters',0),(22,'A password generated by an algorithm',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(23,'P@ss1',0),(23,'CorrectHorseBatteryStaple2024!',1),(23,'Admin2024',0),(23,'Qwerty!@#',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(24,'Hacking passwords by guessing them letter by letter',0),(24,'Using stolen username/password pairs from one breach to access other services',1),(24,'Installing keyloggers on victim computers',0),(24,'Sending phishing emails to steal credentials',0);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(25,'Using the same password for multiple accounts',1),(25,'Writing your password on a sticky note',1),(25,'Using your birthday in your password',1),(25,'Using a password manager',0),(25,'Using passwords shorter than 8 characters',1);
INSERT INTO `options` (`question_id`,`option_text`,`is_correct`) VALUES
(26,'6 characters',0),(26,'8 characters',0),(26,'12 characters',0),(26,'16 characters or more',1);

-- ============================================================
-- Table: quiz_attempts
-- ============================================================
CREATE TABLE `quiz_attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `quiz_id` INT UNSIGNED NOT NULL,
  `status` ENUM('in_progress','completed','timed_out','abandoned') NOT NULL DEFAULT 'in_progress',
  `time_started` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `time_ended` TIMESTAMP NULL DEFAULT NULL,
  `time_remaining` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'seconds remaining',
  `current_question` INT UNSIGNED NOT NULL DEFAULT 1,
  `total_questions` INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `fk_att_user` (`user_id`),
  KEY `fk_att_quiz` (`quiz_id`),
  CONSTRAINT `fk_att_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_att_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: answers
-- ============================================================
CREATE TABLE `answers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `attempt_id` INT UNSIGNED NOT NULL,
  `question_id` INT UNSIGNED NOT NULL,
  `option_id` INT UNSIGNED DEFAULT NULL,
  `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
  `time_taken` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'seconds per question',
  `answered_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_ans_att` (`attempt_id`),
  KEY `fk_ans_q` (`question_id`),
  CONSTRAINT `fk_ans_att` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ans_q` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: results
-- ============================================================
CREATE TABLE `results` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `quiz_id` INT UNSIGNED NOT NULL,
  `attempt_id` INT UNSIGNED NOT NULL,
  `score` INT UNSIGNED NOT NULL DEFAULT 0,
  `max_score` INT UNSIGNED NOT NULL DEFAULT 0,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `correct_answers` INT UNSIGNED NOT NULL DEFAULT 0,
  `wrong_answers` INT UNSIGNED NOT NULL DEFAULT 0,
  `skipped_answers` INT UNSIGNED NOT NULL DEFAULT 0,
  `time_taken` INT UNSIGNED NOT NULL DEFAULT 0,
  `risk_score` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `risk_level` ENUM('low','medium','high','critical') NOT NULL DEFAULT 'medium',
  `passed` TINYINT(1) NOT NULL DEFAULT 0,
  `xp_earned` INT UNSIGNED NOT NULL DEFAULT 0,
  `completed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_res_user` (`user_id`),
  KEY `fk_res_quiz` (`quiz_id`),
  KEY `fk_res_att` (`attempt_id`),
  CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_res_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_res_att` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample results
INSERT INTO `results` (`user_id`,`quiz_id`,`attempt_id`,`score`,`max_score`,`percentage`,`correct_answers`,`wrong_answers`,`skipped_answers`,`time_taken`,`risk_score`,`risk_level`,`passed`,`xp_earned`) VALUES
(2,1,0,85,100,85.00,8,1,1,480,25.00,'low',1,50),
(2,5,0,90,100,90.00,9,1,0,320,15.00,'low',1,50),
(3,1,0,70,100,70.00,7,2,1,560,40.00,'medium',1,50),
(4,3,0,55,100,55.00,5,4,1,720,65.00,'high',0,25),
(5,1,0,95,100,95.00,10,0,0,380,10.00,'low',1,50);

-- ============================================================
-- Table: learning_tips
-- ============================================================
CREATE TABLE `learning_tips` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(200) NOT NULL,
  `content` TEXT NOT NULL,
  `tip_type` ENUM('tip','article','infographic','video') NOT NULL DEFAULT 'tip',
  `difficulty` ENUM('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
  `icon` VARCHAR(100) DEFAULT 'fa-lightbulb',
  `color` VARCHAR(20) DEFAULT '#6366f1',
  `thumbnail` VARCHAR(255) DEFAULT NULL,
  `read_time` INT UNSIGNED NOT NULL DEFAULT 3 COMMENT 'minutes',
  `likes` INT UNSIGNED NOT NULL DEFAULT 0,
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_tip_cat` (`category_id`),
  CONSTRAINT `fk_tip_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `learning_tips` (`category_id`,`title`,`content`,`tip_type`,`difficulty`,`icon`,`color`,`read_time`,`is_featured`,`created_by`) VALUES
(1,'How to Spot a Phishing Email in 30 Seconds','Phishing emails are one of the most common cyber threats. Here is how to spot them quickly:\n\n**1. Check the sender email address**\nLook beyond the display name. Hover over the sender and check the actual email address. Legitimate companies always use their official domain (e.g., @paypal.com, not @paypal-secure.xyz).\n\n**2. Beware of urgency and threats**\nPhishing emails create a sense of urgency: "Your account will be suspended!", "Act now!" This is a manipulation tactic to make you act without thinking.\n\n**3. Hover before you click**\nAlways hover over links to see the actual URL before clicking. If the displayed text says "amazon.com" but the link goes to "amaz0n-login.ru", it is phishing.\n\n**4. Look for grammar mistakes**\nProfessional companies proofread their emails. Poor grammar, spelling mistakes, and strange formatting are red flags.\n\n**5. Generic greetings**\nLegitimate companies address you by name. "Dear Customer" or "Dear User" suggests a mass phishing campaign.\n\n**Action**: When in doubt, go directly to the official website by typing the URL in your browser, rather than clicking email links.','article','beginner','fa-fish','#ef4444',5,1,1),
(4,'The Ultimate Guide to Creating Unbreakable Passwords','Creating strong passwords is the foundation of cybersecurity. Follow these principles:\n\n**Length is King**\nA password with 16+ characters is exponentially harder to crack than a shorter one. Use passphrases like "PurpleTiger!RunsFast#2024" instead of "P@ssw0rd".\n\n**Use a Password Manager**\nTools like Bitwarden, 1Password, or LastPass generate and store unique passwords for every site. You only remember one master password.\n\n**Never Reuse Passwords**\nIf one site is breached, attackers use "credential stuffing" to try your password everywhere. Unique passwords for every account is non-negotiable.\n\n**Enable Multi-Factor Authentication**\nMFA adds a second layer of protection. Even if your password is stolen, attackers cannot access your account without the second factor.\n\n**What Makes a Password Strong?**\n- 16+ characters\n- Mix of uppercase, lowercase, numbers, symbols\n- Not a dictionary word\n- Not personal information (birthdays, names)\n- Unique per account\n\n**Example of a strong passphrase**: `Correct#Horse$Battery!Staple2024`','article','beginner','fa-key','#8b5cf6',7,1,1),
(2,'Understanding Ransomware: Prevention and Recovery','Ransomware encrypts your files and demands payment for the decryption key. Here is what you need to know:\n\n**How Ransomware Spreads**\n- Phishing email attachments\n- Malicious downloads\n- Exploiting unpatched software vulnerabilities\n- Remote Desktop Protocol (RDP) attacks\n\n**Prevention Strategies**\n1. **Regular Backups**: Use the 3-2-1 rule: 3 copies, 2 different media, 1 offsite/cloud. Test your backups regularly.\n2. **Keep Software Updated**: Patch operating systems and applications immediately.\n3. **Email Filtering**: Block suspicious attachments at the email gateway.\n4. **Least Privilege**: Users should only have access to what they need.\n5. **Network Segmentation**: Limit lateral movement if infection occurs.\n\n**If You Are Infected**\n1. Immediately disconnect from the network\n2. Do NOT pay the ransom (no guarantee of decryption)\n3. Report to law enforcement\n4. Restore from clean backups\n5. Investigate the infection vector to prevent recurrence\n\n**Remember**: The FBI recommends against paying ransoms as it funds criminal organizations and does not guarantee data recovery.','article','intermediate','fa-lock','#dc2626',8,0,1),
(8,'Staying Safe on Public WiFi','Public WiFi networks in cafes, airports, and hotels present significant security risks. Here is how to stay safe:\n\n**Risks of Public WiFi**\n- Man-in-the-Middle (MitM) attacks\n- Evil twin (fake hotspot) attacks\n- Packet sniffing\n- Session hijacking\n\n**How to Protect Yourself**\n1. **Use a VPN**: Always use a reputable VPN on public WiFi. It encrypts your traffic, preventing interception.\n2. **Verify Network Names**: Confirm the exact network name with staff. Attackers create fake hotspots with similar names.\n3. **Use HTTPS**: Only visit sites with HTTPS. Enable "HTTPS-Only Mode" in your browser.\n4. **Avoid Sensitive Tasks**: Do not access banking, healthcare, or other sensitive accounts on public WiFi.\n5. **Disable Auto-Connect**: Turn off automatic WiFi connection on your devices.\n6. **Use Mobile Data**: For sensitive transactions, use your mobile data connection instead.\n\n**Best Practice**: Treat all public WiFi as hostile. Use a VPN every time, without exception.','tip','beginner','fa-wifi','#10b981',5,0,1),
(5,'Social Engineering: The Human Hack','Social engineering exploits human psychology rather than technical vulnerabilities. Understanding these tactics is your best defense:\n\n**Common Social Engineering Techniques**\n\n**Pretexting**: Creating a fabricated scenario to extract information. Example: "I am from IT support and need your password to fix your account."\n\n**Baiting**: Leaving infected USB drives in parking lots hoping curious employees will plug them in.\n\n**Quid Pro Quo**: Offering something (fake technical support) in exchange for information or access.\n\n**Tailgating/Piggybacking**: Following authorized personnel through secure doors without badging in.\n\n**Watering Hole**: Compromising websites that the target is known to visit.\n\n**Psychological Triggers Used**\n- Authority (pretending to be a manager, IT, or law enforcement)\n- Urgency (limited time to act)\n- Fear (threats of consequences)\n- Reciprocity (doing you a favor first)\n- Social proof (everyone else is doing it)\n\n**Defense**\n- Verify identities before sharing information\n- Establish clear security policies\n- Train employees regularly\n- Create a culture where questioning requests is encouraged, not punished','article','intermediate','fa-user-secret','#ec4899',6,1,1),
(7,'Cloud Security Best Practices for 2024','As organizations migrate to the cloud, understanding cloud-specific security is essential:\n\n**The Shared Responsibility Model**\nCloud providers (AWS, Azure, GCP) secure the infrastructure. YOU are responsible for securing your data, applications, and access configurations.\n\n**Identity and Access Management (IAM)**\n- Follow the principle of least privilege\n- Use role-based access control (RBAC)\n- Enable MFA for all accounts, especially privileged ones\n- Regularly audit and remove unused accounts\n\n**Data Protection**\n- Encrypt data at rest and in transit\n- Use customer-managed encryption keys for sensitive data\n- Classify data and apply appropriate protection policies\n- Regularly backup critical data\n\n**Network Security**\n- Use Virtual Private Clouds (VPCs)\n- Configure security groups and network ACLs properly\n- Enable cloud-native firewall services\n- Use private endpoints for sensitive services\n\n**Monitoring and Logging**\n- Enable comprehensive logging (CloudTrail, Azure Monitor)\n- Set up alerts for suspicious activities\n- Implement Security Information and Event Management (SIEM)\n- Review logs regularly\n\n**Common Misconfigurations to Avoid**\n- Publicly accessible S3 buckets or storage containers\n- Overly permissive IAM policies\n- Unencrypted databases\n- Default credentials on cloud services','article','advanced','fa-cloud','#3b82f6',10,0,1),
(NULL,'10 Essential Cybersecurity Habits for Everyone','Building good cybersecurity habits protects you in everyday digital life:\n\n1. **Use unique, strong passwords** for every account (use a password manager)\n2. **Enable MFA** on all accounts that support it, especially email and banking\n3. **Keep software updated** — enable automatic updates for OS and applications\n4. **Think before you click** — verify links and senders before interacting\n5. **Back up your data** — follow the 3-2-1 backup rule\n6. **Use a VPN** on public networks\n7. **Lock your devices** with strong PINs or biometrics\n8. **Review app permissions** and revoke unnecessary access\n9. **Monitor your accounts** for unusual activity and enable alerts\n10. **Stay informed** — follow cybersecurity news and be aware of current threats\n\nImplementing all 10 habits significantly reduces your risk of becoming a cybercrime victim.','tip','beginner','fa-shield-alt','#6366f1',4,1,1);

-- ============================================================
-- Table: articles
-- ============================================================
CREATE TABLE `articles` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tip_id` INT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(200) NOT NULL,
  `body` LONGTEXT NOT NULL,
  `tags` VARCHAR(500) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_article_slug` (`slug`),
  KEY `fk_art_tip` (`tip_id`),
  CONSTRAINT `fk_art_tip` FOREIGN KEY (`tip_id`) REFERENCES `learning_tips` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: videos
-- ============================================================
CREATE TABLE `videos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `youtube_id` VARCHAR(50) DEFAULT NULL,
  `duration` VARCHAR(10) DEFAULT NULL,
  `thumbnail` VARCHAR(255) DEFAULT NULL,
  `difficulty` ENUM('beginner','intermediate','advanced') NOT NULL DEFAULT 'beginner',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_vid_cat` (`category_id`),
  CONSTRAINT `fk_vid_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `videos` (`category_id`,`title`,`description`,`youtube_id`,`duration`,`difficulty`) VALUES
(1,'How to Identify Phishing Emails','A comprehensive guide to spotting phishing attempts in your inbox.','FqM3f36bwl0','10:23','beginner'),
(4,'Password Security and Management','Learn how to create and manage strong passwords effectively.','aEmXq40E6vs','8:15','beginner'),
(2,'Understanding Malware Types','Overview of different malware categories and how they work.','n8mbzU0X2nQ','12:40','intermediate'),
(7,'Cloud Security Fundamentals','Introduction to securing cloud environments and understanding shared responsibility.','M988_fsOSWo','15:30','advanced'),
(8,'Public WiFi Security Tips','Stay safe when connecting to public wireless networks.','YE-L5WMWsRc','7:45','beginner');

-- ============================================================
-- Table: bookmarks
-- ============================================================
CREATE TABLE `bookmarks` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `content_type` ENUM('tip','article','video','quiz') NOT NULL,
  `content_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_bookmark` (`user_id`,`content_type`,`content_id`),
  KEY `fk_bm_user` (`user_id`),
  CONSTRAINT `fk_bm_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: badges
-- ============================================================
CREATE TABLE `badges` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `icon` VARCHAR(100) NOT NULL DEFAULT 'fa-medal',
  `color` VARCHAR(20) NOT NULL DEFAULT '#f59e0b',
  `criteria_type` ENUM('quiz_complete','score_threshold','streak','xp_milestone','category_master','first_login') NOT NULL,
  `criteria_value` INT UNSIGNED NOT NULL DEFAULT 0,
  `criteria_category` INT UNSIGNED DEFAULT NULL,
  `xp_bonus` INT UNSIGNED NOT NULL DEFAULT 25,
  `rarity` ENUM('common','uncommon','rare','epic','legendary') NOT NULL DEFAULT 'common',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_badge_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `badges` (`name`,`slug`,`description`,`icon`,`color`,`criteria_type`,`criteria_value`,`xp_bonus`,`rarity`) VALUES
('Cyber Rookie','cyber-rookie','Complete your first quiz on CyberShield.','fa-seedling','#10b981','quiz_complete',1,25,'common'),
('First Steps','first-login','Log in to CyberShield for the first time.','fa-star','#f59e0b','first_login',1,10,'common'),
('Phishing Expert','phishing-expert','Score 90%+ on a Phishing quiz.','fa-fish','#ef4444','score_threshold',90,100,'rare'),
('Password Master','password-master','Score 100% on the Password Security quiz.','fa-key','#8b5cf6','score_threshold',100,150,'epic'),
('Cyber Defender','cyber-defender','Complete quizzes in 5 different categories.','fa-shield-alt','#3b82f6','quiz_complete',5,200,'rare'),
('Network Guardian','network-guardian','Complete the WiFi Security quiz with 80%+.','fa-wifi','#10b981','score_threshold',80,100,'uncommon'),
('Security Champion','security-champion','Earn 1000 XP on the platform.','fa-trophy','#f59e0b','xp_milestone',1000,500,'legendary'),
('Streak Master','streak-master','Maintain a 7-day learning streak.','fa-fire','#f97316','streak',7,200,'epic'),
('Quiz Veteran','quiz-veteran','Complete 10 quizzes total.','fa-graduation-cap','#6366f1','quiz_complete',10,300,'rare'),
('Perfect Score','perfect-score','Achieve 100% on any quiz.','fa-crown','#fbbf24','score_threshold',100,250,'epic');

-- ============================================================
-- Table: user_badges
-- ============================================================
CREATE TABLE `user_badges` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `badge_id` INT UNSIGNED NOT NULL,
  `earned_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_badge` (`user_id`,`badge_id`),
  KEY `fk_ub_user` (`user_id`),
  KEY `fk_ub_badge` (`badge_id`),
  CONSTRAINT `fk_ub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ub_badge` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_badges` (`user_id`,`badge_id`) VALUES
(2,1),(2,2),(2,3),(2,5),
(3,1),(3,2),
(4,1),(4,2),
(5,1),(5,2),(5,3),(5,4),(5,5),(5,6);

-- ============================================================
-- Table: leaderboard
-- ============================================================
CREATE TABLE `leaderboard` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `total_xp` INT UNSIGNED NOT NULL DEFAULT 0,
  `total_quizzes` INT UNSIGNED NOT NULL DEFAULT 0,
  `avg_score` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `badges_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `weekly_xp` INT UNSIGNED NOT NULL DEFAULT 0,
  `monthly_xp` INT UNSIGNED NOT NULL DEFAULT 0,
  `rank_overall` INT UNSIGNED DEFAULT NULL,
  `rank_weekly` INT UNSIGNED DEFAULT NULL,
  `rank_monthly` INT UNSIGNED DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lb_user` (`user_id`),
  KEY `idx_total_xp` (`total_xp`),
  CONSTRAINT `fk_lb_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `leaderboard` (`user_id`,`total_xp`,`total_quizzes`,`avg_score`,`badges_count`,`weekly_xp`,`monthly_xp`) VALUES
(2,475,2,87.50,4,475,475),
(3,50,1,70.00,2,50,50),
(4,25,1,55.00,2,25,25),
(5,600,1,95.00,6,600,600);

-- ============================================================
-- Table: certificates
-- ============================================================
CREATE TABLE `certificates` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `quiz_id` INT UNSIGNED NOT NULL,
  `result_id` INT UNSIGNED NOT NULL,
  `certificate_id` VARCHAR(50) NOT NULL COMMENT 'Unique cert ID for QR verification',
  `issued_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_valid` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cert_id` (`certificate_id`),
  KEY `fk_cert_user` (`user_id`),
  KEY `fk_cert_quiz` (`quiz_id`),
  KEY `fk_cert_result` (`result_id`),
  CONSTRAINT `fk_cert_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cert_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cert_result` FOREIGN KEY (`result_id`) REFERENCES `results` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: notifications
-- ============================================================
CREATE TABLE `notifications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `message` TEXT NOT NULL,
  `type` ENUM('quiz','badge','certificate','learning','system','warning') NOT NULL DEFAULT 'system',
  `icon` VARCHAR(50) DEFAULT 'fa-bell',
  `action_url` VARCHAR(255) DEFAULT NULL,
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_notif_user` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `notifications` (`user_id`,`title`,`message`,`type`,`icon`,`action_url`) VALUES
(2,'Welcome to CyberShield!','Your account has been verified. Start your cybersecurity journey!','system','fa-shield-alt','/dashboard'),
(2,'Badge Earned: Cyber Rookie','Congratulations! You completed your first quiz and earned the Cyber Rookie badge.','badge','fa-medal','/profile'),
(5,'Achievement Unlocked!','You have earned 6 badges! Keep it up, Security Champion!','badge','fa-trophy','/profile');

-- ============================================================
-- Table: activity_logs
-- ============================================================
CREATE TABLE `activity_logs` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(500) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_log_user` (`user_id`),
  KEY `idx_log_action` (`action`),
  CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: settings
-- ============================================================
CREATE TABLE `settings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` VARCHAR(100) NOT NULL,
  `setting_value` TEXT DEFAULT NULL,
  `setting_group` VARCHAR(50) NOT NULL DEFAULT 'general',
  `label` VARCHAR(200) DEFAULT NULL,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`setting_key`,`setting_value`,`setting_group`,`label`) VALUES
('site_name','CyberShield','general','Site Name'),
('site_tagline','AI Powered Cybersecurity Awareness Quiz & Learning Portal','general','Site Tagline'),
('site_email','admin@cybershield.com','general','Site Email'),
('site_url','https://cybershield.com','general','Site URL'),
('allow_registration','1','general','Allow User Registration'),
('email_verification','0','general','Require Email Verification'),
('quizzes_per_page','9','quiz','Quizzes Per Page'),
('tips_per_page','12','learning','Tips Per Page'),
('leaderboard_limit','50','leaderboard','Leaderboard Entries'),
('xp_per_correct','10','quiz','XP Per Correct Answer'),
('maintenance_mode','0','general','Maintenance Mode'),
('google_analytics_id','','analytics','Google Analytics ID'),
('smtp_host','','email','SMTP Host'),
('smtp_port','587','email','SMTP Port'),
('smtp_user','','email','SMTP Username'),
('smtp_pass','','email','SMTP Password'),
('smtp_from','noreply@cybershield.com','email','SMTP From Email'),
('recaptcha_site_key','','security','reCAPTCHA Site Key'),
('recaptcha_secret_key','','security','reCAPTCHA Secret Key');

COMMIT;
