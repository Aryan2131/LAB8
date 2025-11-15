<?php 
    $title = "View Records";
    require_once './include/header.php';
    require_once './db/conn.php';     	
?>
	<h1>Testing!!</h1>
     <?php
     $sql = "SELECT * FROM client_info"; 
     $result = mysqli_query($conn, $sql);
     if($result){
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo $row["client_id"] . " ";
                echo $row["Email"] . " ";
                echo $row["Address"] . " ";
                echo $row["City"] . " ";
                echo $row["province"] . " ";
                echo $row["PostalCode"] . "<br>";
            }
        }
        else{
            echo "No records found";
        }
    }
    else{                           
        echo "Error executing query: " . mysqli_error($conn);
    } 
?>
<?php 
    require_once './include/footer.php';
 ?>
