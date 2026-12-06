<?php

class Solution extends AdventOfCode\Solution
{
    public function first()
    {
        $input = $this->input->load();
        array_walk($input, function (&$line) {
            $line = str_split($line);
        });

        $counter = 0;
        foreach ($input as $row => $line) {
            foreach ($line as $col => $value) {
                if ('#' === $value) {
                    // Tree
                    $distanceFromEnd = count($line) - $col - 1;

                    for ($i = 1; $i <= $distanceFromEnd; ++$i) {
                        if (
                            // Check if there is a tree in top right
                            isset($input[$row][$col + $i]) && '#' === $input[$row][$col + $i]
                            // Check if there is a tree in bottom left
                            && isset($input[$row + $i][$col]) && '#' === $input[$row + $i][$col]
                            // Check if there is a tree in bottom right
                            && isset($input[$row + $i][$col + $i]) && '#' === $input[$row + $i][$col + $i]
                        ) {
                            ++$counter;
                        }
                    }
                }
            }
        }

        return $counter;
    }

    public function second()
    {
        $input = $this->input->load();
        array_walk($input, function (&$line) {
            $line = str_split($line);
        });

        $squares = [];
        $counter = 0;
        $trees = [];
        foreach ($input as $row => $line) {
            foreach ($line as $col => $value) {
                if ('#' === $value) {
                    $trees[] = [$row, $col];
                }
            }
        }
        foreach ($trees as $treeIndex => $tree) {
            [$treeY, $treeX] = $tree;
            for ($i = 0; $i < count($trees); ++$i) {
                $otherTree = $trees[$i];

                if ($otherTree === $tree) {
                    continue;
                }
                [$otherTreeY, $otherTreeX] = $otherTree;

                $factorX = $otherTreeX - $treeX;
                $factorY = $otherTreeY - $treeY;

                if ($factorX < 0) {
                    $factorX = $otherTreeY - $treeY;
                    $factorY = -($otherTreeX - $treeX);
                }

                if (
                    // Check if there is a tree in top right
                    isset($input[$treeY + $factorY][$treeX + $factorX]) && '#' === $input[$treeY + $factorY][$treeX + $factorX]
                    // Check if there is a tree in bottom left
                    && isset($input[$treeY + $factorY + $factorX][$treeX + $factorX - $factorY]) && '#' === $input[$treeY + $factorY + $factorX][$treeX + $factorX - $factorY]
                    // Check if there is a tree in bottom right
                    && isset($input[$treeY + $factorX][$treeX - $factorY]) && '#' === $input[$treeY + $factorX][$treeX - $factorY]
                ) {
                    $square = [
                        [$treeX, $treeY],
                        [$treeX + $factorX, $treeY + $factorY],
                        [$treeX + $factorX - $factorY, $treeY + $factorY + $factorX],
                        [$treeX - $factorY, $treeY + $factorX],
                    ];
                    usort($square, function ($a, $b) {
                        return $a[0] <=> $b[0] ?: $a[1] <=> $b[1];
                    });
                    if (!in_array($square, $squares)) {
                        $squares[] = $square;
                        ++$counter;
                    }
                }
            }
        }

        return $counter;
    }
}
