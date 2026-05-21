<style>
img{
    width: 650px;
}
</style>

<?php
foreach(glob("imagenes/*") as $img){
    echo "<img src='$img'>";
}
?>