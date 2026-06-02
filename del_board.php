<?php
  session_start();

$servername = "localhost";
$username = "root";
$password = "security";
$dbname = "MY_SITE";

$idx =$_POST['idx'];

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
//$stmt = $conn->prepare("INSERT INTO mem_inf (name1, pswd, email) VALUES (?, ?, ?)");

$del_login = "DELETE FROM board WHERE idx = '$idx'";

if(isset($_SESSION['mem_email'])==TRUE){
    if ($conn->query($del_login) === TRUE) {
        header('location:index.php');
      } 
      else {
        echo "글 삭제 중 오류 발생 : " . $conn->error;
      }
}
  
  $conn->close();
?>

<!DOCTYPE html>
<html></html>
<head>
<script>
            <?php
                if(isset($_SESSION['mem_email'])==FALSE){
                    echo"
                    function getout() {
                        alert('Go to Login');
                        location.replace('login.php');
                      }
                      getout();
                    ";
                }
            ?>
        </script>
</head>
<body>
</body>