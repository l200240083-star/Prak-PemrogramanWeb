<?php
session_start();
?>

<br>

<h2>Login Berhasil</h2>

Status User :
<?php echo $_SESSION['status']; ?>

<br><br>

<a href="logout.php">Logout</a>