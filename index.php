<?php
session_start();
include '../private/connection.php';



if(isset($_GET['page'])){
    $page = $_GET['page'];
} else {
    $page = 'login';
}

?>

<link rel="stylesheet" href="css/stylesheet.css">

<body>


<?php

include('./inc/' . $page . '.inc.php');

include 'inc/navbar.inc.php';



?>

</body>