<?php
session_start();
// If user is already logged in
if (isset($_SESSION['user_id'])) {

    header("Location: books/index.php");
} else {
    // If user is not logged in
    header("Location: auth/login.php");
}
exit();
?>