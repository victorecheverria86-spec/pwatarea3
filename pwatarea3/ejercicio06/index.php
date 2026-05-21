<?php
$users=["admin"=>"1234"];

$msg="";

if($_POST){
 if(($users[$_POST['user']] ?? "") == $_POST['pass']){
  $msg="✅ Bienvenido ".$_POST['user'];
 } else {
  $msg="❌ Error";
 }
}
?>

<form method="post">
<input name="user" placeholder="Usuario"><br>
<input type="password" name="pass" placeholder="Clave"><br>
<button>Entrar</button>
</form>

<p><?php echo $msg; ?></p>