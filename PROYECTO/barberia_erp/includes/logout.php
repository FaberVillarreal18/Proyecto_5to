<?php
session_start();
session_destroy(); // Borra toda la información del usuario de la memoria
header("Location: ../index.php");
exit();