
<?php 
$sql="SELECT * FROM messages WHERE STATUS=1";
$result=$con->query($sql);
$n=$result->num_rows;
if($n!=0)
{
	$mes='<span class="badge pull-right">'.$n.' Unread</span>';
}
else
{
	$mes="";
}
?>
<h3 class="text-primary"><i class="glyphicon glyphicon-dashboard"></i> Tableau de Bord</h3>
<hr>

<ul class="nav nav-stacked">
	<li><a href="admin_inbox.php"><i class="fa fa-envelope fa-lg"></i> Boite de reception <?php echo $mes;?></a></li>
	<li><a href="admin_donor.php"><i class="fa fa-search fa-lg"></i>Recherche Donneurs</a></li>
	<li><a href="admin_adonor.php"><i class="fa fa-users fa-lg text-success"></i> Donneurs Actifs</a></li>
	<li><a href="admin_ndonor.php"><i class="fa fa-users fa-lg text-danger"></i> Donneurs Non Actifs</a></li>
	<li><a href="admin_need_blood.php"><i class="fa fa-bed fa-lg"></i> Besoin de Sang</a></li>
	<hr>
	<li><a href="#add" data-toggle="collapse" ><i class="fa fa-cogs fa-lg"></i> Parametres</a></li>
	<ul class="nav collapse" id="add">
		<li><a href="admin_country.php"><i class="fa fa-plus fa-lg"></i> Ajouter Pays</a>
		<li><a href="admin_state.php"><i class="fa fa-plus fa-lg"></i> Ajouter Region</a></li>
		<li><a href="admin_city.php"><i class="fa fa-plus fa-lg"></i> Ajouter ville</a></li>
		<li><a href="admin_area.php"><i class="fa fa-plus fa-lg"></i> AJouter Quartier</a></li>
		</li>
	</ul>
</ul>

<hr>