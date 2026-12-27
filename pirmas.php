<?php
    $a=25;
    $m=$a;
    $iter=0;
        print("Pradine reiksme = ".$a."<br>");
        while($a != 1){
            if(($a%2)>0){
                $a=$a*3+1;
            } else {
                $a=$a/2;
            }
        print($a."<br>");

            if ($a > $m) {
            $m=$a;
        }
        $iter++;
        }

        print("<br>"."max =".$m);
        print("<br>"."iteracijos =".$iter);
?>