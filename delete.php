<?php
include 'conn.php';

$prompt      = "";
$promptColor = "blue";
$isbn = $title = $copyright = $edition = $price = $quantity = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action    = $_POST['action'] ?? '';
    $isbn      = trim($_POST['isbn'] ?? '');
    $title     = trim($_POST['title'] ?? '');
    $copyright = trim($_POST['copyright'] ?? '');
    $edition   = trim($_POST['edition'] ?? '');
    $price     = trim($_POST['price'] ?? '');
    $quantity  = trim($_POST['quantity'] ?? '');

if ($action === 'delete') {
        if (empty($isbn)) {
            $prompt = "Please search a record first."; $promptColor = "red";
        } else {
            $check = $conn->prepare("SELECT isbn FROM books WHERE isbn = ?");
            $check->bind_param("i", $isbn); $check->execute(); $check->store_result();
            if ($check->num_rows === 0) {
                $prompt = "ITEM NOT FOUND"; $promptColor = "red";
            } else {
                $stmt = $conn->prepare("DELETE FROM books WHERE isbn = ?");
                $stmt->bind_param("i", $isbn); $stmt->execute();
                $prompt = "RECORD SUCCESSFULLY DELETED"; $promptColor = "green";
                $isbn = $title = $copyright = $edition = $price = $quantity = "";
            }
        }
    }
}

?>