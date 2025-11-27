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
<table width="100%" height="100%" border="0" align="center">

<!-- LEFT MENU + HEADER omitted for readability -->

<?php
// ----------------------------------------------
// PHP 8 DATABASE CONNECTION
// ----------------------------------------------
$connection = mysqli_connect("localhost", "root", "", "student");

if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// ----------------------------------------------
// UPDATE RECORD
// ----------------------------------------------
if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $standard_name = $_POST['standard_name'];
    $intake = $_POST['intake'];
    $fees = $_POST['fees'];

    $sql = "UPDATE standard SET 
                standard_name='$standard_name',
                intake='$intake',
                fees='$fees'
            WHERE id='$id'";

    mysqli_query($connection, $sql);
}

// ----------------------------------------------
// DELETE RECORD (OPTIONAL — if delete exists)
// ----------------------------------------------
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $sql = "DELETE FROM standard WHERE id='$id'";
    mysqli_query($connection, $sql);
}
?>

<table width="100%" cellpadding="0" cellspacing="5" bgcolor="#F4F4F4">
<tr>
<td height="135">

<table width="71%" align="center" cellpadding="3" cellspacing="2">
<tr>
    <td width="14%" height="47" align="center">
        <a href="add_course.php"><img src="images/add_course.png" border="0"></a>
    </td>

    <td class="path">Standard</td> 
    <td class="path">Intake</td> 
    <td class="path">Fees (/Annum)</td>
    <td class="path">Update</td>
</tr>

<?php
// ----------------------------------------------
// FETCH ALL RECORDS FROM DATABASE
// ----------------------------------------------
$sql = "SELECT * FROM standard";
$result = mysqli_query($connection, $sql);

while ($row = mysqli_fetch_assoc($result)) {
?>
    <tr align="center">
        <form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <td></td>

            <td bgcolor="#DDDDDD">
                <input class="textbox1" type="text" name="standard_name" size="35"
                    value="<?php echo $row['standard_name']; ?>">
            </td>

            <td bgcolor="#DDDDDD">
                <input class="textbox1" type="text" name="intake" size="5"
                    value="<?php echo $row['intake']; ?>">
            </td>

            <td bgcolor="#DDDDDD">
                <input class="textbox1" type="text" name="fees" size="15"
                    value="<?php echo $row['fees']; ?>">
            </td>

            <td bgcolor="#DDDDDD">
                <input type="submit" name="update" value="Update">
            </td>
        </form>
    </tr>
<?php
}
?>

</table>

</td>
</tr>
</table>

<?php mysqli_close($connection); ?>

</body> 
</html>
