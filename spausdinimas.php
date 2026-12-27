<?php

require_once 'rezultatas.php';

class spausdinimas
    {
        public function print(rezultatas $result): void
        {
            echo "<strong>Pradine reiksme = " . $result->getInitialValue() . "</strong><br>";

            foreach ($result->getSequence() as $key => $val) {
                if ($key === 0) continue;
                echo $val . "<br>";
            }

            echo "<br>max = " . $result->getMaxValue();
            echo "<br>iteracijos = " . $result->getIterations();
            echo "<br><br>";
        }
    }
?>