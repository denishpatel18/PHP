<?php

//The if...elseif...else statement executes
//  different blocks of code for more than two conditions.  


$marks = 50;

if($marks >= 90){
    echo "Grade : A";
}elseif($marks >= 75){
    echo "Grade : B";
}elseif($marks >= 50){
    echo "You have Passed";
}else{
    echo "You have been Failed";
}
