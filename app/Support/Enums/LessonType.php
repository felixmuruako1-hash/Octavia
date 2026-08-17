<?php

namespace App\Support\Enums;

/**
 * prompt.md §7: lessons support Video/Text/Code/Quiz/Assignment/
 * Project/Resource. Quiz/Assignment/Project lesson types point at a row
 * in their own domain (Assessments/Assignments/Projects) via a
 * polymorphic `content` payload rather than duplicating that data here.
 */
enum LessonType: string
{
    case Video = 'video';
    case Text = 'text';
    case Code = 'code';
    case Quiz = 'quiz';
    case Assignment = 'assignment';
    case Project = 'project';
    case Resource = 'resource';

    public function icon(): string
    {
        return match ($this) {
            self::Video => 'play_circle',
            self::Text => 'article',
            self::Code => 'code',
            self::Quiz => 'quiz',
            self::Assignment => 'assignment',
            self::Project => 'deployed_code',
            self::Resource => 'attach_file',
        };
    }
}
