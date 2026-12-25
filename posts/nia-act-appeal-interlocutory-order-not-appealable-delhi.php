<?php
$P = [
  'slug'         => 'nia-act-appeal-interlocutory-order-not-appealable-delhi.php',
  'title'        => 'NIA Act Appeals: Interlocutory Bar Holds – Advocate Manish Jha',
  'meta'         => 'Delhi High Court holds that a Special Court order taking interception orders on record is interlocutory and not appealable under Section 21 of the NIA Act.',
  'h1'           => 'Not every Special Court order can be appealed: Delhi High Court applies the interlocutory bar under Section 21, NIA Act',
  'crumb'        => 'NIA Act: Appealability',
  'kicker'       => 'Delhi High Court · 21 December 2026',
  'sub'          => 'An order permitting interception orders to be placed on record decides no right of the parties — so the statutory appeal does not lie.',
  'date'         => '2026-12-25',
  'date_display' => '25 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Rashid Zafar Raq v. National Investigation Agency</em>, CRL.A. 1263/2026, decided on 21 December 2026, a Division Bench of the High Court of Delhi comprising Justice Prathiba M. Singh and Justice Dinesh Bhatt held that an appeal under Section 21(4) of the NIA Act, 2008 does not lie against a Special Court order permitting the NIA to place two interception orders on record. The order was procedural and interlocutory — it decided no right of the parties — and the appeal was ultimately dismissed as withdrawn, with liberty to the appellant to pursue other remedies.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bail-lawyer-in-delhi.php' => 'Bail Matters', 'bns-converter.php' => 'BNS Converter'],
  'faqs'         => [
    ['What had the Special Court allowed?', 'On the NIA\'s application under Section 173(5) and (6) CrPC read with Section 46 of the UAPA, the Special Court on 29 September 2026 permitted two interception orders — one of the NIA dated 17 December 2018 and one of the Ministry of Home Affairs dated 26 December 2018 — to be placed on record, on the condition that they be supplied to all accused at least ten days before any intercepted-call evidence is tendered.'],
    ['Why was the appeal not maintainable?', 'Section 21(1) of the NIA Act permits appeals to the High Court only from a judgment, sentence or order of the Special Court that is "not an interlocutory order". Relying on Wasim Akram Malik v. NIA (Delhi High Court, 2017) and the Supreme Court\'s classic test in Central Bank of India v. Gokal Chand (1967), the Bench held that an order merely regulating what documents enter the record is a procedural step deciding no right — squarely interlocutory.'],
    ['What is the test for an interlocutory order in this context?', 'Whether the order decides a right or liability of the parties, or merely advances the proceedings procedurally. Orders on adjournments, summoning of documents, or the sequence of evidence fall on the procedural side; orders on charge, discharge, bail in UAPA matters (separately appealable under Section 21(4)) and final judgments fall on the substantive side.'],
    ['What remedy remains for the accused?', 'The appellant sought and received liberty to pursue other remedies — in practice, objections to the admissibility and legality of the interceptions can be pressed before the Special Court when the evidence is tendered, and an aggrieved party may invoke the High Court\'s extraordinary jurisdiction in an appropriate case. The ten-day advance supply condition preserves that opportunity.'],
  ],
  'sources'      => [
    ['label' => 'Rashid Zafar Raq v. National Investigation Agency, CRL.A. 1263/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/78021122026CRLA12632026_174610.pdf'],
    ['label' => 'Delhi High Court — latest judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The setting</h2>
<p>The appeal arose from SC No. NIA/36/2026, a UAPA prosecution arising out of RC-38/2018/NIA/DLI (<em>NIA v. Mufti Mohd. Suhail and Ors.</em>). Intercepted communications are often central to such prosecutions, and the lawfulness of the interception — who authorised it, when, and under what power — is fought hard. The accused\'s instinct is to attack the authorisations the moment they surface. The question here was <em>where</em> that attack can be mounted: immediately, by statutory appeal, or at trial, when the evidence is tendered.</p>

<h2>The appealability framework under the NIA Act</h2>
<table class="law">
<tr><th>Order of the Special Court</th><th>Appealable under Section 21?</th></tr>
<tr><td>Judgment and sentence</td><td>Yes — to a Division Bench, within thirty days</td></tr>
<tr><td>Order granting or refusing bail</td><td>Yes — Section 21(4) expressly covers bail orders</td></tr>
<tr><td>Order on charge or discharge</td><td>Generally treated as substantive, not interlocutory</td></tr>
<tr><td>Procedural orders — documents on record, adjournments, scheduling</td><td>No — interlocutory orders are excluded by Section 21(1)</td></tr>
</table>
<p>The Bench applied <em>Central Bank of India v. Gokal Chand</em>: an interlocutory order is one that decides no right or liability and merely keeps the proceedings moving. Permitting documents onto the record — with a safeguard ensuring advance supply to the accused — is the paradigm procedural step.</p>

<h2>Why the safeguard mattered</h2>
<p>The Special Court\'s condition that the interception orders be supplied to all accused at least ten days before intercepted-call evidence is tendered preserves the defence\'s real opportunity: admissibility, legality and the statutory preconditions for interception can all be contested at the point the prosecution seeks to use the material. Nothing is foreclosed by the document entering the record.</p>

<h2>Practical notes for special-statute appeals</h2>
<div class="check">
<p>Check the appeal provision before filing: special statutes like the NIA Act define their own appellate windows and exclusions, and the CrPC/BNSS default rules do not fill the gaps.</p>
<p>An appeal dismissed as withdrawn with liberty costs little; an appeal dismissed as not maintainable after full contest costs time in a custody matter — assess maintainability first.</p>
<p>Attack interception evidence where the statute locates the fight: at tender, on admissibility and authorisation, with the advance-supply window used to prepare that challenge.</p>
</div>

<div class="note">
<p>The thirty-day limitation under Section 21(5) of the NIA Act (extendable to ninety days) is strictly watched in these appeals. This article is for general information only and is not legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
