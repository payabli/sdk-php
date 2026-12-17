<?php

namespace Payabli\Types;

enum PayInSessionConfigMethodsItem: string
{
    case Card = "card";
    case Ach = "ach";
    case Check = "check";
    case Applepay = "applepay";
    case Googlepay = "googlepay";
}
