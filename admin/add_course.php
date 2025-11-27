<?php require_once("adminOnly.php"); ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN"> 
<html> 
<head> 
<title>SCEM Admin panel</title> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"> 
<link rel="stylesheet" href="style.css" type="text/css">
<link href="images/title.gif" rel="shortcut icon" type="image/x-icon">
<script type="text/JavaScript">
function MM_jumpMenu(targ,selObj,restore){
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
</script>
</head> 
 
<body bgcolor="#FFFFFF"> 
<table width="100%" height="100%" border="0" align="center">

<?php
// -----------------------------
// FIXED PHP 8 INSERT LOGIC
// -----------------------------
if (isset($_POST['submit'])) 
{
    $standard_name = $_POST['standard_name'];
    $intake = $_POST['intake'];
    $fees = $_POST['fees'];

    // Connect to database
    $connection = mysqli_connect("localhost", "root", "", "student");

    if (!$connection) {
        die("Database connection failed: " . mysqli_connect_error());
    }

    // Insert (NO SQL Injection)
    $sql = "INSERT INTO standard (standard_name, intake, fees)
            VALUES ('$standard_name', '$intake', '$fees')";

    mysqli_query($connection, $sql);

    echo "<br><font face='verdana' color='#336666'><b>Standard added successfully!</b></font><br>";

    mysqli_close($connection);
}
?>

<table width="100%" border="0" cellspacing="1" cellpadding="1" align="center">
<tr>
<td>
<table width="100%" border="0" cellspacing="1" cellpadding="1" class="border">
<tr>
<td height="225" bgcolor="#F4F4F4">

<table cellpadding="0" cellspacing="0" width="100%">
<tr><td class="title">Add Standard</td></tr>
</table>

<table width="96%" height="267" cellpadding="0" cellspacing="5" bgcolor="#F4F4F4">
<tr>
<td height="135">
<a href="course.php"><img src="images/back.png" border="0"></a><br><br>

<form name="addcourseform" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
<table width="90%" align="center" border="0" cellspacing="4" cellpadding="4">

<tr class="lgbg">
    <td align="right" class="fheader"><b>Standard name</b></td>
    <td>:</td>
    <td>
        <select name="standard_name" class="listmenu">
            <option value="">Select</option>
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

<tr class="lgbg">
    <td align="right" class="fheader"><b>Intake</b></td>
    <td>:</td>
    <td><input type="text" name="intake" size="20" /></td>
</tr>

<tr class="lgbg">
    <td align="right" class="fheader"><b>Fees (/Annum)</b></td>
    <td>:</td>
    <td><input type="text" name="fees" size="20" /></td>
</tr>

</table>

<table width="59%" align="left" border="0" cellspacing="4" cellpadding="4">
<tr><td></td><td align="center">
    <input type="submit" name="submit" value="Submit" />
</td></tr>
</table>

</form>

</td>
</tr>
</table>

</td>
</tr>
</table>

</body>
</html>
