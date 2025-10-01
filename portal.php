<?php
session_start();
$conn = mysqli_connect("localhost","root","","portal_db");
if(!$conn){ die("DB failed"); }

// ---------- LOGIN ----------
if(isset($_POST['login'])){
  $u=$_POST['username']; $p=$_POST['password'];
  $q=mysqli_query($conn,"SELECT * FROM users WHERE username='$u' AND password='$p'");
  if(mysqli_num_rows($q)==1){ $_SESSION['user']=$u; }
  else{ echo "Wrong login!<br>"; }
}

// ---------- ADD EVENT ----------
if(isset($_POST['addevent'])){
  $t=$_POST['title']; $d=$_POST['date']; $u=$_SESSION['user'];
  mysqli_query($conn,"INSERT INTO events(title,event_date,created_by) VALUES('$t','$d','$u')");
  echo "Event added!<br>";
}
?>

<?php if(!isset($_SESSION['user'])){ ?>
<!-- Login Form -->
<h2>Login</h2>
<form method="post">
  Username: <input type="text" name="username"><br><br>
  Password: <input type="password" name="password"><br><br>
  <button name="login">Login</button>
</form>

<?php } else { ?>
<!-- Dashboard -->
<h2>Welcome <?php echo $_SESSION['user']; ?></h2>
<a href="logout.php">Logout</a>
<hr>

<!-- Add Event Form -->
<h3>Add Event</h3>
<form method="post">
  Title: <input type="text" name="title"><br><br>
  Date: <input type="date" name="date"><br><br>
  <button name="addevent">Save Event</button>
</form>
<hr>

<!-- Show Events -->
<h3>All Events</h3>
<?php
$r=mysqli_query($conn,"SELECT * FROM events ORDER BY event_date DESC");
while($row=mysqli_fetch_assoc($r)){
  echo "<b>".$row['title']."</b> (".$row['event_date'].") by ".$row['created_by']."<br><hr>";
}
?>

<?php } ?>
