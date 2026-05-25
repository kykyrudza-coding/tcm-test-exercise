EXPLAIN ANALYZE
SELECT
    p.url,
    COUNT(DISTINCT pv.user_id) AS unique_users
FROM page_views pv
         JOIN pages p
              ON p.id = pv.page_id
WHERE pv.country = 'UA'
  AND pv.created_at >= '2025-09-15 00:00:00'
  AND pv.created_at <  '2025-09-18 00:00:00'
GROUP BY pv.page_id, p.url
ORDER BY unique_users DESC
LIMIT 5;