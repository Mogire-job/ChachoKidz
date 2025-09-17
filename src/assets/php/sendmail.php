<?php
if($_POST)
{
	$to_email   	= "job.mogire6@waftpay.io"; // ✅ Recipient email unchanged
	
	//check if its an ajax request, exit if not
    if(!isset($_SERVER['HTTP_X_REQUESTED_WITH']) AND strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
		
		$output = json_encode(array( //create JSON data
			'type'=>'error', 
			'text' => 'Sorry Request must be Ajax POST'
		));
		die($output); //exit script outputting json data
    } 
	
	//Sanitize input data using PHP filter_var().
	$user_name		= filter_var($_POST["user_name"], FILTER_SANITIZE_STRING);
	$user_email		= filter_var($_POST["user_email"], FILTER_SANITIZE_EMAIL);
	$subject		= filter_var($_POST["subject"], FILTER_SANITIZE_STRING);
	$message		= filter_var($_POST["msg"], FILTER_SANITIZE_STRING);
	
	//additional php validation
	if(strlen($user_name)<2){
		$output = json_encode(array('type'=>'error', 'text' => '<p>Name is too short or empty!</p>'));
		die($output);
	}
	if(!filter_var($user_email, FILTER_VALIDATE_EMAIL)){
		$output = json_encode(array('type'=>'error', 'text' => '<p>Please enter a valid email!</p>'));
		die($output);
	}
	if(strlen($subject)<3){
		$output = json_encode(array('type'=>'error', 'text' => '<p>Subject is required</p>'));
		die($output);
	}
	if(strlen($message)<3){
		$output = json_encode(array('type'=>'error', 'text' => '<p>Too short message! Please enter something.</p>'));
		die($output);
	}
	
	//email body
	$message_body = $message."\r\n\r\n-".$user_name."\r\nSubject : ".$subject."\r\nEmail : ".$user_email;
	
	// ✅ Use sender email in From (instead of name) for better deliverability
	$headers = 'From: '.$user_email.'' . "\r\n" .
	'Reply-To: '.$user_email.'' . "\r\n" .
	'X-Mailer: PHP/' . phpversion();
	
	$send_mail = mail($to_email, $subject, $message_body, $headers);
	
	if(!$send_mail)
	{
		$output = json_encode(array('type'=>'error', 'text' => '<p>Could not send mail! Please check your PHP mail configuration.</p>'));
		die($output);
	}else{
		$output = json_encode(array('type'=>'message', 'text' => '<div class="alert alert-success" role="alert">
		Hi '.$user_name .', Thank you very much for your message, we will contact you soon.</div>'));
		die($output);
	}
}
?>
