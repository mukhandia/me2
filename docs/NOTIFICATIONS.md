# CoMiC notifications

Other modules call `App\Notifications\Comic\ComicNotifier`. Do not invent a second notification stack.

Channels:

- `mail` — email, on by default
- `database` — in-platform inbox at `GET /comic/notifications`, on by default
- SMS — `App\Notifications\Channels\SmsChannel`, off unless `COMIC_SMS_ENABLED=true`. Extra charges apply. The driver is a stub with no gateway.
- WhatsApp — `App\Notifications\Channels\WhatsappChannel`, off unless `COMIC_WHATSAPP_ENABLED=true`. Extra charges apply. The driver is a stub with no gateway.

A person turns email and in-platform messages on or off per type at `GET /comic/notifications/settings`. Missing preference rows mean email and in-platform are on, and SMS and WhatsApp are off. A stored SMS or WhatsApp opt-in still does nothing while that config flag is false.

## Call this

```php
app(\App\Notifications\Comic\ComicNotifier::class)->assessmentReminder(
    $user, // or a collection of users
    'Assessment reminder',
    'Your communication assessment is still open.',
    route('portal.church.comic.assessments'),
    ['church' => $church->name],
);
```

Methods, all with the same signature `(User|iterable $recipients, string $title, string $body, ?string $url = null, array $placeholders = [])`:

| Method | Class | When to call |
| --- | --- | --- |
| `assessmentReminder` | `AssessmentReminderNotification` | An assessment is due or unfinished |
| `trainingRegistration` | `TrainingRegistrationNotification` | Someone registers for a course. The learning centre already calls this. |
| `courseDeadline` | `CourseDeadlineNotification` | A course or assignment deadline is near. `notifications:course-deadlines` sends assignment reminders inside the configured window and records `notification_deliveries` so the same assignment is sent once. |
| `certification` | `CertificationNotification` | A certificate is issued. The learning centre already calls this. |
| `interventionMilestone` | `InterventionMilestoneNotification` | An intervention status changes or a review date arrives. Pass `status` and `review_date` in `$placeholders` when you have them. |
| `mentorAppointment` | `MentorAppointmentNotification` | A mentorship session is booked, moved, or cancelled. |
| `event` | `EventNotification` | An event is published or a person registers. |
| `announce` | `SystemAnnouncementNotification` | An administrator broadcast. The template screen also sends these. |

You can also `$user->notify(new AssessmentReminderNotification($title, $body, $url, $placeholders))`. `via()` still honours that person's settings.

## Templates

Administrators with `platform.manage` edit rows in `notification_templates` at `GET /comic/notifications/templates`. Default subject is `{{title}}` and the default body is `{{body}}` plus `{{url}}`.

Always-available placeholders: `{{name}}`, `{{title}}`, `{{body}}`, `{{url}}`. Extra keys you pass in `$placeholders` are available as `{{key}}`.

## Inbox payload

Database notifications store:

```php
['type' => 'assessment_reminder', 'title' => '...', 'message' => '...', 'url' => '...']
```

`type` is one of: `assessment_reminder`, `training_registration`, `course_deadline`, `certification`, `intervention_milestone`, `mentor_appointment`, `event`, `system_announcement`.

## Schedule

`notifications:course-deadlines` runs daily. The window is `COMIC_COURSE_DEADLINE_DAYS` (default 3).
