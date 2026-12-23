<?php
$P = [
  'slug'         => 'sole-arbitrator-despite-three-member-clause-ppa-delhi.php',
  'title'        => 'Sole Arbitrator Despite Panel Clause – Advocate Manish Jha',
  'meta'         => 'Delhi High Court appoints a sole arbitrator through DIAC in a Power Purchase Agreement dispute, despite the clause providing for a three-arbitrator panel.',
  'h1'           => 'Three-arbitrator clause, one-arbitrator order: Section 11 appointment practice in a Power Purchase Agreement dispute',
  'crumb'        => 'Arbitrator Appointed',
  'kicker'       => 'Delhi High Court · 8 December 2026',
  'sub'          => 'With both sides agreeing the disputes must be arbitrated, the Court saw no impediment to a sole arbitrator through DIAC — cheaper and faster than the panel the clause contemplated.',
  'date'         => '2026-12-23',
  'date_display' => '23 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>Sudhir Power Projects Ltd. v. Shri Jaipal Singh Sharma Trust</em>, ARB.P. 1689/2026, decided on 8 December 2026, Justice Om Prakash Shukla of the High Court of Delhi disposed of a Section 11 petition arising out of a Power Purchase Agreement of May 2018, directing the Delhi International Arbitration Centre to appoint a sole arbitrator — although the arbitration clause provided for a three-member panel with the President of the Institution of Engineers as appointing authority. The short order is a window into how referral courts in Delhi actually handle appointment petitions where arbitrability itself is undisputed.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate', 'legal-notice-replies.php' => 'Legal Notices', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Can a court appoint one arbitrator when the clause says three?', 'At the Section 11 stage, where the named appointment machinery has failed or the parties do not press it, courts regularly appoint a sole arbitrator in the interest of economy — particularly where both sides accept that the disputes must go to arbitration. The number of arbitrators is procedural machinery, not the essence of the bargain to arbitrate; a party that wants the panel must insist on it and work the clause\'s machinery in time.'],
    ['What happens to objections like limitation or arbitrability?', 'They survive. The order expressly leaves arbitrability, jurisdiction and limitation open to be raised before the arbitrator, consistent with the minimal-interference role of the referral court: it checks that an arbitration clause prima facie exists and that the petition is within time, and sends everything else to the tribunal.'],
    ['How does the DIAC route work?', 'Instead of naming an individual, the Court directs the Delhi International Arbitration Centre to appoint. The arbitrator must enter upon the reference within the time fixed (three weeks here), make disclosures under Section 12(2), and conduct the arbitration under DIAC rules with fees per the DIAC schedule — which caps costs predictably against the ad hoc alternative.'],
    ['Why does the appointing authority in the clause matter?', 'The clause named the President of the Institution of Engineers as appointing authority. Institutional appointing authorities in legacy contracts often prove slow or unresponsive, and once invocation fails to produce a tribunal, Section 11(6) lets a party bypass the stalled machinery and have the court (through DIAC) appoint instead.'],
  ],
  'sources'      => [
    ['label' => 'Sudhir Power Projects Ltd. v. Shri Jaipal Singh Sharma Trust, ARB.P. 1689/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/75208122026AA16892026_154918.pdf'],
    ['label' => 'Delhi High Court — latest judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The petition</h2>
<p>The petitioner invoked Section 11 of the Arbitration and Conciliation Act, 1996 for appointment of an arbitrator to decide disputes under a Power Purchase Agreement dated 29 May 2018. The arbitration clause — Clause 17.7(c) — provided for a three-arbitrator panel, named the President of the Institution of Engineers as appointing authority, fixed New Delhi as the venue, and subjected proceedings to the 1996 Act. Before the Court, both sides accepted that the clause was valid and the disputes had to go to arbitration; the only question was how the tribunal would be constituted.</p>

<h2>What the Court did</h2>
<div class="flow">
<div class="fstep"><h4>No impediment</h4><p>With arbitrability conceded, the Court found nothing preventing appointment of a sole arbitrator despite the panel clause.</p></div>
<div class="fstep"><h4>DIAC to appoint</h4><p>The Delhi International Arbitration Centre was directed to appoint the sole arbitrator.</p></div>
<div class="fstep"><h4>Timelines and disclosures</h4><p>Reference to be entered within three weeks of appointment, with Section 12(2) disclosures.</p></div>
<div class="fstep"><h4>DIAC rules and fees</h4><p>The arbitration proceeds under DIAC rules, with fees per the DIAC schedule.</p></div>
</div>
<p>Arbitrability, jurisdiction and limitation were expressly left to the arbitrator, and the petition was disposed of.</p>

<h2>The economics of one versus three</h2>
<p>A three-member tribunal triples the fee bill and multiplies scheduling friction; for mid-value commercial disputes it can make arbitration costlier than the claim justifies. Referral courts in Delhi have therefore developed a consistent practice: where the appointment machinery has broken down and no party insists on the panel, a sole arbitrator through DIAC is the default. The institutional route adds three further advantages worth weighing at the drafting stage:</p>
<div class="tiles">
<div class="tile"><h4>Predictable fees</h4><p>The DIAC schedule fixes fees to the amount in dispute, avoiding the open-ended ad hoc fee negotiations.</p></div>
<div class="tile"><h4>Administrative backbone</h4><p>Appointments, disclosures and timelines are tracked institutionally rather than left to party follow-up.</p></div>
<div class="tile"><h4>Speed to constitution</h4><p>Court-directed institutional appointment with a fixed entry timeline avoids the months lost to stalled appointing authorities.</p></div>
</div>

<h2>Drafting lessons from a 2018 clause</h2>
<p>The clause in this PPA is typical of its generation: a three-member panel, an external institutional dignitary as appointing authority, and no fallback. Eight years later, every one of those choices had to be worked around in court. Modern drafting does the opposite — a sole arbitrator for disputes below a threshold, an arbitral institution (not an office-holder) as appointing authority, and express incorporation of institutional rules so the machinery cannot stall.</p>

<h2>Practical notes</h2>
<div class="check">
<p>Invoke the clause's own machinery first and document its failure; that failure is what opens the Section 11(6) door.</p>
<p>If the panel composition matters to your client, say so in the reply to the Section 11 petition — silence is treated as acquiescence in a sole arbitrator.</p>
<p>Budget disputes against the DIAC fee schedule early; it often changes the settlement calculus.</p>
</div>

<div class="note">
<p>The Court's observations are limited to the appointment petition; all defences remain open in the arbitration. This article is for general information only and is not legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
