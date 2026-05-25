# Analytics Legacy Refactor

Test task with two parts:

1. MySQL optimization
2. PHP legacy refactor

---

## Project structure

```txt
mysql/
php/
````

---

# Part A — MySQL

Legacy analytics database contains:

* bad datatypes
* no indexes
* duplicated URLs
* slow GROUP BY queries
* VARCHAR dates

Goal:
optimize schema and reporting queries for high-load scenarios.

---

# Part B — PHP

Legacy PHP script processes orders and writes report into file.

Goal:
refactor procedural code into simple OOP service with:

* validation
* logging
* safe file writing
* cleaner architecture

---

## Branches

### MySQL optimization

```txt
feature/mysql-optimization
```
## What was changed

The legacy table `pv` was split into two tables:

- `pages`
- `page_views`

This removes URL duplication and makes analytics queries faster.

## Main problems in legacy schema

- `created_at` was stored as `VARCHAR`
- URLs were duplicated in every row
- no indexes for reporting queries
- expensive `GROUP BY url`

## Optimized schema

Important changes:

- `created_at DATETIME`
- `country CHAR(2)`
- `device ENUM`
- URL normalization through `pages`
- composite index:

```sql
(country, created_at, page_id, user_id)
````

## Query before

```sql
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
```

## Query after

```sql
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
```

## Batch insert

For 100–1000 rows, use one multi-row insert inside transaction.

For very large imports, `LOAD DATA INFILE` is better.

```sql
START TRANSACTION;

INSERT INTO page_views (
    user_id,
    page_id,
    country,
    device,
    created_at,
    duration_ms
)
VALUES
(...),
(...),
(...);

COMMIT;
```

## Trade-offs

The optimized schema uses one extra JOIN with `pages`, but this is acceptable because:

* URL duplication is removed
* indexes become smaller
* GROUP BY works with numeric `page_id`
* date filtering uses proper `DATETIME`


### PHP refactor

```txt
feature/php-service
```
