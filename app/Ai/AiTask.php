<?php

namespace App\Ai;

enum AiTask: string
{
    case DraftContent = 'draft_content';
    case SummarizeSermon = 'summarize_sermon';
    case SermonToSocial = 'sermon_to_social';
    case ContentCalendar = 'content_calendar';
    case Translate = 'translate';
    case ImproveReadability = 'improve_readability';
    case SummarizeReport = 'summarize_report';
    case SuggestStrategy = 'suggest_strategy';
    case AnalyzePerformance = 'analyze_performance';
    case AnalyzeAudience = 'analyze_audience';

    public function label(): string
    {
        return match ($this) {
            self::DraftContent => __('Content draft'),
            self::SummarizeSermon => __('Sermon summary'),
            self::SermonToSocial => __('Sermon social posts'),
            self::ContentCalendar => __('Content calendar'),
            self::Translate => __('Translation'),
            self::ImproveReadability => __('Readability revision'),
            self::SummarizeReport => __('Report summary'),
            self::SuggestStrategy => __('Strategy suggestion'),
            self::AnalyzePerformance => __('Performance analysis'),
            self::AnalyzeAudience => __('Audience analysis'),
        };
    }

    public function needsChurchAggregates(): bool
    {
        return $this === self::AnalyzePerformance || $this === self::AnalyzeAudience;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
