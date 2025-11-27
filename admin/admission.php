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
    die("Database connection failed: " . mysqli_connect_error());
}

// ----------------------------------------------------
// DELETE ADMISSION RECORD
// ----------------------------------------------------
if (isset($_POST['delete'])) {

    $id = $_POST['id'];

    $sql = "DELETE FROM admission WHERE id = '$id'";
    mysqli_query($connection, $sql);
}

// ----------------------------------------------------
// UPDATE ADMISSION RECORD (Optional)
// ----------------------------------------------------
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $standard = $_POST['standard'];

    $sql = "UPDATE admission SET 
                name='$name',
                standard='$standard'
            WHERE id='$id'";

    mysqli_query($connection, $sql);
}
?>

<table width="100%" border="0" align="center" cellpadding="0">
<tr>
<td width="83%" valign="top">

<table width="99%" border="0" cellspacing="1" cellpadding="1" align="center">
<tr>
<td>
<table width="100%" border="0" cellspacing="1" cellpadding="1" class="border">

<tr>
<td bgcolor="#F4F4F4">

<table cellpadding="0" cellspacing="0" width="100%">
<tr>
<td class="title">Admission</td>
</tr>
</table>

<br>

<table width="71%" align="center" cellpadding="3" cellspacing="2">

<tr>
    <td align="center"><a href="add_adm_notice.php"><img src="images/addstudent.gif" width="90"></a></td>
    <td class="path">Name</td>
    <td class="path">Standard</td>
    <td class="path">Update</td>
    <td class="path">Delete</td>
</tr>

<?php
// ----------------------------------------------------
// FETCH ADMISSION RECORDS
// ----------------------------------------------------
$sql = "SELECT * FROM admission";
$result = mysqli_query($connection, $sql);

while ($row = mysqli_fetch_assoc($result)) {
?>
<tr align="center">
<form method="post" action="">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <td></td>

    <td bgcolor="#DDDDDD">
        <input type="text" class="textbox1" name="name" size="35" 
               value="<?php echo $row['name']; ?>">
    </td>

    <td bgcolor="#DDDDDD">
        <input type="text" class="textbox1" name="standard" size="15"
               value="<?php echo $row['standard']; ?>">
    </td>

    <td bgcolor="#DDDDDD">
        <input type="submit" name="update" value="Update">
    </td>

    <td bgcolor="#DDDDDD">
        <input type="submit" name="delete" value="Delete">
    </td>

</form>
</tr>
<?php } ?>

</table>

</td>
</tr>

</table>
</td>
</tr>
</table>

</td>
</tr>
</table>

<?php mysqli_close($connection); ?>

</body>
</html>
