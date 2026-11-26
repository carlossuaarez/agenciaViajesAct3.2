-- Otorgar todos los privilegios sobre todas las bases de datos al usuario 'alumno'
GRANT ALL PRIVILEGES ON *.* TO 'alumno'@'%' WITH GRANT OPTION;

-- Aplicar los cambios de privilegios inmediatamente
FLUSH PRIVILEGES;