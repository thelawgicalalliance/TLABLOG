<?php
$P = [
  'slug'         => 'section-34-partial-setting-aside-severability-delhi.php',
  'title'        => 'Award Partly Set Aside: Severability – Advocate Manish Jha',
  'meta'         => 'Delhi High Court severs one patently illegal head from a 2016 construction award — an unreconciled aluminium quantity — while upholding the rest under Section 34.',
  'h1'           => 'One Bad Head Does Not Sink the Award: Severance Under Section 34',
  'crumb'        => 'Arbitration',
  'kicker'       => 'Delhi High Court · 11 December 2026',
  'sub'          => 'In Raheja Developers v. S.P. Contracts, the High Court upheld a construction award on almost every head but severed the aluminium component, where the arbitrator\'s allowed quantity contradicted his own findings — patent illegality warranting partial setting aside on the severability principle.',
  'date'         => '2026-12-14',
  'date_display' => '14 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>Raheja Developers Limited v. S.P. Contracts Private Limited</em> (O.M.P. (COMM) 13/2017, pronounced 11 December 2026), Justice Om Prakash Shukla of the High Court of Delhi partly allowed a Section 34 challenge to an award of 30 April 2016 (as corrected under Section 33) arising from civil and finishing works on a Gurgaon housing project. The award of about Rs 1.10 crore with 12% interest largely survived: the rejection of liquidated damages, rectification, wastage and overpayment counterclaims was upheld. But on one component — aluminium quantities under Claim 1 — the arbitrator\'s allowance contradicted his own finding of the material actually available, and the court set aside that component alone, applying the severability doctrine recognised in Gayatri Balasamy.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate', 'property-disputes.php' => 'Property Disputes', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Can a court set aside only part of an arbitral award?', 'Yes, where the offending part is severable from the rest — that is, it can be excised without disturbing the award\'s remaining logic. The Supreme Court\'s decision in Gayatri Balasamy recognised this course, and the present judgment applied it to remove a single quantity determination while preserving every other head.'],
    ['What made the aluminium finding patently illegal?', 'Internal contradiction. The arbitrator found that only about 2,200 kg of aluminium was available for execution, yet his disallowance addressed just one item while leaving a separate item of 5,816 kg unreconciled. An award whose conclusion contradicts its own findings crosses from error of appreciation into patent illegality under Section 34(2A).'],
    ['Why did the liquidated damages counterclaim fail?', 'The arbitrator had considered both parties\' contributions to the delay, the tacit extension of time, and the absence of proven loss. A reasoned rejection grounded in the record is immune from Section 34 interference, which does not reappreciate evidence.'],
    ['Did the court recalculate the award after severance?', 'No. It set aside the aluminium determination above the found quantity along with its consequential valuation, leaving the rest of the award intact. Computation consequences follow from the award as modified by excision — the court did not substitute its own figure.'],
  ],
  'sources'      => [
    ['label' => 'Raheja Developers Ltd. v. S.P. Contracts Pvt. Ltd., O.M.P. (COMM) 13/2017 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/75211122026OMPCOMM132017_140416.pdf'],
  ],
];
$BODY = <<<'HTML'
<h2>A decade-old dispute, a surgical outcome</h2>
<p>The underlying contract — civil and finishing works worth about Rs 7.25 crore on two towers, due for completion in 2012 — ended in foreclosure in July 2013, bank guarantee invocations, and arbitration before a retired judge. The award allowed the contractor about Rs 1.44 crore, corrected under Section 33 to Rs 1,09,74,511 with 12% simple interest. The developer's Section 34 petition, filed in 2017 and decided now, attacked nearly every head. The judgment is a study in how modern Section 34 review separates grievance from ground:</p>
<div class="tiles">
  <div class="tile"><strong>Upheld:</strong> rejection of the Rs 72.5 lakh liquidated damages counterclaim — delay was mutual, time stood tacitly extended, and no loss was proved.</div>
  <div class="tile"><strong>Upheld:</strong> rejection of rectification and plumbing damage claims — the follow-on contract covered balance work, not proven defects.</div>
  <div class="tile"><strong>Upheld:</strong> cement and tile wastage findings — not shown to be irrational, and reweighing them is forbidden territory.</div>
  <div class="tile"><strong>Set aside:</strong> the aluminium component of Claim 1 — the allowed quantity could not be reconciled with the arbitrator's own finding of what was available.</div>
</div>
<table class="law">
  <tr><th>Point</th><th>Detail</th></tr>
  <tr><td>Case</td><td>Raheja Developers Ltd. v. S.P. Contracts Pvt. Ltd.</td></tr>
  <tr><td>Number</td><td>O.M.P. (COMM) 13/2017</td></tr>
  <tr><td>Award</td><td>30 April 2016, corrected 16 September 2016 — Rs 1.10 crore + 12% interest</td></tr>
  <tr><td>Judge</td><td>Justice Om Prakash Shukla</td></tr>
  <tr><td>Decided</td><td>11 December 2026 — petition partly allowed; one component severed</td></tr>
</table>

<h2>The line between error and patent illegality</h2>
<p>Most of the petition failed for a single reason: it asked the court to prefer the developer's reading of the evidence to the arbitrator's. Section 34, as the judgment reiterates, permits neither reappreciation nor substitution. What it does police is the award's internal coherence. When a tribunal finds fact A (2,200 kg available) and awards on the footing of fact B (quantities far beyond it, unreconciled), the defect is visible on the award's face without touching the evidence — the signature of patent illegality under Section 34(2A). Severance then limits the remedy to the defect: the parties keep the nine findings that are sound and lose only the one that is not.</p>

<h2>Practical notes</h2>
<div class="check">
  <p>Frame Section 34 grounds around contradictions internal to the award — findings versus conclusions — rather than around the underlying merits.</p>
  <p>Where only one head is vulnerable, seek partial setting aside expressly; a petition that demands the whole award's annulment invites the court to save all of it.</p>
  <p>Contractors defending awards should map each head to the record cited by the arbitrator; heads anchored in signed documents and undisputed facts are effectively unassailable.</p>
</div>
<div class="note">Severance assumes the bad part can be excised without unravelling the rest; where heads are interdependent, partial setting aside may not be available, and each award must be assessed on its own structure.</div>
HTML;
include __DIR__ . '/post-layout.php';
