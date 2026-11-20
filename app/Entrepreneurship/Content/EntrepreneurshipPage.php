<?php

namespace App\Entrepreneurship\Content;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EntrepreneurshipPage
{
    public static function headline(): string
    {
        return __(EntrepreneurshipCopy::text('headline'));
    }

    public static function subCopy(): string
    {
        return __(EntrepreneurshipCopy::text('sub_copy'));
    }

    /**
     * @return list<string>
     */
    public static function philosophy(): array
    {
        return [
            __('DISCOVER'),
            __('DEVELOP'),
            __('DEPLOY'),
        ];
    }

    /**
     * @return array{explanation: string, outcomes: list<string>}
     */
    public static function why(): array
    {
        return [
            'explanation' => __(EntrepreneurshipCopy::text('why_explanation')),
            'outcomes' => [
                __('Identify problems'),
                __('Recognise opportunities'),
                __('Develop solutions'),
                __('Build enterprises'),
                __('Create livelihoods and employment'),
            ],
        ];
    }

    /**
     * @return array<string, array{number: string, title: string, subtitle: string, body: string}>
     */
    public static function journeyStages(): array
    {
        return [
            'discover' => [
                'number' => '01',
                'title' => __('Discover'),
                'subtitle' => __('Entrepreneurship & Skills Camps'),
                'body' => __('Participants work on real community problems and develop possible solutions.'),
            ],
            'assess' => [
                'number' => '02',
                'title' => __('Assess'),
                'subtitle' => __('Enterprise Due Diligence & Readiness'),
                'body' => __('Assessment informs responsible, needs-based decisions and an idea alone does not guarantee support.'),
            ],
            'launch' => [
                'number' => '03',
                'title' => __('Launch'),
                'subtitle' => __('Start-Up Support'),
                'body' => __('Support is not an automatic grant.'),
            ],
            'grow' => [
                'number' => '04',
                'title' => __('Grow'),
                'subtitle' => __('Mentorship & Business Development'),
                'body' => __('Ongoing mentorship and regular check-ins.'),
            ],
            'sustain' => [
                'number' => '05',
                'title' => __('Sustain'),
                'subtitle' => __('Resilience, Risk Management & Impact'),
                'body' => __('Monitoring is supportive rather than punitive and is intended to identify challenges early, strengthen performance and protect the entrepreneur and ME2’s investment.'),
            ],
        ];
    }

    public static function impactOutcome(): string
    {
        return __('Impact is the intended outcome of the entrepreneurship journey.');
    }

    /**
     * @return array{criteria: list<string>, progressionNote: string}
     */
    public static function whoWeSupport(): array
    {
        return [
            'criteria' => [
                __('Entrepreneurial interest and initiative'),
                __('Willingness to learn and develop skills'),
                __('Commitment and readiness to take responsibility'),
                __('An emerging business idea or identifiable opportunity'),
                __('Willingness to participate in assessment and mentorship'),
                __('Potential to build a sustainable livelihood'),
                __('Potential to create employment and contribute to communities'),
            ],
            'progressionNote' => __(EntrepreneurshipCopy::text('progression_note')),
        ];
    }

