<?php

namespace App\Enums;

enum FeedbackStatusEnum: string
{
    case NEW = 'new';

    case PUBLISHED = 'published';

    case REJECTED = 'rejected';
}
