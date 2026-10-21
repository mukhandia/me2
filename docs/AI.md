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

## Sermon summarization

Sermon summarization does not take an audio or video file. A person pastes the transcript or their notes into the assistant and chooses **Sermon summary**.

The prompt tells the provider to:

- summarize only the pasted text
- keep scripture references that already appear in that text
- list the main points
- leave application for the preacher to confirm
- treat the result as a draft, not a recording and not a theological ruling

The saved body starts with the label `AI-generated` and ends with a reminder that a person must review it. The same pasted text can be sent through **Sermon social posts**, which asks for three short posts and forbids claims that are not in the source.

Nothing in this path is published. The draft sits in the content workflow until a person with review and approval permissions accepts it.

## Audience and performance analysis

**Performance analysis** and **Audience analysis** require a church. The assistant refuses the request when no church is chosen, and it refuses a church outside the caller's scope.

The numbers sent to the provider are aggregated from `content_metrics` for that church only: for each channel, the sums of reach, engagement, and clicks. The prompt says to comment on those totals, not to infer private identities, and not to guess demographics that are not in the numbers. If the church has no recorded metrics, the prompt says so.

Those totals are the same figures the church dashboard shows on the **Communication performance** widget once metrics exist. Manual entry and the import payload share one shape (`provider`, `external_id`, `channel`, period, and the three counts) so a later analytics import can fill the same table. No external analytics provider is connected.

## Usage log

Each successful draft writes one `ai_usage_logs` row: the user, optional church, content item, task, driver name, the `AI-generated` label, and short excerpts of the input and output. The log is the record that a request was made. It is not a publishing record.
