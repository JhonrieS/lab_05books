<?php
require_once "../books/book.php";
$bookObj = new Book();

if (!isset($_GET["id"])) {
    die("Book ID missing.");
}

$id = $_GET["id"];

if ($bookObj->deleteBook($id)) {
    header("Location: viewbook.php");
    exit;
} else {
    echo "Error deleting book.";
}
