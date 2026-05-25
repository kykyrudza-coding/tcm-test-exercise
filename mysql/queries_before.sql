SELECT
    url,
    COUNT(DISTINCT user_id) AS unique_users
FROM pv
WHERE country = 'UA'
  AND created_at >= '2025-09-15 00:00:00'
  AND created_at <  '2025-09-18 00:00:00'
GROUP BY url
ORDER BY unique_users DESC
LIMIT 5;