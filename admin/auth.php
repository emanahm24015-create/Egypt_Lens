<?php
// Put this at the top of every admin page.
// Not logged in? Go to the login page.
session_start();
if (!isset($_SESSION['editor'])) {
    header("Location: " . (isset($adm) ? $adm : "") . "login.php");
    exit;
}
