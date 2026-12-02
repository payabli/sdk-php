<?php

namespace Payabli\Types;

enum DeviceOrderStatus: string
{
    case Placed = "Placed";
    case Paid = "Paid";
    case Initiated = "Initiated";
    case Dispatched = "Dispatched";
    case Delivered = "Delivered";
    case Canceled = "Canceled";
}
