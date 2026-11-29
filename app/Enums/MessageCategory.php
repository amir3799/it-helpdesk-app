<?php

namespace App\Enums;

enum MessageCategory: string
{
    case Public = 'public';
    case Internal = 'internal';
}
