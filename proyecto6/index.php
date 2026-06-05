<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Matrículas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container">
        <h1>Sistema de Matrículas</h1>

        <form action="pantalla2.php" method="POST">
            <label for="codigo">Código del estudiante</label>
            <input type="number" id="codigo" name="codigo" min="0" placeholder="Ej. 102030" oninput="if(this.value < 0) this.value = Math.abs(this.value);" required>

            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="carrera">Carrera</label>
            <select id="carrera" name="carrera" required>
                <option value="">Seleccione una carrera...</option>
                <option value="Desarrollo de Sistemas de Información">Desarrollo de Sistemas de Información</option>
                <option value="Ingeniería de Software">Ingeniería de Software</option>
                <option value="Administración de Redes y Comunicaciones">Administración de Redes y Comunicaciones</option>
                <option value="Diseño Gráfico Digital">Diseño Gráfico Digital</option>
                <option value="Ciencias de la Computación">Ciencias de la Computación</option>
                <option value="Ingeniería de Sistemas">Ingeniería de Sistemas</option>
            </select>

            <label for="ciclo">Ciclo</label>
            <input type="number" id="ciclo" name="ciclo" min="1" max="10" required>

            <label for="turno">Turno</label>
            <select id="turno" name="turno" required>
                <option value="">Seleccione un turno...</option>
                <option value="manana">Mañana</option>
                <option value="tarde">Tarde</option>
                <option value="noche">Noche</option>
            </select>

            <label>Cursos matriculados</label>
            <div class="checkbox-group">
                <input type="checkbox" id="curso1" name="cursos[]" value="Programación">
                <label for="curso1">Programación</label><br>
                
                <input type="checkbox" id="curso2" name="cursos[]" value="Base de Datos">
                <label for="curso2">Base de Datos</label><br>
                
                <input type="checkbox" id="curso3" name="cursos[]" value="Redes">
                <label for="curso3">Redes</label><br>

                <input type="checkbox" id="curso4" name="cursos[]" value="Diseño">
                <label for="curso4">Diseño</label><br>

                <input type="checkbox" id="curso5" name="cursos[]" value="Matemática">
                <label for="curso5">Matemática</label><br>

                <input type="checkbox" id="curso6" name="cursos[]" value="Algoritmos">
                <label for="curso6">Algoritmos</label>
            </div>

            <button type="submit" href="pantalla2.php">Matricular</button>
        </form>
    </div>
</body>
</html>