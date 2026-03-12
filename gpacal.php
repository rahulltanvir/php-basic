<?php 
    // $marks = 98;
// logical && Oparetor
    // if($marks >=80 && $marks<=100){
    //     echo " A+";
    // }elseif($marks >=70 && $marks<=79){
    //     echo "A";
    // }elseif($marks >=60 && $marks<=69){
    //     echo "A-";
    // }elseif($marks >=50 && $marks <=59){
    //     echo "B";
    // }elseif($marks >=40 && $marks<=49){
    //     echo "C";
    // }elseif($marks >=33 && $marks <=39){
    //     echo "D";
    // }elseif($marks>=0 && $marks<=32){
    //     echo "F";
    // }else{
    //     echo "No Data";
    // }

    // switch case make gpa calculator
    // $marks = 999;
    // switch($marks){
    //     case($marks >=80 && $marks<=100):
    //         echo "A+";
    //         break;
    //     case($marks >=70 && $marks <=79):
    //         echo "A";
    //         break;
    //     case($marks>=60 && $marks<=69):
    //         echo "A-";
    //         break;
    //     case($marks>=50 && $marks<=59):
    //         echo "B";
    //         break;
    //     case($marks>=40 && $marks<=49):
    //         echo "C";
    //         break;
    //     case($marks >=33 && $marks<=39):
    //         echo "D";
    //         break;
    //     case($marks>=0 && $marks<=32):
    //         echo "F";
    //         break;
    //     default:
    //     echo "no Data";
    // }


    // gpa calculator
    // $marks =90;

    // if($marks >=80 && $marks<=100){
    //     echo "A+";
    // }elseif($marks>=70 && $marks<=79){
    //     echo "A";
    // }elseif($marks>=60 && $marks<=69){
    //     echo "A-";
    // }elseif($marks>=50 && $marks<=59){
    //     echo "B";
    // }elseif($marks >=40 && $marks<=49){
    //     echo "C";
    // }elseif($marks >=33 && $marks<=39){
    //     echo "D";
    // }elseif($marks>=0 && $marks<=32){
    //     echo "F";
    // }else{
    //     echo "No Data";
    // }


    $marks =40;
    switch($marks){
        case($marks>=80 && $marks<=100):
            echo "A+";
            break;
        case($marks>=70 && $marks<=79):
            echo "A";
            break;
        case($marks>=60 && $marks<=69):
            echo "A-";
            break;
        case($marks>=50 && $marks<=59):
            echo "B";
            break;
        case($marks>=40 && $marks<=49):
            echo "C";
            break;
        case($marks>=33 && $marks<=39):
            echo "D";
            break;
        case($marks>=0 && $marks<=32):
            echo "F";
            break;
            default:
            echo "No Data";
    }
?>