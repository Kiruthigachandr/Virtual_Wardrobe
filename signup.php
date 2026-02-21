// signup.php
<?php
include 'db.php';
if(isset($_POST['signup'])){
    $username = $_POST['root'];
    $password = $_POST['kikidb'];

    $sql = "INSERT INTO users (username,password) VALUES ('$root','$kikidb')";
    $conn->query($sql);
    header("Location: index.php");
}
?>

<form method="POST">
    <input type="text" name="username" placeholder="root" required>
    <input type="password" name="password" placeholder="kikidb" required>
    <button type="submit" name="signup">Sign Up</button>
</form>
