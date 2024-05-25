<?php
// Include config file
require_once 'config.php';

// Define variables and initialize with empty values
$name = $surname = $email = $bottle_type = $bottle_size = $num_bottles = "";
$name_err = $surname_err = $email_err = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate name
    if (empty(trim($_POST["name"]))) {
        $name_err = "Please enter your name.";
    } else {
        $name = trim($_POST["name"]);
    }

    // Validate surname
    if (empty(trim($_POST["surname"]))) {
        $surname_err = "Please enter your surname.";
    } else {
        $surname = trim($_POST["surname"]);
    }

    // Validate email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Check input errors before inserting into database
    if (empty($name_err) && empty($surname_err) && empty($email_err)) {
        // Prepare an insert statement
        $sql = "INSERT INTO bottles (Name, Surname, Email, Bottle_Type, Bottle_Size, Number_of_Bottles, Earnings) 
                VALUES (:name, :surname, :email, :bottle_type, :bottle_size, :num_bottles, :earnings)";

        if ($stmt = $connect->prepare($sql)) {
            // Bind variables to the prepared statement as parameters
            $stmt->bindParam(":name", $param_name);
            $stmt->bindParam(":surname", $param_surname);
            $stmt->bindParam(":email", $param_email);
            $stmt->bindParam(":bottle_type", $param_bottle_type);
            $stmt->bindParam(":bottle_size", $param_bottle_size);
            $stmt->bindParam(":num_bottles", $param_num_bottles);
            $stmt->bindParam(":earnings", $param_earnings);

            // Set parameters
            $param_name = $name;
            $param_surname = $surname;
            $param_email = $email;
            $param_bottle_type = $_POST["bottle_type"];
            $param_bottle_size = $_POST["bottle_size"];
            $param_num_bottles = $_POST["num_bottles"];

            // Calculate earnings based on bottle type and size
            switch ($param_bottle_type) {
                case 'plastic':
                    if ($param_bottle_size == 'small') {
                        $price_per_bottle = 0.05;
                    } elseif ($param_bottle_size == 'medium') {
                        $price_per_bottle = 0.1;
                    } elseif ($param_bottle_size == 'big') {
                        $price_per_bottle = 0.15;
                    }
                    break;
                case 'glass':
                    // Adjust pricing for glass bottles
                    $price_per_bottle = 0.2; // Example price
                    break;
                case 'cans':
                    // Adjust pricing for cans
                    $price_per_bottle = 0.08; // Example price
                    break;
                default:
                    $price_per_bottle = 0; // Default price
            }

            // Calculate total earnings
            $param_earnings = $price_per_bottle * $param_num_bottles;

            // Attempt to execute the prepared statement
            if ($stmt->execute()) {
                // Show alert message
                echo "<script>alert('Thank you for contributing to recycling!');</script>";
            } else {
                echo "Something went wrong. Please try again later.";
            }
        }

        // Close statement
        unset($stmt);
    }

    // Close connection
    unset($connect);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Bottles Form</title>
</head>
<body>
    <h2>Add Bottles</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br>
        <label for="surname">Surname:</label><br>
        <input type="text" id="surname" name="surname" required><br>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br>
        <label for="bottle_type">Bottle Type:</label><br>
        <select id="bottle_type" name="bottle_type" required>
            <option value="plastic">Plastic</option>
            <option value="glass">Glass</option>
            <option value="cans">Cans</option>
        </select><br>
        <label for="bottle_size">Bottle Size:</label><br>
        <select id="bottle_size" name="bottle_size" required>
            <option value="small">Small</option>
            <option value="medium">Medium</option>
            <option value="big">Big</option>
        </select><br>
        <label for="num_bottles">Number of Bottles:</label><br>
        <input type="number" id="num_bottles" name="num_bottles" min="1" required><br><br>
        <input type="submit" value="Add Bottles">
    </form>
</body>
</html>
