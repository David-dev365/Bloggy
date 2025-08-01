<?php 
    $conn = mysqli_connect('localhost', 'root', '', 'blog');
    if (!$conn) {
        echo('Connection failed: ' . mysqli_connect_error());
    }
?>