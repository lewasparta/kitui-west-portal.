-- Kitui West Constituency Development & Public Participation Portal
-- MySQL Schema (PHP 8 / PDO)
CREATE DATABASE IF NOT EXISTS kitui_west_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kitui_west_portal;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(120) NULL,
  phone VARCHAR(30) NULL,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('superadmin','admin','editor') NOT NULL DEFAULT 'admin',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  last_login DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NULL,
  ward_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE wards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  description TEXT NULL,
  population INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE financial_years (
  id INT AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(20) NOT NULL UNIQUE, -- e.g. 2025/2026
  start_date DATE NULL,
  end_date DATE NULL,
  total_allocation DECIMAL(16,2) NOT NULL DEFAULT 0,
  is_current TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  description TEXT NULL,
  ward_id INT NOT NULL,
  financial_year_id INT NOT NULL,
  category ENUM('Education','Water','Roads','Health','Agriculture','Youth','Women Empowerment','Other') NOT NULL DEFAULT 'Other',
  location_name VARCHAR(200) NULL,
  latitude DECIMAL(10,6) NULL,
  longitude DECIMAL(10,6) NULL,
  budget_allocation DECIMAL(16,2) NOT NULL DEFAULT 0,
  amount_spent DECIMAL(16,2) NOT NULL DEFAULT 0,
  contractor_name VARCHAR(200) NULL,
  contractor_contact VARCHAR(100) NULL,
  start_date DATE NULL,
  completion_date DATE NULL,
  status ENUM('Planned','Ongoing','Completed') NOT NULL DEFAULT 'Planned',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ward_id) REFERENCES wards(id),
  FOREIGN KEY (financial_year_id) REFERENCES financial_years(id)
) ENGINE=InnoDB;

CREATE TABLE project_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  phase ENUM('before','during','after') NOT NULL DEFAULT 'before',
  file_path VARCHAR(255) NOT NULL,
  caption VARCHAR(200) NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE project_documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  title VARCHAR(200) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE budgets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  financial_year_id INT NOT NULL,
  ward_id INT NULL,
  category VARCHAR(60) NULL,
  amount DECIMAL(16,2) NOT NULL DEFAULT 0,
  notes VARCHAR(255) NULL,
  FOREIGN KEY (financial_year_id) REFERENCES financial_years(id),
  FOREIGN KEY (ward_id) REFERENCES wards(id)
) ENGINE=InnoDB;

CREATE TABLE schools (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  type ENUM('Secondary','College','University','TVET') NOT NULL DEFAULT 'Secondary',
  ward_id INT NULL,
  FOREIGN KEY (ward_id) REFERENCES wards(id)
) ENGINE=InnoDB;

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  admission_no VARCHAR(60) NULL,
  school_id INT NULL,
  ward_id INT NULL,
  FOREIGN KEY (school_id) REFERENCES schools(id),
  FOREIGN KEY (ward_id) REFERENCES wards(id)
) ENGINE=InnoDB;

CREATE TABLE bursaries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  financial_year_id INT NOT NULL,
  ward_id INT NOT NULL,
  student_name VARCHAR(150) NOT NULL,
  institution VARCHAR(200) NOT NULL,
  admission_no VARCHAR(60) NULL,
  category ENUM('Secondary','College','University','TVET') NOT NULL,
  amount DECIMAL(12,2) NOT NULL DEFAULT 0,
  approval_date DATE NULL,
  source_file VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (financial_year_id) REFERENCES financial_years(id),
  FOREIGN KEY (ward_id) REFERENCES wards(id),
  INDEX idx_student (student_name),
  INDEX idx_inst (institution)
) ENGINE=InnoDB;

CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  category ENUM('Budget','Project Report','Bursary','Public Notice','Other') NOT NULL DEFAULT 'Other',
  financial_year_id INT NULL,
  ward_id INT NULL,
  file_path VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NULL,
  is_public TINYINT(1) NOT NULL DEFAULT 1,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (financial_year_id) REFERENCES financial_years(id),
  FOREIGN KEY (ward_id) REFERENCES wards(id)
) ENGINE=InnoDB;

CREATE TABLE comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  ward_id INT NULL,
  comment TEXT NOT NULL,
  status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (ward_id) REFERENCES wards(id)
) ENGINE=InnoDB;

CREATE TABLE contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  whatsapp VARCHAR(30) NULL,
  office_location VARCHAR(200) NULL,
  office_hours VARCHAR(120) NULL
) ENGINE=InnoDB;

