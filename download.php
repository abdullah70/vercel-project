<?php
$file2 ='Architecture-Portfolio.pdf';
if (file_exists($file2) && is_readable($file2)) {
	header('Content-Type: application/pdf');
	header("Content-Disposition: attachment; filename=\"$file2\"");
	readfile($file2);
	}
  
 
?>
