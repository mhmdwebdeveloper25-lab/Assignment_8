<?php

    $student_name;
    $score;
    $attendance_percentage;
    $behavior;

    if ($score<0 || 
        $attendance_percentage<0 || 
        $attendance_percentage>100 || 
        $behavior<1 || 
        $behavior>5){
        echo "Invalid entries";
    }

?>