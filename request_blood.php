<?php include("config.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include("head.php");?>

</head>
<body>
   
   
<?php
include("top_nav.php");
?>
    <div class="container"  style='margin-top:70px;'>
        <div class="row">
            <div class="col-lg-12">
				 <h3 class=" text-primary">
					<i class='fa fa-heart'></i>  Besoin de Sang Pour Sauver une vie
                </h3><hr>
            </div>
        </div>
		<?php  include("blood_bread.php"); ?>



		

       
		<div class="row centered-form">
		    <div class="col-xs-12 col-sm-8 col-md-6 col-sm-offset-2 col-md-offset-3">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title text-center" style="padding:5px;font-size:16px;font-weight:bold"><span class="fa fa-envelope "> </span> Besoin de Sang pour sauver des vies</h3>
                    </div>
                    <div class="panel-body">
					<p id="errorBox"></p>
					
					<?php
						if(isset($_POST["submit"]))
						{
								$target_dir = "request_image/";
								$file_name=$_FILES["PIC"]["name"];
								if($file_name!="")
								{
									$target_file = $target_dir.rand(100,999). basename($_FILES["PIC"]["name"]);
									move_uploaded_file($_FILES["PIC"]["tmp_name"], $target_file);
									
								}
								else
								{
									$target_file ="request_image/no-image.jpg";	
								}
								
								 $sql="INSERT INTO request_blood(NAME,GENDER,BLOOD,BUNIT,HOSP,CITY,DOC,RDATE,CNAME,EMAIL,CON1,CON2,REASON,PIC,CADDRESS)
								 VALUES('{$_POST["NAME"]}','{$_POST["GENDER"]}','{$_POST["BLOOD"]}','{$_POST["BUNIT"]}','{$_POST["HOSP"]}','{$_POST["CITY"]}','{$_POST["DOC"]}','{$_POST["RDATE"]}','{$_POST["CNAME"]}','{$_POST["EMAIL"]}','{$_POST["CON1"]}','{$_POST["CON2"]}','{$_POST["REASON"]}','{$target_file}','{$_POST["CADDRESS"]}')";
									if($con->query($sql))
									{
										echo "<div class='alert alert-success fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Information : </strong>Votre demande a été envoyé. Administrateur vous recontactera</div>";
									}
									else
									{
										echo "<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Erreur : </strong>Le serveur est saturé. essayez encore</div>";
									}
						}
						
					?>
					<form autocomplete="off" method="post"  action="<?php echo $_SERVER['PHP_SELF'];?>" enctype="multipart/form-data">
						<div class="form-group">
							<label class="control-label text-primary">Nom du patient</label>
							<input type="text" placeholder="Nom du patient" name="NAME"  required id="NAME" class="form-control input-sm">
						</div>
						
								<div class="form-group">
							<label class="control-label text-primary"  for="GENDER">Genre</label>
								<select id="gen" name="GENDER" required class="form-control input-sm">
									<option value="Homme">Homme</option>
									<option value="Femme">Femme</option>
								</select>
						</div>
						
						
						<div class="form-group">
							<label class="control-label text-primary">Groupe Sanguin Requis</label>
								<select name="BLOOD" id="BLOOD" required  class="form-control input-sm">
							<option value="A+">A+</option>
							<option value="B+">B+</option>
							<option value="O+">O+</option>
							<option value="AB+">AB+</option>
							<option value="A-">A-</option>
							<option value="B-">B-</option>
							<option value="O-">O-</option>
							<option value="AB-">AB-</option>
								</select>
						</div>
						 <div class="form-group">
								<label class="control-label text-primary">Quantité</label>
                                <input type="text" required name="BUNIT" id="BUNIT" class="form-control" placeholder="Quantité">
                          </div>
						<div class="form-group">
								<label class="control-label text-primary">Nom de l'hopital &amp; Adresse</label>
                                <textarea required name="HOSP" id="HOSP" rows="5" style="resize:none;"class="form-control" placeholder="Nom et adresse de l'hopital"></textarea>
                          </div>
						 <div class="form-group">
								<label class="control-label text-primary">Ville</label>
                                <input type="text" required name="CITY" id="CITY" class="form-control" placeholder="Ville">
                          </div>
						   
						  <div class="form-group">
							<label class="control-label text-primary">Nom du Docteur</label>
							<input type="text" placeholder="Nom du docteur" class="form-control input-sm" name="DOC" id="DOC">
						</div>
						<div class="form-group">
							<label class="control-label text-primary">Date Besoin</label>
							<input type="text" placeholder="MM/DD/YYYY" class="form-control input-sm DATES" name="RDATE" id="RDATE">
						</div>
						
						<div class="form-group">
							<label class="control-label text-primary">Nom Du Contact</label>
							<input type="text" placeholder="Nom du contact" class="form-control input-sm" name="CNAME" id="CNAME">
						</div>
						<div class="form-group">
								<label class="control-label text-primary">Adresse</label>
                                <textarea required name="CADDRESS" id="CADDRESS" rows="5" style="resize:none;"class="form-control" placeholder="adresse complete"></textarea>
                          </div>
						<div class="form-group">
							<label class="control-label text-primary">Email</label>
							<input type="text" placeholder="Email" class="form-control input-sm" name="EMAIL" id="EMAIL">
						</div>
						<div class="form-group">
							<label class="control-label text-primary">Contact No-1</label>
							<input type="text" placeholder="Contact 1" class="form-control input-sm" name="CON1" id="CON1">
						</div>
							<div class="form-group">
							<label class="control-label text-primary">Contact No-2</label>
							<input type="text" placeholder="Contact 2" class="form-control input-sm" name="CON2" id="CON2">
						</div>
						<div class="form-group">
								<label class="control-label text-primary">Raison de la demande</label>
                                <textarea required name="REASON" id="REASON" rows="5" style="resize:none;"class="form-control" placeholder="decrire la raison du besoin" name="REASON" id="REASON"></textarea>
                          </div>
						  	<div class="form-group">
							<label class="control-label text-primary" >Charger une photo</label>
							<input type="file"  onChange="validate(this.value)" name="PIC" id="PIC">
						  </div>
						  
						  
						   <div class="form-group">
							<button class="btn btn-primary" id="BTN" name="submit"><i class="fa fa-send"></i>Envoyer</button>
						  </div>
						 </form>
                    </div>
                </div>
            </div>
            </div>
        
        </div>


 <?php include("footer.php"); ?>
<script>
	$(document).ready(
		function(){
		
		$("#BTN").click(function(){
			var NAME=$("#NAME").val();
			var BLOOD=$("#BLOOD").val();
			var BUNIT=$("#BUNIT").val();
			var HOSP=$("#HOSP").val();
			var CITY=$("#CITY").val();
			var DOC=$("#DOC").val();
			var RDATE=$("#RDATE").val();
			var CNAME=$("#CNAME").val();
			var EMAIL=$("#EMAIL").val();
			var CON1=$("#CON1").val();
			var CON2=$("#CON2").val();
			var REASON=$("#REASON").val();
			var PIC=$("#PIC").val();
			if($("#NAME").val() == "" )
				{
					$("#NAME").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> entrer le nom .</div>");
					return false;
				}
		
		if($("#BLOOD").val() == "" )
				{
					$("#BLOOD").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> choisir le groupe sanguin.</div>");
					return false;
				}
		
				if($("#BUNIT").val() == "")
				{
					$("#BUNIT").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> Entrer la quantite.</div>");
					return false;
				}
				
				if(isNaN($("#BUNIT").val()))
				{
					$("#BUNIT").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> quantite en chiffres.</div>");
					return false;
				}
				
				if($("#HOSP").val() == "")
				{
					$("#HOSP").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> remplir les informations.</div>");
					return false;
				}
				
				if($("#CITY").val() == "")
				{
					$("#CITY").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> entrer le nom de la ville.</div>");
					return false;
				}
				if($("#DOC").val() == "")
				{
					$("#DOC").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> entrer le nom du docteur.</div>");
					return false;
				}
				
				if($("#RDATE").val() == "")
				{
					$("#RDATE").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> Selectionnez une date .</div>");
					return false;
				}
				
				if($("#CNAME").val() == "")
				{
					$("#CNAME").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> entrer le contact.</div>");
					return false;
				}
				
				if($("#CADDRESS").val() == "")
				{
					$("#CADDRESS").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> entrer l'adresse complete.</div>");
					return false;
				}
				if($("#CON1").val() == "")
				{
					$("#CON1").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> Svp entrer votre numero de telephone.</div>");
					return false;
				}
				
				if(isNaN($("#CON1").val()))
				{
					$("#CON1").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> Numero de telephone.</div>");
					return false;
				}
				
				if($("#CON2").val() == "")
				{
					$("#CON2").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> Svp entrer votre contact.</div>");
					return false;
				}
				
				if(isNaN($("#CON2").val()))
				{
					$("#CON2").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> Uniquement des chiffres.</div>");
					return false;
				}
				
				if($("#REASON").val() == "")
				{
					$("#REASON").focus();
					$("#errorBox").html("<div class='alert alert-danger fade in' ><a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a><strong>Attention : </strong> Svp Entrer une raison.</div>");
					return false;
				}
				
		
		});	
	});
	
	
	function validate(file) {
    var ext = file.split(".");
    ext = ext[ext.length-1].toLowerCase();      
    var arrayExtensions = ["jpg" , "jpeg", "png", "bmp", "gif"];
    if (arrayExtensions.lastIndexOf(ext) == -1) {
        alert("Please upload image file only.");
        $("#PIC").val("");
    }
}
</script>
	
</body>
</html>