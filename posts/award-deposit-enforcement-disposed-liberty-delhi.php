<?php
$P = [
  'slug'         => 'award-deposit-enforcement-disposed-liberty-delhi.php',
  'title'        => 'Deposit Pauses Award Enforcement – Advocate Manish Jha',
  'meta'         => 'Delhi High Court disposes of an arbitral award enforcement petition after the judgment debtor deposits the amount, staying execution with liberty to revive.',
  'h1'           => 'When the award amount reaches the court: enforcement petition disposed of with liberty to revive',
  'crumb'        => 'Award Enforcement',
  'kicker'       => 'Delhi High Court · 11 December 2026',
  'sub'          => 'With the deposit treated as made in the pending Section 34 proceedings, execution of the award was stayed and the enforcement petition closed — revivable if circumstances require.',
  'date'         => '2026-12-17',
  'date_display' => '17 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>M/s SIS Live v. Prasar Bharati</em>, OMP (ENF.) (COMM.) 33/2021, decided on 11 December 2026, Justice Om Prakash Shukla of the High Court of Delhi disposed of a petition for enforcement of an arbitral award after the judgment debtor deposited the amount in court. The short order illustrates a piece of machinery that matters greatly to award holders and award debtors alike: how a deposit interacts with a pending challenge under Section 34 of the Arbitration and Conciliation Act, 1996, and what happens to the enforcement petition in the meantime.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate', 'delhi-high-court.php' => 'Delhi High Court', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters'],
  'faqs'         => [
    ['Why was enforcement stayed after the deposit?', 'Under Section 36 of the Arbitration and Conciliation Act, filing a Section 34 challenge does not by itself stay enforcement; a stay needs a specific order, and for money awards the court ordinarily requires security or deposit, applying the principles that govern stay of money decrees under the CPC. Once the judgment debtor deposited the amount, the purpose of keeping execution alive fell away: the Court treated the deposit as made in the pending Section 34 proceedings (O.M.P. (COMM) 555/2020), stayed execution and enforcement of the award, and closed the enforcement petition.'],
    ['Does the award holder lose anything by the disposal?', 'No. The petition was disposed of as not surviving for adjudication, with express liberty to revive if circumstances require — for instance, if the Section 34 challenge succeeds in part only, or the deposit proves insufficient to satisfy the award with interest. The deposit also secures the award holder against the debtor\'s financial deterioration while the challenge is heard.'],
    ['Can the award holder withdraw the deposited amount?', 'Courts frequently permit withdrawal of all or part of a deposited award amount, often against security, depending on the stage of the challenge and the terms of the stay order. That is a matter for the court seized of the Section 34 petition, where this deposit now stands to the credit of the proceedings.'],
    ['What should enforcement counsel take from the order?', 'File enforcement promptly even when a Section 34 petition is pending — unless and until a stay is granted on terms, the award is executable. The pressure of a live enforcement petition is usually what produces the deposit; and when it does, insist on the record showing where the deposit is credited and on liberty to revive, both of which this order granted.'],
  ],
  'sources'      => [
    ['label' => 'SIS Live v. Prasar Bharati, OMP (ENF.) (COMM.) 33/2021 — Delhi High Court (official order PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/75211122026OMPENFCOMM332021_135900.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The posture of the case</h2>
<p>The decree holder had petitioned in 2021 to enforce an arbitral award against the judgment debtor, a public broadcaster. In parallel, the award was under challenge in O.M.P. (COMM) 555/2020 — the Section 34 proceedings. By December 2026, the judgment debtor had deposited the amount in the enforcement petition.</p>

<h2>The order</h2>
<div class="flow">
<div class="fstep"><h4>Deposit re-credited</h4><p>The amount deposited in the enforcement petition is treated as deposited in the Section 34 proceedings, and the Registry directed to endorse the record accordingly.</p></div>
<div class="fstep"><h4>Execution stayed</h4><p>With the money secured, execution and enforcement of the award are stayed.</p></div>
<div class="fstep"><h4>Petition closed, liberty preserved</h4><p>The enforcement petition is disposed of as not surviving, listed dates cancelled, with liberty to the decree holder to revive if circumstances require.</p></div>
</div>

<h2>The statutory frame</h2>
<p>Since the 2015 amendments, Section 36 makes clear that a Section 34 petition does not operate as an automatic stay of enforcement. The award debtor must apply for a stay, and sub-section (3) directs the court, for money awards, to have due regard to the CPC provisions governing stay of money decrees — which in practice means deposit or security of all or a substantial part of the awarded amount. The architecture deliberately favours the award holder: the challenge can proceed, but the money waits in court rather than in the debtor's accounts.</p>
<p>This order shows the system completing its loop. The enforcement petition did its work by producing the deposit; the deposit now stands in the challenge proceedings where the award's fate will be decided; and the award holder keeps a one-line path back to execution if anything goes wrong.</p>

<h2>Practice checklist for award holders</h2>
<div class="check">
<p>File the enforcement petition under Section 36 as soon as the award is executable; do not wait out the Section 34 petition.</p>
<p>When a deposit is made, ensure the order records the proceedings to which it stands credited.</p>
<p>Ask for liberty to revive the enforcement petition — standard, but it must be in the order.</p>
<p>Consider an application in the Section 34 court to withdraw the deposit against security, where cash flow matters.</p>
</div>

<div class="note">
<p>The order is procedural and says nothing about the merits of the award or the pending challenge. Its value lies in the template it provides for the deposit-and-stay stage of post-award litigation in Delhi.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
