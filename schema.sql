CREATE TABLE IF NOT EXISTS demo_workspaces (
  visitor CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  created_at BIGINT NOT NULL,
  touched BIGINT NOT NULL,
  expires BIGINT NOT NULL,
  payload MEDIUMTEXT NOT NULL,
  INDEX stale (expires)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS demo_limits (
  bucket CHAR(64) CHARACTER SET ascii COLLATE ascii_bin PRIMARY KEY,
  hits INT UNSIGNED NOT NULL,
  expires BIGINT NOT NULL,
  INDEX stale (expires)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
