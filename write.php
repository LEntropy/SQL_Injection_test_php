<?php
    session_start();
    
    $title = $_POST['title'];
    $content = $_POST['content'];

    $name = $_POST['mem_name'];
    $email = $_POST['mem_email'];

    $servername = "localhost";
    $username = "root";
    $password = "security";
    $dbname="MY_SITE";

// Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    if(isset($_SESSION['mem_email'])==TRUE){

        if(isset($_FILES['upfile']) && $_FILES['upfile']['name'] != "") {
            $file = $_FILES['upfile'];
            $upload_directory = 'data/';
            $ext_str = "hwp,xls,doc,xlsx,docx,pdf,jpg,gif,png,txt,ppt,pptx";
            $allowed_extensions = explode(',', $ext_str);
            
            $max_file_size = 5242880;
            $ext = substr($file['name'], strrpos($file['name'], '.') + 1);
            
            // 확장자 체크
            if(!in_array($ext, $allowed_extensions)) {
                echo "업로드할 수 없는 확장자 입니다.";
            }
            
            // 파일 크기 체크
            if($file['size'] >= $max_file_size) {
                echo "5MB 까지만 업로드 가능합니다.";
            }
            
            $path = md5(microtime()) . '.' . $ext;
            if(move_uploaded_file($file['tmp_name'], $upload_directory.$path)) {
                //$file_id = md5(uniqid(rand(), true));
                $name_orig = $file['name'];
                $name_save = $path;
                            
            }
        }
    
    
    $sql = "INSERT INTO board (mem_name, mem_email, title, contents, name_orig, name_save) VALUES ('$name','$email','$title','$content','$name_orig','$name_save')";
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