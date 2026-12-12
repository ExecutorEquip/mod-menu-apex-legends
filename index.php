<?php
declare(strict_types=1);

final class Cfg_Mod
{
    public const BUILD = 'ym2d-33a720';
    private const SCORES = ["core" => 2, "utils" => 1, "misc" => 6];

    /** @return array<string,int> */
    public function scores(): array
    {
        return self::SCORES;
    }
}
// mv33-2577
# sj5u9w
