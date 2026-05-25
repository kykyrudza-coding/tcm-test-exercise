START TRANSACTION;

INSERT INTO pages (url)
VALUES
    ('/product/42'),
    ('/home'),
    ('/product/7'),
    ('/contacts'),
    ('/pricing')
ON DUPLICATE KEY UPDATE
    id = id;

INSERT INTO page_views (
    user_id,
    page_id,
    country,
    device,
    created_at,
    duration_ms
)
VALUES
    (10, 1, 'UA', 'desktop', '2025-09-18 10:00:00', 310),
    (11, 1, 'UA', 'mobile',  '2025-09-18 10:01:00', 450),
    (12, 2, 'PL', 'tablet',  '2025-09-18 10:02:00', 220),
    (13, 4, 'UA', 'desktop', '2025-09-18 10:03:00', 180),
    (14, 5, 'DE', 'mobile',  '2025-09-18 10:04:00', 520);

COMMIT;