<?php

namespace App\Support\Enums;

enum QuizQuestionType: string
{
    case MultipleChoice = 'multiple_choice';
    case MultipleSelect = 'multiple_select';
    case TrueFalse = 'true_false';
    case Code = 'code';
    case ShortAnswer = 'short_answer';

    /**
     * Objective types are graded synchronously by exact option-id match.
     * Code/short-answer need a human (or, later, an automated grader) and
     * stay unscored until reviewed.
     */
    public function isAutoGradable(): bool
    {
        return in_array($this, [self::MultipleChoice, self::MultipleSelect, self::TrueFalse]);
    }
}
