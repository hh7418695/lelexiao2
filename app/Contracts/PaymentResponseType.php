<?php

namespace App\Contracts;

enum PaymentResponseType: string
{
    case View = 'view';
    case Redirect = 'redirect';
    case RedirectAway = 'redirect_away';
    case Html = 'html';
    case Raw = 'raw';
}
