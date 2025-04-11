


<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include_once 'dbconn.php';

    // Debug output
    var_dump($_POST);
    var_dump($_FILES);

    $petName = $_POST['petName'];
    $category = $_POST['category'];
    $details = $_POST['details'];
    $contactNumber = $_POST['contactNumber'];
    $location = $_POST['location'];
    $price = $_POST['price'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid() . '.' . $fileExtension;
        $uploadFilePath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFilePath)) {
            $imagePath = $fileName;
        } else {
            echo "Error uploading the image.";
            exit;
        }
    } else {
        echo "No image uploaded or upload error.";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO advertisements (petName, category, details, contactNumber, location, price, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssds", $petName, $category, $details, $contactNumber, $location, $price, $imagePath);

    if ($stmt->execute()) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request.";
}
?>
