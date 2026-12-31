<?php

session_start();
include_once(__DIR__ . '/../src/score_center_objects.php');
include_once(__DIR__ . '/../src/logon_check.php');
	require_once __DIR__ . '/../config/login.php';
	$mysqli = mysqli_init();
	mysqli_options($mysqli, MYSQLI_OPT_LOCAL_INFILE, true);
	mysqli_real_connect($mysqli, $db_hostname,$db_username,$db_password,$db_database);

	if (mysqli_connect_errno()) {
		printf("Connect failed: %s\n", mysqli_connect_error());
		exit();
	}

	// Security Level Check
	include_once(__DIR__ . '/../src/role_check.php');
	checkUserRole(0);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
	<?php include_once(__DIR__ . '/../src/head_tags.php'); ?>

  <script type="text/javascript">
  function resetPassword() {
	 	clearError();
	 	clearSuccess();
	 	if (confirm('Are you sure you want to reset this users password?')) {
		  if ($('#resetPasswordText') == null || $('#resetPasswordText').val().trim() === '') {
		  	displayError("<strong>Cannot Reset Password:</strong> No password has been entered.");
			return;
		  }
		  	xmlhttp = new XMLHttpRequest();
			xmlhttp.onreadystatechange = function() {
				if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					if (xmlhttp.responseText.trim() == 'error') {
						//error message
					}
					else {
						// success message
						$('#resetPasswordText').val('');
						displaySuccess("<strong>Password Reset:</strong> User Password has been reset successfully!");
					}
				}
			}
		var str = $('#resetPasswordText').val();
		var encStr = window.btoa(str);
        xmlhttp.open("GET","controller.php?command=resetUserPassword&id="+encStr,true);
        xmlhttp.send();
	  }
  }
	  
function deleteUserAccount() {
	  if (confirm('Are you sure you want to delete this user?')) {
		  var input = $("<input>").attr("type", "hidden").attr("name", "deleteUser").val("1");
		  $('#userForm').append($(input));
		  $('#userForm').submit();
	}
  }

  $(document).ready(function(){

	});
  </script>

    <style>
  	.borderless td {
  			padding-top: 1em;
			padding-right: 2em;
  			border: none;
  	}
	.red {
		color: red;
	}


  </style>
  </head>

  <body>
  <?php include_once __DIR__ . '/../src/navbar.php'; ?>

  	<form action="controller.php" method="GET" id="userForm">
     <div class="container">

      <div id="errors" class="alert alert-danger" role="alert" style="display: none;"></div>
      <div id="messages" class="alert alert-success" role="alert" style="display: none;"></div>

     <h1>Edit User</h1>
	 <hr>
	<table width="100%" class="borderless">
	<tr>
	<td width="20%"><label for="userFirstLastName">User Name: </label></td>
	<td width="30%"><?php echo ($_SESSION["userFirstLastName"] ?? null); ?></td>
	<td width="20%"><label for="userName">Email: </label></td>
	<td width="30%"><?php echo ($_SESSION["userName"] ?? null); ?></td>
	</tr>
	<tr>
	<td><label for="phoneNumber">Phone Number: </label></td>
	<td><?php echo ($_SESSION["userPhoneNumber"] ?? null); ?></td>
	<td></td>
	<td></td>
	</tr>
	<tr>
	<td><label for="resetPasswordText">Reset Password: </label></td>
	<td>
		<input type="text" class="form-control" name="resetPasswordText" id="resetPasswordText" size="50" />
	</td>
	<td><label for="userActiveFlag">Active User: </label></td>
	<td>
			<select class="form-control" name="userActiveFlag" id="userActiveFlag">
			<option value="0" <?php if (($_SESSION["userActiveFlag"] ?? null) == 0) echo 'selected'; ?> >No</option>
			<option value="1" <?php if (($_SESSION["userActiveFlag"] ?? null) == 1) echo 'selected'; ?>>Yes</option>
			</select>
	</td>
	</tr>
	</table>

	<h3>Roles</h3>

	<table width="100%" class="borderless">
		<?php
		$roles = ($_SESSION["userRoleCodes"] ?? null);
		foreach ($roles as $role) {
			echo '<tr><td>'.$role.'</td></tr>';
		}
		?>
	</table>
	<!--
	<td><label for="userRoleCode">User Role: </label></td>
	<td>
			<select class="form-control" name="userRoleCode" id="userRoleCode">
			<option value="SUPERUSER" <?php if (($_SESSION["userRoleCode"] ?? null) == 'SUPERUSER') echo 'selected'; ?> >Super User</option>
			<option value="ADMIN" <?php if (($_SESSION["userRoleCode"] ?? null) == 'ADMIN') echo 'selected'; ?> >Admin</option>
			<option value="VERIFIER" <?php if (($_SESSION["userRoleCode"] ?? null) == 'VERIFIER') echo 'selected'; ?>>Verifier</option>
			<option value="SUPERVISOR" <?php if (($_SESSION["userRoleCode"] ?? null) == 'SUPERVISOR') echo 'selected'; ?>>Supervisor</option>
			</select>
	</td>

	</tr>-->

	<hr>

     <button type="submit" class="btn btn-xs btn-danger" name="saveUser" value="<?php echo ($_SESSION["userId"] ?? null);?>">Save</button>
     <input type="button" class="btn btn-xs btn-danger" name="resetUserPassword" onclick="resetPassword()" value="Reset Password"></button>
     <button type="button" class="btn btn-xs btn-danger" name="deleteUser" onclick="deleteUserAccount()"  value="0">Delete</button>
     <button type="submit" class="btn btn-xs btn-primary" name="cancelUser" value="0">Cancel</button>


      <hr>
	<?php include_once __DIR__ . '/../src/footer.php'; ?>

    </div><!--/.container-->
    </form>


    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-1.11.3.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/bootstrap.min.js"></script>

  </body>
</html>
