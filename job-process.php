<?php  

/*
$DBHostName = "localhost";
$database='avconexpo_db';	
$DBDataBase = $database;
$DBUserName = "root";
$DBPassword = "";
*/
$grecaptcharesponse=$_POST['g-recaptcha-response'];
	function curlRequest($url)
{
    $ch = curl_init();
    $getUrl = $url;
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($ch, CURLOPT_URL, $getUrl);
    curl_setopt($ch, CURLOPT_TIMEOUT, 80);
    
    $response = curl_exec($ch);
    return $response;
    
    curl_close($ch);
    
}
$secret = '6LeJ_QgdAAAAAOnUS-_U5UWa_FpJ5ETG6HE6Z3EA';
$createGoogleUrl = 'https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response'];
$verifyRecaptcha = curlRequest($createGoogleUrl);
$decodeGoogleResponse = json_decode($verifyRecaptcha,true);
		
if($decodeGoogleResponse['success'] == 1)
	{		
	} else {
   echo 'MF256'; die();   
  }
# Database 
$DBHostName = "localhost";
$database='avconexp_db';	
$DBDataBase = $database;
$DBUserName = "avconexp_db_user";
$DBPassword = "*UI*[E,*x60W";


$mysqli = new mysqli($DBHostName,$DBUserName,$DBPassword,$DBDataBase);



if ($mysqli -> connect_errno) {
  echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
  exit();
} 


require("class.phpmailer.php");

    $username=$_POST['name'];
	$email=$_POST['email'];
    $mobile=$_POST['phone'];
    $subject=$_POST['subject']." :".$_POST['apply_for'];
    $apply_for=$_POST['apply_for'];
	$uploadDir = 'upload/resume/';
	$uploadedFile = ''; 
            if(!empty($_FILES["resume"]["name"])){ 
                 
                // File path config 
				$string = str_replace(' ', '_', $username);	
				$random_digit=rand(0000,9999);
				$temp = explode(".", $_FILES['resume']['name']);
				$newfilename = end($temp);
				$_FILES['resume']['name']=$random_digit.'-'.$string.'.'.$temp[1];
				
                $fileName = basename($_FILES["resume"]["name"]); 
                $targetFilePath = $uploadDir . $fileName; 
                $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION); 
                 
                // Allow certain file formats 
                $allowTypes = array('pdf', 'doc', 'docx', 'jpg', 'png', 'jpeg'); 
                if(in_array($fileType, $allowTypes)){ 
                    // Upload file to the server 
                    if(move_uploaded_file($_FILES["resume"]["tmp_name"], $targetFilePath)){ 
                        $uploadedFile = $fileName; 
						$resume=$fileName;
                    }else{ 
                        $uploadStatus = 0; 
                        $response['message'] = 'Sorry, there was an error uploading your file.'; 
                    } 
                }else{ 
                    $uploadStatus = 0; 
                    $response['message'] = 'Sorry, only PDF, DOC, JPG, JPEG, & PNG files are allowed to upload.'; 
                } 
            } 
	
/*	
	if ($username == '' || $email == ''  || $message == '' ) 
	{
	echo 'error'; die(); 
	} 
   
	
if(!empty($mobile)) // phone number is not empty
{
    if(preg_match('/^\d{10}$/',$mobile)) // phone number is valid
    {
      //$mobile = '0' . $mobile;

      // your other code here
    }
    else // phone number is not valid
    {
      echo 'number invalid';
	  exit;
    }
}

$grecaptcharesponse=$_POST['g-recaptcha-response'];
	

  if ($grecaptcharesponse == '' ) 
	{
  echo 'errors'; die(); 
  } 


$sendto="info@sociolympics.in,";
*/
$ip_address=$_SERVER['REMOTE_ADDR'];
$register_date=date('Y-m-d h:i:s');             
$prepared_statement="INSERT INTO career(first_name,email,mobile,resume,subject,register_date,ip_address,apply_for) VALUES('$username','$email','$mobile','$resume','$subject','$register_date','$ip_address','$apply_for')";
$result = $mysqli -> query($prepared_statement);

$username=$_POST['name'];
				
