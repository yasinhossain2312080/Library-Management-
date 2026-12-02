
<?php
session_start();

require_once "../config/database.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

// Check Book ID
if (isset($_GET['id'])) {

    $bookID = $_GET['id'];

    // Delete book from database
    $sql = "DELETE FROM books WHERE BookID = $bookID";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Book cannot be deleted!";
        echo "<br><a href='index.php'>Back to Book List</a>";
    }

} else {
    header("Location: index.php");
    exit();
}

?>