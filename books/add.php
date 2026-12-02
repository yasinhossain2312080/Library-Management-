
<?php
session_start();

require_once "../config/database.php";

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$message = "";

// Get publishers
$publisher_sql = "SELECT * FROM publishers";
$publisher_result = $conn->query($publisher_sql);

// Add book
if (isset($_POST['add_book'])) {

    $title = $_POST['title'];
    $isbn = $_POST['isbn'];
    $year = $_POST['year'];
    $category = $_POST['category'];
    $edition = $_POST['edition'];
    $status = $_POST['status'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO books
            (Title, ISBN, PublicationYear, Category, Edition, AvailabilityStatus, PublisherID)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssi",
        $title,
        $isbn,
        $year,
        $category,
        $edition,
        $status,
        $publisher
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $message = "Book could not be added. Please check the ISBN.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Book</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="container">

    <h2>Add New Book</h2>

    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <form method="POST">

        <label>Book Title</label>
        <input type="text" name="title" required>

        <label>ISBN</label>
        <input type="text" name="isbn" required>

        <label>Publication Year</label>
        <input type="number" name="year" required>

        <label>Category</label>
        <input type="text" name="category" required>

        <label>Edition</label>
        <input type="text" name="edition" required>

        <label>Availability Status</label>
        <select name="status" required>
            <option value="Available">Available</option>
            <option value="Unavailable">Unavailable</option>
        </select>

        <label>Publisher</label>
        <select name="publisher" required>
            <?php
            while ($row = $publisher_result->fetch_assoc()) {
            ?>
                <option value="<?php echo $row['PublisherID']; ?>">
                    <?php echo htmlspecialchars($row['PublisherName']); ?>
                </option>
            <?php
            }
            ?>
        </select>

        <button type="submit" name="add_book">Add Book</button>

    </form>

    <p>
        <a href="index.php">Back to Book List</a>
    </p>

</div>

</body>
</html>
