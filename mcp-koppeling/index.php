<?php

declare(strict_types=1);

require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/mailer.php';
require __DIR__ . '/../includes/mcp-tools.php';

$pageTitle = 'MCP-koppeling | VDB-IT';
$pageDescription = 'Koppel je AI-assistent aan de MCP-server van vdb-it.nl en vraag zelf naar ervaring, diensten en projecten.';

$content = require __DIR__ . '/../includes/content.php';
$tools = mcp_tools($content);
$mcpUrl = SITE['url'] . '/mcp';

$examples = [
    'Wie is ' . SITE['owner'] . ' en wat zijn de specialismen?',
    'Welke diensten biedt ' . SITE['name'] . ' aan voor een productiebedrijf?',
    'Geef een voorbeeld van een project met MCP in de industrie.',
    'Hoe verloopt een traject, van eerste gesprek tot werkend systeem?',
    'Stuur ' . SITE['owner'] . ' een bericht dat ik interesse heb in een A.I.-workshop.',
];

$curlExample = <<<BASH
curl -X POST {$mcpUrl} \\
  -H "Content-Type: application/json" \\
  -H "Accept: application/json, text/event-stream" \\
  -d '{"jsonrpc":"2.0","id":1,"method":"tools/call","params":{"name":"get_profile"}}'
BASH;

