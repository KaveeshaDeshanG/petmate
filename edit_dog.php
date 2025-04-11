<?php
include("dbconn.php");
session_start();

if (!isset($_SESSION['id']) && !isset($_SESSION['email'])) {
    header("Location: login.php");
    exit(); // Ensure script stops execution after redirection
}

// Check if product ID is provided via GET request
if (!isset($_GET['id'])) {
    // Handle error if product ID is not provided
    echo "Error: Product ID not specified.";
    exit();
}

// Get the product ID from the URL
$product_id = $_GET['id'];

// Fetch product details from the database
$query = "SELECT * FROM dog WHERE id = $product_id";
$result = mysqli_query($conn, $query);

if (!$result) {
    // Handle database query error
    echo "Error fetching product details: " . mysqli_error($conn);
    exit();
}

$product = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $petName = $_POST['petName'];
    $category = $_POST['category'];
    $details = $_POST['details'];
    $contactNumber = $_POST['contactNumber'];
    $location = $_POST['location'];
    $price = $_POST['price'];

    // Handle file upload
    $image = $product['image']; // Default to current image if no new image uploaded
    if ($_FILES['image']['name']) {
        $image = $_FILES['image']['name'];
        $target = "uploads/" . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    // Update product in the database
    $update_query = "UPDATE dog SET petName='$petName', category='$category', details='$details', contactNumber='$contactNumber', location='$location', price='$price', image='$image' WHERE id=$product_id";
    $update_result = mysqli_query($conn, $update_query);

    if (!$update_result) {
        // Handle database update error
        echo "Error updating product: " . mysqli_error($conn);
        exit();
    }

    // Redirect to dashboard after successful update
    header("Location: dashbord.php");
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Dog</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            color: #495057;
            padding-top: 50px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #007bff;
        }
        input[type="text"], input[type="number"], textarea {
            border: 1px solid #ced4da;
            border-radius: 5px;
            padding: 10px;
            width: 100%;
        }
        input[type="file"] {
            border: none;
            background-color: #f8f9fa;
        }
        #dogImage {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #007bff;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            color: #ffffff;
            width: 100%;
            padding: 12px;
            font-size: 16px;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="text-center mb-4">Edit Dog</h2>
    <form method="POST" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]) . "?id=" . $product_id; ?>">
        <div class="form-group">
            <label for="petName">Dog Name</label>
            <input type="text" class="form-control" id="petName" name="petName" value="<?php echo htmlspecialchars($product['petName']); ?>" required>
        </div>
        <div class="form-group">
            <label for="category">Category</label>
            <select class="form-control" id="category" name="category" required>
                <option value="All Category">All Category</option>
                <option value="Rottweiler" <?php if ($product['category'] === 'Rottweiler') echo 'selected'; ?>>Rottweiler</option>
                <option value="Boxer" <?php if ($product['category'] === 'Boxer') echo 'selected'; ?>>Boxer</option>
                <option value="Golden Retriever" <?php if ($product['category'] === 'Golden Retriever') echo 'selected'; ?>>Golden Retriever</option>
                <option value="Beagle" <?php if ($product['category'] === 'Beagle') echo 'selected'; ?>>Beagle</option>
                <option value="German Shepherd" <?php if ($product['category'] === 'German Shepherd') echo 'selected'; ?>>German Shepherd</option>
                <option value="Doberman Pinscher" <?php if ($product['category'] === 'Doberman Pinscher') echo 'selected'; ?>>Doberman Pinscher</option>
                <option value="Dalmatian" <?php if ($product['category'] === 'Dalmatian') echo 'selected'; ?>>Dalmatian</option>
                <option value="Other" <?php if ($product['category'] === 'Other') echo 'selected'; ?>>Other</option>
            </select>
        </div>
        <div class="form-group">
            <label for="details">Details</label>
            <textarea class="form-control" id="details" name="details" rows="4" required><?php echo htmlspecialchars($product['details']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="contactNumber">Contact Number</label>
            <input type="text" class="form-control" id="contactNumber" name="contactNumber" value="<?php echo htmlspecialchars($product['contactNumber']); ?>" required>
        </div>
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" class="form-control" id="location" name="location" value="<?php echo htmlspecialchars($product['location']); ?>" required>
        </div>
        <div class="form-group">
            <label for="price">Price (LKR)</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">LKR</span>
                </div>
                <input type="number" class="form-control" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label for="image">Image</label>
            <input type="file" class="form-control-file" id="image" name="image" onchange="previewImage(event)">
            <img id="dogImage" src="uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="Dog Image">
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>

<script>
function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function(){
        var output = document.getElementById('dogImage');
        output.src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
</body>
</html>

