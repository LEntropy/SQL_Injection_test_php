<?php

$servername = "localhost";
$username = "root";
$password = "security";
$dbname = "MY_SITE";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
//$stmt = $conn->prepare("INSERT INTO mem_inf (name1, pswd, email) VALUES (?, ?, ?)");

$get_idx = $_POST['mem_idx'];
$db_id = $_POST['mem_id'];
$db_name = $_POST['mem_name'];
$db_Phnum = $_POST['mem_Phnum'];
$db_email = $_POST['mem_email'];
$db_password = $_POST['mem_passwd'];

// Create connection
if(isset($_SESSION['mem_email'])==TRUE){
$conn = mysqli_connect($servername, $username, $password, $dbname);

$sql = "UPDATE mem_inf SET mem_id='$db_id' , mem_name='$db_name' , mem_Phnum='$db_Phnum', mem_email='$db_email', mem_passwd='$db_password' ";//WHERE idx='$get_idx'
}
if ($conn->query($sql) === TRUE) {
  echo $db_password;
  echo "회원 정보 변경 성공!<br>";
  echo "<a href='login.php'>로그인 페이지로 이동</a><br/>";
} 
else {
  echo "회원 정보 변경 중 오류 발생 : " . $conn->error;
}
?>
