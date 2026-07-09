CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE security_info (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_roles (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  CONSTRAINT fk_user_roles_users FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE database_rules (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_permissions (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  permission ENUM('security_info', 'user_roles', 'database_rules') NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  CONSTRAINT fk_user_permissions_users FOREIGN KEY (user_id) REFERENCES users (id)
);

CREATE TABLE user_security_info (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  security_info_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  KEY security_info_id (security_info_id),
  CONSTRAINT fk_user_security_info_users FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_security_info_security_info FOREIGN KEY (security_info_id) REFERENCES security_info (id)
);

CREATE TABLE user_database_rules (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  database_rule_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY user_id (user_id),
  KEY database_rule_id (database_rule_id),
  CONSTRAINT fk_user_database_rules_users FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_database_rules_database_rules FOREIGN KEY (database_rule_id) REFERENCES database_rules (id)
);

INSERT INTO users (id, username, email, password, role)
VALUES
(1, 'admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO security_info (id, name, description)
VALUES
(1, 'Security Info 1', 'This is a security info'),
(2, 'Security Info 2', 'This is another security info');

INSERT INTO user_roles (id, user_id, role)
VALUES
(1, 1, 'admin');

INSERT INTO database_rules (id, name, description)
VALUES
(1, 'Database Rule 1', 'This is a database rule'),
(2, 'Database Rule 2', 'This is another database rule');

INSERT INTO user_permissions (id, user_id, permission)
VALUES
(1, 1, 'security_info'),
(2, 1, 'user_roles'),
(3, 1, 'database_rules');

INSERT INTO user_security_info (id, user_id, security_info_id)
VALUES
(1, 1, 1),
(2, 1, 2);

INSERT INTO user_database_rules (id, user_id, database_rule_id)
VALUES
(1, 1, 1),
(2, 1, 2);