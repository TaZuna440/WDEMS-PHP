CREATE TABLE admin_info (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE staff_info (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    contact VARCHAR(15) NOT NULL,

    CONSTRAINT fk_staff_admin
        FOREIGN KEY (admin_id)
        REFERENCES admin_info(admin_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);