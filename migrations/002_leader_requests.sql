-- Migration: leader requests

CREATE TABLE IF NOT EXISTS leader_requests (
  id INT NOT NULL AUTO_INCREMENT,
  user_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional FK (requires users table present)
-- ALTER TABLE leader_requests ADD CONSTRAINT lr_user_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
