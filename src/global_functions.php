<?php

 
	// Display Page Level Errors
	function displayErrors() {
		if (($_SESSION['scorecenter_errors'] ?? null) != null) {
		    $errors = ($_SESSION['scorecenter_errors'] ?? null);
		    foreach($errors as $error) {
			    echo '<script type="text/javascript">displayError("'.$error.'");</script>';
			    break;
		    }		    
		    $_SESSION['scorecenter_errors'] = null;
	    }
	}
	
	// Display Page Level Succes Messages
	function displayMsgs() {
		if (($_SESSION['scorecenter_msgs'] ?? null) != null) {
		    $msgs = ($_SESSION['scorecenter_msgs'] ?? null);
		    foreach($msgs as $msg) {
			    echo '<script type="text/javascript">displaySuccess("'.$msg.'");</script>';
			    break;
		    }		    
		    $_SESSION['scorecenter_msgs'] = null;
	    }
	}
	
	// Return Team Status
	function getEventStatus($key) {
		$status = 'P';
		switch($key) {
			case 'P':
				$status = 'P';
				break;			
			case 'N':
				$status = 'NP';
				break;
			case 'X':
				$status = 'PX';
				break;
			case 'D':
				$status = 'DQ';
				break;	
			default:
				$status = 'P';
		}		
		return $status;
	}
	
	// Return Role Name
	function getRoleName($key) {
		$status = 'Supervisor';
		switch($key) {
			case 'SUPERUSER':
				$status = 'Super User';
				break;			
			case 'ADMIN':
				$status = 'Admin';
				break;
			case 'VERIFIER':
				$status = 'Verifier';
				break;
			case 'SUPERVISOR':
				$status = 'Supervisor';
				break;
			case 'COACH':
				$status = 'Coach';
				break;	
			default:
				$status = 'Supervisor';
		}		
		return $status;
	}
	
		// Return Role Number
	function getRoleNumber($key) {
		$status = '3';
		switch($key) {
			case 'SUPERUSER':
				$status = '-1';
				break;			
			case 'ADMIN':
				$status = '0';
				break;
			case 'VERIFIER':
				$status = '1';
				break;
			case 'SUPERVISOR':
				$status = '2';
				break;
			case 'COACH':
				$status = '3';
				break;	
			default:
				$status = '3';
		}		
		return $status;
	}
	
	// Display Tournament Search Header
	function getTournamentSearchHeader() {
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless" >';
		$html .= '<tr><td><label for="fromDate">From Date: </label></td>';
		
		$html .= '<td><div class="controls"><div class="input-group">
	<input type="text" size="20" class="date-picker form-control" readonly="true" name="fromDate" id="fromDate" value='; $html .= '"'.($_SESSION["fromTournamentDate"] ?? null).'"' ; $html .= '>
	<label for="fromDate" class="input-group-addon btn"><span class="glyphicon glyphicon-calendar"></span>
	</div></div></td>';
	
		$html .= '<td for="toDate"><label>To Date: </label></td>';
		$html .= '<td><div class="controls"><div class="input-group">
	<input type="text" size="20" class="date-picker form-control" readonly="true" name="toDate" id="toDate" value='; $html .= '"'.($_SESSION["toTournamentDate"] ?? null).'"'; $html .= '>
	<label for="toDate" class="input-group-addon btn"><span class="glyphicon glyphicon-calendar"></span>
	</div></div></td></tr>';
		
		$html .= '<tr><td><label for="tournamentsNumber">Limit Result Count: </label></td>';
		$html .= '<td><input type="number" class="form-control" size="10" onkeydown="limit(this);" onkeyup="limit(this);" name="tournamentsNumber" id="tournamentsNumber" min="0" max="999"
		step="1" value='; $html .= '"'.($_SESSION["tournamentsNumber"] ?? null).'"'; $html .= '></td>';
		
		$html .= '<td colspan="2" align="right";></td></tr>';
		$html .= '</table></div><br>';
		return $html;
	}
	
	// Display Team Search Header
	function getTeamSearchHeader() {
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless">';
		$html .= '<tr><td><label for="teamFilterName">Team Name: </label></td>';
		$html .= '<td><input type="text" size="20" class="form-control" name="teamFilterName" id="teamFilterName" value="'.($_SESSION["teamFilterName"] ?? null).'"></td>';
		$html .= '<td><label for="filterDivision">Division: </label></td>';
		$html .= '<td><select class="form-control" name="filterDivision" id="filterDivision" >
			<option value=""></option>
			<option value="A"'; if(($_SESSION["filterDivision"] ?? null) == 'A'){$html .= ' selected ';}$html .= ' >A</option>
			<option value="B"'; if(($_SESSION["filterDivision"] ?? null) == 'B'){$html .= ' selected ';}$html .= ' >B</option>
			<option value="C"'; if(($_SESSION["filterDivision"] ?? null) == 'C'){$html .= ' selected ';}$html .= ' >C</option>
			</select></td></tr>';
			
		$html .= '<tr><td><label for="filterState">Team State: </label></td>';
		$html .= '<td><select class="form-control" name="filterState" id="filterState" >
			<option value=""></option>';

			if (($_SESSION["stateCodeList"] ?? null) != null) {	
				$results = ($_SESSION["stateCodeList"] ?? null);
				foreach($results as $row) {	
					$html .= '<option value="'.$row['REF_DATA_CODE'].'" '; if(($_SESSION["filterState"] ?? null) == $row['REF_DATA_CODE']){$html .=' selected ';} $html .= '>'.$row['DISPLAY_TEXT'].'</option>';
				}
			}
		$html .= '</select></td>';
		
		$html .= '<td><label for="filterRegion">Team Region: </label></td>';
		$html .= '<td><select class="form-control" name="filterRegion" id="filterRegion" >
			<option value=""></option>';

			if (($_SESSION["regionCodeList"] ?? null) != null) {	
				$results = ($_SESSION["regionCodeList"] ?? null);
				foreach($results as $row) {	
					$html .= '<option value="'.$row['REF_DATA_CODE'].'" '; if(($_SESSION["filterRegion"] ?? null) == $row['REF_DATA_CODE']){$html .= ' selected ';} $html .= '>'.$row['DISPLAY_TEXT'].'</option>';
				}
			}

		$html .= '</select></td></tr>';
		
		$html .= '<tr><td><label for="filterMyTeams">Team Filter: </label></td>';
		$html .= '<td><input type="radio"  name="filterMyTeams" id="filterMyTeams1" value="NO"'; if(($_SESSION["filterMyTeams"] ?? null) == 'NO'){$html .= ' checked ';}$html .= '> <label class="radio1" for="filterMyTeams1">All Teams</label>&nbsp;&nbsp;
	<input type="radio" name="filterMyTeams" id="filterMyTeams2" value="YES"'; if(($_SESSION["filterMyTeams"] ?? null) == 'YES'){$html .= ' checked ';} $html .= '> <label class="radio1" for="filterMyTeams2">My Teams</label>&nbsp;&nbsp;</td>';
		$html .= '<td><label></label></td>';
		$html .= '<td></td></tr>';
		$html .= '</table></div><br>';
		return $html;
	}
	
	// Display Event Search Header
	function getEventSearchHeader() {
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless">';
		$html .= '<tr><td><label for="eventName">Event Name: </label></td>';
		$html .= '<td><input type="text" size="20" class="form-control" name="eventName" id="eventName" value="'.($_SESSION["eventFilterName"] ?? null).'"></td>';
		$html .= '<td><label for="filterMyEvents">Event Filter: </label></td>';
		$html .= '<td><input type="radio"  name="filterMyEvents" id="filterMyEvents1" value="OFFICIAL"'; if(($_SESSION["filterMyEvents"] ?? null) == 'OFFICIAL'){$html .=' checked ';} $html .='> <label class="radio1" for="filterMyEvents1">Official Events</label>&nbsp;&nbsp;
	<input type="radio" name="filterMyEvents" id="filterMyEvents2" value="MY"'; if(($_SESSION["filterMyEvents"] ?? null) == 'MY'){$html .=' checked ';} $html .='> <label class="radio1" for="filterMyEvents2">My Events</label>&nbsp;&nbsp;
	<input type="radio"  name="filterMyEvents" id="filterMyEvents3" value="ALL"'; if(($_SESSION["filterMyEvents"] ?? null) == 'ALL'){$html .=' checked ';}$html .='> <label class="radio1" for="filterMyEvents3">All Events</label>&nbsp;&nbsp;</td></tr>';
		$html .= '</table></div><br>';
		return $html;
	}
	
	// Display User Search Header
	function getUserSearchHeader($disabled,$isSuperUser) {
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless">';
		$html .= '<tr><td><label for="userFirstName">First Name: </label></td>';
		$html .= '<td><input type="text" size="20" class="form-control" name="userFirstName" id="userFirstName" value="'.($_SESSION["userFirstName"] ?? null).'"></td>';
		$html .= '<td><label for="userLastName">Last Name: </label></td>';
		$html .= '<td><input type="text" size="20" class="form-control" name="userLastName" id="userLastName" value="'.($_SESSION["userLastName"] ?? null).'"></td></tr>';
		$html .= '<tr><td><label for="userRole">Role: </label></td>';
		$html .= '<td><select class="form-control" name="userRole" id="userRole" >
			<option value="" '; if (($_SESSION["userRole"] ?? null) == null or ($_SESSION["userRole"] ?? null) == '') $html .= ' selected '; $html .= '></option>
			<option value="SUPERUSER" '; if (($_SESSION["userRole"] ?? null) == 'SUPERUSER') $html .= ' selected '; $html .= ' >Super User</option>
			<option value="ADMIN" '; if (($_SESSION["userRole"] ?? null) == 'ADMIN') $html .= ' selected '; $html .= ' >Admin</option>
			<option value="VERIFIER" '; if (($_SESSION["userRole"] ?? null) == 'VERIFIER') $html .=  ' selected '; $html .= ' >Verifier</option>
			<option value="SUPERVISOR" '; if (($_SESSION["userRole"] ?? null) == 'SUPERVISOR') $html .= ' selected '; $html .= ' >Supervisor</option>
			<option value="COACH" '; if (($_SESSION["userRole"] ?? null) == 'COACH') $html .= ' selected '; $html .= ' >Coach</option>
			</select></td>';
		if ($isSuperUser) {
			$html .= '<td><label for="autoCreatedFlag">Include Auto Created: </label></td>';
			$html .= '<td>
			<select class="form-control" name="autoCreatedFlag" id="autoCreatedFlag">
			<option value="NO" '; if (($_SESSION["autoCreatedFlag"] ?? null) == 'NO') $html .= ' selected '; $html .= ' >No</option>
			<option value="YES" '; if (($_SESSION["autoCreatedFlag"] ?? null) == 'YES') $html .= ' selected '; $html .= ' >Yes</option>
			</select>
			</td>';
		}
		else {
			$html .= '<td></td>';
			$html .= '<td></td>';
		}
		$html .= '</tr>';
		$html .= '<tr><td for="userFilterNumber"><label>Limit Result Count: </label></td>';
		$html .= '<td><input type="number" class="form-control" size="10" onkeydown="limit(this);" onkeyup="limit(this);" name="userFilterNumber" id="userFilterNumber" min="0" max="999" step="1" value="'.($_SESSION["userFilterNumber"] ?? null).'"></td>';
		$html .= '<td><label></label></td>';
		$html .= '<td></td></tr>';
		$html .= '</table></div><br>';
		return $html;
	}
	
	// Display Supervisor Home Search Header
	function getSupervisorHomeSearchHeader(mysqli $mysqli, $userSessionInfo) {
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless">';
		$html .= '<tr><td><label for="userEventDate">Event Date: </label></td>';
		$html .= '<td><div class="controls"><div class="input-group">
			<input type="text" size="20" class="date-picker form-control" readonly="true" name="userEventDate" id="userEventDate" value="'.($_SESSION["userEventDate"] ?? null).'">
			<label for="userEventDate" class="input-group-addon btn"><span class="glyphicon glyphicon-calendar"></span>
			</div></div></td>';
		$html .= '<td><label for="userTournament">Tournament: </label></td>';
		$html .= '<td><select class="form-control" name="userTournament" id="userTournament">
			<option value=""></option>';
				$query = "SELECT DISTINCT T.TOURNAMENT_ID, T.NAME
					FROM TOURNAMENT T
					INNER JOIN TOURNAMENT_EVENT TE on TE.TOURNAMENT_ID=T.TOURNAMENT_ID 									
					WHERE TE.USER_ID = ".$userSessionInfo->getUserId() . " ORDER BY NAME ASC ";
					$result1 = $mysqli->query($query);	
			    if ($result1) {				 
             		while($tournamentRow = $result1->fetch_array()) {
             			$html .= '<option '; if (($_SESSION["userTournament"] ?? null) == $tournamentRow['0']) $html .= ' selected ';
						$html .= ' value="'.$tournamentRow['0'].'">'.$tournamentRow['1'].'</option>';		
             		}
             	}
		$html .= '</select></td></tr>';
		$html .= '</table></div><br>';
		return $html;
	}
	
	function getCoachHomeSearchHeader(mysqli $mysqli, $userSessionInfo) {
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless">';
		$html .= '<tr><td><label for="userEventDate">Tournament: </label></td>';
		$html .= '<td><div class="controls"><div class="input-group">
			<input type="text" size="20" class="date-picker form-control" readonly="true" name="userEventDate" id="userEventDate" value="'.($_SESSION["userEventDate"] ?? null).'">
			<label for="userEventDate" class="input-group-addon btn"><span class="glyphicon glyphicon-calendar"></span>
			</div></div></td>';
		$html .= '<td><label for="userTournament">Tournament: </label></td>';
		$html .= '<td><select class="form-control" name="userTournament" id="userTournament">
			<option value=""></option>';
				$query = "SELECT DISTINCT T.TOURNAMENT_ID, T.NAME
					FROM TOURNAMENT T
					INNER JOIN TOURNAMENT_TEAM TT on TT.TOURNAMENT_ID=T.TOURNAMENT_ID	
					INNER JOIN TEAM_COACH TC ON TC.TEAM_ID=TT.TEAM_ID							
					WHERE TC.USER_ID = ".$userSessionInfo->getUserId() . " ORDER BY NAME ASC ";
					$result1 = $mysqli->query($query);	
			    if ($result1) {				 
             		while($tournamentRow = $result1->fetch_array()) {
             			$html .= '<option '; if (($_SESSION["userTournament"] ?? null) == $tournamentRow['0']) $html .= ' selected ';
						$html .= ' value="'.$tournamentRow['0'].'">'.$tournamentRow['1'].'</option>';		
             		}
             	}

		$html .= '</select></td></tr>';
		$html .= '</table></div><br>';
		return $html;
	}
	
	// Display Tournament Header
	function getTournamentHeader() {
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless">';
		$html .= '<tr><td><label>Tournament: </label></td>';
		$html .= '<td>'.($_SESSION["tournamentName"] ?? null).'</td>';
		$html .= '<td><label>Location: </label></td>';
		$html .= '<td>'.($_SESSION["tournamentLocation"] ?? null).'</td></tr>';
		$html .= '<tr><td><label>Division: </label></td>';
		$html .= '<td>'.($_SESSION["tournamentDivision"] ?? null).'</td>';
		$html .= '<td><label>Events Completed: </label></td>';
		$html .= '<td>'.($_SESSION["tournamentEventsCompleted"] ?? null).'</td></tr>';
		$html .= '<tr><td><label>Date: </label></td>';
		$html .= '<td>'.($_SESSION["tournamentDate"] ?? null).'</td>';
		$html .= '<td><label>Overall Points: </label></td>';
		$html .= '<td>'.($_SESSION["pointsSystem"] ?? null).'</td></tr>';
		$html .= '</table></div><br>';
		return $html;
	}
	
	// Display Tournament Event Header
	function getTournamentEventHeader() {
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless">';
		$html .= '<tr><td><label>Tournament: </label></td>';
		$html .= '<td>'.($_SESSION["tournamentName"] ?? null).'</td>';
		$html .= '<td><label>Event: </label></td>';
		$html .= '<td>'.($_SESSION["eventName"] ?? null).'</td></tr>';
		$html .= '<tr><td><label>Division: </label></td>';
		$html .= '<td>'.($_SESSION["tournamentDivision"] ?? null).'</td>';
		$html .= '<td><label>Supervisor: </label></td>';
		$html .= '<td>'.($_SESSION["eventSupervisor"] ?? null).'</td></tr>';
		$html .= '<tr><td><label>Date: </label></td>';
		$html .= '<td>'.($_SESSION["tournamentDate"] ?? null).'</td>';
		$html .= '<td><label>Event Scoring Algorithm: </label></td>';
		$html .= '<td>'.($_SESSION["scoreSystemText"] ?? null).'</td></tr>';
		$html .= '</table></div><br>';
		return $html;	
	}
	
	// Display Self Schedule Tournament Header
	function getSSTournamentHeader() {
		$selfSchedule = unserialize(($_SESSION["selfSchedule"] ?? null)); 
		$html = '<div class="headerstyle">';
		$html .= '<table width="100%" class="borderless">';
		$html .= '<tr>';
		$html .= '<td><label for="tournamentName">Tournament Name: </label></td>';
		$html .= '<td>'.$selfSchedule->getTournamentName().'</td>';
		$html .= '<td><label for="tournamentDivision">Tournament Division: </label></td>';
		$html .= '<td>'.$selfSchedule->getTournamentDivision().'</td>';
		$html .= '<td><label for="tournamentDivision">Self Schedule Status: </label></td>';
		$html .= '<td>'; if ($selfSchedule->getSelfScheduleOpenFlag() == 1) $html .= 'Open'; else $html .= 'Closed'; $html .= '</td>';
		$html .= '</tr>';
		$html .= '<tr>';
		$html .= '<td><label for="tournamentName">Tournament Location: </label></td>';
		$html .= '<td>'.$selfSchedule->getTournamentLocation().'</td>';	
		$html .= '<td><label for="tournamentDivision">Tournament Date: </label></td>';
		$html .= '<td>'.$selfSchedule->getTournamentDate().'</td>';
		$html .= '<td colspan="2">';
		$html .= '</td>';
		$html .= '</tr>';
		$html .= '</table>';	     
	    $html .= '</div><br>';
		
		return $html;
	}
	
	// Bind Dynamic Parameters
	function bindMysqliParams($stmt, $params) {
    if ($params != null) {
        $types = '';
        foreach($params as $param) {
            if(is_int($param)) {
                // Integer
                $types .= 'i';
            } elseif (is_float($param)) {
                // Double
                $types .= 'd';
            } elseif (is_string($param)) {
                // String
                $types .= 's';
            } else {
                // Blob and Unknown
                $types .= 'b';
            }
        }
  
        $bind_names[] = $types;
  
        // Loop thru the given Parameters
        for ($i=0; $i<count($params);$i++) {
            // Create a variable Name
            $bind_name = 'bind' . $i;
            // Add the Parameter to the variable Variable
            $$bind_name = $params[$i];
            // Associate the Variable as an Element in the Array
            $bind_names[] = &$$bind_name;
        }
         
        // Call the Function bind_param with dynamic Parameters
        call_user_func_array(array($stmt,'bind_param'), $bind_names);
    }
    return $stmt;
}
	
	
?>