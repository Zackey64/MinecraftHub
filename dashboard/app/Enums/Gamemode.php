<?php

namespace App\Enums;

enum Gamemode: string
{
    case Survival = 'survival';
    case Creative = 'creative';
    case Adventure = 'adventure';
    case Spectator = 'spectator';
}
