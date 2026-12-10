<!doctype html public "-//w3c//dtd html 4.0 transitional//en">
<html lang="en">
<head>

<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
<meta name="Author" content="SONICTEAM">
<title>CHAO DAYCARE</title>
</head>
<body bgcolor="#ffffff" background="../../../chao_img/chao_daycare_bg.gif" link="#ff0000" vlink="#ff0000" alink="#ff0000" topmargin="0" marginwidth="0" marginheight="0">

<DIV align="center">
<table border=0 width=520 cellspacing=0 cellpadding=0>
<tr>
<td HEIGHT=2></td>
<tr>
<td width=520 height=40 align="left" BGCOLOR="#FFFF66">
<img src="../../../chao_img/chao_b.gif" alt="Chao" HEIGHT=40><img src="../../../chao_img/chao_00.gif" alt="Chao" WIDTH=422 HEIGHT=40><img src="../../../chao_img/chao_01.gif" alt="Chao" HEIGHT=40>
</td></tr>
<tr>
<td width=520 align="center" VALIGN="top">

<!-- contents here -->
<TABLE BORDER=0 WIDTH=100% CELLPADDING=2>
<TR>
<TD WIDTH=25% ALIGN="right">
<IMG SRC="../../../chao_img/chao_b01.gif" WIDTH=32 HEIGHT=32>
<IMG SRC="../../../chao_img/chao_b02.gif" WIDTH=32 HEIGHT=32>
<IMG SRC="../../../chao_img/chao_b01.gif" WIDTH=32 HEIGHT=32></TD>
<TD ALIGN="CENTER" WIDTH=50%>
<IMG SRC="../../../chao_img/chao_daycare_t.gif"><BR></TD>
<TD WIDTH=25% ALIGN="left">
<IMG SRC="../../../chao_img/chao_b01.gif" WIDTH=32 HEIGHT=32>
<IMG SRC="../../../chao_img/chao_b02.gif" WIDTH=32 HEIGHT=32>
<IMG SRC="../../../chao_img/chao_b01.gif" WIDTH=32 HEIGHT=32></TD>
<TR>
<TD ALIGN="CENTER" COLSPAN=3>
<FONT SIZE=2 COLOR="#CC6633">
</FONT>
<HR COLOR="#FFCC00">
</TD>

</TABLE>

<?php
$dir = 'upload/';
$files = scandir($dir);
$count = count($files);
if($count == 2)
{
	echo 'No Chao to Pick Up!';
}
else
{
$now = time();
echo '
<table  WIDTH=100% bgcolor="black" border=0>
	<tr>
	<td>
<table border=0 WIDTH=100% cellspacing="1">
<tr>
	<th bgcolor="#6699FF"><center><img src="img/chao_b02.gif"></th>
    <th bgcolor="#6699FF">Username</th>
    <th bgcolor="#6699FF"><img src="img/key.gif">Password<img src="img/key.gif"></th>
	<th bgcolor="#6699FF">Download</th>
</tr>
';

foreach($files as $file) {
  //REMOVE OLDER THAN 24HRS
  if ($now - filemtime('upload/' . $file) >= 60 * 60 * 24 * 1) { // 1 days -- Change 1 to X number of days
        unlink('upload/' . $file);
  }		
	
  if (preg_match('/VMI$/', $file)) {
	 $vmifile = substr($file, 0, -4) . '.txt';
	 $csv = str_getcsv(file_get_contents("upload/" . $vmifile));
	 
    if ($csv[2] == "none")
	{
		echo'<form method="POST" action="upload/' . $file . '">';
	}
	else
	{
		echo'<form method="POST" action="download.php">';
	}
	 
    echo '
	<input type="hidden" name="filename" value="' . $file . '">
	<tr>
		<td rowspan=2 bgcolor="#CCFFFF"><center><img src="img/chao_b01.gif"></td>
		<td bgcolor="#CCFFFF">' . $csv[0] . '</td>
	';
	if ($csv[2] == "none")
	{
		echo'<td bgcolor="#CCFFFF"><center>N/A</center></td>';
	}
	else
	{
		echo'<td bgcolor="#CCFFFF"><center><input type="password" name="chaopass" size="8" maxlength="10"></center></td>';
	}
	
	echo'
	<td bgcolor="#CCFFFF" width="100"><center><input type="submit" value="DOWNLOAD"></center></td>
	</tr>
	<tr>
		<th bgcolor="#6699FF">Description</th>
		<td bgcolor="#CCFFFF" colspan=2>' . $csv[1] . '</td>
	</td>
	</form>
	';
  }
}

echo '
</table>
	</td>
	</tr>
</table>
';
}

?>

</td></tr>
<tr><td width=520 height=30 align="right">
<br>
<A HREF="../index.html" target="body"><img src="../../../chao_img/back.gif" width=80 height=30 alt="Back" BORDER=0></A></td>
</tr>
</table>
</DIV>
</body>
</html>

