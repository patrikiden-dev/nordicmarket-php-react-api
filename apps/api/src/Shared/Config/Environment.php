<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Config;

enum Environment: string
{
    case Local = 'local';
    case Production = 'production';
}