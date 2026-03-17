<?php

namespace App\Enums;

enum NotificationChannel: string
{
    case Email = 'email';
    case Push = 'push';
    case Sms = 'sms';
    case InApp = 'in_app';
}
