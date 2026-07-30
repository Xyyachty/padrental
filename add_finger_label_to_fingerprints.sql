-- Add finger label support for fingerprint registration metadata.
-- Allowed values from UI: thumb, index, middle, ring, pinky.

ALTER TABLE fingerprints
ADD COLUMN IF NOT EXISTS finger_label VARCHAR(20) NULL AFTER fingerprint_id;

UPDATE fingerprints
SET finger_label = NULL
WHERE finger_label = '';
