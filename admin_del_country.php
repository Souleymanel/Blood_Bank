<?php
include("config.php");
if(isset($_GET["id"]))
{
	$id=$_GET["id"];
	$sql="DELETE FROM country WHERE COUNTRY_ID=$id";
	$con->query($sql);
	echo "<script>
		alert('Pays supprimé');
		window.open('admin_country.php','_self');
	</script>";
}
?>