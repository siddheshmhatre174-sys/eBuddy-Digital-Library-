-- Optional migration helper for an existing legacy cld database.
-- BACK UP cld before running. This script adds missing canonical columns without dropping legacy data.
USE cld;

DELIMITER $$
CREATE PROCEDURE ebuddy_migrate_legacy()
BEGIN
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='students' AND COLUMN_NAME='created_at') THEN
    ALTER TABLE students ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='students' AND COLUMN_NAME='updated_at') THEN
    ALTER TABLE students ADD COLUMN updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='admin' AND COLUMN_NAME='created_at') THEN
    ALTER TABLE admin ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='courses' AND COLUMN_NAME='youtube_video_id') THEN
    ALTER TABLE courses ADD COLUMN youtube_video_id VARCHAR(30) NULL;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='courses' AND COLUMN_NAME='thumbnail_url') THEN
    ALTER TABLE courses ADD COLUMN thumbnail_url VARCHAR(500) NULL;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='courses' AND COLUMN_NAME='created_at') THEN
    ALTER TABLE courses ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;
  END IF;
  UPDATE courses SET branch='Information Technology' WHERE LOWER(branch) IN ('information-technology','information technology');
  UPDATE courses SET branch='Computer Engineering' WHERE LOWER(branch) IN ('computer-engineering','computer engineering');
  UPDATE courses SET branch='Mechanical Engineering' WHERE LOWER(branch) IN ('mechanical-engineering','mechanical engineering');
  UPDATE courses SET branch='Electrical Engineering' WHERE LOWER(branch) IN ('electrical-engineering','electrical engineering');
  UPDATE courses SET branch='Civil Engineering' WHERE LOWER(branch) IN ('civil-engineering','civil engineering');
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='feedback' AND COLUMN_NAME='student_name') THEN
    ALTER TABLE feedback ADD COLUMN student_name VARCHAR(120) NULL;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='feedback' AND COLUMN_NAME='email') THEN
    ALTER TABLE feedback ADD COLUMN email VARCHAR(190) NULL;
  END IF;
  IF NOT EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='feedback' AND COLUMN_NAME='message') THEN
    ALTER TABLE feedback ADD COLUMN message TEXT NULL;
  END IF;
  IF EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='feedback' AND COLUMN_NAME='student_email') THEN
    UPDATE feedback SET email=COALESCE(email,student_email);
    ALTER TABLE feedback MODIFY student_email VARCHAR(100) NULL;
  END IF;
  IF EXISTS (SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='feedback' AND COLUMN_NAME='feedback_text') THEN
    UPDATE feedback SET message=COALESCE(message,feedback_text);
    ALTER TABLE feedback MODIFY feedback_text TEXT NULL;
  END IF;
  UPDATE feedback SET student_name=COALESCE(student_name,'Student'), email=COALESCE(email,'unknown@example.invalid'), message=COALESCE(message,'') WHERE student_name IS NULL OR email IS NULL OR message IS NULL;
  -- Provision administrator accounts separately with a secure password hash.
END$$
DELIMITER ;
CALL ebuddy_migrate_legacy();
DROP PROCEDURE ebuddy_migrate_legacy;
