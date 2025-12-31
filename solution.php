<?php

/*------------------- Question 1 -------------------*/

    $student_name = "Jimy";
    $score = 114;
    $attendance = 15;
    $behavior = -4;

    // Print student name and scores
    echo "Name is {$student_name}<br>Score = {$score}<br>Attendance percentage = {$attendance}<br>Behavior score = {$behavior}";
    echo "<hr>";

    // Validate Score
    if ($score<0 || $attendance<0 || $attendance>100 || $behavior<1 || $behavior>5){
        echo "Invalid entries<br>";
    }

    // Pass / Fail and Letter grade (if passed)
    if ($score>=50 && $attendance>=75){
        echo "{$student_name} has PASSED<br>";
        if ($score >= 90 && $score <= 100){
            echo "Grade: A<br>";
        }
        if ($score >= 80 && $score < 90){
            echo "Grade: B<br>";
        }
        if ($score >= 70 && $score < 80){
            echo "Grade: C<br>";
        }
        if ($score >= 60 && $score < 70){
            echo "Grade: D<br>";
        }
        if ($score >= 50 && $score < 60){
            echo "Grade: E<br>";
        }
    } else {
        echo "{$student_name} has FAILED<br>";
    }

    // Behavior Evaluation
    switch ($behavior){
        case 5:
            echo "Excellent behavior<br>";
            break;
        case 4:
            echo "Good behavior<br>";
            break;
        case 3:
            echo "Average behavior<br>";
            break;
        case 2:
            echo "Weak behavior<br>";
            break;
        case 1:
            echo "Bad behavior<br>";
            break;
        default:
            echo "Invalid score, please enter a valid score (1-5).<br>";
            break;
    }

    // Behavior Evaluation
    if ($score>=80 && $score<=100 && $attendance>=75  && $behavior>=3){
        echo "Commendation awarded";
    } elseif($score>=50 && $score<=100 && $behavior<=2){
        echo "Warning issued";
    } elseif($score<50 && $attendance<50){
        echo "Disciplinary notice";
    } else{
        echo "No special action";
    }

/*------------------- Question 2 -------------------*/

    // 1)  
    $c = 1;
    $c1 = 10;
    echo "c1 = {$c1}<br>";
    while ($c<=$c1){
        echo $c++.",";
    }

    echo "<hr>";

    // 2)
    $c2 = 15;
    echo "c2 = {$c2}<br>";
    Do{echo $c2--."-";}
    while ($c2>=1);

    echo "<hr>";

    // 3)
    $c3 = 5;
    echo "c3 = {$c3}<br>";
    for ($counter=1; $counter<=10; $counter++){
        echo "{$c3}x{$counter} = ".$c3*$counter."<br>";
    }

    echo "<hr>";

    // 4)
    $languages = ["HTML", "CSS", "JS"];

    foreach ($languages as $indice => $val) {
        echo "{$indice} -> {$val}<br>";
    }

    echo "<hr>";

    // 5)
    foreach ($languages as $val) {
        echo "{$val}<br>";
    }
?>