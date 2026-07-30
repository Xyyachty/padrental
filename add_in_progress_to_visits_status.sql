-- Adds in_progress to visits.status enum.
ALTER TABLE visits
MODIFY COLUMN status ENUM('pending', 'in_progress', 'approved', 'rejected', 'completed') NOT NULL DEFAULT 'pending';

-- Normalize legacy blank/invalid values so UI does not show Unknown.
UPDATE visits
SET status = 'pending'
WHERE status IS NULL
	OR status = ''
	OR status NOT IN ('pending', 'in_progress', 'approved', 'rejected', 'completed');
