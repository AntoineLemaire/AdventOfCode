<?php

class Solution extends AdventOfCode\Solution
{
    private const COLORS = ['r', 'o', 'y', 'g', 'b', 'v'];

    public function first()
    {
        $input = $this->input->load();


        $counter = 0;
        foreach ($input as $line) {
            dump('Line: ' . $line);
            $i = 1;
            if (empty($line)) {
                continue;
            }
            $minimal = $this->findMinimalPattern(0, $line);
            dump($minimal);
        }

        return $counter;
    }

    /**
     * ??rv
     */
    private function findMinimalPattern(int $index, string $line): ?string
    {
        $character = $line[$index] ?? null;
        if ($character === null) {
            return null;
        }

        if ('?' === $character) {
            $minimalCounterForColor = null;
            foreach (self::COLORS as $color) {
                $newLine =  $line;
                $newLine[$index] = $color;
                dump('?New line: ' . $newLine);

                $pattern = substr($newLine, 0, $index + 1);
                if ($this->isPatternMatchLine($pattern, $newLine)) {
                    $counter = $index + 1;
                } else {
                    return $this->findMinimalPattern($index + 1, $newLine);
                }
            }
        } else {
            $newLine =  $line;
            $newLine[$index] = $character;
            $pattern = substr($newLine, 0, $index + 1);
            if ($this->isPatternMatchLine($pattern, $newLine)) {
                return $index + 1;
            } else {
                return $this->findMinimalPattern($index + 1, $newLine);
            }
        }
        return null;
    }

    public function second()
    {
        $input = $this->input->load();

        throw new AdventOfCode\Exception\NotImplementedException();
    }

    // rgbrgbrgbrgb
    // rgbrgbrgbr
    private function isPatternMatchLine(string $pattern, string $line): bool
    {
        dump('Is pattern match line? Pattern: ' . $pattern . ' Line: ' . $line);
        for ($i = 0; $i < strlen($line); ++$i) {
            if ($line[$i] !== '?' && $line[$i] !== $pattern[$i % strlen($pattern)]) {
                return false;
            }
        }

        return true;
    }
}
