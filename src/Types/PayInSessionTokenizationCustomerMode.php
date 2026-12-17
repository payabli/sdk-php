<?php

namespace Payabli\Types;

enum PayInSessionTokenizationCustomerMode: string
{
    case Anonymous = "anonymous";
    case Customer = "customer";
}
