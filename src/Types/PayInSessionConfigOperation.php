<?php

namespace Payabli\Types;

enum PayInSessionConfigOperation: string
{
    case Pay = "pay";
    case Auth = "auth";
    case Tokenize = "tokenize";
    case Autopay = "autopay";
}
