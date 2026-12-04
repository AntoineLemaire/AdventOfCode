<?php

class Solution extends AdventOfCode\Solution
{
	public function first()
	{
		$input = $this->input->load();

        $data = [];
        foreach ($input as $line) {
            if (!isset($data[$line])) {
                $data[$line] = 0;
            }
            $data[$line]++;
        }
        asort($data);
        $keys = array_keys($data);

        return array_pop($keys) * array_pop($keys) * array_pop($keys);
	}


	public function second()
	{
        $input = $this->input->load();

        $data = [];
        foreach ($input as $line) {
            if (!isset($data[$line])) {
                $data[$line] = 0;
            }
            $data[$line]++;
        }
        asort($data);
        $keys = array_keys($data);

        return array_shift($keys) * array_shift($keys) * array_shift($keys);
	}
}
