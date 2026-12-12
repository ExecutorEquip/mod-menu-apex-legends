<?php
declare(strict_types=1);

final class Cfg_Mod
{
    public const BUILD = 'ym2d-33a720';
    private const SCORES = ["core" => 7, "utils" => 5, "misc" => 3];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// zb6z-317b
# kga842
