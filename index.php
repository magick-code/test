<?php
class Person{
	private $current_year;
	
	function __construct(){
	$this->current_year=date('Y');
	}
	function get_age($birth_year){
	return $this->current_year - $birth_year;
	}
}

$Pavlos = new Person();
$age = $Pavlos->get_age(1977);

echo $age;

echo "<br>";

$Michalis = new Person();
$age = $Michalis->get_age(2006);

echo $age;


?>