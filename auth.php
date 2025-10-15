<?php
session_start();
if (empty($_SESSION['admin'])) {
  header('Location: /UMKM_BANYUWANGI/login.php'); exit;
}
