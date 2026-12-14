<?php
$P = [
  'slug'         => 'anticipatory-bail-sessions-or-high-court-first-delhi.php',
  'title'        => 'Anticipatory Bail: Which Court First? – Advocate Manish Jha',
  'meta'         => 'Section 482 BNSS gives the Sessions Court and High Court concurrent anticipatory bail jurisdiction. How applicants in Delhi choose the forum — and what each choice costs.',
  'h1'           => 'Sessions Court or High Court: Choosing the Forum for Anticipatory Bail',
  'crumb'        => 'Anticipatory Bail',
  'kicker'       => 'Procedure Explainer · Section 482 BNSS',
  'sub'          => 'The anticipatory bail provision names two courts in the same breath — the High Court and the Court of Session. That concurrence creates the first strategic decision in every pre-arrest matter: where to file, in what order, and with what consequences for the application that follows.',
  'date'         => '2026-12-14',
  'date_display' => '14 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">Section 482 of the Bharatiya Nagarik Suraksha Sanhita, 2023 — the successor to Section 438 CrPC — empowers a person apprehending arrest in a non-bailable offence to seek directions for pre-arrest bail from "the High Court or the Court of Session". Both forums hold the full power; neither provision ranks them. Yet in Delhi practice the choice of forum is anything but neutral: it affects speed, the depth of hearing, the room left for a second attempt, and how the application is perceived. This explainer sets out the considerations, without reference to the facts of any particular case.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Must an applicant go to the Sessions Court before the High Court?', 'The statute imposes no such condition — jurisdiction is concurrent. But the prevailing practice expects the Sessions Court to be approached first in the ordinary course, with a direct High Court filing reserved for special circumstances the applicant should spell out. A petition that explains why it starts at the High Court is received very differently from one that silently skips a rung.'],
    ['Does rejection by the Sessions Court bar the High Court?', 'No. A fresh application before the High Court after a Sessions rejection is maintainable — it is an independent invocation of concurrent power, not an appeal. The High Court considers the matter afresh, though it will read the Sessions order and expect the applicant to meet its reasoning.'],
    ['Must earlier applications be disclosed?', 'Always. Every anticipatory bail application must disclose prior applications and their outcomes, in any forum. Suppression is treated as an abuse of process and can sink an otherwise good case — and the protection, if obtained by concealment, is vulnerable to cancellation.'],
    ['What happens to interim protection when the forum changes?', 'Interim protection granted by the Sessions Court ends with the application\'s disposal there, unless extended. Counsel moving to the High Court should seek interim protection in the fresh application at the first listing, and time the transition so no unprotected gap opens between the two.'],
  ],
  'sources'      => [
    ['label' => 'Bharatiya Nagarik Suraksha Sanhita, 2023 — India Code', 'url' => 'https://www.indiacode.nic.in/'],
    ['label' => 'District Courts of Delhi', 'url' => 'https://delhidistrictcourts.nic.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>What the concurrence actually means</h2>
<p>Concurrent jurisdiction gives the applicant a choice, not a double right exercised simultaneously. Filing in both courts at once is an abuse; filing seriatim — Sessions first, High Court on rejection — is the ordinary and accepted sequence. The design serves two values: proximity (the Sessions Court sits close to the record, the police file and local realities) and oversight (the High Court remains available with fuller supervisory authority where the first forum errs).</p>

<h2>The case for starting at Sessions</h2>
<div class="tiles">
  <div class="tile"><strong>Speed.</strong> Listing is typically faster, and status reports arrive from the local police without the longer administrative loop of the High Court.</div>
  <div class="tile"><strong>Two opportunities.</strong> A Sessions rejection leaves the High Court open; a High Court rejection leaves only the Supreme Court — a far steeper climb.</div>
  <div class="tile"><strong>Record-building.</strong> The Sessions hearing surfaces the prosecution's stance and the investigating officer's material, letting counsel refine the case before the High Court if needed.</div>
  <div class="tile"><strong>Perception.</strong> Courts value orderly recourse; respecting the hierarchy costs nothing and signals a bona fide applicant.</div>
</div>

<h2>When a direct High Court filing is justified</h2>
<p>Special circumstances, candidly pleaded, justify beginning at the High Court. Recurring examples in practice: the apprehended arrest arises from proceedings already pending before the High Court; the matter involves multiple FIRs across districts where a single forum is more efficient; the applicant holds a position, or the case a sensitivity, that makes the local forum genuinely unsuitable; or the urgency is such that the Sessions route cannot realistically protect the applicant in time. The petition should state the special circumstance in terms — the omission, more than the choice itself, is what draws adverse comment.</p>

<h2>Sequencing, disclosure and the second application</h2>
<div class="flow">
  <div class="fstep"><strong>Application at Sessions.</strong> Full disclosure of the FIR, the apprehension's basis, and any earlier applications; interim protection sought pending the status report.</div>
  <div class="fstep"><strong>On rejection.</strong> Obtain the order copy immediately; the High Court application must annex it and answer its reasoning head-on rather than repeating the first draft.</div>
  <div class="fstep"><strong>At the High Court.</strong> A fresh, independent consideration — but one conducted with the Sessions order on the table. New grounds and changed circumstances carry particular weight.</div>
  <div class="fstep"><strong>Thereafter.</strong> A further application lies only on genuinely changed circumstances; repetition invites dismissal with observations that follow the applicant into the trial.</div>
</div>

<h2>Practical notes</h2>
<div class="check">
  <p>Decide the forum on the first day, not after drafting: the petition's structure — especially the special-circumstances paragraph — depends on it.</p>
  <p>Never leave an unprotected window between forums; calendar the Sessions disposal and the High Court filing as one continuous operation.</p>
  <p>Disclose every prior application, including withdrawn ones; the cheapest way to lose anticipatory bail is to let the prosecutor reveal what the petition did not.</p>
</div>
<div class="note">This is a general explainer on forum choice under Section 482 BNSS and reflects common practice in Delhi; it is not advice on any pending matter, and individual cases turn on their own facts and the court's discretion.</div>
HTML;
include __DIR__ . '/post-layout.php';
