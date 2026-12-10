<?php


function handleUpload($filename)
{
	include('session.php');
    $target_dir = "upload/";
    global $target_dir;
    $handle = fopen($target_dir . $filename, "rb");
    $Buffer = fread($handle, filesize($target_dir . $filename));
    fclose($handle);

    $saveData = substr(substr($Buffer, strpos($Buffer, "&tm=")), 19);
    $decoded = getVms($saveData);

    $vmuFilename = substr($Buffer, strpos($Buffer, "=") + 1, +strpos($Buffer, "&") - strpos($Buffer, "=") - 1);
	if($vmuFilename != "SONIC2____VM")
	 {
	  echo 'Invalid vmu file! <br><br>';
	  print('<a href="index.html"><img src="img/back.gif" width=80 height=30 alt="Back" BORDER=0></a>');
	 }
	  else
	 {
    $filename = uniqueFilename($target_dir . $user_check . '.VMS', false);

    print('<img src="img/chao_b01.gif">Chao Daycare File Created!<img src="img/chao_b01.gif"><br><br><a href="index.html"><img src="img/back.gif" width=80 height=30 alt="Back" BORDER=0></a>');
    $fp2 = fopen($target_dir . $filename, "wb");
    fwrite($fp2, $decoded);
    fclose($fp2);
    $vmiDescription = array('Checksum' => '0000', //dont touch
        'Description' => "SA2 Daycare File", //up to 32 characters
        'Copyright' => "NeoDC & Xiden 2022", //NeoDC(Original Code) & Xiden(Modified Code 2022)
        'vmuFilename' => $vmuFilename); //up to 32 characters

    createVMI($vmiDescription, substr($filename, 0, -4), $target_dir);
	$datafile = fopen($target_dir . substr($filename, 0, -4) . '.txt','wb');
	
	$password = $_POST['pass'];
	if(empty($_POST['pass']))
	 {
		$password = 'none';
	 }
	$result = str_replace(',', '', $_POST['fileDesc']);
	$result = str_replace('<', '', $result);
	$result = str_replace('>', '', $result);
	if (empty($result))
	{
		$result = "&nbsp;";
	}
	 
	$rwrite = $user_check . ',' . $result . ',' . $password; 
	fwrite($datafile, $rwrite);
	fclose($datafile);
	}
}

function getVms($body)
{
    $vms = base64_decode(decode($body));
    return $vms;
}

function decode($data)
{
    $enc_chars = 'AZOLYNdnETmP6ci3Sze9IyXBhDgfQq7l5batM4rpKJj8CusxRF+k2V0wUGo1vWH/=';
    $dec_chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=';
    $decoded = '';
    for ($i = 0; $i < strlen($data); $i++) {
        if (strpos($enc_chars, $data[$i]) !== false) {
            $decoded .= $dec_chars[strpos($enc_chars, $data[$i])];
        } else {
            $decoded .= $data[$i]; //echo "<br>not found:".$data[$i];
        }
    }
    return $decoded;
}

function uniqueFilename($filename, $rename = true)
{
    $foldername = dirname($filename) . '//';
    $filenameOrig = $filename = basename($filename);
    $index = 0;
    while (is_file($foldername . formatFilename($filename, 6) . '_' . $index . '.VMS')) {
        $index++;
    }
    $filename = formatFilename($filename, 6) . '_' . $index . '.VMS';
    if ($rename) {rename($filenameOrig, $filename);}
    return $filename;
}

function formatFilename($filename, $length = 8)
{
    return str_pad(strtoupper(substr($filename, 0, $length)), $length, "_");
}

function createVMI($desc,$filename, $folder = './/'){
    $header_format =
        'A4'. //="SEGA" AND sub(VMSName,4);
        'a32'.
        'a32'.
        'S'.
        'C'.
        'C'.
        'C'.
        'C'.
        'C'.
        'C'. //0 sunday, 6 saturday
		'n'.
        'S'.
        'A8'. //Just name, no extension
        'A12'.
        'S'. //1(2=game,0=data), 0(1=no_copy,0=copyable)
        'S'. //set to 0
        'L'; //in bytes

    $filename_orig = $filename;
    $filename = formatFilename($filename);
    $fp = fopen($folder.$filename.'.VMI', 'w');

    $checksumInput = unpack("H2a/H2b/H2c/H2d","SEGA");
    $checksumData = unpack("H2a/H2b/H2c/H2d",$filename);
    $desc['Checksum'] =
    chr(hexdec($checksumInput['a']) & hexdec($checksumData['a'])).
    chr(hexdec($checksumInput['b']) & hexdec($checksumData['b'])).
    chr(hexdec($checksumInput['c']) & hexdec($checksumData['c'])).
    chr(hexdec($checksumInput['d']) & hexdec($checksumData['d']));

    $date = getdate();

    $data = pack($header_format,
                $desc['Checksum'],
                substr($desc['Description'],0,32),
                substr($desc['Copyright'],0,32),
                $date['year'],
                $date['mon'],
                $date['mday'],
                $date['hours'],
                $date['minutes'],
                $date['seconds'],
                $date['wday'],
                1, // -- Version
                1, //dont touch
                $filename,
                $desc['vmuFilename'],
                2, // -- 1 DATA, 2 GAME
                0, //dont touch
                filesize($folder.$filename_orig.".VMS"));

    fwrite($fp,$data);
    fclose($fp);
}

?>

