<?php

namespace Payabli\Types;

enum PayInSessionAchAllowedAccountTypesItem: string
{
    case Checking = "checking";
    case Savings = "savings";
}
