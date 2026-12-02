<?php

namespace Payabli\Types;

enum DeviceOrderPaymentStatus: string
{
    case Pending = "Pending";
    case Paid = "Paid";
    case Voided = "Voided";
    case Refunded = "Refunded";
}