$logo='https://www.avconexpo.com/images/logo.png';
$subject=$subject;
$contents = '<html><body>';
$contents .= '<table cellpadding="10">';		
$contents .= '<tr><td><img src="'.$logo.'" /></td></tr>';
$contents .= "<tr><td><strong>Welcome to Admin !</strong></td></tr>";
$contents .= "<tr><td>Following User -For Jobs !!!<td></tr>";
$contents .= "</table>";
$contents .= '<table cellpadding="10">';
$contents .= "<tr><td><strong>Name:</strong> </td><td>" . strip_tags($username) . "</td></tr>";
$contents .= "<tr><td><strong>Email:</strong> </td><td>" . strip_tags($email) . "</td></tr>";
$contents .= "<tr><td><strong>Mobile No:</strong> </td><td>" . strip_tags($mobile) . "</td></tr>";
$contents .= "<tr><td><strong>Apply Post:</strong> </td><td>" . strip_tags($apply_for) . "</td></tr>";
//$contents .= "<tr><td><strong>Message:</strong> </td><td>" . strip_tags($message) . "</td></tr>";
$contents .= "</table>";
$contents .= "<p><strong>Contact Request at The AVCONEXPO !!!</strong> </p>";
$contents .= "</body></html>";

$tomail_array=array();
$mail_type="N";
array_push($tomail_array,"consult@avconexpo.com");
//array_push($tomail_array,"abdullahansari70@gmail.com");
//$subject="The following course has been Reassigned";
$fromEmail= "mail@avconexpo.com";
$fromName="Admin AVCONEXPO";
	//$tomail_array=array($email);
$domain = "avconexpo.com";
$smtpHost = "mail.$domain";
$smtpUser = "mail@$domain";
 $smtpPassword = "YiTWobt2]fDU";
			
	$mail = new PHPMailer();

if( $mail_type=="S")
{
$mail->IsSMTP();              // set mailer to use SMTP
}

if( $mail_type=="N")
{
$mail->IsMail();
}
if($mail_type=="S")
{
$mail->Host = $smtpHost;  // specify main and backup server
$mail->SMTPAuth = true;     // turn on SMTP authentication
$mail->Username = $smtpUser;  // SMTP username
$mail->Password = $smtpPassword; // SMTP password
//$mail->SetLanguage( 'en', 'phpmailer/language/' );
//$mail->Priority = 1;
}

        $mail->From = $fromEmail;
	$mail->FromName = $fromName;
	
		foreach ($tomail_array as $toAddress) 
           {
	if($toAddress !=''){
		trim($toAddress);
	$mail->AddAddress($toAddress, "");
                     }      
             }
	

	$mail->IsHTML(true);               // set email format to HTML
	$mail->Subject = $subject;
	$mail->Body    = $contents;
	//$mail->AddReplyTo("umraovikas@gmail.com","");
	//$mail->AddAttachment($path);
		
	//comment
	
	if(!$mail->Send())
	{
       echo  "Message could not be sent on mailid: <font color='red'>'".$toAddress."'";
      echo "Mailer Error: " . $mail->ErrorInfo;
   exit;
	}
	$toAddress='';
//	$mail->AddAddress($toAddress, "");
	
	$mail->AddAddress='';
	$tomailarray=array();

array_push($tomailarray,$email);
	
$messagess = '<html><body>';
$messagess .= '<table cellpadding="10">';		
$messagess .= '<tr><td><img src="'.$logo.'" /></td></tr>';
$messagess .= "<tr><td><strong>Thank you for contacting us, one of our counselor  will assist you soon!</strong></td></tr>";
$messagess .= "</table>";
$messagess .= '<table cellpadding="10">';
$messagess .= "<tr><td><strong>Name:</strong> </td><td>" . strip_tags($username) . "</td></tr>";
$messagess .= "<tr><td><strong>Email:</strong> </td><td>" . strip_tags($email) . "</td></tr>";
$messagess .= "<tr><td><strong>Mobile No:</strong> </td><td>" . strip_tags($mobile) . "</td></tr>";
$messagess .= "<tr><td><strong>Apply Post:</strong> </td><td>" . strip_tags($apply_for) . "</td></tr>";
$messagess .= "</table>";
$messagess .= "<p><strong>Thank you,</strong> </p>";
$messagess .= "</body></html>";	

$subjects = "Thank you for contacting us !";
	//foreach ($tomailarray as $toAddres) 
          // {
	if($email !=''){
		trim($email);
	$mail->AddAddress($email, "");
                     }      
            
	

	$mail->IsHTML(true);               // set email format to HTML
	$mail->Subject = $subjects;
	$mail->Body    = $messagess;
	
		
	//comment
	
	if(!$mail->Send())
	{
       echo  "Message could not be sent on mailid: <font color='red'>'".$toAddress."'";
      echo "Mailer Error: " . $mail->ErrorInfo;
   exit;
	}


	
echo 'MF000'; die();


?>

