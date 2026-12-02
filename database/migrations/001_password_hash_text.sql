ALTER TABLE usuario
    ALTER COLUMN senha TYPE VARCHAR(255)
    USING senha::text;