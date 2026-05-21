<?php

session_start();

$conn = mysqli_connect("localhost","root","","informatika");

$username = $_POST['username'];
$password = $_POST['password'];
$submit = $_POST['submit'];

if($submit){

$sql = "SELECT * FROM user 
WHERE username='$username' 
AND password='$password'";

$query = mysqli_query($conn, $sql);

$row = mysqli_fetch_array($query);

if($row['username'] != ""){

$_SESSION['status'] = $row['status'];

?>

<script>
document.location='hasillogin.php';
</script>

<?php

}else{

?>

<script>
alert('Gagal Login');
document.location='login.php';
</script>

<?php
}
}
?>

<form method="post" action="login.php">

<p align="center">

Username :
<input type="text" name="username"><br><br>

Password :
<input type="password" name="password"><br><br>

<input type="submit" name="submit" value="Login">

</p>

</form>