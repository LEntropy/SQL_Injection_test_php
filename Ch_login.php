<?php
	session_start();

    $servername = "localhost";
    $username = "root";
    $password = "security";
    $dbname = "MY_SITE";

    $get_email = $_POST['mem_email'];
    $get_password = $_POST['mem_passwd'];

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

$sql = "SELECT * FROM mem_inf WHERE mem_email ='$get_email' and mem_passwd = '$get_password'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$db_email = $row["mem_email"];
$db_password = $row["mem_passwd"];

if ($get_email == $db_email && $get_password == $db_password) {
  $_SESSION['mem_email'] = $db_email;
      echo /*"Success<br>".
            "Ch_id : ".$get_eamil."<br>".
            "Ch_pwd : ".$get_password."<br>".
            "Db_id : ".$db_email."<br>".
            "Db_pwd : ".$db_password."<br>".*/
            "<script>location.href='index.php'</script>";
            
              die();
    } 
    else {
      echo "Failed<br>"/*.
      "Ch_id : ".$get_eamil."<br>".
      "Ch_pwd : ".$get_password."<br>".
      "Db_id : ".$db_email."<br>".
      "Db_pwd : ".$db_password."<br>"*/.
      "<a href='index.php'>메인으로</a>";
        die();
    }
    
    $conn->close();

?>