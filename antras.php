<?php
require_once 'skaiciuotuvas.php';
require_once 'spausdinimas.php';

    $skaiciuotuvas = new skaiciuotuvas();
    $spausdinimas = new spausdinimas();

    $testavimas = [25, 7, 12];

    foreach ($testavimas as $value) {
        if ($skaiciuotuvas->setInitialValue($value)) {
            $result = $skaiciuotuvas->calculate();
            if ($result !== null) {
                $spausdinimas->print($result);
            }
        }
    }
?>