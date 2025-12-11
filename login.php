<?php
include 'db.php';

$email = $_POST['email'];
$pass  = $_POST['password'];

$sql = "SELECT * FROM account WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    echo "<script>
        alert('✅ Login Successful');
        window.location.href='fusion.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Invalid email or password');
        window.location.href='account.php';
    </script>";
}
?>
