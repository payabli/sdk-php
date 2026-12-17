<?php

namespace Payabli\Types;

enum PaypointAddressSetResponseLocationSource: string
{
    case Paypoint = "paypoint";
    case Business = "business";
}
