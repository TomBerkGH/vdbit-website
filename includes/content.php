<?php

declare(strict_types=1);

/**
 * Inhoud van de site op één plek. Zowel de homepage (index.php) als de MCP-server (mcp/index.php)
 * gebruiken dit bestand, dus een wijziging hier staat meteen op beide.
 */
return [
    'profile' => [
        'name'             => SITE['owner'],
        'company'          => SITE['name'],
        'role'             => 'Zelfstandig software developer en A.I.-specialist',
        'experience'       => 'Bijna 20 jaar softwareontwikkeling',
        'focus'            => 'MKB, met de nadruk op productiebedrijven (niet uitsluitend)',
        'location'         => SITE['city'],
        'specialisms'      => ['A.I.-integraties', 'Procesoptimalisatie', 'Maatwerksoftware', 'MCP-koppelingen (Model Context Protocol), bijvoorbeeld voor een ERP-systeem of FLEX', 'Machinedata uitlezen', 'A.I.-training en begeleiding'],
        'summary'          => 'Ik bouw software en A.I. voor het MKB, gekoppeld aan de systemen en machines die er al staan. De nadruk ligt op productiebedrijven, maar ik werk ook voor andere soorten bedrijven. Ook help ik mensen en bedrijven om zelf met A.I. te werken.',
        'about'            => [
            'Ik ben ' . SITE['owner'] . ', oprichter van ' . SITE['name'] . ' in ' . SITE['city'] . '. Ik ontwikkel al bijna 20 jaar software, de laatste jaren vooral met A.I.',
            'Ik ken de techniek en ik ken de productievloer. Ik weet hoe een productieproces loopt, waar het schuurt en wat software nodig heeft om door de mensen aan de machines gebruikt te worden. Zo is ook FLEX ontstaan, het platform voor onderhoud en productie dat ik zelf heb ontwikkeld. Diezelfde aanpak werkt ook buiten de productie: eerst kijken hoe het werk echt gaat, dan pas bouwen.',
            'Bij het programmeren en testen laat ik A.I. meewerken. Daardoor heb je eerder iets in handen om te proberen, en kunnen we bijsturen voordat er veel tijd in zit.',
        ],
    ],

    // 'icon' is alleen voor de homepage; de MCP-server laat het weg.
    'services' => [
        [
            'title' => 'A.I.-integraties',
            'text'  => 'Ik koppel taalmodellen en slimme analyses aan de software en gegevens die je al hebt, zodat A.I. meedraait in je gewone werk.',
            'icon'  => '<path d="M7 7h10v10H7zM10.5 10.5h3v3h-3zM9 3v4M15 3v4M9 17v4M15 17v4M3 9h4M3 15h4M17 9h4M17 15h4"/>',
        ],
        [
            'title' => 'MCP-koppelingen',
            'text'  => 'Ik bouw een MCP-laag boven op bedrijfssoftware, zodat een A.I.-assistent er veilig mee kan werken. Bijvoorbeeld voor een ERP-systeem, of voor FLEX, mijn eigen platform. Je stelt een vraag in gewone taal en krijgt antwoord uit je eigen systeem.',
            'icon'  => '<path d="M9 3v5M15 3v5M6 8h12v4l-4 4h-4l-4-4zM12 16v5"/>',
        ],
        [
            'title' => 'Procesoptimalisatie',
            'text'  => 'Samen brengen we in kaart waar tijd, materiaal en geld weglekken. Daarna pakken we dat aan met metingen, automatisering en, waar het past, A.I.',
            'icon'  => '<path d="M3 3v18h18M7 16l4-5 4 3 6-8M16.5 6H21v4.5"/>',
        ],
        [
            'title' => 'Maatwerksoftware',
            'text'  => 'Past standaardsoftware niet bij hoe jij werkt? Dan bouw ik webapplicaties en koppelingen die wel passen. Vaak staat er binnen enkele dagen een prototype dat je zelf kunt proberen.',
            'icon'  => '<path d="M8 7l-5 5 5 5M16 7l5 5-5 5M13.5 4l-3 16"/>',
        ],
        [
            'title' => 'Zelf aan de slag met A.I.',
            'text'  => 'Ik geef praktische workshops, denk mee over wat A.I. voor je bedrijf kan betekenen en begeleid je bij je eerste eigen toepassingen.',
            'icon'  => '<path d="M2 9l10-5 10 5-10 5zM6 11v6l6 3 6-3v-6M22 9v6"/>',
        ],
    ],

    'steps' => [
        ['title' => 'Kennismaking', 'text' => 'Een vrijblijvend gesprek over je bedrijf en waar het knelt. Je hoort eerlijk of ik iets voor je kan betekenen.'],
        ['title' => 'Verkenning', 'text' => 'Ik kijk mee op de vloer en in je systemen. Daarna krijg je een voorstel: wat we bouwen en wat je eraan hebt.'],
        ['title' => 'Bouwen', 'text' => 'Je krijgt snel een werkend prototype. We bouwen in korte stappen en sturen bij op wat de praktijk laat zien.'],
        ['title' => 'In gebruik', 'text' => 'We nemen het systeem in gebruik en ik blijf betrokken voor onderhoud en verbeteringen.'],
    ],

    // 'image' is alleen voor de homepage; de MCP-server laat het weg.
    'cases' => [
        [
            'title'   => 'Elk paneel volgen over de productievloer',
            'status'  => 'Lopend project',
            'context' => 'Producent van badkamermeubelen',
            'text'    => 'Vaste barcodescanners langs de productielijn leggen vast waar elk paneel is, welke route het volgt en wat er uitvalt. Het systeem heeft een eigen MCP-server. Vragen als “waar is dit paneel nu?” of “welke orders staan stil?” kun je daardoor gewoon aan een A.I.-assistent stellen, die het antwoord uit de productiedata haalt.',
            'tags'    => ['Industriële scanners', 'Traceability', 'MCP'],
            'link'    => null,
            'image'   => ['src' => 'assets/img/projecten/flex-paneelroute.webp', 'alt' => 'Scherm van FLEX met de route van één paneel langs vijf machines, met de tijd van elke scan (voorbeeldgegevens)', 'width' => 1400, 'height' => 923],
        ],
        [
            'title'   => 'Machines uitlezen en op tijd ingrijpen',
            'status'  => 'Onderdeel van FLEX',
            'context' => 'Machinemonitoring',
            'text'    => 'Een kleine industriële computer in de schakelkast leest energiemeters en barcodescanners uit en stuurt de gegevens naar FLEX. Zo zie je per uur, dag of maand wat je verbruikt, en waar elk product in de productie is.',
            'tags'    => ['Revolution Pi', 'Energiemeters', 'Barcodescanners'],
            'link'    => ['url' => 'https://flex-nexus.nl/machine-monitoring/', 'label' => 'Meer over machinemonitoring'],
            'image'   => ['src' => 'assets/img/projecten/revolution-pi-connect-5.webp', 'alt' => 'Drie uitvoeringen van de Revolution Pi Connect 5, een kleine industriële computer', 'width' => 1000, 'height' => 660],
        ],
        [
            'title'   => 'FLEX: onderhoud en voorraad op één plek',
            'status'  => 'Eigen platform',
            'context' => 'SaaS voor de industrie',
            'text'    => 'Een platform voor bedrijven die hun onderhoud nu nog op papier bijhouden: machines, werkorders, planning en voorraad. FLEX gebruikt A.I. om slijtage en storingen te voorspellen, ook voor kleinere bedrijven. Via de MCP-koppeling vraag je een A.I.-assistent bijvoorbeeld welke werkorders openstaan, of laat je hem er na jouw akkoord een aanmaken.',
            'tags'    => ['Assetbeheer', 'Werkorders', 'Voorspellend onderhoud', 'MCP'],
            'link'    => ['url' => 'https://flex-nexus.nl/', 'label' => 'Bekijk FLEX'],
            'image'   => ['src' => 'assets/img/projecten/flex-onderhoudsproject.webp', 'alt' => 'Scherm van FLEX met een groot onderhoudsproject: gegevens, kosten, budget en voortgang (voorbeeldgegevens)', 'width' => 1400, 'height' => 923],
        ],
    ],
];
