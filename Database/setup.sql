-- UniClubs local demo database. Import with phpMyAdmin; preserves existing tables/data.
CREATE DATABASE IF NOT EXISTS uniclubs_aiub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE uniclubs_aiub;
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(80) NOT NULL UNIQUE);
CREATE TABLE IF NOT EXISTS clubs (
 id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NOT NULL, name VARCHAR(150) NOT NULL UNIQUE,
 description TEXT NOT NULL, recruitment_notice TEXT NOT NULL, image VARCHAR(100) NOT NULL DEFAULT '',
 active TINYINT NOT NULL DEFAULT 1, FOREIGN KEY(category_id) REFERENCES categories(id)
);
CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE,
 department VARCHAR(100) NOT NULL, password_hash VARCHAR(255) NOT NULL,
 role ENUM('student','executive','advisor','admin') NOT NULL DEFAULT 'student',
 club_id INT NULL, active TINYINT NOT NULL DEFAULT 1, deleted_at DATETIME NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(club_id) REFERENCES clubs(id)
);
CREATE TABLE IF NOT EXISTS memberships (
 id INT AUTO_INCREMENT PRIMARY KEY, student_id INT NOT NULL, club_id INT NOT NULL,
 reason TEXT NOT NULL, interests VARCHAR(250) NOT NULL,
 status ENUM('pending','approved','rejected','cancelled','withdrawal_requested','withdrawn') NOT NULL DEFAULT 'pending',
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 UNIQUE(student_id,club_id), FOREIGN KEY(student_id) REFERENCES users(id), FOREIGN KEY(club_id) REFERENCES clubs(id)
);
CREATE TABLE IF NOT EXISTS duties (
 id INT AUTO_INCREMENT PRIMARY KEY, membership_id INT NOT NULL, task VARCHAR(250) NOT NULL, due_date DATE NOT NULL,
 completed TINYINT NOT NULL DEFAULT 0, FOREIGN KEY(membership_id) REFERENCES memberships(id)
);
CREATE TABLE IF NOT EXISTS activities (
 id INT AUTO_INCREMENT PRIMARY KEY, club_id INT NOT NULL, title VARCHAR(150) NOT NULL, activity_date DATE NOT NULL,
 venue VARCHAR(150) NOT NULL, description TEXT NOT NULL, budget DECIMAL(12,2) NOT NULL,
 plan_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 budget_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 plan_comment TEXT NULL, budget_comment TEXT NULL,
 status ENUM('pending','published','completed') NOT NULL DEFAULT 'pending', summary TEXT NULL,
 FOREIGN KEY(club_id) REFERENCES clubs(id)
);
CREATE TABLE IF NOT EXISTS feedback (
 id INT AUTO_INCREMENT PRIMARY KEY, activity_id INT NOT NULL, student_id INT NOT NULL,
 rating TINYINT NOT NULL CHECK(rating BETWEEN 1 AND 5), comments TEXT NOT NULL,
 UNIQUE(activity_id,student_id), FOREIGN KEY(activity_id) REFERENCES activities(id), FOREIGN KEY(student_id) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS evaluations (
 id INT AUTO_INCREMENT PRIMARY KEY, activity_id INT NOT NULL UNIQUE, advisor_id INT NOT NULL,
 rating TINYINT NOT NULL CHECK(rating BETWEEN 1 AND 5), recommendations TEXT NOT NULL,
 FOREIGN KEY(activity_id) REFERENCES activities(id), FOREIGN KEY(advisor_id) REFERENCES users(id)
);
CREATE TABLE IF NOT EXISTS policies (
 id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NOT NULL, content TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS deletion_requests (
 id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(user_id) REFERENCES users(id)
);

INSERT IGNORE INTO categories (name) VALUES ('Technology'),('Creative Arts'),('Business & Economics'),('Leadership & Community'),('Language & Communication'),('Research');
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Computer Club (ACC)','Programming, technology workshops and computing projects.','Applications are welcome through UniClubs.', 'club-01.jpg' FROM categories WHERE name='Technology';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Photography Club','Photography practice, visual storytelling and exhibitions.','Applications are welcome through UniClubs.', 'club-02.jpg' FROM categories WHERE name='Creative Arts';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Business Club (ABC)','Business case competitions, entrepreneurship and professional development.','Applications are welcome through UniClubs.', 'club-03.jpg' FROM categories WHERE name='Business & Economics';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'ADC in AIUB','Theatre, drama and creative performance.','Applications are welcome through UniClubs.', 'club-04.jpg' FROM categories WHERE name='Creative Arts';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIESEC in AIUB','Leadership development and intercultural experiences.','Applications are welcome through UniClubs.', 'club-05.jpg' FROM categories WHERE name='Leadership & Community';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Arts Club','Visual arts, creative practice and exhibitions.','Applications are welcome through UniClubs.', 'club-06.jpg' FROM categories WHERE name='Creative Arts';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Economics Club (AEqC)','Economics discussions, research and learning activities.','Applications are welcome through UniClubs.', 'club-07.jpg' FROM categories WHERE name='Business & Economics';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Community of Engineering Students (ACES)','Engineering projects, technical sessions and collaboration.','Applications are welcome through UniClubs.', 'club-08.jpg' FROM categories WHERE name='Technology';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB English Club','English language practice, literature and communication.','Applications are welcome through UniClubs.', 'club-09.jpg' FROM categories WHERE name='Language & Communication';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Environment Club','Environmental awareness and sustainability initiatives.','Applications are welcome through UniClubs.', 'club-10.jpg' FROM categories WHERE name='Leadership & Community';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Film Club','Film appreciation, filmmaking and creative storytelling.','Applications are welcome through UniClubs.', 'club-11.jpg' FROM categories WHERE name='Creative Arts';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Foreign Students’ Association (AFSA)','Community and cultural exchange for international students.','Applications are welcome through UniClubs.', 'club-12.jpg' FROM categories WHERE name='Leadership & Community';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Moot Court Club (AMCC)','Legal research, advocacy and moot court practice.','Applications are welcome through UniClubs.', 'club-13.jpg' FROM categories WHERE name='Language & Communication';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Oratory Club (AOC)','Public speaking, debate and communication skills.','Applications are welcome through UniClubs.', 'club-14.jpg' FROM categories WHERE name='Language & Communication';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Performing Arts Club (APAC)','Music, dance and performing arts activities.','Applications are welcome through UniClubs.', 'club-15.jpg' FROM categories WHERE name='Creative Arts';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Research for Development Club (AIUBReD)','Research skills, innovation and collaborative learning.','Applications are welcome through UniClubs.', 'club-16.jpg' FROM categories WHERE name='Research';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Robotic Crew','Robotics, automation and engineering projects.','Applications are welcome through UniClubs.', 'club-17.jpg' FROM categories WHERE name='Technology';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Social Welfare Club – SHOMOY','Social welfare and community service initiatives.','Applications are welcome through UniClubs.', 'club-18.jpg' FROM categories WHERE name='Leadership & Community';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'AIUB Volunteer Unit','Volunteer service and campus support.','Applications are welcome through UniClubs.', 'club-19.jpg' FROM categories WHERE name='Leadership & Community';
INSERT IGNORE INTO clubs (category_id,name,description,recruitment_notice,image) SELECT id,'IEEE AIUB Student Chapter (IEEE AIUB SB)','Engineering and technology learning and professional development.','Applications are welcome through UniClubs.', 'club-20.jpg' FROM categories WHERE name='Technology';
INSERT IGNORE INTO users(name,email,department,password_hash,role,club_id) VALUES('Demo Student','student@uniclubs.test','Computer Science','$2y$10$UBFG1ZCirYwtsiA5SMdrE.HAXHq.7zCj3EuGViV9V7wsiqX0aDOWu','student',NULL);
INSERT IGNORE INTO users(name,email,department,password_hash,role,club_id) VALUES('Demo Executive','executive@uniclubs.test','Computer Science','$2y$10$UBFG1ZCirYwtsiA5SMdrE.HAXHq.7zCj3EuGViV9V7wsiqX0aDOWu','executive',(SELECT id FROM clubs WHERE name='AIUB Computer Club (ACC)'));
INSERT IGNORE INTO users(name,email,department,password_hash,role,club_id) VALUES('Demo Advisor','advisor@uniclubs.test','Faculty','$2y$10$UBFG1ZCirYwtsiA5SMdrE.HAXHq.7zCj3EuGViV9V7wsiqX0aDOWu','advisor',(SELECT id FROM clubs WHERE name='AIUB Computer Club (ACC)'));
INSERT IGNORE INTO users(name,email,department,password_hash,role,club_id) VALUES('Demo Admin','admin@uniclubs.test','Administration','$2y$10$UBFG1ZCirYwtsiA5SMdrE.HAXHq.7zCj3EuGViV9V7wsiqX0aDOWu','admin',NULL);
INSERT INTO policies(title,content) SELECT 'Respectful participation','Treat all members respectfully and follow club and university guidelines.' WHERE NOT EXISTS(SELECT 1 FROM policies WHERE title='Respectful participation');

-- DEMO DATA FOR MANUAL FEATURE TESTING
-- Local demonstration only. All demo accounts use Demo1234!
-- Existing records are not overwritten. Reimporting inserts only missing seed records.

START TRANSACTION;

SET @demo_hash = '$2y$10$UBFG1ZCirYwtsiA5SMdrE.HAXHq.7zCj3EuGViV9V7wsiqX0aDOWu';
SET @acc = (SELECT id FROM clubs WHERE name='AIUB Computer Club (ACC)');
SET @student = (SELECT id FROM users WHERE email='student@uniclubs.test');
SET @advisor = (SELECT id FROM users WHERE email='advisor@uniclubs.test');

-- Additional student accounts for approval, rejection, withdrawal and account tests.
INSERT IGNORE INTO users(name,email,department,password_hash,role,active,deleted_at) VALUES
('Demo Applicant One','applicant1@uniclubs.test','CSE',@demo_hash,'student',1,NULL),
('Demo Applicant Two','applicant2@uniclubs.test','EEE',@demo_hash,'student',1,NULL),
('Demo Withdrawal One','withdrawal1@uniclubs.test','BBA',@demo_hash,'student',1,NULL),
('Demo Withdrawal Two','withdrawal2@uniclubs.test','CSE',@demo_hash,'student',1,NULL),
('Demo Active Member','member@uniclubs.test','CSE',@demo_hash,'student',1,NULL),
('Demo Deletion One','deletion1@uniclubs.test','EEE',@demo_hash,'student',1,NULL),
('Demo Deletion Two','deletion2@uniclubs.test','BBA',@demo_hash,'student',1,NULL),
('Demo Suspended Account','suspended@uniclubs.test','CSE',@demo_hash,'student',0,NULL),
('Demo Removed Account','removed@uniclubs.test','BBA',@demo_hash,'student',0,DATE_SUB(NOW(),INTERVAL 7 DAY)),
('Demo Role Assignment','assignment@uniclubs.test','CSE',@demo_hash,'student',1,NULL),
('Demo Rejected Deletion','deletion-rejected@uniclubs.test','English',@demo_hash,'student',1,NULL);

-- Student membership history for the six workflow states.
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT @student,id,'I want to learn and contribute to club activities.','Programming, teamwork','approved'
FROM clubs WHERE name='AIUB Computer Club (ACC)';
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT @student,id,'I would like to improve my photography skills.','Photography','pending'
FROM clubs WHERE name='AIUB Photography Club';
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT @student,id,'I am interested in economics and research.','Economics','rejected'
FROM clubs WHERE name='AIUB Economics Club (AEqC)';
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT @student,id,'I would like to practice public speaking.','English, communication','cancelled'
FROM clubs WHERE name='AIUB English Club';
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT @student,id,'I enjoy business case competitions.','Business','withdrawn'
FROM clubs WHERE name='AIUB Business Club (ABC)';
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT @student,id,'I want to volunteer for campus events.','Volunteering','withdrawal_requested'
FROM clubs WHERE name='AIUB Volunteer Unit';

-- ACC executive's actionable applications and withdrawal requests.
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT id,@acc,'I want to learn programming and join technical workshops.','Programming','pending'
FROM users WHERE email IN ('applicant1@uniclubs.test','applicant2@uniclubs.test');
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT id,@acc,'I joined the club to work on technical projects.','Web development','withdrawal_requested'
FROM users WHERE email IN ('withdrawal1@uniclubs.test','withdrawal2@uniclubs.test');
INSERT IGNORE INTO memberships(student_id,club_id,reason,interests,status)
SELECT id,@acc,'I want to contribute to the club.','Software development','approved'
FROM users WHERE email='member@uniclubs.test';

-- Duties with dates relative to the day of import.
INSERT INTO duties(membership_id,task,due_date,completed)
SELECT m.id,'Demo: prepare workshop attendance list',DATE_ADD(CURDATE(),INTERVAL 5 DAY),0
FROM memberships m
WHERE m.student_id=@student AND m.club_id=@acc AND m.status='approved'
AND NOT EXISTS(SELECT 1 FROM duties d WHERE d.membership_id=m.id AND d.task='Demo: prepare workshop attendance list');
INSERT INTO duties(membership_id,task,due_date,completed)
SELECT m.id,'Demo: prepare registration desk',DATE_SUB(CURDATE(),INTERVAL 4 DAY),1
FROM memberships m
WHERE m.student_id=@student AND m.club_id=@acc AND m.status='approved'
AND NOT EXISTS(SELECT 1 FROM duties d WHERE d.membership_id=m.id AND d.task='Demo: prepare registration desk');
INSERT INTO duties(membership_id,task,due_date,completed)
SELECT m.id,'Demo: organize workshop materials',DATE_ADD(CURDATE(),INTERVAL 6 DAY),0
FROM memberships m JOIN users u ON u.id=m.student_id
WHERE u.email='member@uniclubs.test' AND m.club_id=@acc AND m.status='approved'
AND NOT EXISTS(SELECT 1 FROM duties d WHERE d.membership_id=m.id AND d.task='Demo: organize workshop materials');

-- Activities: review, revise, publish, complete, feedback and evaluation.
INSERT INTO activities(club_id,title,activity_date,venue,description,budget,plan_status,budget_status,plan_comment,budget_comment,status,summary)
SELECT @acc,s.title,DATE_ADD(CURDATE(),INTERVAL s.days DAY),s.venue,s.description,s.budget,s.plan_status,s.budget_status,s.plan_comment,s.budget_comment,s.status,s.summary
FROM (
    SELECT 'Demo: Web Development Workshop' AS title,14 AS days,'Computer Lab 1' AS venue,'Hands-on introductory web development workshop.' AS description,4500.00 AS budget,'pending' AS plan_status,'pending' AS budget_status,NULL AS plan_comment,NULL AS budget_comment,'pending' AS status,NULL AS summary
    UNION ALL SELECT 'Demo: Coding Contest',21,'Computer Lab 2','A beginner-friendly programming competition.',8000.00,'approved','pending','Plan is suitable.',NULL,'pending',NULL
    UNION ALL SELECT 'Demo: Robotics Seminar',25,'Seminar Room','A seminar introducing robotics and automation.',12000.00,'rejected','approved','Include a practical session and detailed agenda.','Budget breakdown approved.','pending',NULL
    UNION ALL SELECT 'Demo: Software Project Showcase',30,'Auditorium','Students demonstrate their software projects.',15000.00,'approved','approved','Plan approved.','Budget approved.','pending',NULL
    UNION ALL SELECT 'Demo: Git and GitHub Training',7,'Computer Lab 1','Version control and collaboration training.',3000.00,'approved','approved','Plan approved.','Budget approved.','published',NULL
    UNION ALL SELECT 'Demo: Database Workshop',-3,'Computer Lab 2','Practical SQL and database design workshop.',3500.00,'approved','approved','Plan approved.','Budget approved.','published',NULL
    UNION ALL SELECT 'Demo: PHP Fundamentals',-10,'Computer Lab 1','Introductory PHP and form handling session.',2500.00,'approved','approved','Plan approved.','Budget approved.','completed','The PHP session was completed successfully; students practiced form validation.'
    UNION ALL SELECT 'Demo: UI Design Session',-20,'Design Lab','Introduction to accessible and responsive interface design.',4000.00,'approved','approved','Plan approved.','Budget approved.','completed','Participants completed a responsive layout exercise.'
) s
WHERE NOT EXISTS(SELECT 1 FROM activities a WHERE a.club_id=@acc AND a.title=s.title);

-- One previously submitted feedback and evaluation; PHP Fundamentals remains open.
INSERT IGNORE INTO feedback(activity_id,student_id,rating,comments)
SELECT id,@student,5,'The design session was helpful and the practical exercise was clear.'
FROM activities WHERE club_id=@acc AND title='Demo: UI Design Session' AND status='completed'
AND EXISTS(SELECT 1 FROM memberships WHERE student_id=@student AND club_id=@acc AND status='approved');
INSERT IGNORE INTO evaluations(activity_id,advisor_id,rating,recommendations)
SELECT id,@advisor,4,'Provide more time for hands-on practice in future sessions.'
FROM activities WHERE club_id=@acc AND title='Demo: UI Design Session' AND status='completed';

-- University policies and admin account-deletion review queue.
INSERT INTO policies(title,content)
SELECT 'Demo: Activity participation','Students should attend registered activities on time and follow the instructions of club executives.'
WHERE NOT EXISTS(SELECT 1 FROM policies WHERE title='Demo: Activity participation');
INSERT INTO policies(title,content)
SELECT 'Demo: Responsible club communication','Use respectful language and protect the privacy of club members.'
WHERE NOT EXISTS(SELECT 1 FROM policies WHERE title='Demo: Responsible club communication');

INSERT INTO deletion_requests(user_id,status)
SELECT u.id,'pending' FROM users u
WHERE u.email IN ('deletion1@uniclubs.test','deletion2@uniclubs.test') AND u.deleted_at IS NULL
AND NOT EXISTS(SELECT 1 FROM deletion_requests d WHERE d.user_id=u.id);
INSERT INTO deletion_requests(user_id,status)
SELECT u.id,'approved' FROM users u
WHERE u.email='removed@uniclubs.test' AND u.deleted_at IS NOT NULL
AND NOT EXISTS(SELECT 1 FROM deletion_requests d WHERE d.user_id=u.id);
INSERT INTO deletion_requests(user_id,status)
SELECT u.id,'rejected' FROM users u WHERE u.email='deletion-rejected@uniclubs.test'
AND NOT EXISTS(SELECT 1 FROM deletion_requests d WHERE d.user_id=u.id);

COMMIT;

