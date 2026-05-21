<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tarea 3 - Víctor Echeverría - Programación Web</title>

<style>
body{
    font-family: Arial;
    background: #f6f5ef;
    color: black;
    text-align: center;
}

h1{
    margin-top: 30px;
}

.container{
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    padding: 40px;
}

.card{
    background: #0a0b05;
    padding: 20px;
    border-radius: 15px;
    transition: 0.3s;
}

.card:hover{
    transform: scale(1.05);
    background: #334155;
}

a{
    text-decoration: none;
    color: white;
    font-size: 18px;
}
</style>

</head>
<body>

<h1>💻Tarea 3 - Víctor Echeverría - Programación Web💻</h1>

<div class="container">

<div class="card"><a href="ejercicio01/">📂 Ejercicio 1</a></div>
<div class="card"><a href="ejercicio02/">📂 Ejercicio 2</a></div>
<div class="card"><a href="ejercicio03/">📂 Ejercicio 3</a></div>
<div class="card"><a href="ejercicio04/">📂 Ejercicio 4</a></div>
<div class="card"><a href="ejercicio05/">📂 Ejercicio 5</a></div>
<div class="card"><a href="ejercicio06/">📂 Ejercicio 6</a></div>

</div>

</body>
</html>