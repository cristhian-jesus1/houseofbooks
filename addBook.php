<?php
// CODE HERE
$conn = new mysqli("localhost", "root", "", "books_db");
if ($conn->connect_error) die("Error connexió");

// COMPLETE CODE
$data = json_decode(file_get_contents("php://input"));

$title = $data->title;
$author = $data->author;
$year = $data->year;

$sql = "INSET INTO books (title,author,year)
        VALUES ('$title','$author','$year')";

if ($conn->query($sql)) {
    echo json_encode(["status" => "OK"]);
} else {
    echo json_encode(["status" => "KO"]);
};

 