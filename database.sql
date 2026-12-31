-- =========================================================
-- O'ZBEKISTON TARIXI — TA'LIM PORTALI
-- MySQL baza tuzilmasi va boshlang'ich ma'lumotlar
-- XAMPP / phpMyAdmin orqali import qiling
-- =========================================================

CREATE DATABASE IF NOT EXISTS uzbekiston_tarixi
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE uzbekiston_tarixi;

-- ---------------------------------------------------------
-- Adminlar jadvali
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Boshlang'ich admin (login: admin, parol: admin123)
-- Parolni birinchi kirishdan keyin o'zgartiring.
INSERT INTO admins (username, password_hash, full_name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator')
ON DUPLICATE KEY UPDATE username = username;

-- ---------------------------------------------------------
-- Tarixiy materiallar jadvali (admin CRUD)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS historical_materials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  period VARCHAR(100) NOT NULL,
  summary VARCHAR(500) NOT NULL,
  content TEXT NOT NULL,
  image_url VARCHAR(500) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO historical_materials (title, period, summary, content, sort_order) VALUES
('Qadimgi davr', 'Mil. avv. ming yillik - VIII asr', 'Sog''diyona, Baqtriya va Xorazm hududlarida ilk davlatlar va madaniyat shakllangan davr.', 'O''zbekiston hududi jahon sivilizatsiyasining eng qadimiy markazlaridan biri. Bu davrda Sog''diyona, Baqtriya, Xorazm va Parfiya kabi davlatlar shakllangan. Buyuk ipak yo''li orqali savdo va madaniy almashinuv rivojlangan, Afrosiyob kabi shaharlar gullab-yashnagan.', 1),
('Islom sivilizatsiyasi davri', 'VIII - XIII asrlar', 'Ilm-fan va madaniyat yuksalgan, Movarounnahr ilm markaziga aylangan davr.', 'Arablar istilosidan so''ng mintaqaga islom dini kirib keldi. IX-XII asrlarda Movarounnahr jahon ilm-fanining markaziga aylandi. Al-Xorazmiy, Beruniy, Ibn Sino kabi buyuk allomalar shu davrda yetishib chiqqan.', 2),
('Amir Temur va Temuriylar davri', 'XIV - XV asrlar', 'Markazlashgan davlat, ilm va me''morchilikning yuksalishi davri.', '1370-yilda Amir Temur markazlashgan davlatga asos soldi va Samarqandni poytaxt qildi. Temuriylar davrida me''morchilik, astronomiya, adabiyot va san''at rivojlandi. Ulug''bek rasadxonasi va Registon majmuasi shu davrning bebaho merosidir.', 3),
('Mustaqillik davri', '1991-yildan hozirgacha', 'O''zbekiston mustaqil davlat sifatida rivojlanayotgan yangi tarixiy bosqich.', '1991-yil 1-sentabrda O''zbekiston mustaqilligi e''lon qilindi. Mustaqillik yillarida davlat qurilishi, iqtisodiy islohotlar, ta''lim va madaniyatni rivojlantirish bo''yicha ulkan ishlar amalga oshirildi.', 4);

-- ---------------------------------------------------------
-- Test savollari jadvali (admin CRUD)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS quiz_questions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_text VARCHAR(500) NOT NULL,
  explanation VARCHAR(1000) NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_options (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_id INT UNSIGNED NOT NULL,
  option_text VARCHAR(300) NOT NULL,
  is_correct TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  CONSTRAINT fk_quiz_options_question
    FOREIGN KEY (question_id) REFERENCES quiz_questions(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

-- Boshlang'ich test savollari
INSERT INTO quiz_questions (id, question_text, explanation, sort_order) VALUES
(1, 'Amir Temur qaysi shaharda tug''ilgan?', 'Amir Temur 1336-yilda hozirgi Shahrisabz yaqinidagi Kesh qishlog''ida tug''ilgan.', 1),
(2, '"Al-jabr val-muqobala" asari muallifi kim?', 'Bu asar Al-Xorazmiy qalamiga mansub bo''lib, algebra fanining rivojiga asos soldi.', 2),
(3, 'Mirzo Ulug''bek qaysi shaharda rasadxona qurdirgan?', 'Mirzo Ulug''bek Samarqandda o''z davrining eng yirik rasadxonalaridan birini qurdirgan.', 3),
(4, '"Tib qonunlari" asari kimga tegishli?', '"Tib qonunlari" Ibn Sino tomonidan yozilgan va asrlar davomida tibbiyotda qo''llanma bo''lgan.', 4),
(5, 'O''zbekiston qachon mustaqillikka erishgan?', '1991-yil 1-sentabrda O''zbekiston Respublikasi mustaqilligi e''lon qilindi.', 5);

INSERT INTO quiz_options (question_id, option_text, is_correct, sort_order) VALUES
(1, 'Buxoro', 0, 1),
(1, 'Shahrisabz (Kesh)', 1, 2),
(1, 'Samarqand', 0, 3),
(1, 'Xiva', 0, 4),
(2, 'Ibn Sino', 0, 1),
(2, 'Mirzo Ulug''bek', 0, 2),
(2, 'Al-Xorazmiy', 1, 3),
(2, 'Al-Beruniy', 0, 4),
(3, 'Buxoro', 0, 1),
(3, 'Samarqand', 1, 2),
(3, 'Xiva', 0, 3),
(3, 'Shahrisabz', 0, 4),
(4, 'Al-Xorazmiy', 0, 1),
(4, 'Ibn Sino', 1, 2),
(4, 'Amir Temur', 0, 3),
(4, 'Mirzo Ulug''bek', 0, 4),
(5, '1989-yil 21-oktabr', 0, 1),
(5, '1990-yil 24-mart', 0, 2),
(5, '1991-yil 1-sentabr', 1, 3),
(5, '1991-yil 8-dekabr', 0, 4);

-- ---------------------------------------------------------
-- Aloqa murojaatlari jadvali (AJAX orqali yoziladi)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS contact_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  ip_address VARCHAR(45) DEFAULT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Test natijalari tarixi
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS quiz_results (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  score INT UNSIGNED NOT NULL,
  total_questions INT UNSIGNED NOT NULL,
  percent DECIMAL(5,2) NOT NULL,
  answers_json TEXT DEFAULT NULL,
  ip_address VARCHAR(45) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
