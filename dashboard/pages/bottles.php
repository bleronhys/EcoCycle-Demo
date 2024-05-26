<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Argon Dashboard 2 by Creative Tim</title>
    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- CSS Files -->
    <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
    <style>
    /* Custom styles for the table */
    .table {
        width: 100%;
        margin: 20px 0;
        color: #212529;
        background-color: white;
        border-radius: 10px;
        border-collapse: separate;
        border-spacing: 0;
        overflow: hidden;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
    }

    .table th,
    .table td {
        padding: 1rem;
        vertical-align: middle;
        border: none;
        position: relative;
    }

    .table thead th {
        background-color: #f0f0f0;
        font-weight: 600;
        text-transform: uppercase;
        color: #555;
    }

    .table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .table tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.03);
    }

    .table tbody td::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.1);
        z-index: 1;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .table tbody tr:hover td::before {
        opacity: 1;
    }

    .table tbody+tbody {
        border-top: 2px solid #dee2e6;
    }

    .table-caption {
        caption-side: top;
        text-align: center;
        font-size: 18px;
        color: white;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
    </style>
</head>


<body class="g-sidenav-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
    <div class="sidenav-header">
        <a class="navbar-brand m-0" href="https://demos.creative-tim.com/argon-dashboard/pages/dashboard.html" target="_blank">
            <span class="ms-1 font-weight-bold">ADMIN DASHBOARD</span>
        </a>
    </div>
        <hr class="horizontal dark mt-0">
        <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link " href="../index.php">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link " href="../pages/tables.php">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-calendar-grid-58 text-warning text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Donors</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="../pages/bottles.php">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-credit-card text-success text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Bottles</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../pages/reports.php">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-chart-bar-32 text-primary text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Reports</span>
                    </a>
                </li>
                <li class="nav-item">
                <a class="nav-link" href="http://localhost/ECOCYCLE/SEEUHACK/">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-bold-left text-success text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Back to Website</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>
    <main class="main-content position-relative border-radius-lg">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <caption class="table-caption">Bottles</caption> <!-- Title updated here -->
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Surname</th>
                                    <th>Email</th>
                                    <th>Bottle Type</th>
                                    <th>Bottle Size</th>
                                    <th>Number of Bottles</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Include database configuration
                                include '../../config.php';

                                // Fetch data from the bottles table
                                $sql = "SELECT * FROM bottles";
                                $result = $connect->query($sql);

                                // Initialize index counter
                                $index = 1;

                                // Check if there are any rows in the result
                                if ($result->rowCount() > 0) {
                                    // Loop through each row of the result
                                    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
                                      // Output table row with data from each row
                                      echo "<tr>";
                                      echo "<td>" . $index++ . "</td>"; // Display index number
                                      echo "<td>" . $row['Name'] . "</td>"; // Use 'Name' instead of 'name'
                                      echo "<td>" . $row['Surname'] . "</td>"; // Use 'Surname' instead of 'surname'
                                      echo "<td>" . $row['Email'] . "</td>"; // Use 'Email' instead of 'email'
                                      echo "<td>" . $row['bottle_type'] . "</td>"; // Use 'bottle_type' as is
                                      echo "<td>" . $row['bottle_size'] . "</td>"; // Use 'bottle_size' as is
                                      echo "<td>" . $row['number_of_bottles'] . "</td>"; // Use 'number_of_bottles' as is
                                      echo "</tr>";
                                  }
                                  
                                  
                                } else {
                                    // If no rows found, display message
                                    echo "<tr><td colspan='7'>No data found.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
