<form onsubmit="return validar()" style="width:300px;margin:auto">

<input id="n" placeholder="Nombre" style="width:100%;margin:10px"><br>
<input id="c" placeholder="Correo" style="width:100%;margin:10px"><br>
<textarea id="m" placeholder="Mensaje" style="width:100%;margin:10px"></textarea><br>

<button style="padding:10px;background:#0ea5e9;color:white;border:none">Enviar</button>

</form>

<script>
function validar(){
 if(n.value==""||c.value==""||m.value==""){
  alert("Completa todos los campos");
  return false;
 }
 alert("Formulario enviado ✔️");
 return true;
}
</script>