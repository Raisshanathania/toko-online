<?php
session_start();
session_destroy();
echo "<script>alert('Anda telah logout');</script>";
echo "<script>location='../admin_login.php';</script>";
?>