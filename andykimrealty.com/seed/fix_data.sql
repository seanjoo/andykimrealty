-- Ensure property 14 exists (commercial building)
INSERT IGNORE INTO properties (id, title, price, beds, baths, sqft, description, features, address, city, state, zip_code, image, is_featured, status, created_at, updated_at)
VALUES (14, 'Commercial Stand-Alone Building for Sale - Under Contract!!', 5000000.00, 0, 13.0, 11000, 'Exceptional Owner-User or Investor Opportunity in Chantilly, VA.', '', '4150 Pleasant Valley Rd', 'Chantilly', 'VA', '20151', 'uploads/properties/Sold_TLE.jpg', 1, 'under_contract', '2025-04-05 14:26:55', '2025-04-05 14:26:55');

-- Fix property statuses
UPDATE properties SET status = 'sold' WHERE title LIKE '%SOLD%';
UPDATE properties SET status = 'under_contract' WHERE title LIKE '%Under Contract%';

-- Fix property coordinates
UPDATE properties SET latitude = 38.9072732, longitude = -77.4741183 WHERE id = 14;
UPDATE properties SET latitude = 39.3931381, longitude = -76.7349612 WHERE id = 15;
UPDATE properties SET latitude = 38.8223181, longitude = -77.3178780 WHERE id = 16;
UPDATE properties SET latitude = 38.7791227, longitude = -77.1861196 WHERE id = 23;
UPDATE properties SET latitude = 38.8387653, longitude = -77.4315911 WHERE id = 24;
UPDATE properties SET latitude = 38.8363093, longitude = -77.4412156 WHERE id = 26;
UPDATE properties SET latitude = 38.6375525, longitude = -77.3724150 WHERE id = 27;

-- Import gallery images for property 14 (Commercial building)
INSERT IGNORE INTO property_images (id, property_id, image_path, sort_order, created_at) VALUES
(44, 14, 'uploads/properties/gallery/1743888415_0_IMG_7646.JPG', 0, '2025-04-05 14:26:56'),
(45, 14, 'uploads/properties/gallery/1743888416_1_IMG_7652.JPG', 1, '2025-04-05 14:26:56'),
(46, 14, 'uploads/properties/gallery/1743888416_2_IMG_7660.JPG', 2, '2025-04-05 14:26:57'),
(47, 14, 'uploads/properties/gallery/1743888417_3_IMG_7661.JPG', 3, '2025-04-05 14:26:57'),
(48, 14, 'uploads/properties/gallery/1743888417_4_IMG_7675.JPG', 4, '2025-04-05 14:26:57'),
(49, 14, 'uploads/properties/gallery/1743888417_5_IMG_7676.JPG', 5, '2025-04-05 14:26:58'),
(50, 14, 'uploads/properties/gallery/1743888418_6_IMG_7677.JPG', 6, '2025-04-05 14:26:58');

-- Fix image filenames: replace spaces and parens with underscores to match renamed files on disk
UPDATE properties SET image = REPLACE(REPLACE(REPLACE(image, ' ', '_'), '(', '_'), ')', '') WHERE image LIKE '% %' OR image LIKE '%(%';
UPDATE properties SET image = REPLACE(image, '__', '_') WHERE image LIKE '__%';
UPDATE properties SET image = REPLACE(image, '_.', '.') WHERE image LIKE '%_.%';
UPDATE property_images SET image_path = REPLACE(REPLACE(REPLACE(image_path, ' ', '_'), '(', '_'), ')', '') WHERE image_path LIKE '% %' OR image_path LIKE '%(%';
UPDATE property_images SET image_path = REPLACE(image_path, '__', '_') WHERE image_path LIKE '__%';
UPDATE property_images SET image_path = REPLACE(image_path, '_.', '.') WHERE image_path LIKE '%_.%';

-- Fix blog image filenames too
UPDATE blogs SET image = REPLACE(REPLACE(REPLACE(image, ' ', '_'), '(', '_'), ')', '') WHERE image LIKE '% %' OR image LIKE '%(%';
UPDATE blogs SET image = REPLACE(image, '__', '_') WHERE image LIKE '__%';
UPDATE blogs SET image = REPLACE(image, '_.', '.') WHERE image LIKE '%_.%';
UPDATE blogs SET image = REPLACE(image, 'ChatGPT_Image_', 'realty_img_') WHERE image LIKE '%ChatGPT%';
UPDATE blogs SET image = REPLACE(image, 'generated-image', 'realty_photo') WHERE image LIKE '%generated-image%';
UPDATE blogs SET image = REPLACE(image, ',', '_') WHERE image LIKE '%,%';
