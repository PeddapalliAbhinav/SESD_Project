<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN"> 
<html> 
<head> 
<title>::Saurashtra College of engineering &amp; management,rajkot::</title> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"> 
<link rel="stylesheet" href="style.css" type="text/css"> 
<link href="images/title.gif" rel="shortcut icon" type="image/x-icon"> 
</head> 
 
<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" bgcolor="#E2F0FE"> 
<table width="100%" height="100%" border="0" align="center" cellpadding="0" cellspacing="0"> 
  <tr> 
    <td valign="top" height="18" colspan="2"> 

<table cellpadding="0" cellspacing="0"> 
  <tr>
    <td colspan="2"><img src="images/banner.gif" width="1023" height="103"></td> 
  </tr> 
  <tr><td height="2" colspan="2"></td></tr> 
  <tr>
    <td height="21" colspan="2" align="right" background="images/toplinkbg.gif">
      <p>
       &nbsp;&nbsp;&nbsp;
       <a href="index.php"><img src="images/link_home.gif"></a>
       <img src="images/separator.gif">
       <a href="about.php"><img src="images/link_about.gif"></a>
       <img src="images/separator.gif">
       <a href="contact.php"><img src="images/link_contact.gif"></a>
      </p>
    </td>
  </tr> 
</table> 

</td> 
  </tr> 
  <tr> 
    <td valign="top" colspan="2"> 
      <table width="100%" border="0" cellspacing="0" cellpadding="0" height="100%"> 
        <tr>
          <td width="13%" background="images/side.gif" valign="top">

<table width="160" border="0" cellspacing="0" cellpadding="0">  
  <tr><td height="26"><a href="index.php"><font size="+1">Home</font></a></td></tr> 
  <tr><td height="26"><a href="about.php"><font size="+1">About us</font></a></td></tr> 
  <tr><td height="26"><a href="course.php"><font size="+1">Standard</font></a></td></tr> 
  <tr><td height="26"><a href="STAFF.php"><font size="+1">Staff</font></a></td></tr> 
  <tr><td height="26"><a href="admission.php"><font size="+1">Admission</font></a></td></tr> 
  <tr><td height="26"><a href="activity.php"><font size="+1">StudentActivity</font></a></td></tr> 
  <tr><td height="26"><a href="contact.php"><font size="+1">Contact us</font></a></td></tr> 
  <tr><td height="26"><a href="feedback.php"><font size="+1">Feedback</font></a></td></tr>
</table>

</td>

<td width="83%" valign="top" bgcolor="#E6FBF4"> 
<table width="99%" border="0" cellspacing="1" cellpadding="1" align="center"> 
  <tr> 
    <td>
      <table width="100%" border="0" cellspacing="1" cellpadding="1" align="center" class="border"> 
        <tr> 
          <td bgcolor="#E2F0FE"> 
            
            <table cellpadding="0" cellspacing="0" width="100%"> 
              <tr>
                <td valign="middle" colspan="4" background="images/header.gif" class="title">
                  <img src="images/decoration_head.png" align="absmiddle">&nbsp;&nbsp;
                  Admission-<?php echo date('Y')+1;?>&nbsp;&nbsp;
                  <img src="images/decoration_head.png" align="absmiddle">
                </td> 
              </tr> 
            </table> 

<table width="100%" cellpadding="0" cellspacing="5" bgcolor="#E2F0FE"> 
<tr>
<td height="150">

<table width="62%" align="center" cellpadding="3" cellspacing="1" border="0"> 
<tr>
    <td align="center" colspan="2" class="path" background="images/admissionbg.gif">
        <img src="images/dot.png">&nbsp;&nbsp;Admission -<?php echo date('Y')+1;?>&nbsp;&nbsp;<img src="images/dot.png">
    </td>
</tr>

<table width="100%" align="center" cellpadding="3" cellspacing="2"> 
    <tr> 
      <td width="10%" class="path">Roll No</td> 
      <td width="27%" class="path">Name</td> 
      <td width="17%" class="path">Standard</td>
    </tr> 

<!----------- PHP 8 FIXED CODE STARTS HERE ------------->

<?php
$connection = mysqli_connect("localhost", "root", "", "student");

if (!$connection) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM admission";
$result = mysqli_query($connection, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
        <tr align="center" class="gbg"> 
          <td><?php echo $row['id']; ?></td> 
          <td><?php echo $row['name']; ?></td> 
          <td><?php echo $row['standard']; ?></td> 
        </tr>
<?php
    }
} else {
    echo "<tr><td colspan='3' align='center'>No Admission Records Found</td></tr>";
}

mysqli_close($connection);
?>

<!----------- PHP 8 FIXED CODE ENDS HERE ------------->

</table>

<tr><td colspan="2" background="images/admissionbg2.gif">&nbsp;</td></tr>

</table>

</td>
</tr>
</table>

          </td> 
        </tr> 
      </table>
    </td> 
  </tr> 

<tr>
<td colspan="2">
<table width="100%" border="0" cellspacing="1" cellpadding="1" background="images/bottom.gif">
  <tr> 
    <td height="26" align="center" valign="bottom">
       <div>&copy; <?php echo date("Y");?> Sahjanand Vidhyalay, Rajkot</div>
    </td>
  </tr> 
</table> 
</td>
</tr>

</table>
</td>
</tr>

</table> 
</body> 
</html>
