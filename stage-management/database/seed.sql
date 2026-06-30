USE `stagelink`;

-- Mot de passe = "password" pour tous les comptes demo
INSERT IGNORE INTO `users` (`email`, `password`, `role`) VALUES
('admin@stagelink.ma',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('amira@student.ma',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('youssef@student.ma',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('hr@orange.ma',         '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'company'),
('hr@capgemini.ma',      '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'company'),
('hr@ibm.ma',            '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'company');

INSERT IGNORE INTO `students` (`user_id`,`first_name`,`last_name`,`phone`,`city`,`university`,`field_of_study`,`bio`,`skills`) VALUES
(2,'Amira','Benyahia','0612345678','Casablanca','ENSIAS','Génie Logiciel','Étudiante passionnée par le développement web.','PHP,JavaScript,React,MySQL,Python'),
(3,'Youssef','Alaoui','0698765432','Rabat','EMI','Informatique','Étudiant spécialisé en Data Science.','Python,R,SQL,Machine Learning,Tableau');

INSERT IGNORE INTO `companies` (`user_id`,`name`,`sector`,`description`,`city`,`website`,`phone`,`is_verified`) VALUES
(4,'Orange Maroc','Télécommunications','Leader des télécoms au Maroc.','Casablanca','https://www.orange.ma','0522123456',1),
(5,'Capgemini Engineering','Service / IT','Leader mondial des services numériques.','Casablanca','https://www.capgemini.com','0522654321',1),
(6,'IBM Maroc','Technologie / Logiciels','Multinationale spécialisée en IT.','Casablanca','https://www.ibm.com/ma','0522789012',1);

INSERT IGNORE INTO `internships` (`company_id`,`title`,`description`,`requirements`,`city`,`duration`,`type`,`skills`,`salary`,`deadline`) VALUES
(1,'Développeur Web Full-Stack','Développement et maintenance d applications web au sein de l équipe Digital.','Bac+4/5 en informatique. Maîtrise PHP, JavaScript, MySQL.','Rabat','6 mois','stage','PHP,JavaScript,MySQL,HTML,CSS','2000 MAD/mois','2025-08-31'),
(2,'Ingénieur Logiciel Java','Intégration équipe Agile, développement microservices.','Bac+5 ingénieur. Java, Spring Boot.','Casablanca','6 mois','stage','Java,Spring,SQL,Docker','2500 MAD/mois','2025-09-15'),
(3,'Data Analyst Intern','Analyse et visualisation de données pour le département BI.','Bac+4/5. Python, SQL, Power BI.','Casablanca','4 mois','stage','Python,SQL,Power BI,Pandas','1800 MAD/mois','2025-07-31'),
(1,'Développeur Mobile React Native','Développement apps mobile cross-platform.','Bac+4/5. React Native, JavaScript.','Rabat','4 mois','stage','React Native,JavaScript,Redux','2200 MAD/mois','2025-08-15'),
(2,'DevOps Engineer','CI/CD et infrastructure cloud AWS/Azure.','Bac+5. Docker, Kubernetes, Terraform.','Casablanca','6 mois','alternance','Docker,Kubernetes,AWS,Jenkins','3500 MAD/mois','2025-10-01'),
(3,'Machine Learning Engineer','Développement modèles ML pour IBM Watson.','Bac+5. Python, TensorFlow, PyTorch.','Casablanca','6 mois','stage','Python,TensorFlow,PyTorch,Scikit-learn','3000 MAD/mois','2025-09-30');

INSERT IGNORE INTO `applications` (`internship_id`,`student_id`,`status`) VALUES
(1,1,'accepted'),(2,1,'pending'),(3,1,'rejected'),(4,2,'pending'),(5,2,'interview');

INSERT IGNORE INTO `notifications` (`user_id`,`title`,`message`,`type`) VALUES
(2,'Candidature acceptée','Votre candidature pour Développeur Web chez Orange Maroc a été acceptée.','success'),
(2,'Nouveau stage recommandé','Un nouveau stage Data Analyst Intern chez IBM correspond à votre profil.','info'),
(2,'Date limite approche','La date limite pour Ingénieur Logiciel chez Capgemini approche dans 7 jours.','warning'),
(3,'Entretien planifié','Un entretien a été planifié pour le poste DevOps chez Capgemini.','success');
