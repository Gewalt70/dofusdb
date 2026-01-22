-- ...existing code...
USE dofus_data;

-- Insérer les items en précisant key_name (clé unique) ; si déjà présent, on met à jour le label
INSERT INTO items (key_name, label) VALUES
  ('songe_etoile',   'Songe étoilé'),
  ('songe_profond',  'Songe profond'),
  ('songe_onirique', 'Songe onirique')
ON DUPLICATE KEY UPDATE label = VALUES(label);

-- Insérer des prix historiques pour chaque songe (exemples)
INSERT INTO prices (item_id, date, price) VALUES
  ((SELECT id FROM items WHERE key_name = 'songe_etoile'   LIMIT 1), '2025-11-20', 1200000),
  ((SELECT id FROM items WHERE key_name = 'songe_etoile'   LIMIT 1), '2025-11-21', 1250000),
  ((SELECT id FROM items WHERE key_name = 'songe_etoile'   LIMIT 1), '2025-11-22', 1180000),

  ((SELECT id FROM items WHERE key_name = 'songe_profond'  LIMIT 1), '2025-11-20', 800000),
  ((SELECT id FROM items WHERE key_name = 'songe_profond'  LIMIT 1), '2025-11-21', 760000),
  ((SELECT id FROM items WHERE key_name = 'songe_profond'  LIMIT 1), '2025-11-22', 780000),

  ((SELECT id FROM items WHERE key_name = 'songe_onirique' LIMIT 1), '2025-11-20', 2000000),
  ((SELECT id FROM items WHERE key_name = 'songe_onirique' LIMIT 1), '2025-11-21', 2050000),
  ((SELECT id FROM items WHERE key_name = 'songe_onirique' LIMIT 1), '2025-11-22', 2100000)
;

-- Vérifier les insertions
SELECT i.id, i.key_name, i.label, p.date, p.price
FROM items i
LEFT JOIN prices p ON p.item_id = i.id
WHERE i.label LIKE '%Songe%'
ORDER BY i.label, p.date;
-- ...existing code...