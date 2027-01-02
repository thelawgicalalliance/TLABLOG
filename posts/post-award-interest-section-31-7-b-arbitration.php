<?php
$P = [
  'slug'         => 'post-award-interest-section-31-7-b-arbitration.php',
  'title'        => 'Post-Award Interest: Section 31(7)(b) – Advocate Manish Jha',
  'meta'         => 'What happens to interest after an arbitral award: the default two per cent above the current rate under Section 31(7)(b), and how awards can vary it.',
  'h1'           => 'After the award: how post-award interest works under Section 31(7)(b)',
  'crumb'        => 'Arbitration',
  'kicker'       => 'Practice Explainer · 2 January 2027',
  'sub'          => 'Pre-award interest gets the argument; post-award interest quietly decides what delay costs. The statutory default, the tribunal\'s power to displace it, and the drafting points that matter at the award and enforcement stages.',
  'date'         => '2027-01-02',
  'date_display' => '2 January 2027',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">Section 31(7) of the Arbitration and Conciliation Act, 1996 divides interest into two regimes. Clause (a) governs the period up to the award: unless the parties have agreed otherwise, the tribunal has discretion over whether to award interest, at what rate, on what part of the sum, and for which period between the cause of action and the award. Clause (b) governs everything after: a sum directed to be paid by an award carries interest, from the date of the award to the date of payment, at two per cent higher than the "current rate of interest" prevalent on the date of the award — unless the award itself directs otherwise. This explainer looks at the less-argued half, clause (b), which in long enforcement battles often ends up worth more than the dispute.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'delhi-high-court.php' => 'Delhi High Court', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters', 'blog.php' => 'All Articles'],
  'faqs'         => [
    ['What exactly is the "current rate of interest"?', 'The Explanation to Section 31(7)(b) adopts the definition in Section 2(b) of the Interest Act, 1978: broadly, the highest of the maximum rates at which interest may be paid on different classes of deposits by different classes of scheduled banks under the Banking Regulation Act framework. It is a banking benchmark fixed as on the date of the award — not the contractual rate, and not the rate the tribunal used for the pre-award period.'],
    ['Can the tribunal depart from the statutory two per cent formula?', 'Yes. Clause (b) applies "unless the award otherwise directs" — the default yields to an express direction in the award. Tribunals routinely fix a single uniform rate from cause of action until payment, or a specified post-award rate; what they cannot do is ignore the question, because silence triggers the statutory formula automatically.'],
    ['From what amount does post-award interest run?', 'From the "sum directed to be paid by the arbitral award" — the awarded amount. Where the award grants pre-award interest, how the principal and that interest combine for the post-award period depends on the terms of the award; the safe drafting practice, on either side, is to have the award state in one operative line the amount, the rate and the date from which post-award interest runs, so the executing court has nothing to construe.'],
    ['Does a Section 34 challenge stop post-award interest?', 'No. Filing a challenge does not by itself stay the award, and even a stay under Section 36 ordinarily comes on terms — typically deposit or security of the awarded amount. Interest keeps running against the award-debtor unless and until the award is set aside, which is why an unsuccessful challenge can nearly double what delay costs.'],
  ],
  'sources'      => [
    ['label' => 'Arbitration and Conciliation Act, 1996 — official text (India Code)', 'url' => 'https://www.indiacode.nic.in/handle/123456789/1978'],
    ['label' => 'Interest Act, 1978 — official text (India Code)', 'url' => 'https://www.indiacode.nic.in/handle/123456789/1533'],
  ],
];
$BODY = <<<'HTML'
<h2>The two clauses, side by side</h2>
<div class="compare">
<div class="col old"><h3>Section 31(7)(a): up to the award</h3><p>Party autonomy first: an agreement on interest binds the tribunal. Absent agreement, the tribunal may include interest, at a rate it considers reasonable, on the whole or part of the money, for the whole or part of the period between accrual of the cause of action and the date of the award.</p></div>
<div class="arrow">→</div>
<div class="col new"><h3>Section 31(7)(b): award to payment</h3><p>A statutory default, not a discretion exercised case by case: the awarded sum carries interest at two per cent above the current rate of interest prevalent on the date of the award, from award to payment — unless the award otherwise directs.</p></div>
</div>

<h2>Why the default was redesigned</h2>
<p>Before the 2015 amendment, clause (b) fixed post-award interest at a flat eighteen per cent — a figure set in the interest-rate environment of the 1990s that became punitive as bank rates fell. The Arbitration and Conciliation (Amendment) Act, 2015 replaced it with the floating formula: two per cent above the current rate of interest on the date of the award, with "current rate of interest" borrowed from the Interest Act, 1978. Awards made in arbitral proceedings governed by the amended regime use the new formula; older awards under the pre-2015 text carry the old default where it applied. The first thing to check in any enforcement or challenge, therefore, is which regime the arbitration falls under and what the award actually says.</p>

<h2>Reading an award for clause (b)</h2>
<div class="flow">
<div class="fstep"><strong>Find the operative direction.</strong> Does the award fix a post-award rate expressly? If yes, that direction governs — the statute steps back.</div>
<div class="fstep"><strong>If the award is silent,</strong> the statutory formula applies of its own force: two per cent above the current rate as on the award date, on the sum directed to be paid, until payment.</div>
<div class="fstep"><strong>Identify the base.</strong> What is the "sum directed to be paid"? Where the award folds pre-award interest into a consolidated figure, the post-award rate runs on that figure; where it keeps heads separate, the award's language controls what carries interest.</div>
<div class="fstep"><strong>Track part-payments and deposits.</strong> Amounts deposited in court under a Section 36 stay, and withdrawals against security, change the outstanding base. An updated computation filed in execution avoids disputes later.</div>
</div>

<h2>The strategic weight of post-award interest</h2>
<p>For award-holders, clause (b) is the built-in compensation for the years a Section 34 petition and a Section 37 appeal can consume; a computation exhibit kept current converts that time into a liquidated figure. For award-debtors, it is the reason a weak challenge is expensive: the challenge does not suspend interest, a stay usually costs a deposit, and losing means paying the principal plus compounding delay at a rate above market. The sensible debtor weighs the challenge's real prospects against the running meter — and considers payment under protest or negotiated deposit structures that stop or reduce the accrual.</p>

<div class="note"><p>Drafting point for arbitration clauses: parties can agree in advance on interest for the pre-award period, and tribunals give effect to that agreement; for the post-award period, the practical course is to ensure the tribunal is asked, in the statement of claim itself, for a specific post-award rate, so the award "otherwise directs" consciously rather than by accident. Interest pleaded late is interest argued about in execution.</p></div>

<h2>Where disputes actually arise</h2>
<p>Three recurring battlegrounds: whether a consolidated "sum" includes pre-award interest for the purpose of the post-award rate; what the current rate of interest on the award date was, which is a matter of banking notifications rather than argument; and whether an executing court can revisit any of it, which it cannot — execution takes the award as it stands. Each is avoidable with one clear operative sentence in the award, which is why interest drafting deserves the same attention as the merits.</p>
HTML;
include __DIR__ . '/post-layout.php';
