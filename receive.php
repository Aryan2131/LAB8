<?php
$title = "Received";
require_once './include/header.php';
require_once './db/conn.php';
?>
<h1>Testing!!</h1>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //Create variables for user inputs
    $Email = $_POST['Email'];
    $Address = $_POST['Address'];
    $City = $_POST['City'];
    $province = $_POST['province'];
    $PostalCode = $_POST['PostalCode'];

    //Escape special characters in a string
    $Email = mysqli_real_escape_string($conn, $Email);
    $Address = mysqli_real_escape_string($conn, $Address);
    $City = mysqli_real_escape_string($conn, $City);
    $province = mysqli_real_escape_string($conn, $province);
    $PostalCode = mysqli_real_escape_string($conn, $PostalCode);

    //Create an SQL INSERT query

    $sql = "INSERT INTO client_info (Email, Address , City, province, PostalCode) VALUES ('$Email', '$Address', '$City', '$province', '$PostalCode')";

    //Execute the query and check for success
    if (mysqli_query($conn, $sql)) {
        echo "Record added successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

?>

<?php
require_once './include/footer.php';
?>