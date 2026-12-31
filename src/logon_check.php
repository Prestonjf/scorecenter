<?php

    
	
// Validates that the user session information has been set and is valid
// Also handles System Timeout

$userSessionInfo = null;
if(($_SESSION["userSessionInfo"] ?? null) == null){
	session_destroy();
	header("location: logon.php");
	exit();
}

else {
	$userSessionInfo = unserialize(($_SESSION["userSessionInfo"] ?? null));
	if ($userSessionInfo->getUserName() == null or $userSessionInfo->getAuthenticatedFlag() == null) {
		session_destroy();
		header("location: logon.php");
		exit(); 
	}
	      
	$url = $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
	if ($url !== $userSessionInfo->getDomain()) {
		session_destroy();
		header("location: logon.php");
		exit(); 
	}
}

// Session Timeout 8 hours
$hours = 8;
$minutes = 60*$hours;
$sessionTimeout = (int) ($_SESSION['sessionTimeout'] ?? time());
if ($sessionTimeout + (60 * $minutes) < time()) {
	session_destroy();
	session_start();
	if ($_GET['command'] != 'loadIndexLogin')
		$_SESSION['errorSessionTimeout'] = '1';
	header("Location: logon.php");	
	exit();
}
else {
	$_SESSION['sessionTimeout'] = time();
}
?>