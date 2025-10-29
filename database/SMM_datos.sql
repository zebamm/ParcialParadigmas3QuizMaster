USE `quizmaster`;

-- Insertar usuarios (no duplicar si ya existen)
INSERT INTO usuarios (nombre, puntuacion) VALUES
  ('Alice', 0),
  ('Bob', 0),
  ('Carol', 0),
  ('Diego', 0),
  ('Eva', 0),
  ('Frank', 0),
  ('Gina', 0),
  ('Hugo', 0),
  ('Iris', 0),
  ('Juan', 0)
ON DUPLICATE KEY UPDATE puntuacion = GREATEST(puntuacion, VALUES(puntuacion));

-- Insertar scores de ejemplo (usamos subqueries para user_id)
INSERT INTO scores (user_id, difficulty, score, created_at)
VALUES
  ((SELECT id FROM usuarios WHERE nombre='Alice'), 'facil', 1200, NOW() - INTERVAL 10 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Bob'), 'facil', 950, NOW() - INTERVAL 9 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Carol'), 'facil', 870, NOW() - INTERVAL 8 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Diego'), 'medio', 1400, NOW() - INTERVAL 7 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Eva'), 'medio', 1300, NOW() - INTERVAL 6 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Frank'), 'medio', 1100, NOW() - INTERVAL 5 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Gina'), 'dificil', 1850, NOW() - INTERVAL 4 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Hugo'), 'dificil', 1700, NOW() - INTERVAL 3 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Iris'), 'dificil', 1600, NOW() - INTERVAL 2 DAY),
  ((SELECT id FROM usuarios WHERE nombre='Juan'), 'facil', 760, NOW() - INTERVAL 1 DAY);

-- Opcionales: actualizar 'usuarios.puntuacion' al mejor score por usuario
UPDATE usuarios u
LEFT JOIN (
  SELECT user_id, MAX(score) AS best_score FROM scores GROUP BY user_id
) s ON u.id = s.user_id
SET u.puntuacion = COALESCE(s.best_score, 0);