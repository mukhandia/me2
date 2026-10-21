<?php

/**
 * English catalogue copy is stored in the database and edited by administrators.
 * Kiswahili strings are the lang/sw.json values for those same English keys.
 *
 * @return array<string, array<string, mixed>>
 */
return [
    'website-systems' => [
        'match' => ['website', 'digital-platforms'],
        'purpose' => [
            'en' => 'A public website lets people find the church, its gatherings, and how to take part.',
            'sw' => 'Tovuti ya umma inasaidia watu kuipata kanisa, ibada zake, na jinsi ya kushiriki.',
        ],
        'checklist' => [
            ['en' => 'A page that states who the church is and when it gathers', 'sw' => 'Ukurasa unaoeleza kanisa ni nani na linapokutana'],
            ['en' => 'A way for a visitor to ask a question or find the location', 'sw' => 'Njia ya mgeni kuuliza swali au kupata mahali'],
            ['en' => 'A named person who can update the pages', 'sw' => 'Mtu aliyetajwa anayeweza kusasisha kurasa'],
            ['en' => 'A monthly check that service times and links are still correct', 'sw' => 'Ukaguzi wa kila mwezi kwamba nyakati za ibada na viungo bado ni sahihi'],
        ],
        'use_cases' => [
            ['en' => 'A visitor checks service times before attending', 'sw' => 'Mgeni anakagua nyakati za ibada kabla ya kuhudhuria'],
            ['en' => 'The church keeps a ministry announcement available after the weekend', 'sw' => 'Kanisa linaweka tangazo la huduma liendelee kupatikana baada ya wikendi'],
        ],
        'equipment' => [
            ['en' => 'A computer or phone with a reliable internet connection', 'sw' => 'Kompyuta au simu yenye intaneti thabiti'],
            ['en' => 'Space to store page text and photographs the church has permission to use', 'sw' => 'Mahali pa kuhifadhi maandishi na picha ambazo kanisa linaruhusiwa kutumia'],
        ],
        'skills' => [
            ['en' => 'Writing clear, short public text', 'sw' => 'Kuandika maandishi mafupi na wazi kwa umma'],
            ['en' => 'Updating a page and checking it on a phone', 'sw' => 'Kusasisha ukurasa na kuukagua kwenye simu'],
        ],
        'pathway' => [
            ['en' => 'Agree what a first-time visitor must be able to find', 'sw' => 'Kubaliane kuhusu kile mgeni wa kwanza anapaswa kupata'],
            ['en' => 'Collect accurate service times, location, and contact details', 'sw' => 'Kusanya nyakati sahihi za ibada, mahali, na mawasiliano'],
            ['en' => 'Publish those pages and name the person who maintains them', 'sw' => 'Chapisha kurasa hizo na mtaje mtu anayezitunza'],
            ['en' => 'Review the pages each month and correct anything that has changed', 'sw' => 'Kagua kurasa kila mwezi na sahihisha kilichobadilika'],
        ],
    ],
    'social-media-platforms' => [
        'match' => ['social-media'],
        'purpose' => [
            'en' => 'Social channels carry the church message to people who will not open a website first.',
            'sw' => 'Njia za mitandao hubeba ujumbe wa kanisa kwa watu ambao hawafungui tovuti kwanza.',
        ],
        'checklist' => [
            ['en' => 'One or two channels the church can update every week', 'sw' => 'Njia moja au mbili ambazo kanisa linaweza kusasisha kila wiki'],
            ['en' => 'A short description of who the church is', 'sw' => 'Maelezo mafupi kuhusu kanisa ni nani'],
            ['en' => 'A written record of who may publish and who must approve', 'sw' => 'Kumbukumbu iliyoandikwa ya nani anachapisha na nani anaidhinisha'],
            ['en' => 'A weekly plan for what will be posted', 'sw' => 'Mpango wa wiki wa kitakachochapishwa'],
        ],
        'use_cases' => [
            ['en' => 'Invite the neighbourhood to a public service', 'sw' => 'Alika ujirani kwenye ibada ya umma'],
            ['en' => 'Share a short teaching after Sunday once it is approved', 'sw' => 'Shiriki mafundisho mafupi baada ya Jumapili yakishaidhinishwa'],
        ],
        'equipment' => [
            ['en' => 'A phone or computer that can take and send a photograph', 'sw' => 'Simu au kompyuta inayoweza kupiga na kutuma picha'],
            ['en' => 'A shared place for approved photographs and captions', 'sw' => 'Mahali pa pamoja pa picha na maelezo yaliyoidhinishwa'],
        ],
        'skills' => [
            ['en' => 'Writing a caption that matches the church message', 'sw' => 'Kuandika maelezo yanayolingana na ujumbe wa kanisa'],
            ['en' => 'Checking consent before a person is shown', 'sw' => 'Kukagua ridhaa kabla ya mtu kuonyeshwa'],
        ],
        'pathway' => [
            ['en' => 'Choose the channels the church will actually maintain', 'sw' => 'Chagua njia ambazo kanisa litaendelea kuzitunza'],
            ['en' => 'Write who drafts, who approves, and who publishes', 'sw' => 'Andika nani anatungia, nani anaidhinisha, na nani anachapisha'],
            ['en' => 'Prepare two weeks of posts before going live', 'sw' => 'Andaa machapisho ya wiki mbili kabla ya kuanza'],
            ['en' => 'Review once a month what was posted and what should stop', 'sw' => 'Kagua mara moja kwa mwezi kilichochapishwa na kinachopaswa kusimama'],
        ],
    ],
    'email-communication' => [
        'match' => ['internal-communication'],
        'purpose' => [
            'en' => 'Email reaches members and partners with a message they can keep.',
            'sw' => 'Barua pepe inawafikia waumini na washirika kwa ujumbe wanaoweza kuuhifadhi.',
        ],
        'checklist' => [
            ['en' => 'A church address that more than one leader can open', 'sw' => 'Anwani ya kanisa ambayo viongozi zaidi ya mmoja wanaweza kuifungua'],
            ['en' => 'A list of people who agreed to receive church email', 'sw' => 'Orodha ya watu waliokubali kupokea barua pepe za kanisa'],
            ['en' => 'A simple header that shows the message is from the church', 'sw' => 'Kichwa rahisi kinachoonyesha ujumbe unatoka kanisani'],
            ['en' => 'A way for a person to stop receiving email', 'sw' => 'Njia ya mtu kuacha kupokea barua pepe'],
        ],
        'use_cases' => [
            ['en' => 'Send the weekly note to members who opted in', 'sw' => 'Tuma taarifa ya wiki kwa waumini waliojiandikisha'],
            ['en' => 'Write to a ministry partner about a decision the church must remember', 'sw' => 'Andika kwa mshirika wa huduma kuhusu uamuzi ambao kanisa linahitaji kuukumbuka'],
        ],
        'equipment' => [
            ['en' => 'A computer or phone with internet access', 'sw' => 'Kompyuta au simu yenye intaneti'],
            ['en' => 'A private list of addresses used only for church communication', 'sw' => 'Orodha ya faragha ya anwani inayotumika kwa mawasiliano ya kanisa pekee'],
        ],
        'skills' => [
            ['en' => 'Writing a short message with one clear request', 'sw' => 'Kuandika ujumbe mfupi wenye ombi moja lililo wazi'],
            ['en' => 'Sending a message without exposing every recipient', 'sw' => 'Kutuma ujumbe bila kufichua kila mpokeaji'],
        ],
        'pathway' => [
            ['en' => 'Open a church address and name two people who can use it', 'sw' => 'Fungua anwani ya kanisa na utaje watu wawili wanaoweza kuitumia'],
            ['en' => 'Ask members whether they want to receive email', 'sw' => 'Waulize waumini kama wanataka kupokea barua pepe'],
            ['en' => 'Send one regular message and keep a copy', 'sw' => 'Tuma ujumbe mmoja wa kawaida na uhifadhi nakala'],
            ['en' => 'Remove anyone who asks to stop', 'sw' => 'Ondoa yeyote anayeomba kusimamishwa'],
        ],
    ],
    'whatsapp-communication' => [
        'match' => ['internal-communication'],
        'purpose' => [
            'en' => 'A messaging group or broadcast keeps the congregation aligned between gatherings.',
            'sw' => 'Kikundi cha ujumbe au tangazo huweka kanisa sambamba kati ya mikutano.',
        ],
        'checklist' => [
            ['en' => 'A written purpose for the group or broadcast list', 'sw' => 'Madhumuni yaliyoandikwa ya kikundi au orodha ya matangazo'],
            ['en' => 'Named admins and a rule for what may be forwarded', 'sw' => 'Wasimamizi waliotajwa na kanuni ya kinachoruhusiwa kusambazwa'],
            ['en' => 'Consent before a person is added', 'sw' => 'Ridhaa kabla ya mtu kuongezwa'],
            ['en' => 'A distinction between urgent messages and everyday notices', 'sw' => 'Tofauti kati ya ujumbe wa dharura na taarifa za kila siku'],
        ],
        'use_cases' => [
            ['en' => 'Remind a ministry team about a midweek meeting', 'sw' => 'Ukumbushe timu ya huduma kuhusu mkutano wa katikati ya wiki'],
            ['en' => 'Send a short pastoral note that leaders have approved', 'sw' => 'Tuma ujumbe mfupi wa kichungaji ambao viongozi wameuidhinisha'],
        ],
        'equipment' => [
            ['en' => 'Phones with a messaging app and a data connection', 'sw' => 'Simu zenye programu ya ujumbe na muunganisho wa data'],
            ['en' => 'A written note of who administers the list', 'sw' => 'Andiko la nani anasimamia orodha'],
        ],
        'skills' => [
            ['en' => 'Keeping a group to its stated purpose', 'sw' => 'Kuweka kikundi kwenye madhumuni yake'],
            ['en' => 'Knowing when a message should not be forwarded', 'sw' => 'Kujua wakati ujumbe usipaswe kusambazwa'],
        ],
        'pathway' => [
            ['en' => 'Decide whether the church needs a team group, a member broadcast, or both', 'sw' => 'Amua kama kanisa linahitaji kikundi cha timu, tangazo la waumini, au vyote'],
            ['en' => 'Write the purpose and the forwarding rule', 'sw' => 'Andika madhumuni na kanuni ya usambazaji'],
            ['en' => 'Add only people who have agreed', 'sw' => 'Ongeza watu waliokubali pekee'],
            ['en' => 'Review the list each quarter and remove numbers that should not remain', 'sw' => 'Kagua orodha kila robo mwaka na uondoe nambari zisizopaswa kubaki'],
        ],
    ],
    'livestreaming' => [
        'match' => ['content-production', 'technology-readiness'],
        'purpose' => [
            'en' => 'A livestream lets people who cannot be in the room still hear the service.',
            'sw' => 'Utiririshaji wa moja kwa moja unawawezesha watu wasioweza kuwa ndani kusikia ibada.',
        ],
        'checklist' => [
            ['en' => 'A decision about which services are streamed', 'sw' => 'Uamuzi wa ibada zipi zinatiririshwa'],
            ['en' => 'A fixed view that shows the speaker clearly', 'sw' => 'Mwonekano uliowekwa unaoonyesha msemaji wazi'],
            ['en' => 'Sound that a remote listener can understand', 'sw' => 'Sauti ambayo msikilizaji wa mbali anaweza kuielewa'],
            ['en' => 'A person responsible for starting and ending the stream', 'sw' => 'Mtu anayehusika kuanza na kumaliza utiririshaji'],
            ['en' => 'A consent practice for people who may appear', 'sw' => 'Utaratibu wa ridhaa kwa watu wanaoweza kuonekana'],
        ],
        'use_cases' => [
            ['en' => 'Members who are away follow the Sunday service', 'sw' => 'Waumini wasiokuwepo wanafuata ibada ya Jumapili'],
            ['en' => 'A midweek teaching is available the same day', 'sw' => 'Mafundisho ya katikati ya wiki yanapatikana siku hiyo hiyo'],
        ],
        'equipment' => [
            ['en' => 'A camera or phone fixed so it does not move during the service', 'sw' => 'Kamera au simu iliyowekwa isisogee wakati wa ibada'],
            ['en' => 'A microphone placed for the speaker rather than only the room', 'sw' => 'Kipaza sauti kilichowekwa kwa msemaji na si kwa chumba pekee'],
            ['en' => 'A stable internet connection in the building', 'sw' => 'Intaneti thabiti ndani ya jengo'],
        ],
        'skills' => [
            ['en' => 'Starting a stream and checking that sound is arriving', 'sw' => 'Kuanza utiririshaji na kukagua kwamba sauti inafika'],
            ['en' => 'Framing a shot that respects the congregation', 'sw' => 'Kupanga picha inayoheshimu kusanyiko'],
        ],
        'pathway' => [
            ['en' => 'Choose the service and the channel the church will use consistently', 'sw' => 'Chagua ibada na njia ambayo kanisa litatumia kwa uthabiti'],
            ['en' => 'Test picture and sound with a listener outside the building', 'sw' => 'Jaribu picha na sauti na msikilizaji aliye nje ya jengo'],
            ['en' => 'Name the operator and a backup', 'sw' => 'Taja mwendeshaji na mbadala'],
            ['en' => 'Agree what is never shown, stream one service, and review it', 'sw' => 'Kubaliane kisichoonyeshwa kamwe, tiririsha ibada moja, kisha ikague'],
        ],
    ],
    'audio-video-systems' => [
        'match' => ['content-production-equipment', 'technology-readiness'],
        'purpose' => [
            'en' => 'People in the room need to hear and, when useful, see what is being said.',
            'sw' => 'Watu walio ndani wanahitaji kusikia na, inapofaa, kuona kinachosemwa.',
        ],
        'checklist' => [
            ['en' => 'A speaker can be heard at the back of the room', 'sw' => 'Msemaji anasikika nyuma ya chumba'],
            ['en' => 'Microphones for the voices that must be heard', 'sw' => 'Vipaza sauti kwa sauti zinazopaswa kusikika'],
            ['en' => 'Cables and power arranged so nobody trips', 'sw' => 'Nyaya na umeme vimepangwa ili mtu asijikwae'],
            ['en' => 'A person who switches the system on before the gathering', 'sw' => 'Mtu anayewasha mfumo kabla ya mkusanyiko'],
        ],
        'use_cases' => [
            ['en' => 'A large gathering where the speaker cannot be heard unaided', 'sw' => 'Mkutano mkubwa ambapo msemaji hasikiki bila msaada'],
            ['en' => 'Playing a short video during a teaching', 'sw' => 'Kucheza video fupi wakati wa mafundisho'],
        ],
        'equipment' => [
            ['en' => 'Microphones and speakers suited to the size of the room', 'sw' => 'Vipaza sauti na spika vinavyofaa ukubwa wa chumba'],
            ['en' => 'Stands, cables, and a simple way to mix the voices', 'sw' => 'Vishikilia, nyaya, na njia rahisi ya kuchanganya sauti'],
            ['en' => 'A safe place to store the equipment after the gathering', 'sw' => 'Mahali salama pa kuhifadhi vifaa baada ya mkusanyiko'],
        ],
        'skills' => [
            ['en' => 'Setting a volume that is clear without harsh feedback', 'sw' => 'Kuweka sauti iliyo wazi bila mlio mkali'],
            ['en' => 'Packing and checking the equipment after use', 'sw' => 'Kufungasha na kukagua vifaa baada ya matumizi'],
        ],
        'pathway' => [
            ['en' => 'Walk the room and note where speech is hard to hear', 'sw' => 'Tembea chumbani na uandike mahali hotuba isiposikika vizuri'],
            ['en' => 'List the fewest microphones and speakers that solve that', 'sw' => 'Orodhesha vipaza sauti na spika chache zinazotatua hilo'],
            ['en' => 'Assign an operator and a storage place', 'sw' => 'Mpe mtu jukumu la kuendesha na mahali pa kuhifadhi'],
            ['en' => 'Run a sound check before each public gathering', 'sw' => 'Fanya ukaguzi wa sauti kabla ya kila mkusanyiko wa umma'],
        ],
    ],
    'content-management' => [
        'match' => ['content-production', 'workflow', 'software'],
        'purpose' => [
            'en' => 'The church needs one place and one path for drafts, approval, and publishing.',
            'sw' => 'Kanisa linahitaji mahali pamoja na njia moja kwa rasimu, idhini, na uchapishaji.',
        ],
        'checklist' => [
            ['en' => 'A workspace the communication team can all open', 'sw' => 'Eneo la kazi ambalo timu yote ya mawasiliano inaweza kufungua'],
            ['en' => 'Status labels such as draft, approved, and published', 'sw' => 'Lebo za hali kama rasimu, imeidhinishwa, na imechapishwa'],
            ['en' => 'A named approver for public messages', 'sw' => 'Mwidhinishaji aliyetajwa kwa ujumbe wa umma'],
            ['en' => 'A calendar of what will be published', 'sw' => 'Kalenda ya kitakachochapishwa'],
        ],
        'use_cases' => [
            ['en' => 'A sermon summary moves from draft to an approved post', 'sw' => 'Muhtasari wa hubiri unahama kutoka rasimu hadi chapisho lililoidhinishwa'],
            ['en' => 'Leaders can find last month announcement', 'sw' => 'Viongozi wanaweza kupata tangazo la mwezi uliopita'],
        ],
        'equipment' => [
            ['en' => 'Shared digital storage the team can open', 'sw' => 'Hifadhi ya kidijitali ya pamoja ambayo timu inaweza kuifungua'],
            ['en' => 'A simple calendar the team already knows how to use', 'sw' => 'Kalenda rahisi ambayo timu tayari inajua kuitumia'],
        ],
        'skills' => [
            ['en' => 'Filing a draft where the approver can find it', 'sw' => 'Kuweka rasimu mahali mwidhinishaji anapoweza kuipata'],
            ['en' => 'Marking a message approved before it is public', 'sw' => 'Kuweka alama kuwa ujumbe umeidhinishwa kabla haujawekwa hadharani'],
        ],
        'pathway' => [
            ['en' => 'Choose one shared place for communication files', 'sw' => 'Chagua mahali pamoja pa faili za mawasiliano'],
            ['en' => 'Agree the steps from idea to published message', 'sw' => 'Kubaliane hatua kutoka wazo hadi ujumbe uliochapishwa'],
            ['en' => 'Put the next month items on a calendar', 'sw' => 'Weka mambo ya mwezi ujao kwenye kalenda'],
            ['en' => 'Use that path and stop publishing only from a private phone', 'sw' => 'Tumia njia hiyo na uache kuchapisha kutoka simu ya faragha pekee'],
        ],
    ],
    'digital-archives' => [
        'match' => ['data-management'],
        'purpose' => [
            'en' => 'An archive keeps sermons, photographs, and decisions available after the week they were made.',
            'sw' => 'Hifadhi huweka hotuba, picha, na maamuzi yapateke baada ya wiki yalipotolewa.',
        ],
        'checklist' => [
            ['en' => 'Folders arranged by year and ministry', 'sw' => 'Folda zilizopangwa kwa mwaka na huduma'],
            ['en' => 'File names that include a date', 'sw' => 'Majina ya faili yenye tarehe'],
            ['en' => 'A record of consent for photographs and stories', 'sw' => 'Kumbukumbu ya ridhaa kwa picha na hadithi'],
            ['en' => 'A second copy stored apart from the main copy', 'sw' => 'Nakala ya pili iliyohifadhiwa mbali na nakala kuu'],
        ],
        'use_cases' => [
            ['en' => 'Find a sermon from last year for a teaching series', 'sw' => 'Pata hubiri la mwaka jana kwa mfululizo wa mafundisho'],
            ['en' => 'Show what the church said at a previous public event', 'sw' => 'Onyesha kanisa lilichosema kwenye tukio la umma lililopita'],
        ],
        'equipment' => [
            ['en' => 'Storage large enough for audio and photographs', 'sw' => 'Hifadhi inayotosha kwa sauti na picha'],
            ['en' => 'A second copy on another device or separate storage', 'sw' => 'Nakala ya pili kwenye kifaa kingine au hifadhi tofauti'],
        ],
        'skills' => [
            ['en' => 'Naming a file so another person can find it', 'sw' => 'Kupatia faili jina ili mtu mwingine aipate'],
            ['en' => 'Recognising which files contain personal information', 'sw' => 'Kutambua faili zenye taarifa binafsi'],
        ],
        'pathway' => [
            ['en' => 'Decide what must be kept and for how long', 'sw' => 'Amua nini kihifadhiwe na kwa muda gani'],
            ['en' => 'Create folders by year and ministry', 'sw' => 'Tengeneza folda kwa mwaka na huduma'],
            ['en' => 'Move current files in and name them', 'sw' => 'Hamisha faili za sasa na uzipe majina'],
            ['en' => 'Make a backup and check that it opens', 'sw' => 'Tengeneza nakala rudufu na uhakikishe inafunguka'],
        ],
    ],
    'photography-systems' => [
        'match' => ['content-production'],
        'purpose' => [
            'en' => 'Photographs help the church show ministry truthfully and with consent.',
            'sw' => 'Picha husaidia kanisa kuonyesha huduma kwa ukweli na kwa ridhaa.',
        ],
        'checklist' => [
            ['en' => 'A camera or phone that can take a clear indoor picture', 'sw' => 'Kamera au simu inayoweza kupiga picha wazi ndani'],
            ['en' => 'Consent before children are photographed or a story is used', 'sw' => 'Ridhaa kabla ya watoto kupigwa picha au hadithi kutumika'],
            ['en' => 'A place to store the original photographs', 'sw' => 'Mahali pa kuhifadhi picha asili'],
            ['en' => 'A named photographer for major gatherings', 'sw' => 'Mpiga picha aliyetajwa kwa mikutano mikubwa'],
        ],
        'use_cases' => [
            ['en' => 'Illustrate a baptism story the family has agreed to share', 'sw' => 'Onesha hadithi ya ubatizo ambayo familia imekubali kushiriki'],
            ['en' => 'Record a community day for the church own report', 'sw' => 'Rekodi siku ya jamii kwa ripoti ya kanisa lenyewe'],
        ],
        'equipment' => [
            ['en' => 'A camera or phone that works in indoor light', 'sw' => 'Kamera au simu inayofanya kazi kwenye mwanga wa ndani'],
            ['en' => 'Spare power and a way to copy photographs the same day', 'sw' => 'Umeme wa ziada na njia ya kunakili picha siku hiyo hiyo'],
        ],
        'skills' => [
            ['en' => 'Taking a clear and respectful photograph', 'sw' => 'Kupiga picha iliyo wazi na yenye heshima'],
            ['en' => 'Asking for consent and recording it', 'sw' => 'Kuomba ridhaa na kuirekodi'],
        ],
        'pathway' => [
            ['en' => 'Name who may photograph public church events', 'sw' => 'Taja nani anayeruhusiwa kupiga picha za matukio ya umma ya kanisa'],
            ['en' => 'Write the consent rule, especially for children', 'sw' => 'Andika kanuni ya ridhaa, hasa kwa watoto'],
            ['en' => 'Store photographs in the shared archive the same week', 'sw' => 'Hifadhi picha kwenye hifadhi ya pamoja wiki hiyo hiyo'],
            ['en' => 'Review a photograph before it is posted publicly', 'sw' => 'Kagua picha kabla haijachapishwa hadharani'],
        ],
    ],
    'video-production' => [
        'match' => ['content-production'],
        'purpose' => [
            'en' => 'Short video lets the church explain a ministry to people who will not read a long page.',
            'sw' => 'Video fupi husaidia kanisa kueleza huduma kwa watu ambao hawatasoma ukurasa mrefu.',
        ],
        'checklist' => [
            ['en' => 'A steady way to record the speaker', 'sw' => 'Njia thabiti ya kumrekodi msemaji'],
            ['en' => 'Sound that is clearer than the room noise', 'sw' => 'Sauti iliyo wazi zaidi kuliko kelele ya chumba'],
            ['en' => 'A length the team can actually edit', 'sw' => 'Urefu ambao timu inaweza kuuhariri kweli'],
            ['en' => 'An approver who watches the video before it is public', 'sw' => 'Mwidhinishaji anayetazama video kabla haijawekwa hadharani'],
        ],
        'use_cases' => [
            ['en' => 'A two-minute invitation to a public event', 'sw' => 'Mwaliko wa dakika mbili kwa tukio la umma'],
            ['en' => 'A recorded testimony the speaker has approved', 'sw' => 'Ushuhuda uliorekodiwa ambao msemaji ameuidhinisha'],
        ],
        'equipment' => [
            ['en' => 'A camera or phone, a microphone close to the speaker, and a stand', 'sw' => 'Kamera au simu, kipaza sauti karibu na msemaji, na kishikilia'],
            ['en' => 'A computer or phone that can trim a clip', 'sw' => 'Kompyuta au simu inayoweza kukata klipu'],
        ],
        'skills' => [
            ['en' => 'Recording without blocking the congregation', 'sw' => 'Kurekodi bila kuwazuia walio kusanyikeni'],
            ['en' => 'Cutting a clip and adding a short caption', 'sw' => 'Kukata klipu na kuongeza maelezo mafupi'],
        ],
        'pathway' => [
            ['en' => 'Choose one kind of video the church will make regularly', 'sw' => 'Chagua aina moja ya video ambayo kanisa litatengeneza mara kwa mara'],
            ['en' => 'Test a recording and listen to it on a phone', 'sw' => 'Jaribu rekodi na uisikilize kwenye simu'],
            ['en' => 'Edit one short clip and have it approved', 'sw' => 'Hariri klipu fupi moja na ipewe idhini'],
            ['en' => 'Publish it and keep the original in the archive', 'sw' => 'Ichapishe na uhifadhi asili kwenye hifadhi'],
        ],
    ],
    'graphic-design' => [
        'match' => ['content-production'],
        'purpose' => [
            'en' => 'Simple, consistent visuals make church messages recognisable and readable.',
            'sw' => 'Picha rahisi na thabiti hufanya ujumbe wa kanisa utambulike na usomeke.',
        ],
        'checklist' => [
            ['en' => 'The church name written the same way each time', 'sw' => 'Jina la kanisa limeandikwa vivyo hivyo kila wakati'],
            ['en' => 'One or two colours and a readable type style', 'sw' => 'Rangi moja au mbili na mtindo wa maandishi unaosomeka'],
            ['en' => 'A template for an announcement and a template for a service slide', 'sw' => 'Kiolezo cha tangazo na kiolezo cha slaidi ya ibada'],
            ['en' => 'A rule that text must be readable on a phone', 'sw' => 'Kanuni kwamba maandishi yasomeke kwenye simu'],
        ],
        'use_cases' => [
            ['en' => 'A slide that shows the sermon title', 'sw' => 'Slaidi inayoonyesha kichwa cha hubiri'],
            ['en' => 'An event notice with the time, place, and who to contact', 'sw' => 'Taarifa ya tukio yenye muda, mahali, na nani wa kuwasiliana naye'],
        ],
        'equipment' => [
            ['en' => 'A computer or phone with a layout tool the team can learn', 'sw' => 'Kompyuta au simu yenye kifaa cha mpangilio ambacho timu inaweza kujifunza'],
            ['en' => 'The church name and any emblem stored in the shared archive', 'sw' => 'Jina la kanisa na nembo yoyote vimehifadhiwa kwenye hifadhi ya pamoja'],
        ],
        'skills' => [
            ['en' => 'Placing a short message so it can be read quickly', 'sw' => 'Kuweka ujumbe mfupi ili usomwe haraka'],
            ['en' => 'Keeping to the church colours and name', 'sw' => 'Kushikilia rangi na jina la kanisa'],
        ],
        'pathway' => [
            ['en' => 'Agree the name, colours, and type style', 'sw' => 'Kubaliane jina, rangi, na mtindo wa maandishi'],
            ['en' => 'Make one announcement template and one slide template', 'sw' => 'Tengeneza kiolezo kimoja cha tangazo na kimoja cha slaidi'],
            ['en' => 'Use those templates for a month', 'sw' => 'Tumia violezo hivyo kwa mwezi mmoja'],
            ['en' => 'Change only what people could not read', 'sw' => 'Badilisha tu kile watu wasichoweza kusoma'],
        ],
    ],
    'communication-databases' => [
        'match' => ['data-management'],
        'purpose' => [
            'en' => 'A communication list records who agreed to be contacted and why.',
            'sw' => 'Orodha ya mawasiliano inarekodi nani alikubali kuwasiliana naye na kwa nini.',
        ],
        'checklist' => [
            ['en' => 'Only people who agreed are on the list', 'sw' => 'Watu waliokubali pekee wako kwenye orodha'],
            ['en' => 'The reason for contact is written down', 'sw' => 'Sababu ya mawasiliano imeandikwa'],
            ['en' => 'A way to correct or delete a person details', 'sw' => 'Njia ya kusahihisha au kufuta taarifa za mtu'],
            ['en' => 'Access limited to named leaders', 'sw' => 'Ufikiaji umewekewa viongozi waliotajwa'],
        ],
        'use_cases' => [
            ['en' => 'Invite opted-in members to a members meeting', 'sw' => 'Alika waumini waliojiandikisha kwenye mkutano wa waumini'],
            ['en' => 'Know which households receive the weekly note', 'sw' => 'Jua kaya zipi zinapokea taarifa ya wiki'],
        ],
        'equipment' => [
            ['en' => 'A private spreadsheet or list the church controls', 'sw' => 'Jedwali au orodha ya faragha inayodhibitiwa na kanisa'],
            ['en' => 'A password or locked place for that file', 'sw' => 'Nenosiri au mahali palipofungwa kwa faili hiyo'],
        ],
        'skills' => [
            ['en' => 'Adding and removing a person without exposing the whole list', 'sw' => 'Kuongeza na kuondoa mtu bila kufichua orodha yote'],
            ['en' => 'Treating contact details as personal information', 'sw' => 'Kuchukulia mawasiliano kama taarifa binafsi'],
        ],
        'pathway' => [
            ['en' => 'Write why the church keeps contact details', 'sw' => 'Andika kwa nini kanisa linahifadhi mawasiliano'],
            ['en' => 'Start the list with people who have agreed', 'sw' => 'Anza orodha na watu waliokubali'],
            ['en' => 'Limit who can open it', 'sw' => 'Weka kikomo cha nani anaweza kuifungua'],
            ['en' => 'Review it twice a year and delete details that are no longer needed', 'sw' => 'Ikague mara mbili kwa mwaka na ufute taarifa zisizohitajika tena'],
        ],
    ],
    'internal-channels' => [
        'match' => ['internal-communication'],
        'purpose' => [
            'en' => 'Leaders and teams need a known channel so the same message reaches the people who must act.',
            'sw' => 'Viongozi na timu wanahitaji njia inayojulikana ili ujumbe ule ule uwafikie watu wanaopaswa kutenda.',
        ],
        'checklist' => [
            ['en' => 'A named channel for leaders and one for each ministry team', 'sw' => 'Njia iliyotajwa kwa viongozi na moja kwa kila timu ya huduma'],
            ['en' => 'A rule for urgent messages', 'sw' => 'Kanuni ya ujumbe wa dharura'],
            ['en' => 'Someone responsible for each channel', 'sw' => 'Mtu anayehusika kwa kila njia'],
            ['en' => 'A habit of confirming that the message was received', 'sw' => 'Tabia ya kuthibitisha kwamba ujumbe umepokelewa'],
        ],
        'use_cases' => [
            ['en' => 'Tell ministry leads that a service time has changed', 'sw' => 'Waambie viongozi wa huduma kwamba muda wa ibada umebadilika'],
            ['en' => 'Ask a team to prepare for a community day', 'sw' => 'Iombe timu kujiandaa kwa siku ya jamii'],
        ],
        'equipment' => [
            ['en' => 'The messaging, email, or notice method leaders will actually check', 'sw' => 'Njia ya ujumbe, barua pepe, au taarifa ambayo viongozi wataikagua kweli'],
            ['en' => 'A short written list of which channel is used for which purpose', 'sw' => 'Orodha fupi iliyoandikwa ya njia ipi inatumika kwa madhumuni gani'],
        ],
        'skills' => [
            ['en' => 'Sending one clear instruction', 'sw' => 'Kutuma agizo moja lililo wazi'],
            ['en' => 'Avoiding a second conflicting message on another channel', 'sw' => 'Kuepuka ujumbe wa pili unaokinzana kwenye njia nyingine'],
        ],
        'pathway' => [
            ['en' => 'List the groups that must hear decisions', 'sw' => 'Orodhesha makundi yanayopaswa kusikia maamuzi'],
            ['en' => 'Choose one channel for each group', 'sw' => 'Chagua njia moja kwa kila kundi'],
            ['en' => 'Tell those groups which channel to watch', 'sw' => 'Waambie makundi hayo ni njia ipi waangalie'],
            ['en' => 'Use it for a month and stop duplicate announcements', 'sw' => 'Itumie kwa mwezi mmoja na usitishe matangazo yanayojirudia'],
        ],
    ],
    'content-distribution' => [
        'match' => ['workflow', 'digital-platforms'],
        'purpose' => [
            'en' => 'A distribution workflow moves an approved message to the right channel at the right time.',
            'sw' => 'Mtiririko wa usambazaji unapeleka ujumbe ulioidhinishwa kwenye njia sahihi kwa wakati sahihi.',
        ],
        'checklist' => [
            ['en' => 'Only the approved wording is published', 'sw' => 'Maneno yaliyoidhinishwa pekee ndiyo yanachapishwa'],
            ['en' => 'Each channel has a named publisher', 'sw' => 'Kila njia ina mchapishaji aliyetajwa'],
            ['en' => 'The time of publication is written down', 'sw' => 'Muda wa kuchapisha umeandikwa'],
            ['en' => 'The team can tell where a message was sent', 'sw' => 'Timu inaweza kusema ujumbe ulitumwa wapi'],
        ],
        'use_cases' => [
            ['en' => 'The same Sunday invitation goes to the website, the messaging list, and social channels', 'sw' => 'Mwaliko ule ule wa Jumapili unaenda kwenye tovuti, orodha ya ujumbe, na njia za mitandao'],
            ['en' => 'A correction replaces the earlier message on every channel that used it', 'sw' => 'Sahihisho linabadilisha ujumbe wa awali kwenye kila njia iliyoutumia'],
        ],
        'equipment' => [
            ['en' => 'The channels the church has already decided to maintain', 'sw' => 'Njia ambazo kanisa tayari limeamua kuzitunza'],
            ['en' => 'A shared checklist of the publication steps', 'sw' => 'Orodha ya ukaguzi ya pamoja ya hatua za uchapishaji'],
        ],
        'skills' => [
            ['en' => 'Copying the approved wording without rewriting it in a hurry', 'sw' => 'Kunakili maneno yaliyoidhinishwa bila kuyaandika upya kwa haraka'],
            ['en' => 'Recording where the message went', 'sw' => 'Kurekodi ujumbe ulikwenda wapi'],
        ],
        'pathway' => [
            ['en' => 'List the channels that should receive public messages', 'sw' => 'Orodhesha njia zinazopaswa kupokea ujumbe wa umma'],
            ['en' => 'Write the order: approve, then publish, then record', 'sw' => 'Andika mpangilio: idhinisha, kisha chapisha, kisha rekodi'],
            ['en' => 'Name the person for each channel', 'sw' => 'Taja mtu kwa kila njia'],
            ['en' => 'Follow that order for the next four messages and repair any skipped step', 'sw' => 'Fuata mpangilio huo kwa ujumbe minne ijayo na rekebisha hatua iliyorukwa'],
        ],
    ],
];
