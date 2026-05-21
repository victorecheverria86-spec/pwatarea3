<?php
session_start();
$_SESSION['num'] = $_SESSION['num'] ?? rand(1,10);

$msg = "";

if($_POST){
 if($_POST['n']==$_SESSION['num']){
  $msg="🎉 Correcto!";
  session_destroy();
 } else {
  $msg="❌ Intenta otra vez";
 }
}
?>

<h2>Adivina el número (1-10)</h2>

<form method="post">
<input name="n">
<button>Probar</button>
</form>

<p><?php echo $msg; ?></p>