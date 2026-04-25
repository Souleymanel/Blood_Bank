<?php
session_start();
include("config.php");
 if(!isset($_SESSION['usertype']))
 {
	 header("location:admin.php");
 }
?>
<!DOCTYPE html>
<html lang="en">
	<head>
			<?php include("admin_head.php");?>
	</head>
	<body>

<?php include("admin_topnav.php"); ?>
<div class="container"  style='margin-top:70px'>
	<div class="row">
		<div class="col-sm-3">
			<?php include("admin_side_nav.php");?>
		</div>
		<div class="col-sm-9" >
			<h3 class='text-primary'><i class="fa fa-bed"></i> Details Patient </h3><hr>    
		<div class="row">
		<?php 
		
			if(isset($_POST["submit"]))
			{
				$id=$_GET['id'];
				$cdate=$_POST["CDATE"];
				$status=$_POST["STATUS"];
				if($cdate=="")
				{
					$cdate="0000-00-00";
					$status=1;
				}
			$sql="UPDATE request_blood SET CDATE='{$cdate}',STATUS='{$status}' WHERE ID='{$id}'";
				if($con->query($sql))
				{
					
					$s= "<div class='alert alert-success fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Succes : </strong> Mise a jour Effectué</div>";
				}
			
			}
			
		
		if(isset($_GET["id"]))
		{
			$sql="SELECT * FROM request_blood WHERE ID=".$_GET["id"];
			$result=$con->query($sql);
			if($result->num_rows>0)
			{
				$row=$result->fetch_assoc();
				
		?>
		<div class="col-md-4">
					<div class="panel">
					<div class="panel-body">
					<img src="<?php echo $row["PIC"];?>" class="image-rounded" height="300px" width="100%">
			</div>
			</div>
			
		</div>
		<div class="col-md-8">
		<table class="table table-striped">
			<tr>
				<th>Nom</th>
				<td><?php echo $row["NAME"];?></td>
			</tr>
			<tr>
				<th>Groupe Sanguin</th>
				<td><?php echo $row["BLOOD"];?></td>
			</tr>
			<tr>
				<th>Quantite</th>
				<td><?php echo $row["BUNIT"];?></td>
			</tr>
			<tr>
				<th>Hopital</th>
				<td><?php echo $row["HOSP"];?></td>
			</tr>
			<tr>
				<th>Ville</th>
				<td><?php echo $row["CITY"];?></td>
			</tr>
			<tr>
				<th>Nom du Docteur</th>
				<td><?php echo $row["DOC"];?></td>
			</tr>
			<tr>
				<th>Date demande</th>
				<td><?php echo $row["RDATE"];?></td>
			</tr>
			<tr>
				<th>Contact Personne</th>
				<td><?php echo $row["CNAME"];?></td>
			</tr>
			<tr>
				<th>Adresse</th>
				<td><?php echo $row["CADDRESS"];?></td>
			</tr>
			<tr>
				<th>Email</th>
				<td><?php echo $row["EMAIL"];?></td>
			</tr>
			<tr>
				<th>Contact-1</th>
				<td><?php echo $row["CON1"];?></td>
			</tr>
			<tr>
				<th>Contact-2</th>
				<td><?php echo $row["CON2"];?></td>
			</tr>
			<tr>
				<th>Status</th>
				<td><?php 
				if($row["STATUS"]==0)
				{
					echo "<b>En attente</b>";
				}
				else if($row["STATUS"]==1)
				{
					echo "<b>Refusé</b>";
				}	
				else if($row["STATUS"]==2)
				{
					echo "<b>Validé</b>";
				}
					
					
					?></td>
			</tr>
			<tr>
				<th>Date de modification</th>
				<td><?php echo $row["CDATE"];?></td>
			</tr>
		</table>
		</div>
		<div class="col-md-6">
		<h3 class='text-primary'>mise a jour</h3>
		<hr>
		<?php if(isset($s)){echo $s;}?>
		<form method='post' action="<?php echo $_SERVER['PHP_SELF']."?id=".$_GET["id"];?>">
			<div class="form-group">
				<label for="CDATE">Date de modification</label>
				<input type="text" name="CDATE"  id="CDATE" class="form-control DATES">
			</div>
			
			<div class="form-group">
				<label for="STATUS">Status</label>
				<select name="STATUS" required  id="STATUS" class="form-control">
					<option value="0">En attente</option>
					<option value="1">refusé</option>
					<option value="2">validé</option>
				</select>
			</div>
			<button type='submit' class='btn btn-success ' name='submit'><i class='fa fa-edit'></i> Enregistrer </button>
			<a href='admin_need_blood.php' class='btn btn-primary '> Retour</a>
		</form>
		</div>
		<?php
			}
		}	
		else
		{
		echo "<script>window.open('admin_donor.php','_self');</script>";
		}

		?>	
					
		</div>
		</div>
	</div>
</div>
  
  
	 <?php include("admin_footer.php"); ?>
  

	</body>
</html>