<?php

    
		
	session_start(); 
	include_once(__DIR__ . '/../src/score_center_objects.php');
	include_once(__DIR__ . '/../src/global_functions.php');
	include_once(__DIR__ . '/../src/self_schedule_functions.php');
	include_once(__DIR__ . '/../config/constants.php');
	include_once(__DIR__ . '/../src/logon_check.php');
	require_once __DIR__ . '/../config/login.php';
	
	// Security Level Check
	include_once(__DIR__ . '/../src/role_check.php');
	checkUserRole(1);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
	<?php include_once(__DIR__ . '/../src/head_tags.php'); ?>
	<?php include_once(__DIR__ . '/../src/pagination.php'); ?>
	
	<?php $selfSchedule = unserialize(($_SESSION["selfSchedule"] ?? null)); 
		$disabled = false; 
	?>
	
  <script type="text/javascript">
  //$(document).ready(function() { });

	function addTeamPeriod(element, tournTeamId, scheduleEventPeriodId) {
			xmlhttp = new XMLHttpRequest();
			xmlhttp.onreadystatechange = function() {
				if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					if (xmlhttp.responseText.trim() == 'error1') {
						 displayError('<?php echo ERROR_SELF_SCHEDULE_Add_TEAM_1; ?>');	
					}
					else if (xmlhttp.responseText.trim() == 'error2') {
						displayError('<?php echo ERROR_SELF_SCHEDULE_Add_TEAM_2; ?>');
					}
					else {
						document.getElementById('periodSchedulerDiv').innerHTML = xmlhttp.responseText;
						//displaySuccess('<?php echo SUCCESS_SELF_SCHEDULE_PERIODS_DELETED; ?>');
					}					
				}
			}	
	        xmlhttp.open("GET","controller.php?command=addTeamEventPeriod&tournTeamId="+tournTeamId+"&scheduleEventPeriodId="+scheduleEventPeriodId, true);
	        xmlhttp.send();
	}
	
	function removeTeamPeriod(element, tournTeamId, scheduleEventPeriodId, scheduleTeamId) {
		if (confirm('Are you sure you want to remove this team from this event period?')) {
			xmlhttp = new XMLHttpRequest();
			xmlhttp.onreadystatechange = function() {
				if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
					if (xmlhttp.responseText.trim() == 'error1') {
						// displayError('<?php echo ERROR_SELF_SCHEDULE_EVENT_PERIODS_DELETE; ?>');	
					}
					else {
						document.getElementById('periodSchedulerDiv').innerHTML = xmlhttp.responseText;
						//displaySuccess('<?php echo SUCCESS_SELF_SCHEDULE_PERIODS_DELETED; ?>');
					}					
				}
			}	
	        xmlhttp.open("GET","controller.php?command=removeTeamEventPeriod&tournTeamId="+tournTeamId+"&scheduleEventPeriodId="+ scheduleEventPeriodId+"&scheduleTeamId="+scheduleTeamId, true);
	        xmlhttp.send();
	    }
	}
	
	function reloadPeriodScheduler(mode,scheduleEventPeriodId) {
		$.ajax({
			type     : "GET",
		    cache    : false,
		    url      : "controller.php?command=refreshSelfSchedule&mode="+mode+"&scheduleEventPeriodId="+scheduleEventPeriodId,
		    data     : $(this).serialize(),
		    success  : function(data) {	
			    //var d = data.split("<?php echo STRING_SPLIT_TOKEN;?>");
			    $('#periodSchedulerDiv').html(data);
		    }
		});
	}


	setTimeout(refreshTimer, 7200000);
	setInterval(refreshTimer, 5000);
	
	function refreshTimer() {
		reloadPeriodScheduler('scheduler', '<?php echo $selfSchedule->currentPeriodId; ?>');
	}


  
  </script>
    <style>
  
  
  </style>
  </head>
  
  <body>
  <?php include_once __DIR__ . '/../src/navbar.php'; ?>
  
  	<form action="controller.php" method="GET" id="selfSchedulePeriodForm">
     <div class="container">	     
     
      <div id="errors" class="alert alert-danger" role="alert" style="display: none;"></div>
      <div id="messages" class="alert alert-success" role="alert" style="display: none;"></div>
      
     <div id="periodSchedulerDiv"> 
    <?php
		echo getPeriodScheduler();

	?>
     </div>

	<div style="float: left; width: 100%;">
	<br /><br />
			 <button type="submit" class="btn btn-xs btn-primary" name="cancelSelfSchedulePeriod">Cancel</button>
      <hr>
	<?php include_once __DIR__ . '/../src/footer.php'; ?>
	</div>
    </div><!--/.container-->
    </form>
      
      
    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="js/jquery-1.11.3.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="js/bootstrap.min.js"></script>
    
    <?php 
    	if (($_SESSION['selfScheduleSaveSuccess'] ?? null) != null and ($_SESSION['selfScheduleSaveSuccess'] ?? null) == '1') { ?>
    	<script type="text/javascript">displaySuccess('<?php echo SUCCESS_SELF_SCHEDULE_SAVED; ?>');</script>
    <?php $_SESSION['selfScheduleSaveSuccess'] = null; } ?>
    

  </body>
</html>