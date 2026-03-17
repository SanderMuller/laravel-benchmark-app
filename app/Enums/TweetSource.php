<?php

namespace App\Enums;

enum TweetSource: string
{
    case Web = 'web';
    case Ios = 'ios';
    case Android = 'android';
    case Api = 'api';
    case Import = 'import';
    case ThirdParty = 'third_party';
}
