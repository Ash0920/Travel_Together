-- Travel Together database schema.
--
-- Rebuilt from the queries in the PHP files, because the original database was
-- not in the repository. Table and column names come from those queries, unless
-- the line is marked GUESS. The queries do not show column types or lengths, so
-- every type and length here is a choice that fits the forms.
--
-- Safe to run again: it never drops or changes a table that already exists.

CREATE DATABASE IF NOT EXISTS trip
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE trip;

-- Site accounts. Written by abc.php (sign-up), read by login.php.
CREATE TABLE IF NOT EXISTS users (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,           -- GUESS: no query uses it
    username   VARCHAR(100) NOT NULL,
    email      VARCHAR(255) NOT NULL,
    password   VARCHAR(255) NOT NULL,                          -- password_hash() output
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP, -- GUESS: no query uses it
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),                   -- GUESS: one account per username
    UNIQUE KEY uq_users_email (email)                          -- GUESS: one account per email
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tour bookings. Written by b1.php.
CREATE TABLE IF NOT EXISTS booking (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,           -- GUESS: no query uses it
    name         VARCHAR(255) NOT NULL,
    email        VARCHAR(255) NOT NULL,
    phone        VARCHAR(50)  NOT NULL,                          -- text, so "+91 ..." is kept
    tour_package VARCHAR(255) NOT NULL,                          -- package name from the form's list
    created_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP, -- GUESS: no query uses it
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact form messages. Written by contact.php.
CREATE TABLE IF NOT EXISTS messages (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,           -- GUESS: no query uses it
    name       VARCHAR(255) NOT NULL,
    email      VARCHAR(255) NOT NULL,
    subject    VARCHAR(255) NOT NULL,
    message    TEXT         NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP, -- GUESS: no query uses it
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin accounts. Written by admin/create-admin.php, read by admin/index.php.
-- No account is created here.
CREATE TABLE IF NOT EXISTS admin (
    id       INT UNSIGNED NOT NULL AUTO_INCREMENT,             -- GUESS: no query uses it
    UserName VARCHAR(100) NOT NULL,
    Password VARCHAR(255) NOT NULL,                            -- long enough for password_hash()
    PRIMARY KEY (id),
    UNIQUE KEY uq_admin_username (UserName)                    -- GUESS: one account per name
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
