CREATE TABLE users (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE items (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    item_name VARCHAR(200) NOT NULL,
    description TEXT,
    created_by_user_id INT(11),
    FOREIGN KEY (created_by_user_id) REFERENCES users(id)
);

ALTER TABLE items DROP FOREIGN KEY items_ibfk_1;

ALTER TABLE items
ADD CONSTRAINT fk_user_id
FOREIGN KEY (created_by_user_id) REFERENCES users(id)
ON DELETE SET NULL;