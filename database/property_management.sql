CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email    VARCHAR(150) NOT NULL DEFAULT '',
    phone    VARCHAR(20)  NOT NULL DEFAULT '',
    role     VARCHAR(10)  NOT NULL
);

-- Demo passwords: renter123, owner123 (admin is fixed in LOGIN/controllers/AuthController.php)
INSERT IGNORE INTO users (id, name, username, password, role) VALUES
    (1, 'Renter', 'renter', '$2y$10$51kF06hk8PYEAkZzvUCZ8uGZV9p2NzqSphDyYwSqd/wu9aYp.5uNO', 'renter'),
    (2, 'Owner', 'owner', '$2y$10$FjmNEC/aRPDpxwagyXOHKeaU99ApA30uHwm/ZVtFIQjFcH2Ps.Cv2', 'owner');

CREATE TABLE IF NOT EXISTS properties (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    title    VARCHAR(150) NOT NULL,
    location VARCHAR(150) NOT NULL,
    type     VARCHAR(50)  NOT NULL,
    price    INT          NOT NULL,
    beds     INT          NOT NULL,
    baths    INT          NOT NULL,
    area     INT          NOT NULL
);

-- Separate so that an older properties table also gets these columns
ALTER TABLE properties
    ADD COLUMN IF NOT EXISTS is_new      TINYINT NOT NULL DEFAULT 1,
    ADD COLUMN IF NOT EXISTS image       TEXT    NOT NULL DEFAULT '',
    ADD COLUMN IF NOT EXISTS description TEXT    NOT NULL DEFAULT '',
    ADD COLUMN IF NOT EXISTS owner_id    INT     NULL;

INSERT IGNORE INTO properties (id, title, location, type, price, beds, baths, area, is_new, image, description) VALUES
    (1, 'Modern Family Apartment', 'Dhanmondi, Dhaka', 'apartment', 35000, 3, 2, 1430, 1, 'image/1.jpg', 'A bright, well-ventilated apartment close to schools and shops.'),
    (2, 'Luxury Duplex House', 'Gulshan, Dhaka', 'house', 86000, 5, 4, 2600, 0, 'image/2.jpg', 'A bright, well-ventilated apartment close to schools and shops.'),
    (3, 'Cozy Studio Flat', 'Dhanmondi, Dhaka', 'apartment', 35000, 3, 2, 1430, 1, 'image/3.jpg', 'A bright, well-ventilated apartment close to schools and shops.'),
    (4, 'Green View Apartment', 'Dhanmondi, Dhaka', 'apartment', 35000, 3, 2, 1430, 1, 'image/4.jpg', 'A bright, well-ventilated apartment close to schools and shops.'),
    (5, 'Spacious Corner House', 'Dhanmondi, Dhaka', 'house', 86000, 5, 4, 2600, 1, 'image/5.jpg', 'A bright, well-ventilated house close to schools and shops.'),
    (6, 'Modern Family Apartment', 'Dhanmondi, Dhaka', 'apartment', 35000, 3, 2, 1430, 1, 'image/6.jpg', 'A bright, well-ventilated apartment close to schools and shops.'),
    (7, 'Modern Family Apartment', 'Dhanmondi, Dhaka', 'apartment', 35000, 3, 2, 1430, 1, 'image/7.jpg', 'A bright, well-ventilated apartment close to schools and shops.'),
    (8, 'Modern Family Apartment', 'Dhanmondi, Dhaka', 'apartment', 35000, 3, 2, 1430, 1, 'image/8.jpg', 'A bright, well-ventilated apartment close to schools and shops.');

UPDATE properties SET image = CONCAT('image/', id, '.jpg') WHERE image = '' AND id <= 8;

CREATE TABLE IF NOT EXISTS appointments (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    renter      VARCHAR(100) NOT NULL,
    property_id INT          NOT NULL,
    property    VARCHAR(150) NOT NULL,
    date        DATE         NOT NULL,
    time        VARCHAR(10)  NOT NULL,
    note        VARCHAR(100) NOT NULL,
    status      VARCHAR(10)  NOT NULL DEFAULT 'Pending'
);

CREATE TABLE IF NOT EXISTS favorites (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    renter      VARCHAR(100) NOT NULL,
    property_id INT          NOT NULL
);
