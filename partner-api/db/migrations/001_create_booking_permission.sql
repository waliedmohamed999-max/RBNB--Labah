BEGIN;
INSERT INTO permissions (key, label) VALUES ('create_booking', 'Create booking') ON CONFLICT (key) DO NOTHING;
-- Default deny: administrators explicitly grant the new permission after review.
INSERT INTO partner_permissions (partner_id, permission_key, enabled)
SELECT id, 'create_booking', false FROM partners
ON CONFLICT (partner_id, permission_key) DO NOTHING;
COMMIT;
