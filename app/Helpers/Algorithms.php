<?php

namespace App\Helpers;

class Algorithms
{
    public static function lengthOfLongestSubstring($s)
    {
        $map = [];
        $left = 0;
        $maxLen = 0;

        for ($right = 0; $right < strlen($s); $right++) {

            $char = $s[$right];

            if (isset($map[$char]) && $map[$char] >= $left) {
                $left = $map[$char] + 1;
            }

            $map[$char] = $right;

            $maxLen = max($maxLen, $right - $left + 1);
        }

        return $maxLen;
    }

    public static function groupAnagrams($strs)
    {
        $map = [];

        foreach ($strs as $word) {

            $keyArray = str_split($word);
            sort($keyArray);
            $key = implode('', $keyArray);

            $map[$key][] = $word;
        }

        return array_values($map);
    }
}
