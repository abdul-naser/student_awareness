<?php
session_start();
unset($_SESSION['student_awarenesLS']);
unset($_SESSION['code']);
unset($_SESSION['school_name']);



header('location:index.php');

exit;


?>