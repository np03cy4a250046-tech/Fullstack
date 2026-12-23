<?php
//$num = [1,2,3,4,5];
//echo $num;
//print_r($num);

//$student = ['name'=>'Krijal', 'age'=>18];
 //foreach($student as $key=>$value){

 	//echo "{$key}: {$value} <br>";
 //}
 	 $num = [1,2,3,4,5];
 	 $filtered_array = array_filter($num,
 		 fn($n)=>$n>3);
 	 print_r($filtered_array)
 
 ?>