$vscodeConfig = json_encode(['servers' => ['vdb-it' => ['type' => 'http', 'url' => $mcpUrl]]], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
$cursorConfig = json_encode(['mcpServers' => ['vdb-it' => ['url' => $mcpUrl]]], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

$toolIcon = '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3v5M15 3v5M6 8h12v4l-4 4h-4l-4-4zM12 16v5"/></svg>';

require __DIR__ . '/../includes/header.php';
?>

<div class="mcp-page">
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-text mcp-intro">
            <h1>Praat met deze website via A.I.</h1>
            <p class="lede">
                Deze website heeft een eigen MCP-server. Koppel je A.I.-assistent eraan en stel zelf vragen over mijn
                ervaring, diensten en projecten, of laat de A.I. direct een bericht naar me sturen. Het is een kleine demo
                van wat ik bij klanten bouw: A.I. die rechtstreeks met je eigen systemen en data werkt.
            </p>
            <span class="on-air">Live</span>
            <div class="code-block code-block-solid">
                <span class="code-label">MCP-endpoint</span>
                <code><?= e($mcpUrl) ?></code>
            </div>
        </div>

        <div class="chat">
            <p class="chat-label">Voorbeeld van een gesprek</p>
            <p class="chat-question">Waarmee kan <?= e(SITE['owner']) ?> mij helpen?</p>
            <div class="chat-answer">
                <p class="chat-tool"><?= $toolIcon ?><code>list_services</code></p>
                <p>Volgens de website van <?= e(SITE['name']) ?> met:</p>
                <ul>
                    <?php foreach ($content['services'] as $service): ?>
                        <li><?= e($service['title']) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="mcp-explain">
            <div>
                <h2>Wat is MCP?</h2>
                <p>
                    Het <strong>Model Context Protocol</strong> is een open standaard waarmee A.I.-assistenten zoals Claude
                    veilig gegevens kunnen opvragen uit andere systemen. Een MCP-server biedt <em>tools</em> aan; de A.I.
                    bepaalt zelf welke tool hij nodig heeft om je vraag te beantwoorden.
                </p>
                <p>
                    In een fabriek kan dat een ERP-, MES- of traceability-systeem zijn. Je vraagt dan bijvoorbeeld
                    <em>&ldquo;welke orders lopen vandaag achter?&rdquo;</em> en de A.I. haalt het antwoord direct uit de bron.
                    Hier is de bron gewoon deze website.
                </p>
            </div>
            <ul class="mcp-facts">
                <li><span>Toegang</span><strong>Openbaar, geen account nodig</strong></li>
                <li><span>Rechten</span><strong>Lezen en een bericht sturen</strong></li>
                <li><span>Transport</span><strong>Streamable HTTP</strong></li>
                <li><span>Tools</span><strong><?= count($tools) ?></strong></li>
            </ul>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Koppelen in een minuut</h2>
        <div class="client-list">
            <article class="client">
                <h3><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v13H12l-5 4v-4H3z"/></svg>Claude <small>(web en desktop)</small></h3>
                <div>
                    <ol>
                        <li>Ga naar <em>Instellingen &rarr; Connectors</em>.</li>
                        <li>Kies <em>Aangepaste connector toevoegen</em>.</li>
                        <li>Vul als naam <code>VDB-IT</code> in en plak de URL van het endpoint.</li>
                        <li>Zet de connector aan in een gesprek en stel je vraag.</li>
                    </ol>
                </div>
            </article>

            <article class="client">
                <h3><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v16H3zM7 9l3 3-3 3M12.5 15H17"/></svg>Claude Code</h3>
                <div>
                    <p>Eén commando in je terminal:</p>
                    <div class="code-block code-block-solid">
                        <pre><code>claude mcp add --transport http vdb-it <?= e($mcpUrl) ?></code></pre>
                    </div>
                </div>
            </article>

            <article class="client">
                <h3><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 7l-5 5 5 5M16 7l5 5-5 5M13.5 4l-3 16"/></svg>VS Code <small>(GitHub Copilot)</small></h3>
                <div>
                    <p>Zet dit in <code>.vscode/mcp.json</code>:</p>
                    <div class="code-block code-block-solid">
                        <pre><code><?= e($vscodeConfig) ?></code></pre>
                    </div>
                </div>
            </article>

            <article class="client">
                <h3><svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3l14 9-6 1.5L10 20z"/></svg>Cursor</h3>
                <div>
                    <p>Zet dit in <code>~/.cursor/mcp.json</code>:</p>
                    <div class="code-block code-block-solid">
                        <pre><code><?= e($cursorConfig) ?></code></pre>
                    </div>
                </div>
            </article>
        </div>
        <p class="muted mcp-note">Andere A.I.-clients die MCP via HTTP ondersteunen, werken met dezelfde URL.</p>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>Probeer bijvoorbeeld</h2>
        <ul class="prompt-list">
            <?php foreach ($examples as $example): ?>
                <li>&ldquo;<?= e($example) ?>&rdquo;</li>
            <?php endforeach ?>
        </ul>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2>Beschikbare tools</h2>
        <div class="tool-table-wrap">
            <table class="tool-table">
                <thead>
                    <tr><th scope="col">Tool</th><th scope="col">Wat het oplevert</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($tools as $tool): ?>
                        <tr>
                            <td><code><?= e($tool['name']) ?></code></td>
                            <td><?= e($tool['summary']) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <h2 class="mcp-heading">A.I. die ook iets dóét</h2>
        <div class="mcp-explain mcp-explain-tight">
            <div>
                <p>
                    De meeste tools lezen alleen gegevens. Met <code>send_contact_request</code> kan je A.I.-assistent ook een
                    bericht naar mij sturen, bijvoorbeeld om een kennismaking aan te vragen. Je A.I. laat je eerst het bericht
                    zien en vraagt om bevestiging; het bericht komt bij mij binnen net als via het contactformulier.
                </p>
                <p>
                    Precies zo kan A.I. in jouw bedrijf een werkorder aanmaken, een storing melden of een order vrijgeven:
                    altijd met duidelijke grenzen en met de mens die bevestigt.
                </p>
            </div>
            <ul class="mcp-facts">
                <li><span>Ontvanger</span><strong>Altijd alleen <?= e(SITE['name']) ?></strong></li>
                <li><span>Bevestiging</span><strong>Door de gebruiker</strong></li>
                <li><span>Limiet</span><strong><?= MAIL_MCP_PER_CLIENT_PER_HOUR ?> per uur, <?= MAIL_MCP_TOTAL_PER_DAY ?> per dag</strong></li>
            </ul>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2>Of zonder koppelen, met WebMCP</h2>
        <div class="mcp-explain mcp-explain-tight">
            <div>
                <p>
                    Elke pagina van deze site biedt dezelfde tools ook aan via <strong>WebMCP</strong>, een nieuwe webstandaard
                    waarmee een A.I.-agent in je browser direct met een website werkt. Je hoeft dan niets in te stellen: de agent
                    ziet de tools zodra je de site opent, in plaats van knoppen te zoeken en formulieren in te vullen.
                </p>
                <p>
                    WebMCP is nog experimenteel en werkt alleen in browsers die het ondersteunen, zoals recente versies van
                    Chrome. Werkt het bij jou nog niet, gebruik dan de koppeling hierboven.
                </p>
            </div>
            <ul class="mcp-facts">
                <li><span>API</span><strong><code>document.modelContext</code></strong></li>
                <li><span>Instellen</span><strong>Niet nodig</strong></li>
                <li><span>Tools</span><strong>Dezelfde <?= count($tools) ?></strong></li>
            </ul>
        </div>

        <div class="mcp-dev">
            <div>
                <h2 class="mcp-heading">Voor ontwikkelaars</h2>
                <p>
                    De server bestaat uit een paar eenvoudige PHP-bestanden, zonder framework. Hij spreekt JSON-RPC 2.0 via
                    Streamable HTTP, zonder sessies: elke POST krijgt direct een JSON-antwoord. Ondersteunde protocolversies:
                    <?= implode(', ', array_map(static fn (string $version): string => '<code>' . e($version) . '</code>', MCP_PROTOCOL_VERSIONS)) ?>.
                </p>
                <a class="btn-github btn-github-light" href="<?= e(SITE['github']) ?>/blob/main/mcp/index.php" target="_blank" rel="noopener">
                    <?= github_icon() ?>
                    <span>Bekijk de MCP-server op GitHub</span>
                    <span aria-hidden="true">&nearr;</span>
                </a>
            </div>
            <div class="code-block code-block-solid">
                <span class="code-label">Zelf proberen met curl</span>
                <pre><code><?= e($curlExample) ?></code></pre>
            </div>
        </div>
    </div>
</section>

<section class="section band-green">
    <div class="container">
        <div class="mcp-cta">
            <div>
                <h2>Dit ook voor jouw systemen?</h2>
                <p>Ik bouw MCP-koppelingen op ERP, MES, traceability en maatwerksoftware, zodat je team A.I. kan laten werken met de eigen bedrijfsdata.</p>
            </div>
            <a class="btn" href="/#contact">Plan een kennismaking</a>
        </div>
    </div>
</section>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
