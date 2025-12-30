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

    if ($score>=50 && $attendance_percentage>=75){
        echo "Student passes";
        if ($score >= 90 && $score <= 100){
            echo "Grade A";
        }
        if ($score >= 80 && $score < 90){
            echo "Grade B";
        }
        if ($score >= 70 && $score < 80){
            echo "Grade C";
        }
        if ($score >= 60 && $score < 70){
            echo "Grade D";
        }
        if ($score >= 50 && $score < 60){
            echo "Grade E";
        }
    } else {
        echo "Student fails";
    }

?>