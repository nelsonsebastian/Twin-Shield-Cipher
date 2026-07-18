


<?php

//$File1=$_REQUEST['st'];
//$File2=$_REQUEST['k'];

//header("Content-Disposition: attachment; filename=\"" . basename($File) . "\"");
//header("Content-Type: application/octet-stream");
//header("Content-Length: " . filesize($File));
//header("Connection: close");



$File1 = $_REQUEST['st']; // This is the first file's name or path
$File2 = $_REQUEST['k'];  // This is the second file's name or path

// Set headers for File1 download
header("Content-Disposition: attachment; filename=\"" . basename($File1) . "\"");
header("Content-Type: application/octet-stream");
header("Content-Length: " . filesize($File1));
header("Connection: close");

// Output the File1 contents
readfile($File1);

// Set headers for File2 download
header("Content-Disposition: attachment; filename=\"" . basename($File2) . "\"");
header("Content-Type: application/octet-stream");
header("Content-Length: " . filesize($File2));
header("Connection: close");

// Output the File2 contents
readfile($File2);



?>