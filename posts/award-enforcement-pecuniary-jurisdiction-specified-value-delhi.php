<?php
$P = [
  'slug'         => 'award-enforcement-pecuniary-jurisdiction-specified-value-delhi.php',
  'title'        => 'Enforcing Awards: Which Court? Value Test – Advocate Manish Jha',
  'meta'         => 'Delhi High Court holds pecuniary jurisdiction over award enforcement is fixed by the specified value of claims before the tribunal, not the amount awarded.',
  'h1'           => 'The decree holder\'s first battle: which court enforces the award?',
  'crumb'        => 'Award Enforcement Forum',
  'kicker'       => 'Delhi High Court · 18 December 2026',
  'sub'          => 'Pecuniary jurisdiction over a Section 36 enforcement petition is tested by the specified value of the claims and counterclaims placed before the arbitral tribunal — not by the amount finally awarded or the sum sought in execution, the Court held, rejecting the Union of India\'s objection.',
  'date'         => '2026-12-20',
  'date_display' => '20 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>M/s S and S Engineers v. Union of India</em>, OMP (ENF.) (COMM.) 112/2026, decided on 18 December 2026, Justice Om Prakash Shukla of the High Court of Delhi — opening with the Privy Council\'s lament that the plight of a decree holder begins when he obtains the decree — rejected the judgment debtor\'s preliminary objection that the Court lacked pecuniary jurisdiction to enforce a Rs 1.16 crore arbitral award. The Court held that for enforcement petitions under Section 36 of the Arbitration and Conciliation Act, 1996, jurisdiction is measured by the specified value of the dispute as placed before the tribunal — claims and counterclaims — under Sections 10 and 12 of the Commercial Courts Act, and ordered the Union to file its affidavit of assets.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate', 'delhi-high-court.php' => 'Delhi High Court', 'legal-notice-replies.php' => 'Legal Notices', 'property-disputes.php' => 'Property Disputes'],
  'faqs'         => [
    ['What fixes the pecuniary jurisdiction for enforcing a domestic commercial award?', 'The specified value of the arbitration — the aggregate of claims and counterclaims as placed before the arbitral tribunal, computed under Section 12(2) of the Commercial Courts Act — including interest claimed up to invocation, but excluding pendente lite and post-award interest. If that value exceeds Rs 2 crore, the Delhi High Court\'s commercial division has jurisdiction, even if the award or the execution claim is smaller.'],
    ['Why not the amount actually awarded?', 'Because jurisdiction is tested at the institution of the arbitration, not at recovery. Making it depend on the outcome would render pecuniary jurisdiction contingent on how the arbitration went — a result the statutory scheme does not contemplate. Section 36 is a deeming fiction borrowing the CPC\'s machinery for enforcement; it does not require a fresh valuation of the dispute.'],
    ['Does a pending Section 34 challenge stop enforcement?', 'Not by itself. Since the 2015 amendment, filing a Section 34 petition does not operate as an automatic stay; a separate stay must be granted. Here the Union\'s objection petition was pending at Karnal with no stay, so the Court held the decree holder entitled to the fruits of the award and listed the matter for further enforcement steps.'],
    ['What is the affidavit of assets the judgment debtor must file?', 'A disclosure under Order XXI Rule 41(2) CPC of movable and immovable properties, bank accounts and statements — here directed as on three dates: invocation of arbitration, the award, and the present — the standard first step by which the Delhi High Court equips a decree holder to execute against identified assets.'],
  ],
  'sources'      => [
    ['label' => 'S and S Engineers v. Union of India, OMP (ENF.)(COMM.) 112/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/75218122026OMPENFCOMM1122026_165751.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The contract, the award, the objection</h2>
<p>The underlying contract of 2017-18 — construction of a College of Teacher Education building at the MANNU campus, Nuh, Mewat — was valued at Rs 5.14 crore with a 360-day tenure. Completion slipped by nearly a year; disputes over unpaid final bills and delay went to a sole arbitrator, who on 25 September 2025 awarded the contractor Rs 1,16,04,844. The contractor petitioned the Delhi High Court under Section 36 to enforce the award, quantifying its claim with interest at Rs 1,80,26,254, and sought attachment, asset disclosure and restraint on alienation.</p>
<p>The Union of India\'s first line of defence was the forum itself: measured by the awarded amount (or even the enforcement claim), the matter fell below the High Court\'s pecuniary threshold. That objection alone was decided by this judgment.</p>

<h2>The Court\'s five-point framework</h2>
<div class="check">
<p>(i) The Commercial Courts Act draws no distinction between petitions under Section 34 and Section 36 of the Arbitration Act; (ii) enforcement petitions are "applications" within Section 10(2) of the CCA — as the Division Bench held in <em>Delhi Chemical</em>; (iii) pecuniary jurisdiction in domestic commercial arbitrations follows the specified value under Section 12(2) CCA — the claims and counterclaims before the tribunal; (iv) that value includes interest claimed up to invocation but not pendente lite or post-award interest; and (v) a shortfall between the value of the arbitration and the sum awarded or sought in execution does not oust jurisdiction, which is tested at institution, not recovery.</p>
</div>
<p>Applying the framework, the claims and counterclaims exceeded the Rs 2 crore threshold, and the objection failed as contrary to express statutory provisions and binding precedent — including the Supreme Court\'s confinement of Section 36 to the manner of enforcement in <em>Sundaram Finance</em>.</p>

<h2>No stay, no shelter</h2>
<p>The judgment records that the Union\'s Section 34 objection petition is pending before the District Court at Karnal — without any stay. Post-2015, that pendency is no impediment: the award is enforceable as a decree unless stayed, and the decree holder is entitled to its fruits. The Court accordingly moved the petition into its execution phase, directing the Union to file an affidavit of assets under Order XXI Rule 41(2) CPC — properties, bank accounts and statements as on invocation, award and today — and to respond on the merits before the next date in February 2027.</p>

<h2>What decree holders should take from this</h2>
<div class="tiles">
<div class="tile"><h4>Choose the forum by specified value</h4><p>Compute claims plus counterclaims as placed before the tribunal, with pre-invocation interest. Above Rs 2 crore, the High Court\'s commercial division is the enforcement forum in Delhi regardless of what was ultimately awarded.</p></div>
<div class="tile"><h4>Check for a stay, not a challenge</h4><p>A pending Section 34 petition without a stay order is no bar. Press for asset disclosure at the first hearing.</p></div>
<div class="tile"><h4>Government debtors too</h4><p>The disclosure and enforcement machinery applies to the Union and State instrumentalities like any judgment debtor.</p></div>
</div>
HTML;
include __DIR__ . '/post-layout.php';
