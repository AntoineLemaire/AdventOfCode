<?php

class Solution extends AdventOfCode\Solution
{
    // roygbvroygbvroygbv
    private const DISTANCE_MAPPING = [
        'r' => ['r' => 6, 'v' => 5, 'b' => 4, 'g' => 3, 'y' => 2, 'o' => 1],
        'o' => ['o' => 6, 'r' => 5, 'v' => 4, 'b' => 3, 'g' => 2, 'y' => 1],
        'y' => ['y' => 6, 'o' => 5, 'r' => 4, 'v' => 3, 'b' => 2, 'g' => 1],
        'g' => ['g' => 6, 'y' => 5, 'o' => 4, 'r' => 3, 'v' => 2, 'b' => 1],
        'b' => ['b' => 6, 'g' => 5, 'y' => 4, 'o' => 3, 'r' => 2, 'v' => 1],
        'v' => ['v' => 6, 'b' => 5, 'g' => 4, 'y' => 3, 'o' => 2, 'r' => 1],
    ];

    public function first()
    {
        $input = $this->input->load();
        $data = str_split($input[0]);

        $counter = 0;
        $previousLetter = 'r';
        foreach ($data as $letter) {
            $counter += self::DISTANCE_MAPPING[$previousLetter][$letter];
            $previousLetter = $letter;
        }


        return $counter;
    }

    public function second()
    {
        $input = $this->input->load();
        $data = str_split($input[0]);


        $counter = 0;
        $previousLetter = 'r';

        while (!empty($data)) {
            foreach (self::DISTANCE_MAPPING[$previousLetter] as $letter => $distance) {
                $key = array_search($letter, $data);
                if (false !== $key) {
                    $counter += $distance;
                    unset($data[$key]);
                    $previousLetter = $letter;
                    break;
                }
            }
        }

        return $counter;
    }
}
