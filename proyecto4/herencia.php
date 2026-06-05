<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard POO PHP</title>

    <!-- FUENTE -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <!-- ICONOS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#09090f;
            color:white;
            font-family:'Poppins',sans-serif;
            overflow-x:hidden;
        }

        /* SIDEBAR */

        .sidebar{
            position:fixed;
            width:260px;
            height:100vh;
            background:#111827;
            padding:30px 20px;
            border-right:1px solid rgba(255,255,255,0.08);
        }

        .logo{
            font-size:28px;
            font-family:'Orbitron',sans-serif;
            color:#00f7ff;
            margin-bottom:50px;
            text-align:center;
        }

        .menu{
            list-style:none;
        }

        .menu li{
            margin:18px 0;
        }

        .menu li a{
            text-decoration:none;
            color:#cbd5e1;
            padding:14px;
            display:block;
            border-radius:12px;
            transition:0.3s;
        }

        .menu li a:hover{
            background:#00f7ff;
            color:#000;
            transform:translateX(5px);
        }

        /* MAIN */

        .main{
            margin-left:260px;
            padding:40px;
        }

        /* TOPBAR */

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:40px;
        }

        .titulo h1{
            font-size:40px;
            color:#00f7ff;
            font-family:'Orbitron',sans-serif;
        }

        .titulo p{
            color:#94a3b8;
            margin-top:10px;
        }

        .usuario{
            display:flex;
            align-items:center;
            gap:15px;
            background:#111827;
            padding:10px 18px;
            border-radius:15px;
        }

        .usuario img{
            width:55px;
            height:55px;
            border-radius:50%;
            border:3px solid #00f7ff;
        }

        /* GRID */

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
            gap:30px;
        }

        /* CARDS */

        .card{
            background:#111827;
            border-radius:25px;
            padding:30px;
            position:relative;
            overflow:hidden;
            border:1px solid rgba(255,255,255,0.05);
            transition:0.4s;
        }

        .card:hover{
            transform:translateY(-10px);
            box-shadow:0 0 25px #00f7ff55;
        }

        .card::before{
            content:'';
            position:absolute;
            width:300px;
            height:300px;
            background:#00f7ff15;
            border-radius:50%;
            top:-150px;
            right:-150px;
        }

        .icon{
            font-size:55px;
            color:#00f7ff;
            margin-bottom:20px;
        }

        .card h2{
            margin-bottom:25px;
            font-size:28px;
        }

        .info{
            margin:15px 0;
            background:#1e293b;
            padding:15px;
            border-radius:12px;
        }

        .info strong{
            color:#00f7ff;
        }

        /* BARRA */

        .progress{
            margin-top:25px;
        }

        .progress .texto{
            display:flex;
            justify-content:space-between;
            margin-bottom:10px;
        }

        .barra{
            width:100%;
            height:12px;
            background:#1e293b;
            border-radius:20px;
            overflow:hidden;
        }

        .relleno{
            height:100%;
            background:linear-gradient(90deg,#00f7ff,#00ffa3);
            border-radius:20px;
        }

        /* BOTÓN */

        .btn{
            margin-top:25px;
            display:inline-block;
            text-decoration:none;
            background:#00f7ff;
            color:black;
            padding:14px 24px;
            border-radius:12px;
            font-weight:bold;
            transition:0.3s;
        }

        .btn:hover{
            background:#00ffa3;
            transform:scale(1.05);
        }

        /* FOOTER */

        footer{
            margin-top:50px;
            text-align:center;
            color:#64748b;
        }

        /* RESPONSIVE */

        @media(max-width:900px){

            .sidebar{
                width:100%;
                height:auto;
                position:relative;
            }

            .main{
                margin-left:0;
            }

        }

    </style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        PHP POO
    </div>

    <ul class="menu">

        <li>
            <a href="#">
                <i class="fa-solid fa-house"></i>
                Inicio
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-code"></i>
                Herencia
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-user"></i>
                Clases
            </a>
        </li>

        <li>
            <a href="#">
                <i class="fa-solid fa-database"></i>
                Objetos
            </a>
        </li>

    </ul>

</div>

<!-- MAIN -->

<div class="main">

<?php

class Persona {

    public $nombre;

    public function saludar(){
        return "Hola, soy " . $this->nombre;
    }
}

class Estudiante extends Persona {

    public $carrera;

    public function profesion(){
        return "Mi profesión es " . $this->carrera;
    }
}

class Lugar extends Persona {

    public $lugar;

    public function darLugar(){
        return "Trabajo en " . $this->lugar;
    }
}

$alumno = new Estudiante();

$alumno->nombre = "Jamt Américo Mendoza Flores";
$alumno->carrera = "Ingeniería de Sistemas";

$trabajo = new Lugar();

$trabajo->nombre = "Jamt Américo Mendoza Flores";
$trabajo->lugar = "Universidad Nacional de Ucayali";

?>

<!-- TOPBAR -->

<div class="topbar">

    <div class="titulo">

        <h1>Dashboard POO</h1>

        <p>Sistema moderno de herencia en PHP</p>

    </div>

    <div class="usuario">

        <img src="https://i.pravatar.cc/150?img=12">

        <div>
            <strong>Jamt Mendoza</strong><br>
            <small>Developer PHP</small>
        </div>

    </div>

</div>

<!-- GRID -->

<div class="grid">

    <!-- CARD ESTUDIANTE -->

    <div class="card">

        <div class="icon">
            <i class="fa-solid fa-user-graduate"></i>
        </div>

        <h2>Perfil del Hermano</h2>

        <div class="info">
            <strong>Nombre:</strong><br>
            <?php echo $alumno->nombre; ?>
        </div>

        <div class="info">
            <strong>Saludo:</strong><br>
            <?php echo $alumno->saludar(); ?>
        </div>

        <div class="info">
            <strong>Profesión:</strong><br>
            <?php echo $alumno->profesion(); ?>
        </div>

        <!-- PROGRESS -->

        <div class="progress">

            <div class="texto">
                <span>Experiencia</span>
                <span>90%</span>
            </div>

            <div class="barra">
                <div class="relleno" style="width:90%"></div>
            </div>

        </div>

        <a href="#" class="btn">
            Ver Perfil
        </a>

    </div>

    <!-- CARD TRABAJO -->

    <div class="card">

        <div class="icon">
            <i class="fa-solid fa-building"></i>
        </div>

        <h2>Centro Laboral</h2>

        <div class="info">
            <strong>Empleado:</strong><br>
            <?php echo $trabajo->nombre; ?>
        </div>

        <div class="info">
            <strong>Trabajo:</strong><br>
            <?php echo $trabajo->darLugar(); ?>
        </div>

        <!-- PROGRESS -->

        <div class="progress">

            <div class="texto">
                <span>Productividad</span>
                <span>85%</span>
            </div>

            <div class="barra">
                <div class="relleno" style="width:85%"></div>
            </div>

        </div>

        <a href="#" class="btn">
            Más Información
        </a>

    </div>

</div>

<footer>

    <p>
        <i class="fa-solid fa-laptop-code"></i>
        Sistema desarrollado en PHP Orientado a Objetos
    </p>

</footer>

</div>

</body>
</html>