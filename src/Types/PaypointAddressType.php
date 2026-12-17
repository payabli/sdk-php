<?php

namespace Payabli\Types;

enum PaypointAddressType: string
{
    case Physical = "physical";
    case Billing = "billing";
    case Mailing = "mailing";
    case Shipping = "shipping";
    case Remittance = "remittance";
}
