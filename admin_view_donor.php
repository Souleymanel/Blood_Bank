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
			<h3 class='text-primary'><i class="fa fa-users"></i>Details Donneurs </h3><hr>    
		<div class="row">
		<?php 
		if(isset($_GET["id"]))
		{
			$sql="SELECT * FROM blood_donor WHERE DONOR_ID=".$_GET["id"];
			$result=$con->query($sql);
			if($result->num_rows>0)
			{
				$row=$result->fetch_assoc();
				
		?>
		<div class="col-md-4">
					<div class="panel">
					<div class="panel-body">
					<img src="<?php echo $row["DONOR_PIC"];?>" class="image-rounded" height="300px" width="100%">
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
				<th>Nom du Pere</th>
				<td><?php echo $row["FATHER_NAME"];?></td>
			</tr>
			<tr>
				<th>Genre</th>
				<td><?php echo $row["GENDER"];?></td>
			</tr>
			<tr>
				<th>Date</th>
				<td><?php echo $row["DOB"];?></td>
			</tr>
			<tr>
				<th>Groupe Sanguin</th>
				<td><?php echo $row["BLOOD"];?></td>
			</tr>
			<tr>
				<th>Poids</th>
				<td><?php echo $row["BODY_WEIGHT"];?></td>
			</tr>
			<tr>
				<th>Email</th>
				<td><?php echo $row["EMAIL"];?></td>
			</tr>
			<tr>
				<th>Adresse</th>
				<td><?php echo $row["ADDRESS"];?></td>
			</tr>
			<tr>
				<th>Quartier</th>
				<td><?php echo $row["AREA"];?></td>
			</tr>
			<tr>
				<th>Ville</th>
				<td><?php echo $row["CITY"];?></td>
			</tr>
			<tr>
				<th>Region</th>
				<td><?php echo $row["STATE"];?></td>
			</tr>
	
			<tr>
				<th>Contact-1</th>
				<td><?php echo $row["CONTACT_1"];?></td>
			</tr>
			<tr>
				<th>Contact-2</th>
				<td><?php echo $row["CONTACT_2"];?></td>
			</tr>
			<tr>
				<th>Volontaire</th>
				<td><?php echo $row["VOLUNTARY"];?></td>
			</tr>
			<tr>
				<th>Groupe</th>
				<td><?php echo $row["VOLUNTARY_GROUP"];?></td>
			</tr>
			<tr>
				<th>Nouveau Donneur</th>
				<td><?php echo $row["NEW_DONOR"];?></td>
			</tr>
			
			<tr>
				<th>Date Dernier Don</th>
				<td><?php echo $row["LAST_D_DATE"];?></td>
			</tr>
			
			<tr>
				<th>Status</th>
				<td><?php 
				
					$status=$row["STATUS"];
					if($status==0)
					{
						echo'<a href="admin_activate.php?id='.$row["DONOR_ID"].'" class="btn btn-sm btn-danger">Active maintenant</a>';
					}
					else
					{
							echo'<a href="admin_deactivate.php?id='.$row["DONOR_ID"].'" class="btn btn-sm btn-success">Desactive maintenant</a>';
					}
				
				?></td>
			</tr>
			
		</table>
		</div>
	
		
		<?php
			}
		}	
		else
		{
		echo "<script>window.open('admin_donor.php','_self');</script>";
		}

		?>	
			
		<form class="col-md-6" method="post" action="update_last.php">
			<div class="form-group">
				<label class="control-label text-primary" for="ldata">Date Dernier Don</label>
				<input type="text"  placeholder="YYYY/MM/DD" required id="ldata" name="ldata"  class="form-control input-sm DATES">
			</div>
			<input type="hidden" name="id" value="<?php echo $_GET["id"];?>">
			<button class="btn btn-primary"><i class="fa fa-save"></i> Enregistrer</button>
						
		</form>
			
		</div>
		</div>
	</div>
</div>
  
  
	 <?php include("admin_footer.php"); ?>
  <script>
  </script>

	</body>
</html>