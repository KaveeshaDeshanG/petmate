<?php
// Include database connection
include_once 'dbconn.php';

// Initialize variables
$adsPerPage = 9; // Number of ads to display per page
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Build the SQL query based on search query
$sql = "SELECT * FROM products";
$countSql = "SELECT COUNT(*) FROM products"; // For counting total records

if (!empty($search)) {
    $sql .= " WHERE productName LIKE '%$search%'";
    $countSql .= " WHERE productName LIKE '%$search%'";
}

// Execute count query to get total number of records
$resultCount = mysqli_query($conn, $countSql);
$totalAds = mysqli_fetch_array($resultCount)[0];
$totalPages = ceil($totalAds / $adsPerPage);

// Determine the current page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;

// Calculate the offset for the SQL query
$offset = ($page - 1) * $adsPerPage;

// Add LIMIT and OFFSET to the SQL query
$sql .= " LIMIT $adsPerPage OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Advertisements</title>

    <style>
        body {
            background-color: #f2f2f2;
        }
        .product-item {
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .product-img img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .product-action {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .text-center a {
            color: #333;
        }
    </style>
</head>
<body>
<div class="container-fluid mt-5">
    <form class="form-inline mb-4" method="GET" action="">
        <div class="form-group mx-sm-3 mb-2">
            <label for="search" class="sr-only">Search</label>
            <input type="text" class="form-control" id="search" name="search" placeholder="Search products" value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <button type="submit" class="btn btn-primary mb-2">Search</button>
    </form>
    
    <h1 class="text-center mb-4">Products Advertisements</h1>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="row">
                <?php
                // Check if there are any advertisements
                if (mysqli_num_rows($result) > 0) {
                    // Loop through advertisement data and display it
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<div class="col-lg-4 col-md-6 col-sm-6 pb-1">';
                        echo '<div class="product-item mb-4">';
                        echo '<div class="product-img position-relative">';

                        // Check if image data exists
                        if ($row['image']) {
                            // Assuming images are stored in the 'uploads' directory
                            $imagePath = 'uploads/' . htmlspecialchars($row['image']);

                            // Debugging output
                            if (file_exists($imagePath)) {
                                // Display image with fixed size using CSS
                                echo '<img class="img-fluid" src="' . $imagePath . '" alt="Image">';
                            } else {
                                echo '<p>Image file not found: ' . $imagePath . '</p>';
                            }
                        } else {
                            // If no image data is found
                            echo '<p>No image available</p>';
                        }

                        echo '<div class="product-action">';
                        // Add your product action buttons here
                        echo '<a class="btn btn-outline-dark btn-square" href="detail.php?id=' . htmlspecialchars($row['id']) . '"><i class="fa fa-info-circle"></i></a>';
                        echo '</div>'; // Close product-action div
                        echo '</div>'; // Close product-img div
                        echo '<div class="text-center py-4">';
                        // Display other advertisement details here
                        echo '<a class="h6 text-decoration-none text-truncate" >' . htmlspecialchars($row['productName']) . '</a>';
                        echo '<br>';
                        
                        echo '<div class="d-flex align-items-center justify-content-center mt-2">';
                        echo '<h5>LKR ' . htmlspecialchars(number_format($row['price'], 2)) . '</h5>'; // Display price in LKR
                        echo '</div>';
                        // Add your star rating and other details here
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No advertisements found.</p>';
                }

                // Close the database connection
                mysqli_close($conn);
                ?>
            </div>

            <!-- Pagination Start -->
            <div class="col-12">
                <nav>
                    <ul class="pagination justify-content-center">
                        <?php
                        // Previous page link
                        if ($page > 1) {
                            echo '<li class="page-item"><a class="page-link" href="?page=' . ($page - 1) . '&search=' . urlencode($search) . '">Previous</a></li>';
                        } else {
                            echo '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
                        }

                        // Page links
                        for ($i = 1; $i <= $totalPages; $i++) {
                            if ($i == $page) {
                                echo '<li class="page-item active"><a class="page-link" href="#">' . $i . '</a></li>';
                            } else {
                                echo '<li class="page-item"><a class="page-link" href="?page=' . $i . '&search=' . urlencode($search) . '">' . $i . '</a></li>';
                            }
                        }

                        // Next page link
                        if ($page < $totalPages) {
                            echo '<li class="page-item"><a class="page-link" href="?page=' . ($page + 1) . '&search=' . urlencode($search) . '">Next</a></li>';
                        } else {
                            echo '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                        }
                        ?>
                    </ul>
                </nav>
            </div>
            <!-- Pagination End -->
        </div>
    </div>
</div>

<!-- Include your JavaScript and Bootstrap scripts as before -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