CREATE TABLE mp_activities (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  activity_type ENUM('School Visit','Community Meeting','Development Inspection','Public Participation','Other') NOT NULL DEFAULT 'Other',
  activity_date DATE NOT NULL,
  location VARCHAR(200) NULL,
  photo_path VARCHAR(255) NULL,
  document_path VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE mp_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  content TEXT NOT NULL,
  signature VARCHAR(150) NOT NULL,
  published_at DATE NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NULL,
  action VARCHAR(255) NOT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(80) NOT NULL UNIQUE,
  setting_value TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE backup_records (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type ENUM('database','files') NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  size_bytes BIGINT NOT NULL DEFAULT 0,
  created_by INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============ SEED DATA ============
-- Default admin: username 'admin', password 'Admin@2025'
INSERT INTO admins (username, full_name, password_hash, role) VALUES
('admin', 'System Administrator', '$2b$10$pJOnG9K4TOdqQkK6743J0OHq96T/sD7PuEdCVOdii.SgyWp.wf/Fa', 'superadmin');

INSERT INTO wards (name, description) VALUES
('Mutonguni Ward', 'Mutonguni Ward, Kitui West Constituency'),
('Kisekini Ward', 'Kisekini Ward (Kauwi), Kitui West Constituency'),
('Kithumula/Kwa Mutonga Ward', 'Kithumula/Kwa Mutonga Ward, Kitui West Constituency'),
('Matinyani Ward', 'Matinyani Ward, Kitui West Constituency');

INSERT INTO financial_years (label, start_date, end_date, total_allocation, is_current) VALUES
('2023/2024', '2023-07-01', '2024-06-30', 137000000.00, 0),
('2024/2025', '2024-07-01', '2025-06-30', 142000000.00, 0),
('2025/2026', '2025-07-01', '2026-06-30', 151000000.00, 1);

INSERT INTO contacts (label, phone, whatsapp, office_location, office_hours) VALUES
('MP Office - Kitui West', '+254700000000', '+254700000000', 'Kauwi Town, Kitui West', 'Mon - Fri, 8:00 AM - 5:00 PM');

INSERT INTO mp_messages (title, content, signature, published_at, is_active) VALUES
('Message From Your Member of Parliament',
'Dear People of Kitui West,\n\nIt is my honour and privilege to serve you as your Member of Parliament. My commitment is to ensure fair, transparent, and sustainable development for every ward.\n\nThrough this portal, citizens can follow projects, budgets, bursary programs, and development activities happening in our constituency.\n\nTogether we will work towards improving education, healthcare, roads, water access, agriculture, youth empowerment, and opportunities for all residents.\n\nYour feedback and participation are important. My office remains committed to serving the people of Kitui West with transparency and accountability.\n\nThank you for your trust and support.',
'Hon. [MP Name], Member of Parliament, Kitui West Constituency', CURDATE(), 1);

INSERT INTO settings (setting_key, setting_value) VALUES
('site_name', 'Kitui West Constituency Development & Public Participation Portal'),
('mp_name', 'Hon. [MP Name]'),
('mp_position', 'Member of Parliament - Kitui West Constituency'),
('mp_photo', ''),
('mp_bio', 'Biography of the Member of Parliament for Kitui West Constituency.'),
('mp_vision', 'Fair, transparent and sustainable development for every ward.'),
('mp_goals', 'Education; Healthcare; Roads; Water access; Agriculture; Youth empowerment; Women empowerment'),
('default_language', 'en');

INSERT INTO projects (name, description, ward_id, financial_year_id, category, location_name, latitude, longitude, budget_allocation, amount_spent, contractor_name, contractor_contact, start_date, completion_date, status) VALUES
('Kauwi Market Water Borehole', 'Drilling and equipping of a solar-powered borehole serving Kauwi market and surrounding villages.', 2, 3, 'Water', 'Kauwi Market', -1.366900, 37.933400, 4500000.00, 3200000.00, 'Maji Solutions Ltd', '+254711000001', '2025-08-01', NULL, 'Ongoing'),
('Mutonguni Girls Secondary Laboratory', 'Construction and equipping of a modern science laboratory.', 1, 3, 'Education', 'Mutonguni Girls Secondary', -1.301200, 37.887700, 6800000.00, 6800000.00, 'Jenga Bora Contractors', '+254711000002', '2025-07-15', '2026-01-20', 'Completed'),
('Kithumula Access Road Grading', 'Grading and murraming of 12km access road from Kithumula to Kwa Mutonga.', 3, 3, 'Roads', 'Kithumula - Kwa Mutonga', -1.412300, 37.951100, 9500000.00, 4100000.00, 'Barabara Njema Ltd', '+254711000003', '2025-09-10', NULL, 'Ongoing'),
('Matinyani Dispensary Maternity Wing', 'Construction of a maternity wing at Matinyani Dispensary.', 4, 2, 'Health', 'Matinyani Dispensary', -1.331500, 37.999800, 7200000.00, 7200000.00, 'Afya Builders', '+254711000004', '2024-10-01', '2025-05-30', 'Completed'),
('Youth ICT Hub - Kauwi', 'Establishment of an ICT innovation hub for youth training.', 2, 3, 'Youth', 'Kauwi Town', -1.368800, 37.930200, 3500000.00, 0.00, NULL, NULL, NULL, NULL, 'Planned');

INSERT INTO bursaries (financial_year_id, ward_id, student_name, institution, admission_no, category, amount, approval_date) VALUES
(3, 1, 'Mwende Kalunda', 'Kenyatta University', 'KU/2023/44521', 'University', 25000.00, '2025-09-12'),
(3, 2, 'Musyoka Kimanzi', 'Kitui Vocational Training Centre', 'KVTC/883', 'TVET', 10000.00, '2025-09-12'),
(3, 3, 'Ndinda Muthui', 'Mutonguni Girls Secondary', 'MGS/2024/112', 'Secondary', 8000.00, '2025-09-15'),
(2, 4, 'Kyalo Mutua', 'South Eastern Kenya University', 'SEKU/2022/1080', 'University', 20000.00, '2024-10-02');

INSERT INTO mp_activities (title, description, activity_type, activity_date, location) VALUES
('Bursary Cheque Issuance - Mutonguni', 'Issued bursary cheques to 340 beneficiaries at Mutonguni grounds.', 'Public Participation', '2025-09-20', 'Mutonguni Grounds'),
('Inspection of Kauwi Borehole Works', 'Site inspection of ongoing borehole drilling at Kauwi Market.', 'Development Inspection', '2025-10-05', 'Kauwi Market');
