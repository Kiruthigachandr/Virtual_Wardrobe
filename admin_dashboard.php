<?php
session_start();
include 'db.php';
if(!isset($_SESSION['admin'])) header("Location: admin_login.php");

if(isset($_POST['add_item'])){
    $type = $_POST['type'];   // Top, Bottom, Accessory
    $name = $_POST['name'];
    $color = $_POST['color'];
    $imageURL = $_POST['imageURL'];
    
    $sql = "INSERT INTO items (type, name, color, imageURL) VALUES ('$type','$name','$color','$imageURL')";
    $conn->query($sql);
}
?>

<h2>Admin Dashboard</h2>
<form method="POST">
    <select name="type" required>
        <option value="">Select Type</option>
        <option value="Top">Top</option>
        <option value="Bottom">Bottom</option>
        <option value="Accessory">Accessory</option>
    </select>
    <input type="text" name="name" placeholder="Item Name" required>
    <input type="text" name="color" placeholder="Color" required>
    <input type="text" name="imageURL" placeholder="Image URL" required>
    <button type="submit" name="add_item">Add Item</button>
</form>
