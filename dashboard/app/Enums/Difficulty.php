<?php

namespace App\Enums;

enum Difficulty: string
{
    case Peaceful = 'peaceful';
    case Easy = 'easy';
    case Normal = 'normal';
    case Hard = 'hard';
}
