<?php
// Include database connection
include_once 'dbconn.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Get the product ID from the URL
    $productId = intval($_GET['id']);

    // Fetch the product data from the database
    $sql = "SELECT * FROM cat WHERE id = $productId";
    $result = mysqli_query($conn, $sql);

    // Check if the product exists
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Display the product details
        echo '<div class="product-details">';
        echo '<h3>Cat Name : &nbsp;</h3><h1>' . htmlspecialchars($row['petName']) . '</h1>';
        echo '<br>';
        echo '<h3>Category : <h1>' . htmlspecialchars($row['category'], ENT_QUOTES) . '</h1></h3>';
        echo '<br>';
        echo '</div>';
        echo '<div class="product-info">';
        echo '<h3>Price: LKR ' . htmlspecialchars(number_format($row['price'], 2)) . '</h3>';
        echo '<br>';
        echo '<p><h3>Contact Number :</h3>' . htmlspecialchars($row['contactNumber']) . '</p>';
        echo '<p><h3>Location :</h3>' . htmlspecialchars($row['location']) . '</p>';
        echo '<p><h3>Details :</h3>' . htmlspecialchars($row['details']) . '</p>';

        echo '<br>';
        echo '<a class="btn btn-primary px-3" ><i class="fa fa-shopping-cart mr-1"></i> Need to Log</a>';
        // Add more product details here as needed
        echo '</div>';
        echo '</div>';
        
    } else {
        echo 'Product not found.';
    }
} else {
    echo 'No product ID provided.';
}

// Close the database connection
// mysqli_close($conn);
?>
<?php
// Include database connection
include_once 'dbconn.php';

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id'])) {
    // Get the product ID from the URL
    $productId = intval($_GET['id']);

    // Fetch the product data from the database
    $sql = "SELECT * FROM dog WHERE id = $productId";
    $result = mysqli_query($conn, $sql);

    // Check if the product exists
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Display the product details
        echo '<div class="product-details">';
        echo '<h3>Cat Name : &nbsp;</h3><h1>' . htmlspecialchars($row['petName']) . '</h1>';
        echo '<br>';
        echo '<h3>Category : <h1>' . htmlspecialchars($row['category'], ENT_QUOTES) . '</h1></h3>';
        echo '<br>';
        echo '</div>';
        echo '<div class="product-info">';
        echo '<h3>Price: LKR ' . htmlspecialchars(number_format($row['price'], 2)) . '</h3>';
        echo '<br>';
        echo '<p><h3>Contact Number :</h3>' . htmlspecialchars($row['contactNumber']) . '</p>';
        echo '<p><h3>Location :</h3>' . htmlspecialchars($row['location']) . '</p>';
        echo '<p><h3>Details :</h3>' . htmlspecialchars($row['details']) . '</p>';

        echo '<br>';
        echo '<a class="btn btn-primary px-3" href="login.php"><i class="fa fa-shopping-cart mr-1"></i> Need to Log</a>';
        // Add more product details here as needed
        echo '</div>';
        echo '</div>';
        
    } else {
        echo 'Product not found.';
    }
} else {
    echo 'No product ID provided.';
}

// Close the database connection
// mysqli_close($conn);
?>
