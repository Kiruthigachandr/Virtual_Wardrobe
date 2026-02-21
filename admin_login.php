<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){
    $username = $_POST['root'];
    $password = $_POST['kikidb'];

    $sql = "SELECT * FROM admins WHERE username='$root' AND password='$kikidb'";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
    } else {
        $error = "Invalid username or password";
    }
}
?>

<form method="POST">
    <input type="text" name="username" placeholder="Admin Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>
<?php if(isset($error)) echo $error; ?>
