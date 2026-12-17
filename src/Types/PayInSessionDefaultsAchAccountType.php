<?php

namespace Payabli\Types;

enum PayInSessionDefaultsAchAccountType: string
{
    case Checking = "checking";
    case Savings = "savings";
}
