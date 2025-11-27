<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN"> 
<html> 
<head> 
<title>::SAHJANAND VIDHYALAY,RAJKOT ::</title> 
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"> 
<link  rel="stylesheet" href="style.css" type="text/css"> 
<link href="images/title.gif" rel="shortcut icon" type="image/x-icon"> 
</head> 
 
<body leftmargin="0" topmargin="0" marginwidth="0" marginheight="0" bgcolor="#E2F0FE"> 
<table width="100%" height="100%" border="0" align="center" cellpadding="0" cellspacing="0"> 
  <tr> 
    <td valign="top" height="18" colspan="2"> 

<table cellpadding="0" cellspacing="0"> 
  <tr> 
    <td colspan="2"><img src="images/banner.gif" width="1021" height="103"></td> 
  </tr> 
  <tr><td height="2" colspan="2"></td></tr> 
  <tr><td height="21" colspan="2" align="right" background="images/toplinkbg.gif">
     <p>
     &nbsp;&nbsp;&nbsp;
     <a href="index.php"><img src="images/link_home.gif" border="0"></a>
     <img src="images/separator.gif" border="0">
     <a href="about.php"><img src="images/link_about.gif" border="0"></a>
     <img src="images/separator.gif" border="0">
     <a href="contact.php"><img src="images/link_contact.gif" border="0"></a>
     </p>
  </td></tr> 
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
  <tr><td height="26"><a href="standard.php"><font size="+1">Standard</font></a></td></tr> 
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
                  General Staff&nbsp;&nbsp;
                  <img src="images/decoration_head.png" align="absmiddle">
                </td> 
              </tr> 
            </table> 
            <br>

<table align="center" width="802" cellpadding="0" cellspacing="5" bgcolor="#E2F0FE"> 
  <tr>
    <td background="images/facultybg.gif" width="793" height="29" align="center" class="umesh">
      <a href="fac_gen.php">General</a>
    </td>
  </tr>
  
  <tr> 
    <td height="135">
    
<!-------------------  PHP 8 FIXED CODE STARTS HERE -------------------->

<table width="93%" align="center" cellpadding="3" cellspacing="2"> 
    <tr> 
        <td width="27%" class="path">Name of Teacher</td> 
        <td width="14%" class="path">Designation</td> 
        <td width="19%" class="path">Qualification</td>
        <td width="11%" class="path">Exp. (Years)</td>
        <td width="15%" class="path">Contact no.</td>
        <td width="14%" class="path">E-mail</td> 
    </tr>

<?php
// PHP 8 COMPATIBLE DATABASE CODE
$connection = mysqli_connect("localhost", "root", "", "student");

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

$sql = "SELECT * FROM staff";
$result = mysqli_query($connection, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
        <tr align="center" class="gbg"> 
            <td><?php echo $row['name']; ?></td> 
            <td><?php echo $row['designation']; ?></td> 
            <td><?php echo $row['qualification']; ?></td> 
            <td><?php echo $row['experience']; ?></td>
            <td>+91<?php echo $row['contact']; ?></td>  
            <td><a href="mailto:<?php echo $row['email']; ?>"><?php echo $row['email']; ?></a></td>
        </tr>
<?php
    }
} else {
    echo "<tr><td colspan='6' align='center'>No Staff Records Found</td></tr>";
}

mysqli_close($connection);
?>

</table>

<!-------------------  PHP 8 FIXED CODE ENDS HERE -------------------->

    </td>              
  </tr> 
</table>

          </td> 
        </tr> 
      </table>
    </td> 
  </tr> 

  <tr><td>&nbsp;</td></tr>

</table>
</td>
</tr>

<tr>
  <td colspan="2" height="20" valign="top">
    <table width="100%" border="0" cellspacing="1" cellpadding="1" background="images/bottom.gif">
      <tr> 
        <td height="26" align="center" valign="bottom">
          <div>&copy; SAHJANAND VIDHAYALAY, RAJKOT</div>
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
