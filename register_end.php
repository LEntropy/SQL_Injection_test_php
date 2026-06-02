<?php
    $name = $_POST['mem_name'];
    $id = $_POST['mem_id'];
    $Phnum = $_POST['mem_Phnum'];
    $pswd = $_POST['mem_passwd'];
    $email = $_POST['mem_email'];

    $servername = "localhost";
    $username = "root";
    $password = "security";
    $dbname = "MY_SITE";

// Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    //$stmt = $conn->prepare("INSERT INTO mem_inf (name1, pswd, email) VALUES (?, ?, ?)");

// Check connection
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

    if(isset($_SESSION['mem_email'])==FALSE){
        $sql = "INSERT INTO mem_inf (mem_name, mem_id, mem_Phnum, mem_email, mem_passwd) VALUES ('$name','$id','$Phnum', '$email', '$pswd') ";
    }

    //$stmt->execute();

    $result = mysqli_query($conn,$sql);
    if ($result=== false){
        echo'save failed';
        error_log(mysqli_error($conn));
    }
    else{
        echo "정상적으로 회원가입에 성공하였습니다.<br>"."id : $id"."<br>"."pwd : $pswd"."<br>".
            "<a href='index.php'>메인으로</a>";
    }

    $conn->close();
?>