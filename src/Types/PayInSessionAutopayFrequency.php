<?php

namespace Payabli\Types;

enum PayInSessionAutopayFrequency: string
{
    case Weekly = "weekly";
    case Every2Weeks = "every2weeks";
    case Monthly = "monthly";
    case Every3Months = "every3months";
    case Every6Months = "every6months";
    case Annually = "annually";
}
