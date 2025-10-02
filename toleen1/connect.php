<?php

$host="localhost";
$dbuser="root";
$dbpass="";
$dbname="toleen";



//mysqli

@$con=mysqli_connect($host,$dbuser,$dbpass,$dbname);

if(!$con){
    
    echo 'nooo connect';
    
}





//pdo