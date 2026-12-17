<?php

namespace Payabli\Types;

enum PayInSessionFieldRequirement: string
{
    case Required = "required";
    case Optional = "optional";
    case Hidden = "hidden";
}
