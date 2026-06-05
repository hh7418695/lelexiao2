<?php

namespace App\Contracts;

enum NotifyResult: string
{
    case success = 'success';
    case fail = 'fail';
    case error = 'error';
    case ok = 'ok';
}
