<?php
  session_start();

$servername = "localhost";
$username = "root";
$password = "security";
$dbname = "MY_SITE";

$get_email =$_POST['mem_email'];
      if(isset($_SESSION['mem_email'])==TRUE){
      // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
      //$stmt = $conn->prepare("INSERT INTO mem_inf (name1, pswd, email) VALUES (?, ?, ?)");

        $del_login = "DELETE FROM mem_inf WHERE mem_email = '$get_email'";
      }
?>

<!DOCTYPE html>
<html></html>
<head>
    <script>
        <?php
if ($conn->query($del_login) === TRUE) {
	echo"
                    function getout() {
                        alert('Delete success!');
                        location.replace('index.php');
                      }
                      getout();
                    ";
  } 
  else {
	echo "회원탈퇴 중 오류 발생 : " . $conn->error;
  }

    session_unset();
    session_destroy();
  
  $conn->close();
?>
    </script>
</head>
<body></body>