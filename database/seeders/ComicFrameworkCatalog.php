<?php

namespace Database\Seeders;

class ComicFrameworkCatalog
{
    /**
     * @return list<array{value: int, label: string, description: string}>
     */
    public static function scale(): array
    {
        return [
            ['value' => 1, 'label' => 'Beginning', 'description' => 'The practice is absent or only just starting.'],
            ['value' => 2, 'label' => 'Developing', 'description' => 'The practice exists in pieces and depends on a few people.'],
            ['value' => 3, 'label' => 'Functional', 'description' => 'The practice works often enough to support regular ministry.'],
            ['value' => 4, 'label' => 'Established', 'description' => 'The practice is consistent, owned, and reviewed.'],
            ['value' => 5, 'label' => 'Advanced', 'description' => 'The practice is mature and helps other ministries learn.'],
        ];
    }

    /**
     * @return list<array{key: string, label: string, comparison: string, score: float, description: string}>
     */
    public static function thresholds(): array
    {
        return [
            [
                'key' => 'strength',
                'label' => 'Strength',
                'comparison' => 'gte',
                'score' => 4,
                'description' => 'A category at or above this score is reported as a strength.',
            ],
            [
                'key' => 'gap',
                'label' => 'Communication gap',
                'comparison' => 'lte',
                'score' => 2.5,
                'description' => 'A category at or below this score is reported as a communication gap.',
            ],
            [
                'key' => 'priority',
                'label' => 'Priority area',
                'comparison' => 'lte',
                'score' => 2,
                'description' => 'A category at or below this score is a priority for CoMiC intervention.',
            ],
        ];
    }

    /**
     * @return list<array{name: string, slug: string, description: string, sort_order: int}>
     */
    public static function levels(): array
    {
        return [
            [
                'name' => 'Foundation',
                'slug' => 'foundation',
                'description' => 'Level 1 of the CoMiC framework: theology and literacy. It grounds church communication in biblical witness and equips churches to understand communication, media, and digital behaviour.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Systems',
                'slug' => 'systems',
                'description' => 'Level 2 of the CoMiC framework: infrastructure and capacity. It builds communication systems, platforms, workflows, and communication leadership.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Acceleration',
                'slug' => 'acceleration',
                'description' => 'Level 3 of the CoMiC framework: emerging technologies, including artificial intelligence, analytics, automation, and technology readiness.',
                'sort_order' => 3,
            ],
        ];
    }

