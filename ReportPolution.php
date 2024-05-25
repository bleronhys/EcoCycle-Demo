<!DOCTYPE html>
<html>
<head>
    <title>Report Pollution</title>
</head>
<body>

<h2>Report Pollution Form</h2>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
    <label for="name">Name:</label><br>
    <input type="text" id="name" name="name" required><br>
    <label for="surname">Surname:</label><br>
    <input type="text" id="surname" name="surname" required><br>
    <label for="email">Email:</label><br>
    <input type="email" id="email" name="email" required><br>
    <label for="phone_number">Phone Number:</label><br>
    <input type="text" id="phone_number" name="phone_number" required><br>
    <label for="picture">Picture:</label><br>
    <input type="file" id="picture" name="picture"><br>
    <label for="description">Description:</label><br>
    <textarea id="description" name="description" rows="4" cols="50"></textarea><br>
    <label for="location">Location:</label><br>
    <input type="text" id="location" name="location"><br>
    <label for="report_date">Report Date:</label><br>
    <input type="date" id="report_date" name="report_date" required><br>
    <label for="report_time">Report Time:</label><br>
    <input type="time" id="report_time" name="report_time" required><br><br>
    <input type="submit" value="Submit">
</form>

<?php
include 'config.php'; // Include your database connection configuration

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $surname = $_POST['surname'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $report_date = $_POST['report_date'];
    $report_time = $_POST['report_time'];

    // Create uploads directory if it doesn't exist
    $upload_dir = __DIR__ . '/uploads/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Upload picture
    $picture = $_FILES['picture']['name'];
    $target_file = $upload_dir . basename($_FILES["picture"]["name"]);
    move_uploaded_file($_FILES["picture"]["tmp_name"], $target_file);

    // Insert data into database
    $stmt = $connect->prepare("INSERT INTO reports (name, surname, email, phone_number, picture, description, location, report_date, report_time) 
                                VALUES (:name, :surname, :email, :phone_number, :picture, :description, :location, :report_date, :report_time)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':surname', $surname);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone_number', $phone_number);
    $stmt->bindParam(':picture', $picture);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':location', $location);
    $stmt->bindParam(':report_date', $report_date);
    $stmt->bindParam(':report_time', $report_time);

    $stmt->execute();

    echo "Report submitted successfully!";
}
?>

</body>
</html>
