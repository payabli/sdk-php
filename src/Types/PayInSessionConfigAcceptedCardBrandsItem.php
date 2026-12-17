<?php

namespace Payabli\Types;

enum PayInSessionConfigAcceptedCardBrandsItem: string
{
    case Visa = "Visa";
    case Mastercard = "Mastercard";
    case Amex = "Amex";
    case Discover = "Discover";
    case Jcb = "Jcb";
    case Diners = "Diners";
}
