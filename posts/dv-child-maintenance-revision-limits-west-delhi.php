<?php
$P = [
  'slug'         => 'dv-child-maintenance-revision-limits-west-delhi.php',
  'title'        => 'DV Child Maintenance Upheld – Advocate Manish Jha',
  'meta'         => 'Delhi High Court upholds Rs 13,500 monthly child maintenance under the DV Act: revision cannot reappraise income findings built on admissions.',
  'h1'           => 'Two courts, one admission: why the revision against DV Act child maintenance failed',
  'crumb'        => 'DV Maintenance Revision',
  'kicker'       => 'Delhi High Court · 8 December 2026',
  'sub'          => 'A father who admitted a Rs 45,000 income in his reply, later claimed Rs 34,000, showed a Rs 61,086 salary credit and filed no tax returns could not call the resulting assessment perverse — and a working mother does not absolve the father of his duty to maintain the child.',
  'date'         => '2026-12-17',
  'date_display' => '17 December 2026',
  'category'     => 'Matrimonial & Family',
  'lead'         => '<p class="lead">In <em>Vineet Bhardwaj v. Sangeeta Bhardwaj &amp; Anr.</em>, CRL.REV.P.(MAT.) 682/2026, decided on 8 December 2026 and uploaded with the Delhi High Court\'s mid-December judgments, Justice Sachin Datta dismissed a father\'s revision against interim maintenance of Rs 13,500 per month awarded to his minor child under the Protection of Women from Domestic Violence Act, 2005, which the Appellate Court at Tis Hazari had already affirmed under Section 29 of the Act. The order restates the narrow compass of revisional jurisdiction over concurrent maintenance findings, and resolves the familiar complaint of "double maintenance" where parallel Family Court proceedings exist.</p>',
  'related'      => ['domestic-violence.php' => 'Domestic Violence', 'child-custody.php' => 'Child Custody', 'matrimonial-lawyer-in-delhi.php' => 'Matrimonial Matters'],
  'faqs'         => [
    ['How was the father\'s income assessed at Rs 60,000?', 'From his own documents and conduct: he admitted an income of Rs 45,000 per month in his reply before the Magistrate, later claimed Rs 34,000, his bank record showed a salary credit of Rs 61,086 for October 2023, and he filed no income tax returns. The JMFC (Mahila Court, West District) assessed his income at not less than Rs 60,000 and the mother\'s at about Rs 30,000, and fixed Rs 13,500 for the child.'],
    ['Does the mother\'s employment reduce the father\'s obligation?', 'No. The Appellate Court held — and the High Court found no reason to disturb — that the mother being employed does not relieve the father of his duty to maintain the child. Both parents\' incomes are considered in apportioning the child\'s needs, but the obligation itself is shared.'],
    ['What is the scope of revision against concurrent maintenance orders?', 'Narrow. Relying on Malkeet Singh Gill v. State of Chhattisgarh and Amit Kapoor v. Ramesh Chander, the Court held that revisional jurisdiction corrects patent defects and jurisdictional or legal errors; it is not an appellate re-appreciation of facts. Where the Magistrate and the Sessions Court have concurrently fixed a figure that is not perverse, the High Court will not re-do the arithmetic.'],
    ['What about the Rs 4,000 already being paid under the Family Court order?', 'The Family Court had fixed Rs 4,000 ad interim maintenance in 2024 in the Section 125 CrPC proceedings. The High Court directed that the petitioner may seek adjustment before the JMFC for amounts paid under that order — the standard mechanism that prevents duplication across the DV Act and Section 125 CrPC (now Section 144 BNSS) without defeating either order. He may also seek modification on genuinely changed circumstances, supported by an affidavit of disclosure.'],
  ],
  'sources'      => [
    ['label' => 'Vineet Bhardwaj v. Sangeeta Bhardwaj, CRL.REV.P.(MAT.) 682/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/58708122026CRLRMAT6822026_173813.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The litigation path</h2>
<div class="flow">
<div class="fstep"><h4>2023</h4><p>The mother files a DV complaint (MC No. 319/2023) and a separate maintenance petition before the Family Court (MT No. 297/2023). The minor child lives with her.</p></div>
<div class="fstep"><h4>April 2024</h4><p>The Family Court fixes ad interim maintenance of Rs 4,000 per month in the Section 125 CrPC proceedings.</p></div>
<div class="fstep"><h4>March 2025</h4><p>The JMFC (Mahila Court-05, West) awards the child interim maintenance of Rs 13,500 per month under the DV Act, assessing the father's income at not less than Rs 60,000.</p></div>
<div class="fstep"><h4>July 2026</h4><p>The ASJ-03, West District, Tis Hazari dismisses the father's appeal under Section 29 DV Act: the amount is reasonable, and the mother's employment does not absolve the father.</p></div>
<div class="fstep"><h4>December 2026</h4><p>The High Court dismisses the revision under Section 438 read with Section 442 BNSS.</p></div>
</div>

<h2>Why the income finding was unassailable</h2>
<p>The father's case in revision was that his salary is Rs 34,000 and that paying under two orders amounts to double maintenance for the same child. But the income assessment did not rest on guesswork: it rested on his own reply admitting Rs 45,000, a documented salary credit of Rs 61,086 for October 2023, the shifting figures he offered across pleadings, and the absence of income tax returns. Courts determining maintenance routinely draw adverse inferences from non-disclosure and inconsistent statements of income; the affidavit-of-assets discipline that governs Delhi maintenance practice exists precisely to foreclose this kind of dispute.</p>

<h2>The revisional standard</h2>
<p>Citing <em>Malkeet Singh Gill</em> and <em>Amit Kapoor</em>, the Court reiterated that a revisional court is not a second appellate court. It corrects patent defects, errors of jurisdiction or law, or findings no reasonable court could have reached. A concurrent assessment of interim maintenance, grounded in the payer's own admissions, is none of those things.</p>

<h2>The directions</h2>
<div class="check">
<p>Revision dismissed; the Rs 13,500 monthly maintenance stands, payable by the 10th of each month.</p>
<p>Adjustment may be sought before the JMFC for amounts paid under the Family Court's ad interim order — no double recovery.</p>
<p>Modification remains open on changed circumstances, with documents and an affidavit of disclosure.</p>
</div>

<div class="note">
<p>The order is a practical template for respondents in DV maintenance matters: the remedy against overlap is adjustment, not refusal to pay; and the remedy against quantum is a Section 29 appeal on the merits or a Section 25(2) application on changed circumstances — not a revision asking the High Court to re-weigh the payslips.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
