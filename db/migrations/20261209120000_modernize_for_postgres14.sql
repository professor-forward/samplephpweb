-- migrated_at was a time (no date), which loses the day a migration ran.
ALTER TABLE schema_migrations
  ALTER COLUMN migrated_at TYPE timestamp USING (CURRENT_DATE + migrated_at),
  ALTER COLUMN migrated_at SET DEFAULT NOW();

-- The filenames still know the real date, so use it.
UPDATE schema_migrations
SET migrated_at = to_timestamp(left(migration, 14), 'YYYYMMDDHH24MISS');

ALTER TABLE actions ALTER COLUMN inserted_at SET DEFAULT NOW();
ALTER TABLE actions ALTER COLUMN updated_at SET DEFAULT NOW();

INSERT INTO schema_migrations (migration, migrated_at)
VALUES ('20261209120000_modernize_for_postgres14.sql', NOW());
