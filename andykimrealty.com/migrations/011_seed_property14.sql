-- Ensure property 14 exists with correct status and coordinates
INSERT IGNORE INTO properties (id, title, price, beds, baths, sqft, description, features, address, city, state, zip_code, image, is_featured, status, latitude, longitude, created_at, updated_at)
VALUES (14, 'Commercial Stand-Alone Building for Sale - Under Contract!!', 5000000.00, 0, 13.0, 11000, 'Exceptional Owner-User or Investor Opportunity in Chantilly, VA. This 11,000-square-foot freestanding building on a 1.33-acre lot offers immense potential for businesses seeking a prime location with flexible zoning.', '', '4150 Pleasant Valley Rd', 'Chantilly', 'VA', '20151', 'uploads/properties/Sold_TLE.jpg', 1, 'under_contract', 38.9072732, -77.4741183, '2025-04-05 14:26:55', '2025-04-05 14:26:55');

-- Set coordinates for all properties (idempotent — only sets if NULL)
UPDATE properties SET latitude = 39.3931381, longitude = -76.7349612 WHERE id = 15 AND latitude IS NULL;
UPDATE properties SET latitude = 38.8223181, longitude = -77.3178780 WHERE id = 16 AND latitude IS NULL;
UPDATE properties SET latitude = 38.7791227, longitude = -77.1861196 WHERE id = 23 AND latitude IS NULL;
UPDATE properties SET latitude = 38.8387653, longitude = -77.4315911 WHERE id = 24 AND latitude IS NULL;
UPDATE properties SET latitude = 38.8363093, longitude = -77.4412156 WHERE id = 26 AND latitude IS NULL;
UPDATE properties SET latitude = 38.6375525, longitude = -77.3724150 WHERE id = 27 AND latitude IS NULL;

-- Gallery images for property 14
INSERT IGNORE INTO property_images (id, property_id, image_path, sort_order, created_at) VALUES (44, 14, 'uploads/properties/gallery/1743888415_0_IMG_7646.JPG', 0, '2025-04-05 14:26:56');
INSERT IGNORE INTO property_images (id, property_id, image_path, sort_order, created_at) VALUES (45, 14, 'uploads/properties/gallery/1743888416_1_IMG_7652.JPG', 1, '2025-04-05 14:26:56');
INSERT IGNORE INTO property_images (id, property_id, image_path, sort_order, created_at) VALUES (46, 14, 'uploads/properties/gallery/1743888416_2_IMG_7660.JPG', 2, '2025-04-05 14:26:57');
INSERT IGNORE INTO property_images (id, property_id, image_path, sort_order, created_at) VALUES (47, 14, 'uploads/properties/gallery/1743888417_3_IMG_7661.JPG', 3, '2025-04-05 14:26:57');
INSERT IGNORE INTO property_images (id, property_id, image_path, sort_order, created_at) VALUES (48, 14, 'uploads/properties/gallery/1743888417_4_IMG_7675.JPG', 4, '2025-04-05 14:26:57');
INSERT IGNORE INTO property_images (id, property_id, image_path, sort_order, created_at) VALUES (49, 14, 'uploads/properties/gallery/1743888417_5_IMG_7676.JPG', 5, '2025-04-05 14:26:58');
INSERT IGNORE INTO property_images (id, property_id, image_path, sort_order, created_at) VALUES (50, 14, 'uploads/properties/gallery/1743888418_6_IMG_7677.JPG', 6, '2025-04-05 14:26:58');
