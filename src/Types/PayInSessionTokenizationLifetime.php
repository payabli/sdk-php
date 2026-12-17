<?php

namespace Payabli\Types;

enum PayInSessionTokenizationLifetime: string
{
    case Temporary = "temporary";
    case Permanent = "permanent";
}
