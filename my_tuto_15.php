<?php 

	//include('ninjass.php');	
	//require('ninjass.php');
    
    require 'ninjas.php';
	include 'ninjas.php';	

	echo 'end of php';



?>

<?php
    $ninjas = ['shaun', 'ryu', 'yoshi'];
    echo $ninjas[1] . '<br./>';
?>

<!DOCTYPE html>
<html>
<head>
	<title>PHP Tutorials</title>
</head>
<body>

	<?php include('content.php'); ?>
	<?php include('content.php'); ?>
    <?php include('content.php'); ?>

    <div>
    <h1><?php echo 'some content!!!!' ?></h1>
</div>

</body>
</html>

