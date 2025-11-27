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
// DATABASE CONNECTION - PHP 8 (mysqli)
// ----------------------------------------------------
$connection = mysqli_connect("localhost", "root", "", "student");

if (!$connection) {
    die("<font color='red'>Database connection failed: " . mysqli_connect_error() . "</font>");
}


// ----------------------------------------------------
// ADD NEW ADMISSION
// ----------------------------------------------------
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $standard = $_POST['standard'];

    if ($name == "" || $standard == "select") {
        echo "<font color='red'>Please enter valid name and standard.</font>";
    } else {

        // Insert new record, ID will auto-increment
        $sql = "INSERT INTO admission (name, standard)
                VALUES ('$name', '$standard')";

        if (mysqli_query($connection, $sql)) {
            echo "<font color='#336666'>Admission added successfully!</font>";
        } else {
            echo "<font color='red'>Error: " . mysqli_error($connection) . "</font>";
        }
    }
}
?>

<a href="admission.php"><img src="images/back.png" border="0"></a>

<form name="admissionform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">

<table width="90%" align="center" border="0" cellspacing="4" cellpadding="4">

<tr class="lgbg">
    <td width="286" align="right" class="fheader"><b style="font-size:12px">Name</b></td>
    <td width="6">:</td>
    <td width="390"><input type="text" name="name" size="50" /></td>
</tr>

<tr class="lgbg">
    <td width="286" align="right" class="fheader"><b style="font-size:12px">Standard</b></td>
    <td width="6">:</td>
    <td width="390">
        <select name="standard" class="listmenu">
            <option>select</option>
            <option>FIRST</option>
            <option>SECOND</option>
            <option>THIRD</option>
            <option>FOURTH</option>
            <option>FIFTH</option>
            <option>SIXTH</option>
            <option>SEVENTH</option>
            <option>EIGHT</option>
            <option>NINTH</option>
            <option>TENTH</option>
            <option>ELEVAN</option>
            <option>TWELTH</option>
        </select>
    </td>
</tr>

</table>

<table width="56%" align="left" border="0" cellspacing="4" cellpadding="4">
<tr><td colspan="2"></td></tr>

<tr>
    <td></td>
    <td align="center">
        <input type="submit" name="submit" value="Submit" />
    </td>
</tr>
</table>

</form>

<?php mysqli_close($connection); ?>

</body>
</html>
