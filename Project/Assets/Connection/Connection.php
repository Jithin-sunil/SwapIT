<?php
$Server="localhost";
$User="root";
$Password="";
$DB="db_swapit";
$Con=mysqli_connect($Server,$User,$Password,$DB);
if(!$Con)
{
	echo"Connection failed";
}
?>
