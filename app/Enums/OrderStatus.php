<?php
namespace App\Enums;
enum OrderStatus: string
{
    case PENDING = 'pending';
    case AWAITING_PAYMENT = 'awaiting_payment';
    case PROCESSING = 'processing';
    case IN_PROGRESS = 'in_progress';
    case COMPLETED = 'completed';
    case PARTIAL = 'partial';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';
    case FAILED = 'failed';
}
