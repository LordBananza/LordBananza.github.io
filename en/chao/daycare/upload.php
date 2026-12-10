<?php
   include('config.php');
   session_start();
   
   $user_check = $_SESSION['login_user'];
   
   $ses_sql = mysqli_query($db,"select username from users where username = '$user_check' ");
   
   $row = mysqli_fetch_array($ses_sql,MYSQLI_ASSOC);
   
   $login_session = $row['username'];
   
   if(!isset($_SESSION['login_user'])){
      header("location:login.php");
      die();
   }
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html><head>
  <title>CHAO DAYCARE</title>

</head><body background="img/chao_daycare_bg.gif" alink="red" vlink="red" link="red">
<font size=2>
<br>
<br>
<br>
<br>
<center>
  
  <?php
include 'chaoupload.php';
$target_dir = "upload/";
$target_file = $target_dir . 'default';

if(isset($_POST["fileToUpload"])) {
  $ret = file_put_contents($target_file, $_POST['fileToUpload']);
  handleUpload('default');
  unlink($target_file);
} else {
  echo '
  <table border="1" bordercolor="#000000">
    <tr>
      <td bgcolor="#0099ff"><font color="#eeeeee" face="arial"><b><i><img style="width: 200px; height: 40px;" alt="" src="img/chao_daycare_t.gif"><br>
      </i></b></font></td>
    </tr>
	<tr>
	<td>
	<center>
	<br>
	<table bgcolor="#FFF69E" border=0>
		<tr>
		<form action="upload.php" method="post">
				<td>File to upload:</td>
				  <tr>
				  <td><input type="vmfile" name="fileToUpload" accept="SONIC2_" id="fileToUpload"></td>
				  </tr>
				<td>Chao Description:</td>
				  <tr>
				  <td><input type="text" name="fileDesc" class="box"></td>
				  </tr>
			    <td>Password:(Optional)</td>
				  <tr>
				  <td><input type="password" name="pass" maxlength="10" class="box"></td>
				  </tr>
				<tr>
				  <td colspan="2" align="center"><input type="submit" value="Upload" name="submit" id="submit"></td>
				</tr>
		  </form>
		  </tr>
		  </table>
		  <br>
	</center>
	</td>
	</tr>
	</table>
	<a href="logout.php">Chao Daycare Logout</a>
';
}

?>
</center>
</body></html>



