<?php 
try{
$connect=mysqli_connect("localhost","root","","omar");

}catch(Exception $e){

echo $e->getMessage();
}


?>