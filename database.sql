-- REWEAR | Local XAMPP installation. Import through phpMyAdmin.
-- Fresh installation only. Existing working databases do not need reimporting.
CREATE DATABASE IF NOT EXISTS rewear_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rewear_db;
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS listings (
    listing_id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    category_id INT NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    listing_type ENUM('Sale','Rent','Exchange') NOT NULL,
    item_size VARCHAR(30) NOT NULL,
    item_condition ENUM('Like new','Good','Fair') NOT NULL DEFAULT 'Good',
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    photo VARCHAR(255) NOT NULL DEFAULT '',
    availability ENUM('Available','Sold Out','Unavailable') NOT NULL DEFAULT 'Available',
    moderation ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(seller_id) REFERENCES users(user_id),
    FOREIGN KEY(category_id) REFERENCES categories(category_id),
    INDEX browse_idx(moderation,availability,listing_type)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS item_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    listing_id INT NOT NULL,
    requester_id INT NOT NULL,
    request_type ENUM('Sale','Rent','Exchange') NOT NULL,
    offered_listing_id INT NULL,
    note VARCHAR(500) NOT NULL DEFAULT '',
    request_status ENUM('Pending','Accepted','Rejected','Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(listing_id) REFERENCES listings(listing_id),
    FOREIGN KEY(requester_id) REFERENCES users(user_id),
    FOREIGN KEY(offered_listing_id) REFERENCES listings(listing_id),
    INDEX request_idx(listing_id,request_status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT NOT NULL,
    listing_id INT NOT NULL,
    reason VARCHAR(500) NOT NULL,
    status ENUM('Pending','Reviewed','Resolved') DEFAULT 'Pending',
    admin_note VARCHAR(500) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(reporter_id) REFERENCES users(user_id),
    FOREIGN KEY(listing_id) REFERENCES listings(listing_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    listing_id INT NOT NULL,
    message VARCHAR(1000) NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(sender_id) REFERENCES users(user_id),
    FOREIGN KEY(receiver_id) REFERENCES users(user_id),
    FOREIGN KEY(listing_id) REFERENCES listings(listing_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS contact_messages (
    contact_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE IF NOT EXISTS admin_applications (
    user_id INT PRIMARY KEY,
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at DATETIME NULL,
    reviewed_by INT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (reviewed_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- Demonstration accounts and catalog. Change demo passwords before public use.
INSERT IGNORE INTO users (full_name,email,password,role) VALUES
    ('ReWear Admin','admin@rewear.test','$2y$12$AtdABp4nQcw4wknG2lo9B.3W0CpXj07kHmf5gYPQp7aewffh17Saa','admin'),
    ('Ayesha Khan','seller@rewear.test','$2y$12$AtdABp4nQcw4wknG2lo9B.3W0CpXj07kHmf5gYPQp7aewffh17Saa','user'),
    ('Zain Ali','buyer@rewear.test','$2y$12$AtdABp4nQcw4wknG2lo9B.3W0CpXj07kHmf5gYPQp7aewffh17Saa','user');

INSERT IGNORE INTO categories (category_id,name) VALUES
    (2,'Fancy'),
    (3,'Formal'),
    (4,'Casual');





-- Add the 18 supplied images as separate products.
-- This section does not delete existing data.
-- Run again safely: existing photo paths are not inserted twice.
-- Existing sample availability and moderation are preserved.
START TRANSACTION;

INSERT INTO categories (name)
SELECT 'Fancy' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Fancy');
INSERT INTO categories (name)
SELECT 'Formal' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Formal');
INSERT INTO categories (name)
SELECT 'Casual' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Casual');

-- Prefer the original active demonstration seller. If missing, create a
-- non-login sample catalog owner (the password marker is not a valid hash).
INSERT INTO users (full_name, email, password, role, active)
SELECT 'ReWear Sample Collection', 'collection@rewear.invalid', '!', 'user', 1
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'seller@rewear.test' AND active = 1)
  AND NOT EXISTS (SELECT 1 FROM users WHERE email = 'collection@rewear.invalid');

SET @collection_seller = (
    SELECT user_id FROM users
    WHERE email IN ('seller@rewear.test', 'collection@rewear.invalid') AND active = 1
    ORDER BY (email = 'seller@rewear.test') DESC
    LIMIT 1
);

-- Fancy Wear

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Burgundy lace ruffle gown', 'Square-neck lace gown with flared cuffs and cascading ruffles.', 'Rent', 'Small', 'Like new',
    1250, 'assets/photos/collection/burgundy-lace-ruffle.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Fancy'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/burgundy-lace-ruffle.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Navy lace cape dress', 'Full-length navy lace dress with a matching cropped cape.', 'Sale', 'Medium', 'Good',
    4900, 'assets/photos/collection/navy-lace-cape.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Fancy'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/navy-lace-cape.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Chocolate lace evening gown', 'High-neck lace bodice with a flowing brown skirt and beaded trim.', 'Rent', 'Medium', 'Like new',
    1100, 'assets/photos/collection/chocolate-lace-gown.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Fancy'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/chocolate-lace-gown.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Wine draped lace gown', 'Asymmetric neckline with a long lace drape and gathered waist.', 'Sale', 'Small', 'Like new',
    5600, 'assets/photos/collection/wine-draped-lace.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Fancy'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/wine-draped-lace.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Black embellished cape gown', 'Black floor-length gown with draped sleeves and sparkling decorative trim.', 'Rent', 'Large', 'Good',
    1400, 'assets/photos/collection/black-crystal-cape.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Fancy'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/black-crystal-cape.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Champagne lace peplum dress', 'Cream lace gown with bell sleeves and a soft peplum detail.', 'Sale', 'Medium', 'Good',
    4200, 'assets/photos/collection/champagne-lace-peplum.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Fancy'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/champagne-lace-peplum.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Ivory lace draped gown', 'High-neck floral lace bodice with a softly draped ivory skirt.', 'Rent', 'Small', 'Like new',
    1200, 'assets/photos/collection/ivory-lace-drape.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Fancy'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/ivory-lace-drape.webp'
    );

-- Formal Wear

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Mocha and ivory cape ensemble', 'Chocolate cape-style top paired with cream wide-leg trousers.', 'Sale', 'Medium', 'Like new',
    3100, 'assets/photos/collection/two-tone-cape-set.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Formal'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/two-tone-cape-set.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Ivory pleated skirt suit', 'Tailored ivory blazer paired with a long pleated skirt.', 'Rent', 'Medium', 'Like new',
    900, 'assets/photos/collection/ivory-pleated-skirt-suit.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Formal'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/ivory-pleated-skirt-suit.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Ivory cape trouser set', 'Flowing ivory cape-style top with matching wide-leg trousers.', 'Sale', 'Small', 'Good',
    3500, 'assets/photos/collection/ivory-cape-trousers.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Formal'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/ivory-cape-trousers.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Navy tailored trouser suit', 'Fitted navy button-front jacket with pleated details and wide-leg trousers.', 'Sale', 'Large', 'Good',
    4500, 'assets/photos/collection/navy-tailored-suit.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Formal'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/navy-tailored-suit.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Burgundy tailored trouser suit', 'Deep burgundy fitted jacket with coordinated wide-leg trousers.', 'Rent', 'Medium', 'Like new',
    850, 'assets/photos/collection/burgundy-tailored-suit.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Formal'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/burgundy-tailored-suit.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Chocolate wrap trouser suit', 'Brown wrap-front jacket and wide-leg trousers with a metallic clasp detail.', 'Sale', 'Medium', 'Like new',
    4200, 'assets/photos/collection/chocolate-wrap-suit.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Formal'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/chocolate-wrap-suit.webp'
    );

-- Casual Wear

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Taupe zip hoodie set', 'Relaxed taupe zip hoodie and matching straight wide-leg trousers.', 'Exchange', 'Large', 'Good',
    0, 'assets/photos/collection/taupe-hoodie-set.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Casual'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/taupe-hoodie-set.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Plum cardigan lounge set', 'Plum button-front fitted cardigan with relaxed matching trousers.', 'Exchange', 'Small', 'Good',
    0, 'assets/photos/collection/plum-cardigan-set.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Casual'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/plum-cardigan-set.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Chocolate knit lounge set', 'Brown crew-neck buttoned knit top and matching relaxed trousers.', 'Sale', 'Medium', 'Good',
    2600, 'assets/photos/collection/chocolate-knit-set.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Casual'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/chocolate-knit-set.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Ivory wrap knit set', 'Soft-looking ivory wrap top with a side tie and coordinated trousers.', 'Exchange', 'Medium', 'Like new',
    0, 'assets/photos/collection/ivory-wrap-knit.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Casual'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/ivory-wrap-knit.webp'
    );

INSERT INTO listings (
    seller_id, category_id, item_name, description, listing_type,
    item_size, item_condition, price, photo, moderation
)
SELECT
    u.user_id, c.category_id, 'Cream turtleneck knit set', 'Relaxed cream ribbed-neck sweater and wide-leg trousers.', 'Sale', 'Large', 'Good',
    2900, 'assets/photos/collection/cream-turtleneck-set.webp', 'Approved'
FROM users AS u
JOIN categories AS c ON c.name = 'Casual'
WHERE u.user_id = @collection_seller
    AND NOT EXISTS (
        SELECT 1 FROM listings AS l WHERE l.photo = 'assets/photos/collection/cream-turtleneck-set.webp'
    );

-- The user explicitly moved this outfit from Casual to Formal.
UPDATE listings AS l
JOIN categories AS c ON c.name = 'Formal'
SET l.category_id = c.category_id
WHERE l.photo = 'assets/photos/collection/two-tone-cape-set.webp';

COMMIT;

-- Expected supplied products: Fancy 7, Formal 6, Casual 5.
SELECT c.name AS category,
       COUNT(l.listing_id) AS uploaded_products,
       COALESCE(SUM(CASE WHEN l.moderation = 'Approved' AND l.availability = 'Available'
                AND u.active = 1 THEN 1 ELSE 0 END), 0) AS visible_products
FROM categories AS c
LEFT JOIN listings AS l ON l.category_id = c.category_id
    AND l.photo LIKE 'assets/photos/collection/%'
LEFT JOIN users AS u ON u.user_id = l.seller_id
WHERE c.name IN ('Fancy', 'Formal', 'Casual')
GROUP BY c.name
ORDER BY c.name;
