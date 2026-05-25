CREATE DATABASE IF NOT EXISTS analytics_legacy;

USE analytics_legacy;

DROP TABLE IF EXISTS page_views;
DROP TABLE IF EXISTS pages;

CREATE TABLE pages
(
    id       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    url      VARCHAR(1024)   NOT NULL,
    url_hash BINARY(16) GENERATED ALWAYS AS (UNHEX(MD5(url)))
        PRIMARY KEY (id),
    UNIQUE KEY uq_pages_url_hash (url_hash)
) ENGINE = InnoDB;

CREATE TABLE page_views
(
    id          BIGINT UNSIGNED                               NOT NULL AUTO_INCREMENT,
    user_id     BIGINT UNSIGNED                               NOT NULL,
    page_id     BIGINT UNSIGNED                               NOT NULL,
    country     CHAR(2)                                       NOT NULL,
    device      ENUM ('desktop', 'mobile', 'tablet', 'other') NOT NULL DEFAULT 'other',
    created_at  DATETIME                                      NOT NULL,
    duration_ms INT UNSIGNED                                  NULL,

    PRIMARY KEY (id),

    KEY idx_report_country_date_page_user (
       country,
       created_at,
       page_id,
       user_id
    ),

    CONSTRAINT fk_page_views_page
        FOREIGN KEY (page_id)
        REFERENCES pages (id)

) ENGINE = InnoDB;

INSERT INTO pages (url)
VALUES
    ('/product/42'),
    ('/home'),
    ('/product/7');

INSERT INTO page_views (
    user_id,
    page_id,
    country,
    device,
    created_at,
    duration_ms
)
VALUES
    (1, 1, 'UA', 'desktop', '2025-09-15 10:11:12', 350),
    (2, 1, 'UA', 'mobile',  '2025-09-15 11:01:02', 900),
    (1, 2, 'PL', 'mobile',  '2025-09-16 08:21:00', 120),
    (3, 3, 'UA', 'desktop', '2025-09-16 09:01:00', 220),
    (4, 1, 'DE', 'tablet',  '2025-09-17 12:00:00', 460);
