<?php
// Include the database connection file
include 'dbconn.php';

// Check if the form data has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $pet_name = $_POST['pet_name'];
    $category = $_POST['category'];
    $details = $_POST['details'];
    $contact_number = $_POST['contactNumber'];
    $location = $_POST['location'];

    // Upload image file and get its path (assuming 'image' is the name of the file input field)
    $image_path = 'uploads/' . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], $image_path);

    // Insert data into the database
    $sql = "INSERT INTO cross_pet (pet_name, category, details, contactNumber, location, image) VALUES ('$pet_name', '$category', '$details', '$contact_number', '$location', '$image_path')";

    if ($conn->query($sql) === TRUE) {
        echo "Advertisement saved successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Close database connection
    $conn->close();
}
?>