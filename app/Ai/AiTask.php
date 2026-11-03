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
    case SermonSummary = 'sermon_summary';
    case SermonThemes = 'sermon_themes';
    case SermonQuestions = 'sermon_questions';
    case SermonWebsite = 'sermon_website';
    case SermonSocial = 'sermon_social';
    case SermonWhatsapp = 'sermon_whatsapp';
    case SermonNewsletter = 'sermon_newsletter';
    case SermonYoutube = 'sermon_youtube';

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
            self::SermonSummary => __('Summary and key points'),
            self::SermonThemes => __('Themes'),
            self::SermonQuestions => __('Small-group discussion questions'),
            self::SermonWebsite => __('Website summary'),
            self::SermonSocial => __('Social posts'),
            self::SermonWhatsapp => __('WhatsApp message'),
            self::SermonNewsletter => __('Newsletter content'),
            self::SermonYoutube => __('YouTube description'),
        };
    }

    public function sermonPackPiece(): bool
    {
        return in_array($this, self::sermonPack(), true);
    }

    public function channel(): string
    {
        return match ($this) {
            self::SermonWebsite => __('Website'),
            self::SermonSocial => __('Social'),
            self::SermonWhatsapp => __('WhatsApp'),
            self::SermonNewsletter => __('Newsletter'),
            self::SermonYoutube => __('YouTube'),
            default => __('Draft'),
        };
    }

    /**
     * Tasks offered on the assistant form. Sermon-pack pieces are created together.
     *
     * @return list<self>
     */
    public static function assistantCases(): array
    {
        return array_values(array_filter(
            self::cases(),
            fn (self $task): bool => ! $task->sermonPackPiece(),
        ));
    }

    /**
     * @return list<self>
     */
    public static function sermonPack(): array
    {
        return [
            self::SermonSummary,
            self::SermonThemes,
            self::SermonQuestions,
            self::SermonWebsite,
            self::SermonSocial,
            self::SermonWhatsapp,
            self::SermonNewsletter,
            self::SermonYoutube,
        ];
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
