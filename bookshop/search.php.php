<?php
include "db.php";

if (isset($_POST['search'])) {
    $keyword = $_POST['keyword'];

    $query = "SELECT * FROM books WHERE title LIKE '%$keyword%'";
    $result = mysqli_query($conn, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        echo "Title: " . $row['title'] . "<br>";
        echo "Author: " . $row['author'] . "<br><hr>";
    }
}
?>

<form method="post">
    Search Book: <input type="text" name="keyword">
    <button name="search">Search</button>
</form>
