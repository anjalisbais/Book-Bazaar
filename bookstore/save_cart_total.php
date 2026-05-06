<?php
session_start();
if (isset($_POST['gtotal'])) {
    $_SESSION['gtotal'] = $_POST['gtotal'];
}
?>
