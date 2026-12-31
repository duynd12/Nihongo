<?php

declare(strict_types=1);

namespace App\Domain\Exercise\Enums;

/**
 * The eight question types. Each one is graded by exactly one grader family:
 * choice (pick an option), text (type an answer) or order (arrange tokens).
 */
enum QuestionType: string
{
    case MultipleChoice = 'multiple_choice';
    case FillBlank = 'fill_blank';
    case ParticleSelect = 'particle_select';
    case Conjugation = 'conjugation';
    case SentenceOrder = 'sentence_order';
    case ErrorIdentification = 'error_identification';
    case Translation = 'translation';
    case GrammarComparison = 'grammar_comparison';

    public function label(): string
    {
        return match ($this) {
            self::MultipleChoice => 'Chọn đáp án đúng',
            self::FillBlank => 'Điền vào chỗ trống',
            self::ParticleSelect => 'Chọn trợ từ',
            self::Conjugation => 'Chia động từ',
            self::SentenceOrder => 'Sắp xếp câu',
            self::ErrorIdentification => 'Tìm chỗ sai',
            self::Translation => 'Dịch câu',
            self::GrammarComparison => 'Chọn mẫu ngữ pháp phù hợp',
        };
    }

    public function answerMode(): AnswerMode
    {
        return match ($this) {
            self::MultipleChoice, self::ParticleSelect, self::ErrorIdentification, self::GrammarComparison => AnswerMode::Choice,
            self::FillBlank, self::Conjugation, self::Translation => AnswerMode::Text,
            self::SentenceOrder => AnswerMode::Order,
        };
    }
}
