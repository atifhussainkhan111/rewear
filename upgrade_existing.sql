-- REWEAR three-collection upgrade. BACK UP rewear_db before running.
-- Removes old sample records and all listings outside the three collections.
-- Related requests, messages and reports for removed listings are deleted.
USE rewear_db;
CREATE TABLE IF NOT EXISTS admin_applications (
    user_id INT PRIMARY KEY,
    status ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at DATETIME NULL,
    reviewed_by INT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (reviewed_by) REFERENCES users(user_id)
) ENGINE=InnoDB;


INSERT IGNORE INTO categories (name) VALUES ('Fancy'), ('Formal'), ('Casual');
START TRANSACTION;
UPDATE listings l JOIN categories c ON c.name = 'Fancy' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/burgundy-lace-ruffle.webp';
UPDATE listings l JOIN categories c ON c.name = 'Fancy' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/navy-lace-cape.webp';
UPDATE listings l JOIN categories c ON c.name = 'Fancy' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/chocolate-lace-gown.webp';
UPDATE listings l JOIN categories c ON c.name = 'Fancy' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/wine-draped-lace.webp';
UPDATE listings l JOIN categories c ON c.name = 'Fancy' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/black-crystal-cape.webp';
UPDATE listings l JOIN categories c ON c.name = 'Fancy' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/champagne-lace-peplum.webp';
UPDATE listings l JOIN categories c ON c.name = 'Fancy' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/ivory-lace-drape.webp';
UPDATE listings l JOIN categories c ON c.name = 'Formal' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/two-tone-cape-set.webp';
UPDATE listings l JOIN categories c ON c.name = 'Formal' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/ivory-pleated-skirt-suit.webp';
UPDATE listings l JOIN categories c ON c.name = 'Formal' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/ivory-cape-trousers.webp';
UPDATE listings l JOIN categories c ON c.name = 'Formal' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/navy-tailored-suit.webp';
UPDATE listings l JOIN categories c ON c.name = 'Formal' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/burgundy-tailored-suit.webp';
UPDATE listings l JOIN categories c ON c.name = 'Formal' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/chocolate-wrap-suit.webp';
UPDATE listings l JOIN categories c ON c.name = 'Casual' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/taupe-hoodie-set.webp';
UPDATE listings l JOIN categories c ON c.name = 'Casual' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/plum-cardigan-set.webp';
UPDATE listings l JOIN categories c ON c.name = 'Casual' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/chocolate-knit-set.webp';
UPDATE listings l JOIN categories c ON c.name = 'Casual' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/ivory-wrap-knit.webp';
UPDATE listings l JOIN categories c ON c.name = 'Casual' SET l.category_id=c.category_id WHERE l.photo='assets/photos/collection/cream-turtleneck-set.webp';
DROP TEMPORARY TABLE IF EXISTS rewear_remove_ids;
CREATE TEMPORARY TABLE rewear_remove_ids (id INT PRIMARY KEY);
INSERT INTO rewear_remove_ids
SELECT l.listing_id FROM listings l JOIN categories c ON c.category_id=l.category_id JOIN users u ON u.user_id=l.seller_id
WHERE NOT (c.name IN ('Fancy','Formal','Casual') AND l.photo NOT IN ('assets/photos/midnight-bomber.webp','assets/photos/olive-utility.webp','assets/photos/sand-blazer.webp','assets/photos/indigo-denim.webp','assets/photos/ivory-tee.webp','assets/photos/rose-dress.webp','assets/black-jacket.jpg','assets/olive-jacket.webp','assets/blazer.svg','assets/denim.svg','assets/tee.svg','assets/dress.svg') AND NOT (u.email IN ('seller@rewear.test','buyer@rewear.test','collection@rewear.invalid') AND l.item_name IN ('Midnight bomber','Olive utility jacket','Sand tailored blazer','Indigo straight-leg denim','Everyday cotton tee','Rose evening dress')));
DELETE r FROM item_requests r JOIN rewear_remove_ids d ON r.listing_id=d.id;
DELETE r FROM item_requests r JOIN rewear_remove_ids d ON r.offered_listing_id=d.id;
DELETE m FROM messages m JOIN rewear_remove_ids d ON m.listing_id=d.id;
DELETE r FROM reports r JOIN rewear_remove_ids d ON r.listing_id=d.id;
DELETE l FROM listings l JOIN rewear_remove_ids d ON l.listing_id=d.id;
DELETE FROM categories WHERE name NOT IN ('Fancy','Formal','Casual');
DROP TEMPORARY TABLE rewear_remove_ids;
COMMIT;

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


-- Verify category counts; existing customer listings can increase totals.
SELECT c.name AS category, COUNT(l.listing_id) AS total_products,
SUM(CASE WHEN l.photo LIKE 'assets/photos/collection/%' THEN 1 ELSE 0 END) AS supplied_products
FROM categories c LEFT JOIN listings l ON l.category_id=c.category_id GROUP BY c.category_id,c.name ORDER BY FIELD(c.name,'Fancy','Formal','Casual');
