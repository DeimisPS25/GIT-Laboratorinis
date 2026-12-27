<?php

require_once 'rezultatas.php';

class skaiciuotuvas
    {
        private int $initialValue = 0;

        public function setInitialValue(int $number): bool
        {
            if ($number <= 0) {
                echo "<p style='color:red;'>Klaida: pradine reiksme turi buti teigiamas sveikasis skaicius ($number).</p>";
                return false;
            }

            $this->initialValue = $number;
            return true;
        }

        public function calculate(): ?rezultatas
        {
            if ($this->initialValue <= 0) {
                return null;
            }

            $current = $this->initialValue;
            $sequence = [$current];
            $maxValue = $current;
            $iterations = 0;

            while ($current != 1) {
                if ($current % 2 != 0) {
                    $current = $current * 3 + 1;
                } else {
                    $current = (int)($current / 2);
                }

                $sequence[] = $current;

                if ($current > $maxValue) {
                    $maxValue = $current;
                }

                $iterations++;
            }

            return new rezultatas($this->initialValue, $sequence, $maxValue, $iterations);
        }
    }
    ?>