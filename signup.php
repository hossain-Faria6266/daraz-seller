<?php
include 'db.php';
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $shop = $_POST['shop_name'];
    $pass = $_POST['password'];

    $check = $conn->prepare("SELECT * FROM sellers WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $msg = "Email already exists";
    } else {
        $sql = $conn->prepare("INSERT INTO sellers(full_name,email,phone,shop_name,password) VALUES(?,?,?,?,?)");
        $sql->bind_param("sssss", $name, $email, $phone, $shop, $pass);
        if ($sql->execute()) {
            $msg = "Account created successfully";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Register Seller</h2>

<?php echo $msg; ?>

<form method="POST">
<input type="text" name="full_name" placeholder="Full Name">
<input type="email" name="email" placeholder="Email Address">
<input type="text" name="phone" placeholder="Phone Number">
<input type="text" name="shop_name" placeholder="Shop Name">
<input type="password" name="password" placeholder="Password">
<button type="submit">Register</button>
</form>

<p><a href="login.php">Already have account?</a></p>
</div>

</body>
</html>