<?php
    $servername = "localhost";
    $username = "root";
    $password = "security";
    $dbname = "MY_SITE";

$file_id = $_GET['idx'];

$conn = mysqli_connect($servername, $username, $password, $dbname);
$sql = "SELECT idx, name_orig, name_save FROM board WHERE idx = '$file_id'";

$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

$name_orig = $row['name_orig'];
$name_save = $row['name_save'];

$fileDir = "data/";
$fullPath = $fileDir."/".$name_save;
$length = filesize($fullPath);

header("Content-Type: application/octet-stream");
header("Content-Length: $length");
header("Content-Disposition: attachment; filename=".iconv('utf-8','euc-kr',$name_orig));
header("Content-Transfer-Encoding: binary");

$fh = fopen($fullPath, "r");
fpassthru($fh);

mysqli_free_result($result);
mysqli_stmt_close($stmt);
mysqli_close($db_conn);

exit;
?>