# CoMiC AI assistant

The assistant helps a church communication team prepare drafts. It does not publish anything.

Every result is labelled **AI-generated**, stored as a content item in the **Draft** stage, and written to `ai_usage_logs`. A person still moves that draft through review, approval, and scheduling. The scheduler and the manual publish action both refuse an AI-generated item until `human_approved_at` is set, which happens when a person approves it onto the schedule. Theological, pastoral, public, and crisis wording stays in that human review path.

## Turning it on

The page at `/portal/communication/ai` returns 404 until `AI_ASSISTANT_ENABLED=true`. Callers also need the `ai.use` permission (`App\Comic\Access\ComicPermission`). That permission is on Super Administrator, CoMiC Administrator, Church Administrator, and Communication Team Member.

`AI_DRIVER` selects the provider:

| Value | Behaviour |
| --- | --- |
| `null` (default) | No request is sent. The assistant reports that AI is turned off. |
| `fake` | Used by the test suite. Returns a short draft and does not call a network. |
| `openai` | HTTP driver for any OpenAI-compatible chat completions endpoint. |

The OpenAI-compatible driver reads `OPENAI_API_KEY`, `OPENAI_BASE_URL`, `OPENAI_MODEL`, and `OPENAI_TIMEOUT` from the environment. Keys are never stored in code. If the key or URL is empty, the driver stays disabled.

## What it can draft

- Content draft from notes
- Sermon summary from pasted transcript or notes
- Sermon text turned into social posts
- Four-week content calendar
- Translation
- Readability revision
- Report summary
- Strategy suggestions
- Performance analysis from the church's own totals
- Audience analysis from the church's own totals

## Notice

AI assists communication. It is not a theological authority. Every AI result is a draft, and a person reviews and approves it before it can be published. That rule covers theological, pastoral, public, and crisis wording.

## Sermon repurposing

A sermon pack starts from a pasted transcript or from an audio file. Audio accepts `mp3`, `m4a`, and `wav`, up to `SERMON_AUDIO_MAX_KB` (20 MB by default). The file is stored on the private `sermons` disk and is downloaded only through `/portal/communication/ai/sermons/{pack}/audio` after an `ai.use` and church-scope check. It is not on the public disk.

Speech-to-text is a separate driver from the writing driver:

| `SPEECH_DRIVER` | Behaviour |
| --- | --- |
| `null` (default) | No audio is sent. The pack is not created from audio. A pasted transcript can still be used. |
| `fake` | Used by the test suite. Returns a short transcript and does not call a network. |
| `openai` | HTTP driver for an OpenAI-compatible Whisper endpoint (`/audio/transcriptions`). |

The speech driver reads `SPEECH_API_KEY` (falling back to `OPENAI_API_KEY`), `SPEECH_BASE_URL` (falling back to `OPENAI_BASE_URL`), `SPEECH_MODEL` (default `whisper-1`), and `SPEECH_TIMEOUT`. Keys stay in the environment.

From that transcript the assistant writes eight drafts in one sermon pack:

- summary and key points
- themes
- small-group discussion questions
- a short website summary
- several social posts
- a WhatsApp message
- newsletter content
- a YouTube description

Each draft is its own content item, labelled **AI-generated**, linked by `sermon_pack_id`, and left in **Draft**. The scheduler and the manual publish action still refuse it until a person approves it onto the schedule (`human_approved_at`). The single-task sermon summary and sermon-to-social actions on the assistant form remain available as well.

## Audience analysis

Audience analysis at `/portal/communication/audience` uses aggregated church data only. A church defines broad groups such as youth, young adults, parents, or seniors. It then records, for a channel, content type, and optional campaign, the totals for reach, engagement, and clicks. Those rows live in `audience_observations`. Published `content_metrics` for the same church are included in the same totals. There is no field for a person's name, email, phone, or member id, and another church's rows are not included.

Suggestions are rules-based and do not require AI:

- the channel with the highest engagement as a share of reach, and the content type that led there
- for a group whose strongest channel is Instagram, TikTok, or YouTube, a short-form video suggestion when the group is youth or young adults
- for parents whose strongest channel is WhatsApp or Facebook, a practical-updates suggestion
- a campaign whose response is above the church's own average, with the channel and content type to repeat

If the AI assistant is enabled and the caller has `ai.use`, the page can also ask for one extra draft. That request sends the same aggregated totals and is saved as an **AI-generated** draft. Turning the writing driver off leaves the rules on the page and does not create a draft.

Performance analysis on the assistant form still uses the church's `content_metrics` totals and refuses a church outside the caller's scope.

## Usage log

Each successful draft writes one `ai_usage_logs` row: the user, optional church, content item, task, driver name, the `AI-generated` label, and short excerpts of the input and output. The log is the record that a request was made. It is not a publishing record.
