<?php
include("dbconn.php");

if (isset($_POST['type'])) {
    $type = $_POST['type'];

    if ($type == 'users') {
        $query = "SELECT * FROM register";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    } elseif ($type == 'products') {
        $query = "SELECT * FROM products";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    } elseif ($type == 'dogs') {
        $query = "SELECT * FROM dog"; // Assuming 'dogs' is the table name for dogs
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    }elseif ($type == 'cats') {
        $query = "SELECT * FROM cat"; // Assuming 'cats' is the table name for cats
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    }elseif ($type == 'chats') {
        $query = "SELECT * FROM chat_messages"; // Assuming 'cats' is the table name for cats
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    }elseif ($type == 'CrossDogs') {
        $query = "SELECT * FROM advertisements"; // Assuming 'cats' is the table name for cats
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode($data);
    }
}
?>
