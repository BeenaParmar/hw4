<?php
$conn = new mysqli('localhost', 'root','','hw4_db');
if(!$conn){
    echo'Database Not Connected';
}
?>