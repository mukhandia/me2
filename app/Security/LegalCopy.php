<?php

namespace App\Security;

/**
 * Draft privacy and retention copy for Kenya's Data Protection Act, 2019.
 * Counsel must review it before it is treated as the Foundation's legal notice.
 */
class LegalCopy
{
    /**
     * @return list<array{slug: string, title: string, body: string, version: string, pending_legal_review: bool}>
     */
    public static function documents(): array
    {
        return [
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'version' => '2026-10-21',
                'pending_legal_review' => true,
                'body' => self::privacy(),
            ],
            [
                'slug' => 'data-retention',
                'title' => 'Data Retention Policy',
                'version' => '2026-10-21',
                'pending_legal_review' => true,
                'body' => self::retention(),
            ],
        ];
    }

    private static function privacy(): string
    {
        return <<<'MD'
**Pending legal review.** This notice is a working draft written with Kenya's Data Protection Act, 2019 in mind. It is not legal advice and must be reviewed by qualified Kenyan counsel, and aligned with the Foundation's registration with the Office of the Data Protection Commissioner (ODPC), before it is relied on.

## Who we are

ME2 Foundation ("we") operates the CoMiC (Communications Mission for Churches) platform. For personal data processed on this platform we act as the data controller, unless a church is independently responsible for data it enters about its own members. Our contact for privacy requests is the address published on the contact page. The ODPC registration number will be inserted here after counsel confirms it.

## What we collect

- Account data: name, email, password (stored as a hash), role, and optional phone number.
- Church registration: church identity, location, leadership names, and communication contacts.
- Consent records: the policy version you accepted, the time, and the IP address and browser used for that acceptance.
- Assessment, learning, and participation records needed to run CoMiC.
- Crisis communication contacts, including emergency phone numbers, which are encrypted at rest.
- Technical data: session identifiers, audit records of sensitive actions, and login rate-limit counters.
- Messages you send us, including data-subject requests.

We do not ask children to create accounts. Safeguarding records that exist elsewhere on the ME2 portal are restricted to authorised programme staff.

## Why we process it

We rely on the grounds in section 30 of the Data Protection Act, 2019, as applicable:

- your consent, including the privacy and data-processing consent collected at registration;
- steps toward or performance of the service you asked for (an account, a church profile, training, or an assessment);
- a legal obligation, including duties to keep certain records and to respond to a lawful request;
- our legitimate interest in securing the platform, preventing abuse, and keeping an audit trail of sensitive CoMiC actions.

Where information may be sensitive personal data (for example religious affiliation implied by a church profile), we ask for express consent and limit access by role. Counsel should confirm this classification.

## Who can see it

Access follows the CoMiC role and permission model. Church staff see their own church. Regional roles see only their scope. CoMiC reports used for programme oversight are aggregated, and exports omit individual names, emails, and phone numbers. Emergency contacts are visible only to people authorised for crisis communication.

We do not sell personal data. Processors such as email or backup storage are used only to run the service and must protect the data. A transfer outside Kenya would follow sections 48 and 49 of the Act and will not be switched on without a recorded basis.

## Your rights

Subject to the Act, you may ask us to:

- tell you whether we hold your personal data and provide a copy (access);
- correct data that is inaccurate or incomplete;
- delete data we no longer have a basis to keep;
- object to processing that is not required to provide the service or to meet a legal duty.

Use the signed-in "Your data" page to request an export or deletion. We will respond within the period the Act and ODPC guidance require. You may also complain to the Office of the Data Protection Commissioner.

## Security

Passwords are hashed. Optional authenticator-app two-factor authentication can be required for Super Administrators and CoMiC Administrators. Login attempts are rate limited. Sensitive downloads check permission. Emergency phone numbers use encrypted storage. Details of backup and recovery are in the internal security procedure.

## Changes

When this notice changes, the version and date on this page change. New registrations store the version you accepted. Continued use of an existing account after a material change may require a fresh consent, which counsel should confirm.
MD;
    }

    private static function retention(): string
    {
        return <<<'MD'
**Pending legal review.** These periods are an operational draft for Kenya's Data Protection Act, 2019 (storage-limitation principle, section 25). Counsel must confirm them against ME2's statutory duties, including any safeguarding or financial-record duties, before they are applied as policy.

## How long we keep personal data

| Record | Draft period | Why |
| --- | --- | --- |
| Account profile | While the account is active, then 24 months | Support, disputes, and reactivation |
| Church CoMiC profile | While the church participates, then 5 years | Programme history the church asked us to keep |
| Consent records | 7 years after the consent | Evidence of a lawful basis |
| Assessment responses and scores | Life of the church profile, then 5 years | The development journey the church requested |
| Learning enrolment and certificates | 7 years after issue | Verification of a certificate |
| Crisis plans, contacts, and incidents | 7 years after the record is closed | Accountability for public and pastoral statements |
| Data-subject requests and our response | 7 years | Proof that a request was handled |
| Audit logs of sensitive actions | 7 years | Security and accountability. Logs are not deleted merely because an account is anonymised |
| Backups | Daily database copies, with older copies thinned by the backup cleanup schedule (about 30 days of full history, then weekly and monthly) | Recovery. A backup may briefly hold data already deleted from the live database |
| Login rate-limit counters | About one minute, in cache only | Abuse prevention. They are not a user profile |

## Deletion and anonymisation

An export or deletion request is queued for an administrator. Deletion anonymises the account (name and email replaced, password reset, two-factor secrets removed) and clears phone numbers and leadership contacts on profiles tied to that account. We keep consent rows, audit logs, and the request record, because those show why data was processed and what we did with the request.

Organisational records that are not only about the requesting person, such as a church's assessment scores with personal contacts removed, may be retained for the periods above. Counsel should confirm that split.

## Review

The CoMiC administrator can edit this page. The "pending legal review" banner stays until a named reviewer clears it in the admin editor. Do not clear that banner until Kenyan counsel has signed off.
MD;
    }
}
