<?php
/**
 * Database configuration
 */
 extract($_POST);

$con = new mysqli('localhost','root','','lis2018');

$q = "SELECT finger FROM user WHERE username='".$id."'";

$r = $con->query($q);

while($row=$r->fetch_array())
{
	echo $row['finger'];
}

?>
