<?php 
$file = 'Introduction-Avconexop.pdf';
if (file_exists($file) && is_readable($file)) {
	header('Content-Type: application/pdf');
	header("Content-Disposition: attachment; filename=\"$file\"");
	readfile($file);
	}
	
?>
