<!DOCTYPE html>
<html>
<head>
<style>
body{font-family: Arial;}

.menu{
    background:#1e293b;
    padding:15px;
    color:white;
    cursor:pointer;
    width:200px;
}

.submenu{
    display:none;
    background:#334155;
    padding:10px;
}
</style>
</head>

<body>

<div class="menu" onclick="toggle()">☰ Menú</div>

<div class="submenu" id="sub">
    <p>Inicio</p>
    <p>Servicios</p>
    <p>Contacto</p>
</div>

<script>
function toggle(){
 let s = document.getElementById("sub");
 s.style.display = s.style.display=="block"?"none":"block";
}
</script>

</body>
</html>