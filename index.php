<?php
    session_start();

    $servername = "localhost";
    $username = "root";
    $password = "security";
    $dbname = "MY_SITE";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Tables - SB Admin</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
        <script>
        function redirect(){
            location.replace("realwrite.php");
        }
    </script>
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
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">Start Bootstrap</a>
            <!-- Sidebar Toggle-->
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#!">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <?php
                                if(isset($_SESSION['mem_email'])==TRUE){
                                    echo "<li><a class='dropdown-item' href='logout.php'>Logout</a></li>";
                                }
                            ?>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Interface</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
                                <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                                Layouts
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                <?php
                                            if(isset($_SESSION['mem_email'])==TRUE){
                                                echo "<a class='nav-link' href='index.php'>Board</a>";
                                                echo "<a class='nav-link' href='chat.php'>Chatting</a>";
                                            }
                                ?>
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages" aria-expanded="false" aria-controls="collapsePages">
                                <div class="sb-nav-link-icon"><i class="fas fa-book-open"></i></div>
                                Pages
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapsePages" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav accordion" id="sidenavAccordionPages">
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseAuth" aria-expanded="false" aria-controls="pagesCollapseAuth">
                                        Authentication
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseAuth" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                        <?php
                                            if(isset($_SESSION['mem_email'])==TRUE){
                                                echo "<a class='nav-link' href='mem_inf.php'>Your Information</a>
                                                <a class='nav-link' href='logout.php'>Logout</a>";
                                            }
                                            else{
                                                echo "<a class='nav-link' href='login.html'>Login</a>
                                                <a class='nav-link' href='register.php'>Register</a>
                                                <a class='nav-link' href='password.html'>Forgot Password</a>";
                                            }
                                            ?>
                                        </nav>
                                    </div>
                                    <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#pagesCollapseError" aria-expanded="false" aria-controls="pagesCollapseError">
                                        Error
                                        <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                                    </a>
                                    <div class="collapse" id="pagesCollapseError" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordionPages">
                                        <nav class="sb-sidenav-menu-nested nav">
                                            <a class="nav-link" href="401.html">401 Page</a>
                                            <a class="nav-link" href="404.html">404 Page</a>
                                            <a class="nav-link" href="500.html">500 Page</a>
                                        </nav>
                                    </div>
                                </nav>
                            </div>
                            <div class="sb-sidenav-menu-heading">Addons</div>
                            <a class="nav-link" href="charts.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-area"></i></div>
                                Charts
                            </a>
                            <a class="nav-link" href="tables.html">
                                <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>
                                Tables
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        <?php
                            if(isset($_SESSION['mem_email'])==TRUE){
                                echo $_SESSION['mem_email'];
                            }
                        ?>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Tables</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Tables</li>
                        </ol>
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                DataTable Example

                                <?php
                                if(isset($_SESSION['mem_email'])==TRUE){
                                    echo "<input class='btn btn-primary btn-block' type='button' onclick='redirect()'value='Write'>";
                                }

                                ?>
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th><a href="https://www.naver.com">Number</a></th>
                                            <th>Writer</th>
                                            <th>Title</th>
                                            <th>time_stamp</th>
                                            <th>Inquiry</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>Number</th>
                                            <th>Writer</th>
                                            <th>Title</th>
                                            <th>time_stamp</th>
                                            <th>Inquiry</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                    <?php
                                if(isset($_SESSION['mem_email'])==TRUE){

                                    $sql = "SELECT * FROM board";
                                    $result = mysqli_query($conn,$sql);
                                    $list = '';

                                    if ($result->num_rows > 0) {
                                        // output data of each row
                                        while($row = $result->fetch_assoc()) {
                                        $idx = $row['idx'];
                                        $list = $list."<tr onclick='pl_quiry'>".
                                        "<th><a href=\"view.php?idx={$row['idx']}\">{$row['idx']}</a></th>".
                                        "<th><a href=\"view.php?idx={$row['idx']}\">{$row['mem_name']}</a></th>".
                                        "<th><a href=\"view.php?idx={$row['idx']}\">{$row['title']}</a></th>".
                                        "<th><a href=\"view.php?idx={$row['idx']}\">{$row['time_stamp']}</a></th>".
                                        "<th><a href=\"view.php?idx={$row['idx']}\">{$row['inquiry']}</a></th>".
                                        "</tr>";
                                        }
                                        echo $list;
                                    }
                                }
                                else{
                                    echo "로그인 ㄲ";
                                }
                                $conn->close();
                                ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php
                                if(isset($_SESSION['mem_email'])==TRUE){
                                    echo"
                                    <form method='post' action='search.php?$sch_key={row[\"$sel_key\"]}'>
                                    <div>
                                        <label>
                                        <select class='dataTable-selector' name='sel_key'>
                                            <option value='idx'>Number</option>
                                            <option value='mem_name'>Writer</option>
                                            <option value='title'>Title</option>
                                            <option value='time_stamp'>Time_Stamp</option>
                                            <option value='contents'>contents</option>
                                        </select>
                                        </label>
            
                                        <label>
                                        <input type='text' class='dataTable-input' placeholder='Search' size='50' name='sch_key'>
                                        </label>
            
                                        <label>
                                        <input type='submit' class='btn btn-primary btn-block' value='Search'>
                                        </label>
             
                                    </div>
                                    </form>
                                    ";
                                }
                        ?>

                    </div>
                </main>
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2022</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
    </body>
</html>
<?php
  $conn->close();
?>
