<?php
class textloader {
    
    function loadText($identifier, ...$placeholders) {
		
		if($_SESSION['usertype'] == 'admin') {
			$adminmode = $_GET['adminmode'];
		}	
        $db = $GLOBALS['dbh']; 
        $languageID = $_SESSION['languageID'];
        //display the key if admin/edit mode is on. Application needs to define how to toggle admin mode
	    if($adminmode == 'true') {
		    return $identifier;
	
	    } else {
		    //retrieve text from database for requested key/language
		    if(!($query = $db->prepare("SELECT string FROM texts WHERE id_language = ? AND identifier = ?"))){
			    if($_SESSION['DEBUG'] == 'true') {
				    echo "Prepare failed: ".$query->errorInfo();
			    } else {
				    echo 'Internal error';
			    }
		    }
		    $query->bindParam(1, $languageID);
		    $query->bindParam(2, $identifier);
	
		    if(!($query->execute())){
			    if($_SESSION['DEBUG'] == 'true') {
				    echo "Execute failed: ".$query->errorInfo().' '.$query->errorCode();
			    } else {
				    echo 'Internal error';
			    }
		    }
		    $result = $query->fetch();
		    $string = $result['string'];
		    //replace placeholders (if any) with values provided. eg. Hello, #1 becomes Hello, Sam
		    $placeholder_counter = 1;
		    foreach($placeholders as $placeholder) {
					$pattern = '/#'.$placeholder_counter.'/';
			        $string = preg_replace($pattern, $placeholder, $string);
			        $placeholder_counter++;
		    }
		    return $string;
	    }			
    }
}