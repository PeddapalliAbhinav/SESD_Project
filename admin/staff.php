<?php require_once("adminOnly.php"); ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN"> 
<html> 
<head> 
<title>SCEM Admin panel</title> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"> 
<link rel="stylesheet" href="style.css" type="text/css">
<link href="images/title.gif" rel="shortcut icon" type="image/x-icon">
</head>

<body bgcolor="#FFFFFF">

<?php
// ----------------------------------------------------
// DATABASE CONNECTION (PHP 8)
// ----------------------------------------------------
$connection = mysqli_connect("localhost", "root", "", "student");

if (!$connection) {
    die("DB Connection Failed: " . mysqli_connect_error());
}

// ----------------------------------------------------
// UPDATE STAFF RECORD
// ----------------------------------------------------
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $qualification = $_POST['qualification'];
    $experience = $_POST['experience'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    $sql = "UPDATE staff SET 
                name='$name',
                designation='$designation',
                qualification='$qualification',
                experience='$experience',
                contact='$contact',
                email='$email'
            WHERE id='$id'";

    mysqli_query($connection, $sql);
}

// ----------------------------------------------------
// DELETE STAFF RECORD
// ----------------------------------------------------
if (isset($_POST['delete'])) {

    $id = $_POST['id'];
    $sql = "DELETE FROM staff WHERE id='$id'";
    mysqli_query($connection, $sql);
}
?>

<table width="100%" border="0">
<tr><td align="center"><h2>STAFF</h2></td></tr>
</table>

<table border="1" width="90%" align="center" cellpadding="5" cellspacing="0">

<tr bgcolor="#E0E0E0">
    <th>Add</th>
    <th>Name</th>
    <th>Designation</th>
    <th>Qualification</th>
    <th>Experience</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Update</th>
    <th>Delete</th>
</tr>

<tr>
<td align="center">
    <a href="add_faculty.php"><img src="images/add_facin.png" width="40"></a>
</td>
</tr>

<?php
// ----------------------------------------------------
// FETCH STAFF FROM DATABASE
// ----------------------------------------------------
$sql = "SELECT * FROM staff";
$result = mysqli_query($connection, $sql);

while ($row = mysqli_fetch_assoc($result)) {
?>

<tr align="center">
<form method="post" action="">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <td></td>

    <td><input type="text" name="name" class="textbox1" value="<?php echo $row['name']; ?>"></td>

    <td><input type="text" name="designation" class="textbox1" value="<?php echo $row['designation']; ?>"></td>

    <td><input type="text" name="qualification" class="textbox1" value="<?php echo $row['qualification']; ?>"></td>

    <td><input type="text" name="experience" class="textbox1" value="<?php echo $row['experience']; ?>"></td>

    <td><input type="text" name="contact" class="textbox1" value="<?php echo $row['contact']; ?>"></td>

    <td><input type="text" name="email" class="textbox1" value="<?php echo $row['email']; ?>"></td>

    <td><input type="submit" name="update" value="Update"></td>
    <td><input type="submit" name="delete" value="Delete"></td>
</form>
</tr>

<?php } ?>

</table>

<?php mysqli_close($connection); ?>

</body>
</html>
