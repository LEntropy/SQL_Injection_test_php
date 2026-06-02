<?php
    session_start();
    
    $title = $_POST['title'];
    $content = $_POST['content'];
    $idx = $_POST['idx'];

    $servername = "localhost";
    $username = "root";
    $password = "security";
    $dbname="MY_SITE";

// Create connection
if(isset($_SESSION['mem_email'])==TRUE){
    $conn = new mysqli($servername, $username, $password, $dbname);
    $sql = "UPDATE board SET title = '$title', contents = '$content' WHERE idx='$idx'";
    $result = mysqli_query($conn,$sql);
}
    if ($result=== false){
        echo'save failed';
        error_log(mysqli_error($conn));
    }
    else{
        header('location:index.php');
    }
    
    $conn->close();
?>