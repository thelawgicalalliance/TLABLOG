<?php
$P = [
  'slug'         => 'closing-dv-case-settlement-routes.php',
  'title'        => 'Closing a DV Case After Settlement – Advocate Manish Jha',
  'meta'         => 'How a settled DV Act case is actually closed: withdrawal before the Magistrate, consent orders, quashing under Section 528 BNSS, and what cannot be waived.',
  'h1'           => 'The Parties Have Settled — How Is a DV Act Case Actually Closed?',
  'crumb'        => 'Settling DV Cases',
  'kicker'       => 'Practice Explainer · 30 December 2026',
  'sub'          => 'A signed settlement deed does not, by itself, end proceedings under the Protection of Women from Domestic Violence Act. This explainer walks through the routes that do — and the terms that survive any settlement.',
  'date'         => '2026-12-30',
  'date_display' => '30 December 2026',
  'category'     => 'Matrimonial & Family',
  'lead'         => '<p class="lead">Matrimonial settlements — in mediation, before counselling cells, or privately — typically promise to close "all cases", and the application under Section 12 of the DV Act is almost always on the list. But the DV Act proceeding is a live judicial proceeding with interim orders, accrued amounts and sometimes breach prosecutions attached; it ends only when a court ends it. The closing mechanics differ depending on the stage, on whether orders already exist, and on whether a Section 31 prosecution for breach has been set in motion.</p>',
  'related'      => ['domestic-violence.php' => 'Domestic Violence', 'matrimonial-lawyer-in-delhi.php' => 'Matrimonial Matters', '498-lawyer-in-delhi.php' => 'Section 498A / BNS 85', 'blog.php' => 'Legal Articles'],
  'faqs'         => [
    ['Can a Section 12 application simply be withdrawn?', 'Yes — the aggrieved person who filed it may seek its withdrawal, and the Magistrate records the statement and dismisses it as withdrawn or as settled. The sound practice is for both parties to appear, for the settlement terms to be placed on record, and for the withdrawal statement to acknowledge receipt of any settlement amounts, so the closure is proof against second thoughts.'],
    ['What happens to interim orders and accrued arrears?', 'Interim protection, residence and monetary orders fall with the application, but amounts already accrued are a vested entitlement unless expressly dealt with. A settlement should state in terms whether arrears of interim maintenance are paid, adjusted against the settlement amount, or waived — and the waiver should be recorded in the withdrawal statement before the Magistrate.'],
    ['When is quashing before the High Court needed?', 'Where closure must be achieved without the complainant\'s cooperative appearance, where a Section 31 breach prosecution (a criminal offence) has to be ended, or where the parties want a comprehensive order sweeping up the DV case along with FIRs and other proceedings as part of a composite settlement — typically alongside a mutual consent divorce. The petition is filed under Section 528 BNSS (the successor to Section 482 CrPC), with both parties appearing and the settlement annexed.'],
    ['Can a child\'s rights be settled away?', 'No. Maintenance and custody arrangements for children are always subject to the court\'s supervision; a clause by which a mother gives up the child\'s maintenance binds no one, and courts examine composite settlements to ensure the child\'s entitlements are preserved or adequately capitalised.'],
  ],
  'sources'      => [
    ['label' => 'Protection of Women from Domestic Violence Act, 2005 — India Code', 'url' => 'https://www.indiacode.nic.in/handle/123456789/2031'],
    ['label' => 'Bharatiya Nagarik Suraksha Sanhita, 2023 — India Code', 'url' => 'https://www.indiacode.nic.in/handle/123456789/20099'],
  ],
];
$BODY = <<<'HTML'
<h2>Choosing the route</h2>
<table class="law">
<tr><th>Stage and situation</th><th>Closing mechanism</th></tr>
<tr><td>Application pending, no orders yet, parties cooperative</td><td>Joint appearance; settlement on record; withdrawal under the aggrieved person\'s statement</td></tr>
<tr><td>Interim orders and arrears exist</td><td>Settlement dealing expressly with arrears; alteration or revocation of orders under Section 25(2); then withdrawal</td></tr>
<tr><td>Final orders already passed, parties settle later</td><td>Application under Section 25(2) to revoke or modify in light of the settlement and changed circumstances</td></tr>
<tr><td>Breach prosecution under Section 31 pending</td><td>Quashing before the High Court under Section 528 BNSS on the basis of the settlement</td></tr>
<tr><td>Composite settlement: DV case + FIR + divorce</td><td>Mutual consent divorce in the Family Court; quashing petition for the criminal matters; withdrawal or consent disposal of the DV case, cross-referencing the deed</td></tr>
</table>

<h2>What a settlement deed should say about the DV case</h2>
<div class="flow">
<div class="fstep"><strong>Identify the proceeding precisely.</strong> Case number, court, and the orders subsisting in it. "All pending cases" without enumeration invites disputes about what was included.</div>
<div class="fstep"><strong>Stage the payments against the closures.</strong> Standard structure: a tranche on the first motion of divorce, a tranche on withdrawal of the DV case and quashing of the FIR, the last on the second motion. Each closure step is matched to a payment, protecting both sides.</div>
<div class="fstep"><strong>Deal with arrears and stridhan expressly.</strong> State whether interim maintenance arrears stand paid or waived, and record the return of stridhan and documents, with lists.</div>
<div class="fstep"><strong>Preserve what cannot be waived.</strong> Children\'s maintenance, custody and visitation need their own clauses, framed as arrangements subject to court approval rather than as barter.</div>
</div>

<h2>Why courts scrutinise DV settlements</h2>
<p>The DV Act is a protective statute, and Magistrates ensure a withdrawal is informed and voluntary — particularly where the aggrieved person appears without counsel or the settlement amounts look illusory. Expect the court to ask the aggrieved person directly whether she has received what the deed promises and whether she is acting of her own volition. A closure built on a part-performed settlement is fragile: if payments fail after withdrawal, the remedy is enforcement of the settlement or fresh proceedings on fresh causes, both slower than the leverage that was given up. Sequencing — closure against payment, step by step — is therefore not mistrust but good practice.</p>

<div class="check">
<p>Never treat the deed as self-executing: every pending proceeding needs its own closing order.</p>
<p>Record withdrawal statements that acknowledge receipt of amounts, not just intention to settle.</p>
<p>Where a Section 31 prosecution exists, budget for a quashing petition — the Magistrate cannot simply drop a criminal breach case on consent.</p>
<p>Keep certified copies of every closure order with the deed; they are the defence against revival attempts.</p>
</div>

<div class="note">
<p>This is a general explainer on closing settled proceedings under the Protection of Women from Domestic Violence Act, 2005, for information only. Settlement structures must be tailored to each matter; nothing here is legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
