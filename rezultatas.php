<?php

class rezultatas
    {
        private int $initialValue;
        private array $sequence;
        private int $maxValue;
        private int $iterations;

        public function __construct(int $initialValue, array $sequence, int $maxValue, int $iterations)
        {
            $this->initialValue = $initialValue;
            $this->sequence = $sequence;
            $this->maxValue = $maxValue;
            $this->iterations = $iterations;
        }

        public function getInitialValue(): int
        {
            return $this->initialValue;
        }

        public function getSequence(): array
        {
            return $this->sequence;
        }

        public function getMaxValue(): int
        {
            return $this->maxValue;
        }

        public function getIterations(): int
        {
            return $this->iterations;
        }
    }
?>