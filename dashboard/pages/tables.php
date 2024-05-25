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
        margin: 20px 0; /* Add margin to the top and bottom */
        color: #212529;
        background-color: white; /* Set background color to white */
        border-radius: 10px; /* Adjust as needed */
        border-collapse: separate; /* Separate border spacing */
        border-spacing: 0;
        overflow: hidden;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1); /* Add shadow for depth */
    }

    .table th,
    .table td {
        padding: 1rem; /* Increase padding for better spacing */
        vertical-align: middle; /* Align content vertically center */
        border: none; /* Remove default border */
        position: relative;
    }

    .table thead th {
        background-color: #f0f0f0; /* Background color for table header */
        font-weight: 600;
        text-transform: uppercase;
        color: #555; /* Header text color */
    }

    .table tbody tr:nth-child(even) {
        background-color: #f9f9f9; /* Alternate row background color */
    }

    .table tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.03); /* Hover effect */
    }

    .table tbody td::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.1); /* Overlay effect */
        z-index: 1;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .table tbody tr:hover td::before {
        opacity: 1; /* Show overlay on hover */
    }

    .table tbody+tbody {
        border-top: 2px solid #dee2e6;
    }
</style>


</head>

<body class="g-sidenav-show bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand m-0" href="https://demos.creative-tim.com/argon-dashboard/pages/dashboard.html" target="_blank">
                <img src="../assets/img/logo-ct-dark.png" class="navbar-brand-img h-100" alt="main_logo">
                <span class="ms-1 font-weight-bold">Argon Dashboard 2</span>
            </a>
        </div>
        <hr class="horizontal dark mt-0">
        <div class="collapse navbar-collapse w-auto " id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link " href="../pages/dashboard.html">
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
                        <span class="nav-link-text ms-1">Tables</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="../pages/billing.html">
                        <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="ni ni-credit-card text-success text-sm opacity-10"></i>
                        </div>
                        <span class="nav-link-text ms-1">Billing</span>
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
              <a class="nav-link" href="http://localhost/SEEUhack/"> <!-- Updated href to root/SEEUhack -->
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
                        <caption class="table-caption">Donors</caption> <!-- Title added here -->
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Surname</th>
                                <th>Card Number</th>
                                <th>Card Type</th>
                                <th>Expiry Date</th>
                                <th>CVV</th>
                                <th>Identity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Include database configuration
                            include '../../config.php';

                            // Fetch data from the database
                            $sql = "SELECT * FROM donate";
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
                                    echo "<td>" . $row['name'] . "</td>";
                                    echo "<td>" . $row['surname'] . "</td>";
                                    echo "<td>" . $row['card_number'] . "</td>";
                                    echo "<td>" . $row['card_type'] . "</td>";
                                    echo "<td>" . $row['exp_date'] . "</td>";
                                    echo "<td>" . $row['cvv'] . "</td>";
                                    echo "<td>" . $row['identity'] . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                // If no rows found, display message
                                echo "<tr><td colspan='8'>No data found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .table-caption {
        caption-side: top; /* Place the caption at the top of the table */
        text-align: center; /* Center align the caption */
        font-size: 18px; /* Adjust font size as needed */
        color: white; /* Set text color to white */
        text-transform: uppercase; /* Convert text to uppercase */
        margin-bottom: 10px; /* Add some space between the title and the table */
    }
</style>




</body>
</html>