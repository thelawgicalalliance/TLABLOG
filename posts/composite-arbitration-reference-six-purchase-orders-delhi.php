<?php
$P = [
  'slug'         => 'composite-arbitration-reference-six-purchase-orders-delhi.php',
  'title'        => 'One Tribunal for Six Purchase Orders – Advocate Manish Jha',
  'meta'         => 'Delhi High Court allows a composite arbitration reference for six interlinked purchase orders run on a common account, appointing a sole arbitrator under Section 11.',
  'h1'           => 'Six purchase orders, one running account, one tribunal: Delhi High Court permits a composite arbitration reference',
  'crumb'        => 'Composite Reference',
  'kicker'       => 'Delhi High Court · 16 December 2026',
  'sub'          => 'Where transactions share a common purpose, materially identical clauses and a single reconciled account, forcing six separate arbitrations would serve nobody — but the claimant must still plead each order separately.',
  'date'         => '2026-12-23',
  'date_display' => '23 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>Ganges Internationale Private Limited v. Azure Power India Private Limited</em>, ARB.P. 1792/2026, decided on 16 December 2026, Justice Om Prakash Shukla of the High Court of Delhi referred disputes under six purchase and service orders — issued between 2016 and 2019 for the respondent\'s solar power projects — to a single arbitral tribunal. The order answers a question that recurs constantly in supply relationships documented through serial purchase orders: must each order go to its own arbitration, or can the whole account be decided at once?</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate', 'legal-notice-replies.php' => 'Legal Notices', 'delhi-high-court.php' => 'Delhi High Court', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters'],
  'faqs'         => [
    ['What was the dispute about?', 'Ganges claimed Rs 1.95 crore as outstanding under six purchase/service orders issued by Azure Power between August 2016 and October 2019, based on a running account reconciled in a Statement of Account of February 2023 that was not broken down order-wise. Each order contained an arbitration clause — Clause 17 in one, Clause 20 in the other five.'],
    ['Why did the respondent want six separate arbitrations?', 'Azure argued each purchase order was an independent contract, so each dispute required its own reference. Multiplicity is sometimes a litigation strategy: six arbitrations mean six sets of fees and six limitation battles. The Court instead applied the line of authority permitting a composite reference where transactions are interlinked, share a commonality of purpose, and are governed by materially identical arbitration clauses.'],
    ['Did the claimant get to pursue a single lump-sum claim?', 'No — and this is the balance the order strikes. The disputes go to one tribunal, but Ganges must file a separate statement of claim for each purchase order. Consolidation of forum is not consolidation of pleading: each contract\'s claims must still stand on their own.'],
    ['What happened to the three-arbitrator clause and the limitation objection?', 'Azure failed to nominate its arbitrator within 30 days, so the Court appointed a sole arbitrator. Limitation was left open for the tribunal, including whether Azure\'s email of 4 July 2023 amounts to an acknowledgment under Section 18 of the Limitation Act — a question that may prove decisive for the older orders.'],
  ],
  'sources'      => [
    ['label' => 'Ganges Internationale Pvt. Ltd. v. Azure Power India Pvt. Ltd., ARB.P. 1792/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/75216122026AA17922026_193648.pdf'],
    ['label' => 'Delhi High Court — latest judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The commercial setting</h2>
<p>Supply relationships in the infrastructure sector rarely live in one contract. A vendor is empanelled, purchase orders follow as projects demand, payments flow into a running account, and reconciliations happen years later. When the relationship sours, the paperwork presents a puzzle: six contracts, six arbitration clauses, one disputed balance. That was precisely the shape of this case — six orders for solar project works and supplies, a collective account, and a reconciled Statement of Account that did not attribute the outstanding Rs 1.95 crore order by order.</p>

<h2>The test for a composite reference</h2>
<p>Relying on its recent decision in <em>Gupta Traders v. Delhi Transco</em>, which follows the Supreme Court's reasoning in <em>P.R. Shah</em>, the Court applied a three-part enquiry:</p>
<div class="tiles">
<div class="tile"><h4>Common purpose</h4><p>All six orders served the same parties' dealings for the respondent's solar projects.</p></div>
<div class="tile"><h4>Interlinked dealings</h4><p>Payments and credits ran through a single running account, reconciled jointly in 2023.</p></div>
<div class="tile"><h4>Identical clauses</h4><p>The arbitration clauses were materially the same, so no party loses a bargained-for procedure.</p></div>
</div>
<p>Finding a "common factual substratum", the Court held all six orders could go to one tribunal — with the discipline that Ganges file a separate statement of claim per order, preserving the contractual individuality of each transaction within a single forum.</p>

<h2>Objections disposed of along the way</h2>
<table class="law">
<tr><th>Objection</th><th>Outcome</th></tr>
<tr><td>Pre-arbitral steps not exhausted</td><td>Rejected — the legal notice and Azure's reply showed the dispute had been squarely raised; invocation was not premature.</td></tr>
<tr><td>Claims time-barred</td><td>Left to the tribunal, including the effect of the 4 July 2023 email as a possible acknowledgment under Section 18, Limitation Act.</td></tr>
<tr><td>Three-member tribunal required</td><td>Azure's failure to nominate within 30 days forfeited the panel composition; a sole arbitrator was appointed, to proceed under DIAC rules with Section 12 disclosures.</td></tr>
</table>

<h2>Why the decision matters</h2>
<p>For suppliers, the order is a route map out of the multiplicity trap: plead the commonality — same parties, same project context, same clause, one account — and ask for a composite reference at the Section 11 stage itself. For buyers, it is a warning that serial purchase orders will not fragment liability into six expensive arbitrations, but also a reminder that each order's claims must still be separately pleaded and separately proved, where limitation and set-off defences can be run order by order.</p>
<p>The appointment practice on display is equally instructive: a party that sits on its right to nominate under a three-arbitrator clause loses it, and the referral court will default to a sole arbitrator through the Delhi International Arbitration Centre — quicker and cheaper for a claim of this size.</p>

<h2>Practical notes</h2>
<div class="check">
<p>Keep running accounts reconciled in writing and jointly signed; the reconciliation became the bridge connecting all six orders.</p>
<p>When invoking arbitration across multiple orders, list every order in the Section 21 notice and seek a composite reference expressly.</p>
<p>Respond to a nomination demand within 30 days or accept the court's choice of a sole arbitrator.</p>
</div>

<div class="note">
<p>All questions of arbitrability, jurisdiction and limitation remain open before the arbitrator. This article is for general information only and is not legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
