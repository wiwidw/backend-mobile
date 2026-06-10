<?php

namespace App\Enums;

enum WithdrawalStatus: string
{
    case PENDING    = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED  = 'completed';
    case REJECTED   = 'rejected';
}
