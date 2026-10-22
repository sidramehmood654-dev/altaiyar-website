-- AL TAIYAR — gallery seed
--
-- Restores the project gallery: 32 installation photos that already ship in
-- assets/images/gallery/. This reproduces the ORIGINAL seeding of the site (same
-- photos, same category mapping, same labels, same order), with ONE deliberate
-- exception: assets/images/gallery/residential/house8.jpg is NOT included, because
-- that photo is already the homepage hero image and would otherwise appear twice.
--
--   upvc-windows/  -> category "UPVC Windows"   (21 photos, no caption)
--   upvc-doors/    -> category "UPVC Doors"     ( 2 photos, no caption)
--   residential/   -> no category, caption "Residential Project" ( 9 photos)
--                     (a generic descriptor only; no project names, locations or
--                      client details exist or are implied)
--
-- sort_order runs 0..31 in the original insertion order (each folder
-- alphabetical: windows, then doors, then residential). Categories are looked up by
-- slug, so this works on any database whose categories came from database/schema.sql.
--
-- SAFE TO RUN MORE THAN ONCE: it inserts NOTHING if the gallery table already has any
-- rows (so it can never duplicate photos or overwrite what the admin has added), and
-- nothing if the two required categories are missing. It never updates or deletes.
--
-- Run it in phpMyAdmin (SQL tab) or with the mysql CLI against the live database.

SET NAMES utf8mb4;

INSERT INTO gallery (category_id, label, image, is_active, sort_order)
SELECT (SELECT c.id FROM categories c WHERE c.slug = seed.slug), seed.label, seed.image, 1, seed.sort_order
FROM (
  SELECT 'upvc-windows' AS slug, NULL AS label, 'assets/images/gallery/upvc-windows/win17.jpg' AS image, 0 AS sort_order
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win18.jpg', 1
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win19.jpg', 2
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win20.jpg', 3
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win21.jpg', 4
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win22.jpg', 5
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win23.jpg', 6
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win24.jpg', 7
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win25.jpg', 8
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win26.jpg', 9
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win29.jpg', 10
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win30.jpg', 11
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win31.jpg', 12
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win32.jpg', 13
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win33.jpg', 14
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win34.jpg', 15
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win36.jpg', 16
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win37.jpg', 17
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win38.jpg', 18
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win6.jpg', 19
  UNION ALL SELECT 'upvc-windows', NULL, 'assets/images/gallery/upvc-windows/win9.jpg', 20
  UNION ALL SELECT 'upvc-doors', NULL, 'assets/images/gallery/upvc-doors/door10.jpg', 21
  UNION ALL SELECT 'upvc-doors', NULL, 'assets/images/gallery/upvc-doors/door11.jpg', 22
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house12.jpg', 23
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house13.jpg', 24
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house14.jpg', 25
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house15.jpg', 26
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house16.jpg', 27
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house3.jpg', 28
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house35.jpg', 29
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house5.jpg', 30
  UNION ALL SELECT NULL, 'Residential Project', 'assets/images/gallery/residential/house7.jpg', 31
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM gallery)
  AND (SELECT COUNT(*) FROM categories WHERE slug IN ('upvc-windows', 'upvc-doors')) = 2;
