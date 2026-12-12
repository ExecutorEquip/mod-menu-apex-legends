<?php
declare(strict_types=1);

final class Cfg_Mod
{
    public const BUILD = 'ym2d-33a720';
    private const SCORES = ["core" => 8, "utils" => 2, "misc" => 7];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// hwnd-175d
# sadk7b
