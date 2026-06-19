<?php

namespace App\Enums;

enum PostStatus:string
{
    case PENDING = 'pending';
    case ACTIVE = 'published';
    case DRAFT = 'draft';
    case NEW = 'new';
}

