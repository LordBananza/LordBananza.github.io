<?php
   include("config.php");
   session_start();
   
   if($_SERVER["REQUEST_METHOD"] == "POST") {
      // username and password sent from form 
      
      $myusername = mysqli_real_escape_string($db,$_POST['username']);
      $mypassword = mysqli_real_escape_string($db,$_POST['password']); 
      
      $sql = "SELECT * FROM users WHERE username = '$myusername' and password = '$mypassword'";
      $result = mysqli_query($db,$sql);
      $row = mysqli_fetch_array($result,MYSQLI_ASSOC);
      $active = $row['active'];
      
      $count = mysqli_num_rows($result);
      
      // If result matched $myusername and $mypassword, table row must be 1 row
		
      if($count == 1) {
          //session_register("myusername");
          $_SESSION['login_user'] = $myusername;
         
         header("location: upload.php");
      }else {
         $error = "Your Login is invalid";
      }
   }
?>

<html><head>
  <title>SA2 CHAO DAYCARE</title>

  
</head><body background="img/chao_daycare_bg.gif" alink="red" vlink="red" link="red">
<font size=2>
<br>
<br>
<br>
<br>

<center>
<table border=2px bordercolor=black>
  <tbody>
    <tr>
      <td bgcolor="#0099ff" >
	   <center>
	  <font color="#eeeeee" face="arial"><b><i><img style="width: 200px; height: 40px;" alt="" src="img/chao_daycare_t.gif"><br>
      </i></b></font></td>
	  </center>
    </tr>
    <tr>
      <td bgcolor="#FFF69E"><br>
	  <center>
		  <b>SEGA.NET LOGIN</b>
			<br><br>
           <form action = "" method = "post">
									<label>UserName  :</label><br>&nbsp;&nbsp;<input type = "text" name = "username" class = "box"/><br><br>
									<label>Password  :</label><br>&nbsp;&nbsp;<input type = "password" name = "password" class = "box" /><br><br>
									<input type = "submit" value = " Submit "/><br><br>
									<?php echo '<b>';
   									      echo $error; 
										  echo '<br>'; 
								    ?>
								</form>

	  </center>							
      </td>
    </tr>
  </tbody>
</table>
&nbsp;&nbsp;<a href="http://www.seganet.dreampipe.net">Create a Dreampipe SegaNet Account</a>&nbsp;&nbsp;
</center>
</body></html>

