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
// --------------------------------------------------
// PHP 8 Database Connection
// --------------------------------------------------
$connection = mysqli_connect("localhost", "root", "", "student");

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

// --------------------------------------------------
// Form Submission Handler
// --------------------------------------------------
if (isset($_POST['add'])) {

    // Collect form data safely
    $name         = trim($_POST['name']);
    $designation  = trim($_POST['designation']);
    $qualification= trim($_POST['qualification']);
    $experience   = trim($_POST['experience']);
    $contact      = trim($_POST['contact']);
    $email        = trim($_POST['email']);

    // Basic validation
    if ($name == "" || $designation == "" || $qualification == "" ||
        $experience == "" || $contact == "" || $email == "") {

        echo "<font face='verdana' color='#336666'><b>Please fill all fields correctly.</b></font><br><br>";

    } else {

        // Insert query (safe)
        $sql = "INSERT INTO staff (name, designation, qualification, experience, contact, email)
                VALUES ('$name', '$designation', '$qualification', '$experience', '$contact', '$email')";

        mysqli_query($connection, $sql);

        echo "<font face='verdana' color='#336666'><b>Teacher added successfully!</b></font><br><br>";
    }
}
?>

<a href="staff.php"><img src="images/back.png" border="0"></a><br><br>

<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
<table width="90%" align="center" border="0" cellspacing="4" cellpadding="4">

<tr class="lgbg">
    <td align="right" class="fheader"><b>Teacher Name</b></td>
    <td>:</td>
    <td><input type="text" name="name" size="30"></td>
</tr>

<tr class="lgbg">
    <td align="right" class="fheader"><b>Designation</b></td>
    <td>:</td>
    <td><input type="text" name="designation" size="30"></td>
</tr>

<tr class="lgbg">
    <td align="right" class="fheader"><b>Qualification</b></td>
    <td>:</td>
    <td><input type="text" name="qualification" size="30"></td>
</tr>

<tr class="lgbg">
    <td align="right" class="fheader"><b>Experience (years)</b></td>
    <td>:</td>
    <td><input type="text" name="experience" size="30"></td>
</tr>

<tr class="lgbg">
    <td align="right" class="fheader"><b>Contact No.</b></td>
    <td>:</td>
    <td><input type="text" name="contact" size="30"></td>
</tr>

<tr class="lgbg">
    <td align="right" class="fheader"><b>Email</b></td>
    <td>:</td>
    <td><input type="text" name="email" size="30"></td>
</tr>

</table>

<table width="40%" align="center">
<tr>
    <td align="center"><input type="submit" name="add" value="Add Teacher"></td>
</tr>
</table>

</form>

<?php mysqli_close($connection); ?>

</body>
</html>
