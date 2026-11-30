-- Ejecutar en una instalación existente de Recorridos.
USE explorador_vocacional;
ALTER TABLE rec_recorridos MODIFY COLUMN carrera_id INT UNSIGNED NULL;