    /**
     * @return list<array{
     *     name: string,
     *     purpose: string,
     *     subtopics: list<array{title: string, body: string}>,
     *     cta: string,
     *     ctaHrefKey: string
     * }>
     */
    public static function ecosystemNodes(): array
    {
        return [
            [
                'name' => __('Young Entrepreneurs'),
                'purpose' => __('Introduce the young people ME2 seeks to equip to identify and create opportunities.'),
                'subtopics' => [
                    [
                        'title' => __('Who We Support'),
                        'body' => __('Young people demonstrating initiative, commitment, willingness to learn, and an emerging business idea or opportunity.'),
                    ],
                    [
                        'title' => __('Entrepreneurial Mindset'),
                        'body' => __('Recognising problems as opportunities and developing confidence to create solutions.'),
                    ],
                    [
                        'title' => __('From Idea to Opportunity'),
                        'body' => __('Identifying community needs and exploring enterprise-based solutions.'),
                    ],
                    [
                        'title' => __('Sustainable Livelihoods'),
                        'body' => __('Developing enterprises that can support the entrepreneur, create employment, and contribute to the community.'),
                    ],
                ],
                'cta' => __('Submit an Enterprise Idea'),
                'ctaHrefKey' => 'submit_idea',
            ],
            [
                'name' => __('Skills'),
                'purpose' => __('Explain how young people develop practical capabilities for enterprise development.'),
                'subtopics' => [
                    [
                        'title' => __('Entrepreneurial Mindset'),
                        'body' => __('Initiative, creativity, problem-solving, and opportunity recognition.'),
                    ],
                    [
                        'title' => __('Business Skills'),
                        'body' => __('Market research, customer identification, business models, and basic business planning.'),
                    ],
                    [
                        'title' => __('Financial Literacy'),
                        'body' => __('Costs, revenue, budgeting, and financial management.'),
                    ],
                    [
                        'title' => __('Digital Skills'),
                        'body' => __('Applying digital tools and technology in enterprise.'),
                    ],
                    [
                        'title' => __('Leadership and Communication'),
                        'body' => __('Teamwork, communication, and responsible decision-making.'),
                    ],
                    [
                        'title' => __('Skills Camps'),
                        'body' => __('Practical learning and development through entrepreneurship and skills camps.'),
                    ],
                ],
                'cta' => __('Join a Skills Camp'),
                'ctaHrefKey' => 'skills_camp',
            ],
            [
                'name' => __('Mentors'),
                'purpose' => __('Connect entrepreneurs with experienced mentors for personalised guidance and business development.'),
                'subtopics' => [
                    [
                        'title' => __('Meet Our Mentors'),
                        'body' => __('Profile, expertise, professional background, guidance areas, and booking options.'),
                    ],
                    [
                        'title' => __('Mentorship Topics'),
                        'body' => __('Business planning, financial management, market development, decision-making, and enterprise growth.'),
                    ],
                    [
                        'title' => __('Book a Session'),
                        'body' => __('Choose a mentor, available date and time, and call or meeting format.'),
                    ],
                    [
                        'title' => __('Session Details'),
                        'body' => __('Display session duration, format, and fee before booking.'),
                    ],
                    [
                        'title' => __('Booking Management'),
                        'body' => __('Entrepreneurs view upcoming sessions and booking details; mentors manage availability and scheduled sessions.'),
                    ],
                    [
                        'title' => __('Notifications'),
                        'body' => __('Booking confirmation, payment confirmation, and session reminders for entrepreneur and mentor.'),
                    ],
                ],
                'cta' => __('Book a Session with a Mentor'),
                'ctaHrefKey' => 'book_mentor',
            ],
            [
                'name' => __('Experts'),
                'purpose' => __('Show how specialist knowledge helps entrepreneurs address technical and business challenges.'),
                'subtopics' => [
                    [
                        'title' => __('Technical Assistance'),
                        'body' => __('Specialist support relevant to the enterprise.'),
                    ],
                    [
                        'title' => __('Business and Financial Guidance'),
                        'body' => __('Business planning and financial management advice.'),
                    ],
                    [
                        'title' => __('Risk and Compliance'),
                        'body' => __('Guidance on business risks and relevant legal or regulatory requirements.'),
                    ],
                    [
                        'title' => __('Problem-Solving'),
                        'body' => __('Expert input for operational or growth challenges.'),
                    ],
                ],
                'cta' => __('Become an Expert / Partner With ME2'),
                'ctaHrefKey' => 'become_expert',
            ],
            [
                'name' => __('Finance'),
                'purpose' => __('Explain how support is matched to assessed needs and is not automatic. Support is subject to assessment and approval; submission does not guarantee funding.'),
                'subtopics' => [
                    [
                        'title' => __('Needs-Based Support'),
                        'body' => __('Decisions informed by assessment and demonstrated need. Support is subject to assessment and approval; submission does not guarantee funding.'),
                    ],
                    [
                        'title' => __('Start-Up Funding'),
                        'body' => __('Potential financial support for approved enterprise needs — not automatic and only after assessment.'),
                    ],
                    [
                        'title' => __('Equipment and Resources'),
                        'body' => __('Tools and essential resources needed to establish or develop an enterprise.'),
                    ],
                    [
                        'title' => __('Enterprise Development Plan'),
                        'body' => __('Support connected to agreed objectives and development needs.'),
                    ],
                    [
                        'title' => __('Responsible Use'),
                        'body' => __('Approved purpose and management of support.'),
                    ],
                ],
                'cta' => __('Submit an Enterprise Idea'),
                'ctaHrefKey' => 'submit_idea',
            ],
            [
                'name' => __('Markets'),
                'purpose' => __('Explain how entrepreneurs connect with customers and opportunities to grow.'),
                'subtopics' => [
                    [
                        'title' => __('Customer Identification'),
                        'body' => __('Understanding target customers and their needs.'),
                    ],
                    [
                        'title' => __('Market Research'),
                        'body' => __('Exploring demand and the opportunity for the product or service.'),
                    ],
                    [
                        'title' => __('Market Linkages'),
                        'body' => __('Connections with potential customers and business opportunities.'),
                    ],
                    [
                        'title' => __('Business Growth'),
                        'body' => __('Developing customer relationships and strengthening market position.'),
                    ],
                ],
                'cta' => __('Explore Partnership Opportunities'),
                'ctaHrefKey' => 'explore_partnerships',
            ],
            [
                'name' => __('Partners'),
                'purpose' => __(EntrepreneurshipCopy::text('partner_positioning')),
                'subtopics' => [
                    [
                        'title' => __('Skills and Training Partners'),
                        'body' => __('Practical learning and capacity development.'),
                    ],
                    [
                        'title' => __('Mentors and Experts'),
                        'body' => __('Guidance, specialist knowledge, and experience.'),
                    ],
                    [
                        'title' => __('Finance and Resource Partners'),
                        'body' => __('Access to appropriate enterprise resources.'),
                    ],
                    [
                        'title' => __('Market and Business Partners'),
                        'body' => __('Connections and business opportunities.'),
                    ],
                    [
                        'title' => __('Community and Institutional Partners'),
                        'body' => __('Support for sustainable enterprise and community impact.'),
                    ],
                ],
                'cta' => __('Partner With ME2'),
                'ctaHrefKey' => 'partner',
            ],
            [
                'name' => __('Sustainable Enterprises & Livelihoods'),
                'purpose' => __('Show the intended outcomes of the entrepreneurship journey.'),
                'subtopics' => [
                    [
                        'title' => __('Enterprise Launch'),
                        'body' => __('Turning assessed opportunities into operating enterprises.'),
                    ],
                    [
                        'title' => __('Business Stability'),
                        'body' => __('Strengthening management, financial discipline, and operational capacity.'),
                    ],
                    [
                        'title' => __('Resilience and Sustainability'),
                        'body' => __('Identifying risks, responding to challenges, and building long-term viability.'),
                    ],
                    [
                        'title' => __('Income and Livelihoods'),
                        'body' => __('Supporting young people to earn sustainable income.'),
                    ],
                    [
                        'title' => __('Employment Creation'),
                        'body' => __('Developing enterprises with potential to create jobs.'),
                    ],
                    [
                        'title' => __('Community Impact'),
                        'body' => __('Addressing community needs through enterprise solutions.'),
                    ],
                    [
                        'title' => __('Independence'),
                        'body' => __('Progressing towards reduced reliance on ME2 support.'),
                    ],
                ],
                'cta' => __('Explore Our Impact'),
                'ctaHrefKey' => 'explore_impact',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function skillsCampCapabilities(): array
    {
        return [
            __('Entrepreneurial mindset and initiative'),
            __('Opportunity identification and problem-solving'),
            __('Creativity, innovation and idea development'),
            __('Market research and customer identification'),
            __('Business models and basic business planning'),
            __('Basic financial literacy and financial management'),
            __('Digital entrepreneurship and use of technology'),
            __('Communication, teamwork and leadership'),
            __('Risk awareness and responsible decision-making'),
        ];
    }

    /**
     * @return list<array{area: string, prompt: string}>
     */
    public static function assessmentAreas(): array
    {
        return [
            [
                'area' => __('Entrepreneur'),
                'prompt' => __('Commitment, motivation, preparedness, relevant skills and experience, capacity and willingness to learn'),
            ],
            [
                'area' => __('Opportunity'),
                'prompt' => __('Problem, proposed solution, target customers or beneficiaries, market demand and opportunity'),
            ],
            [
                'area' => __('Enterprise'),
                'prompt' => __('Business model and revenue potential, competition, operational requirements, growth and sustainability prospects'),
            ],
            [
                'area' => __('Resources required'),
                'prompt' => __('Skills and technical capacity, equipment and other resources, estimated start-up and operating costs, level and type of support required'),
            ],
            [
                'area' => __('Risks & compliance'),
                'prompt' => __('Business and market risks, legal and regulatory requirements, potential barriers to implementation'),
            ],
        ];
    }

    /**
     * @return array{types: list<string>, notAutomaticGrant: string}
     */
    public static function launchSupportTypes(): array
    {
        return [
            'types' => [
                __('Start-up funding'),
                __('Equipment, tools and other essential resources'),
                __('Business registration or set-up support, where appropriate'),
                __('Technical assistance'),
                __('Business planning and financial management support'),
                __('Digital tools and technology'),
                __('Initial market and business linkages'),
            ],
            'notAutomaticGrant' => __('Support is not an automatic grant.'),
        ];
    }

    /**
     * @return array{supports: list<string>, progression: list<string>}
     */
    public static function growSupports(): array
    {
        return [
            'supports' => [
                __('Ongoing mentorship and regular check-ins'),
                __('Business management and financial discipline'),
                __('Customer and market development'),
                __('Skills and leadership development'),
                __('Digital tools and business systems'),
                __('Problem-solving and decision-making support'),
                __('Access to technical experts and professional advice'),
                __('Networking, partnerships and market linkages'),
            ],
            'progression' => [
                __('START-UP'),
                __('SURVIVAL'),
                __('STABILITY'),
                __('GROWTH'),
            ],
        ];
    }

    /**
     * @return array{areas: list<string>, interventionExamples: list<string>}
     */
    public static function sustainMonitoredAreas(): array
    {
        return [
            'areas' => [
                __('Business performance and financial health'),
                __('Revenue, expenditure and cash flow'),
                __('Customer and market performance'),
                __('Use and management of enterprise resources'),
                __('Operational and market risks'),
                __('Compliance requirements'),
                __('Skills or capacity gaps'),
                __('Business resilience and sustainability'),
                __('Livelihoods and employment created'),
                __('Progress towards independence from ME2 support'),
            ],
            'interventionExamples' => [
                __('Targeted technical assistance'),
                __('Additional skills development'),
                __('Business restructuring'),
                __('Revised business planning'),
                __('Specialist support'),
                __('Market or partnership intervention'),
            ],
        ];
    }

    /**
     * @return array{
     *     centralQuestion: string,
     *     groups: list<array{name: string, indicators: list<array{label: string, value: string|null}>}>
     * }
     */
    public static function impactGroups(): array
    {
        $impact = [
            'centralQuestion' => __(EntrepreneurshipCopy::text('impact_central_question')),
            'groups' => [
                [
                    'name' => __('Reach & Activity'),
                    'indicators' => [
                        ['indicator_key' => 'young_people_participating_in_skills_camps', 'label' => __('Young people participating in Skills Camps'), 'value' => null],
                        ['indicator_key' => 'business_ideas_developed', 'label' => __('Business ideas developed'), 'value' => null],
                        ['indicator_key' => 'entrepreneurs_assessed', 'label' => __('Entrepreneurs assessed'), 'value' => null],
                        ['indicator_key' => 'start_ups_supported', 'label' => __('Start-ups supported'), 'value' => null],
                        ['indicator_key' => 'mentors_and_partners_engaged', 'label' => __('Mentors and partners engaged'), 'value' => null],
                    ],
                ],
                [
                    'name' => __('Enterprise Progress'),
                    'indicators' => [
                        ['indicator_key' => 'enterprises_launched', 'label' => __('Enterprises launched'), 'value' => null],
                        ['indicator_key' => 'enterprises_still_operating', 'label' => __('Enterprises still operating'), 'value' => null],
                        ['indicator_key' => 'enterprises_reaching_stability', 'label' => __('Enterprises reaching stability'), 'value' => null],
                        ['indicator_key' => 'businesses_generating_revenue', 'label' => __('Businesses generating revenue'), 'value' => null],
                        ['indicator_key' => 'market_linkages_established', 'label' => __('Market linkages established'), 'value' => null],
                    ],
                ],
                [
                    'name' => __('Economic & Community Impact'),
                    'indicators' => [
                        ['indicator_key' => 'young_people_earning_sustainable_income', 'label' => __('Young people earning sustainable income'), 'value' => null],
                        ['indicator_key' => 'jobs_created', 'label' => __('Jobs created'), 'value' => null],
                        ['indicator_key' => 'livelihoods_strengthened', 'label' => __('Livelihoods strengthened'), 'value' => null],
                        ['indicator_key' => 'enterprises_demonstrating_resilience_and_growth', 'label' => __('Enterprises demonstrating resilience and growth'), 'value' => null],
                        ['indicator_key' => 'community_needs_addressed_through_enterprise_solutions', 'label' => __('Community needs addressed through enterprise solutions'), 'value' => null],
                    ],
                ],
            ],
        ];

        if (! Schema::hasTable('entrepreneurship_impact_indicators')) {
            return self::withoutIndicatorKeys($impact);
        }

        $rows = DB::table('entrepreneurship_impact_indicators')->get();

        foreach ($impact['groups'] as &$group) {
            $group['indicators'] = array_values(array_filter(array_map(
                static function (array $indicator) use ($rows): ?array {
                    $row = $rows->first(
                        static fn (object $candidate): bool => $candidate->indicator_key === $indicator['indicator_key']
                            || $candidate->label === $indicator['label']
                    );

                    if ($row !== null && ! (bool) $row->is_public) {
                        return null;
                    }

                    if ($row !== null) {
                        $indicator['label'] = is_string($row->label) && trim($row->label) !== ''
                            ? $row->label
                            : $indicator['label'];
                        $indicator['value'] = $row->value;
                    }

                    unset($indicator['indicator_key']);

                    return $indicator;
                },
                $group['indicators']
            )));
        }
        unset($group);

        return $impact;
    }

    /**
     * @param  array{centralQuestion: string, groups: list<array{name: string, indicators: list<array{indicator_key: string, label: string, value: string|null}>}>}  $impact
     * @return array{centralQuestion: string, groups: list<array{name: string, indicators: list<array{label: string, value: string|null}>}>}
     */
    private static function withoutIndicatorKeys(array $impact): array
    {
        foreach ($impact['groups'] as &$group) {
            foreach ($group['indicators'] as &$indicator) {
                unset($indicator['indicator_key']);
            }
            unset($indicator);
        }
        unset($group);

        return $impact;
    }

    /**
     * @return list<array{label: string, hrefKey: string}>
     */
    public static function callsToAction(): array
    {
        return [
            ['label' => __('Join a Skills Camp'), 'hrefKey' => 'skills_camp'],
            ['label' => __('Submit an Enterprise Idea'), 'hrefKey' => 'submit_idea'],
            ['label' => __('Become a Mentor'), 'hrefKey' => 'become_mentor'],
            ['label' => __('Book a Session with a Mentor'), 'hrefKey' => 'book_mentor'],
            ['label' => __('Partner With ME2'), 'hrefKey' => 'partner'],
            ['label' => __('Support Young Entrepreneurs'), 'hrefKey' => 'partner'],
            ['label' => __('Explore Our Impact'), 'hrefKey' => 'explore_impact'],
        ];
    }
}
