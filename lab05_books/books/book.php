<?php
require_once "database.php";

class Book {
    private $conn;
    public $id;
    public $title;
    public $author;
    public $year;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function addBook() {
        $stmt = $this->conn->prepare("INSERT INTO books (title, author, year) VALUES (?, ?, ?)");
        return $stmt->execute([$this->title, $this->author, $this->year]);
    }

    public function viewBooks() {
        $stmt = $this->conn->query("SELECT * FROM books ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBookById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM books WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateBook() {
        $stmt = $this->conn->prepare("UPDATE books SET title = ?, author = ?, year = ? WHERE id = ?");
        return $stmt->execute([$this->title, $this->author, $this->year, $this->id]);
    }

    public function deleteBook($id) {
        $stmt = $this->conn->prepare("DELETE FROM books WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // 🔍 Search by title, author, or year
    public function searchBooks($keyword) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM books 
             WHERE title LIKE ? OR author LIKE ? OR year LIKE ? 
             ORDER BY id DESC"
        );
        $searchTerm = "%" . $keyword . "%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
