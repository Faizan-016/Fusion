<?php
include 'db.php';

$name  = $_POST['name'];
$email = $_POST['email'];
$pass  = $_POST['password'];

// Check if email already exists
$sql = "SELECT * FROM account WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<script>
        alert('❌ Email already in use');
        window.location.href='account.php';
    </script>";
    exit();
}

// Insert new user
$insert = "INSERT INTO account (name, email, password) VALUES ('$name', '$email', '$password')";
mysqli_query($conn, $insert);

echo "<script>
    alert('✅ Registration successful – please login');
    window.location.href='account.php';
</script>";
?>