    /**
     * @return list<array{level: string, name: string, slug: string, description: string, questions: list<string>, focus: string, programme: string, training: string, infrastructure: string, technology_readiness?: bool}>
     */
    public static function categories(): array
    {
        return [
            self::category('foundation', 'Theology', 'theology', 'Grounding church communication in biblical truth and the Church’s understanding of witness, proclamation, and mission.', [
                'How clearly does the church ground its public communication in biblical witness, proclamation, and mission?',
                'How consistently do leaders connect ministry messages to the church’s theology of communication?',
            ], 'how witness, proclamation, and mission are heard', 'the CoMiC Foundation communication audit on theology of witness', 'CoMiC Foundation training and certification in the theology of communication', 'the CoMiC message framework inside its content production system'),
            self::category('foundation', 'Communication understanding', 'communication-understanding', 'Understanding communication as ministry rather than a string of announcements.', [
                'How well does the church understand communication as a ministry system rather than a set of announcements?',
                'How regularly do leaders review whether messages are clear, consistent, and intentional?',
            ], 'whether communication is treated as ministry or as announcements', 'the CoMiC communication-understanding studio', 'CoMiC literacy training for pastors and communication leads', 'a CoMiC communication brief the church reuses each week'),
            self::category('foundation', 'Media literacy', 'media-literacy', 'Reading media systems, public narratives, and cultural dynamics that shape how the Gospel is heard.', [
                'How well does the church read media systems, public narratives, and cultural dynamics?',
                'How prepared are leaders to respond to media stories about the church with accuracy?',
            ], 'how public narratives shape the way the church is heard', 'the CoMiC media literacy clinic', 'CoMiC media literacy training for the communication team', 'a CoMiC media-monitoring rhythm the church runs with its team'),
            self::category('foundation', 'Digital literacy', 'digital-literacy', 'Confidence and discernment in everyday digital communication.', [
                'How confident are ministry leaders in using digital tools for day-to-day communication?',
                'How well does the church distinguish helpful digital practice from distraction or risk?',
            ], 'whether leaders can use digital tools with discernment', 'the CoMiC digital literacy lab', 'CoMiC digital literacy training for ministry leaders', 'a CoMiC starter set of digital tools with named owners'),
            self::category('foundation', 'Audience understanding', 'audience-understanding', 'Knowing who the church is speaking to inside and outside the congregation.', [
                'How clearly has the church defined the audiences it is trying to reach?',
                'How often does the church adapt messages for different generations and contexts?',
            ], 'which audiences the church is actually trying to reach', 'the CoMiC audience mapping studio', 'CoMiC training on audience understanding for communication leads', 'a CoMiC audience map stored with the church communication strategy'),
            self::category('foundation', 'Communication ethics', 'communication-ethics', 'Consent, dignity, and truthful public claims in church communication.', [
                'How consistently does the church apply ethical standards to images, stories, consent, and public claims?',
                'How clear are the guidelines that protect people’s dignity in church communication?',
            ], 'consent, dignity, and truthfulness in public communication', 'the CoMiC communication ethics clinic', 'CoMiC training and certification in communication ethics', 'the CoMiC church media policy pack for consent and dignity'),
            self::category('systems', 'Communication strategy', 'communication-strategy', 'An intentional plan for internal coherence and external witness.', [
                'How clear is the church’s communication strategy for internal ministry and public witness?',
                'How often is that strategy reviewed against what the church actually publishes?',
            ], 'whether the church has an intentional communication strategy', 'CoMiC church communication strategy development', 'CoMiC training that certifies a team to carry the communication strategy', 'the CoMiC communication strategy template, adopted and reviewed with CoMiC'),
            self::category('systems', 'Team structure', 'team-structure', 'A communication team with enough people and a clear shape.', [
                'How clearly is the communication team structured?',
                'How sustainable is that team beyond one volunteer?',
            ], 'whether communication depends on one person or a team', 'CoMiC communication team design', 'CoMiC training and mentorship for a multi-person communication team', 'a CoMiC team structure the church installs and staffs'),
            self::category('systems', 'Roles', 'roles', 'Named communication roles, authority, and mentorship.', [
                'How clearly are communication roles named and assigned?',
                'How well are people in those roles mentored?',
            ], 'whether communication roles are named and mentored', 'CoMiC role definition and mentorship', 'CoMiC communication leadership training for role holders', 'CoMiC communication team job descriptions the church adopts'),
            self::category('systems', 'Content production', 'content-production', 'A repeatable way to create, manage, and distribute ministry content.', [
                'How reliably can the church produce content for its regular ministries?',
                'How well is that content stored, edited, and reused?',
            ], 'whether content production is repeatable', 'the CoMiC content production system', 'CoMiC training in content creation for the church team', 'the CoMiC content production system, including its editorial store'),
            self::category('systems', 'Digital platforms', 'digital-platforms', 'Platforms that carry ministry communication consistently.', [
                'How intentionally does the church choose and maintain its digital platforms?',
                'How consistently are those platforms used for ministry rather than ad hoc posts?',
            ], 'whether digital platforms are chosen and maintained on purpose', 'CoMiC digital communication systems setup', 'CoMiC training for the people who operate the church’s platforms', 'the CoMiC digital communication systems package'),
            self::category('systems', 'Website', 'website', 'A website that explains the church and its ministry credibly.', [
                'How well does the church website explain the congregation and its ministry?',
                'How current and usable is the website for a first-time visitor?',
            ], 'whether the website can carry a credible public witness', 'a CoMiC website build inside its digital communication systems', 'CoMiC training for the people who will maintain the church website', 'the CoMiC website checklist and hosting pattern the church adopts'),
            self::category('systems', 'Social media', 'social-media', 'Social media as a consistent ministry channel.', [
                'How consistent is the church’s social media presence?',
                'How well do social posts reflect the church’s actual message and audience?',
            ], 'whether social media is consistent and faithful to the message', 'CoMiC social media system and narrative support', 'CoMiC social media management training for the communication team', 'the CoMiC social media calendar and guidelines'),
            self::category('systems', 'Internal communication', 'internal-communication', 'How leaders, teams, and members stay aligned.', [
                'How reliably do leaders, teams, and members hear the same message?',
                'How clear are the channels used for internal ministry communication?',
            ], 'whether the church stays internally aligned', 'the CoMiC internal alignment system', 'CoMiC training for leaders who carry internal communication', 'a CoMiC internal communication rhythm and channel map'),
            self::category('systems', 'Data management', 'data-management', 'Care of communication data, contacts, and records.', [
                'How carefully does the church keep communication contacts and records?',
                'How confident is the church that personal data is only used appropriately?',
            ], 'how communication contacts and records are kept', 'CoMiC communication data management setup', 'CoMiC training on responsible communication data', 'the CoMiC data register the church keeps with its media policy'),
            self::category('systems', 'Workflow', 'workflow', 'A known path from idea to published communication.', [
                'How clear is the path from an idea to a published message?',
                'How consistently does the church follow that path?',
            ], 'whether publishing follows a known workflow', 'the CoMiC workflow and editorial calendar', 'CoMiC training on the content approval workflow', 'the CoMiC editorial calendar and approval workflow'),
            self::category('systems', 'Crisis communication', 'crisis-communication', 'A prepared way to communicate when something goes wrong.', [
                'How prepared is the church to communicate during a crisis?',
                'How clearly is it known who speaks, and on which channel, when something goes wrong?',
            ], 'whether the church can communicate faithfully in a crisis', 'CoMiC narrative shaping and crisis communication support', 'CoMiC crisis communication training for church spokespeople', 'the CoMiC crisis communication template and spokesperson list'),
            self::category('acceleration', 'AI adoption', 'ai-adoption', 'Ethical use of artificial intelligence in church communication.', [
                'How intentionally has the church considered artificial intelligence for communication?',
                'How clear are the boundaries for using AI in sermons, images, and public messages?',
            ], 'whether AI is adopted with ethical boundaries', 'the CoMiC emerging-technologies lab for artificial intelligence', 'CoMiC training: AI for church communication', 'CoMiC AI usage guidelines the church adopts before any tool is switched on'),
            self::category('acceleration', 'Analytics', 'analytics', 'Using evidence to see whether communication is reaching people.', [
                'How often does the church look at evidence of whether messages are reaching people?',
                'How well can leaders explain what that evidence means for ministry?',
            ], 'whether the church learns from communication evidence', 'the CoMiC data analytics lab', 'CoMiC digital analytics training for communication leads', 'a CoMiC analytics view attached to the church’s digital platforms'),
            self::category('acceleration', 'Automation', 'automation', 'Automation that saves effort without losing pastoral judgment.', [
                'How carefully has the church automated repetitive communication tasks?',
                'How well does automation leave pastoral judgment with people?',
            ], 'whether automation helps without replacing pastoral judgment', 'the CoMiC automation systems lab', 'CoMiC training on automation for the communication team', 'a CoMiC automation setup limited to the tasks the church and CoMiC agree'),
            self::category('acceleration', 'Digital innovation', 'digital-innovation', 'Trying new digital practice in a disciplined way.', [
                'How able is the church to try a new digital practice without chaos?',
                'How well does it decide what to keep after a trial?',
            ], 'whether new digital practice is tried and then judged', 'a CoMiC digital innovation sprint', 'CoMiC training that prepares a team to run a short digital trial', 'a CoMiC innovation log the church uses to keep or stop a trial'),
            self::category('acceleration', 'Emerging platforms', 'emerging-platforms', 'Awareness of new platforms without chasing all of them.', [
                'How aware is the church of emerging platforms its audiences actually use?',
                'How disciplined is the choice to adopt or ignore a new platform?',
            ], 'whether new platforms are chosen rather than chased', 'the CoMiC emerging platforms lab', 'CoMiC training on emerging platforms for communication leads', 'a CoMiC platform-adoption note inside the communication strategy'),
            self::category('acceleration', 'Technology readiness', 'technology-readiness', 'The church’s readiness to take up CoMiC’s emerging-technology support.', [
                'How ready are people, skills, and tools for the technology CoMiC would introduce?',
                'How ready is leadership to sponsor that technology with time and accountability?',
            ], 'whether people, skills, and leadership are ready for new technology', 'the CoMiC technology readiness pathway', 'CoMiC technology readiness training for church leadership and the communication team', 'a CoMiC readiness checklist covering people, tools, and leadership sponsorship', true),
        ];
    }

    /**
     * @param  list<string>  $questions
     * @return array{level: string, name: string, slug: string, description: string, questions: list<string>, focus: string, programme: string, training: string, infrastructure: string, technology_readiness: bool}
     */
    private static function category(
        string $level,
        string $name,
        string $slug,
        string $description,
        array $questions,
        string $focus,
        string $programme,
        string $training,
        string $infrastructure,
        bool $technologyReadiness = false,
    ): array {
        return [
            'level' => $level,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'questions' => $questions,
            'focus' => $focus,
            'programme' => $programme,
            'training' => $training,
            'infrastructure' => $infrastructure,
            'technology_readiness' => $technologyReadiness,
        ];
    }
}
