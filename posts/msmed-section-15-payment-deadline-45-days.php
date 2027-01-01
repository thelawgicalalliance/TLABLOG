<?php
$P = [
  'slug'         => 'msmed-section-15-payment-deadline-45-days.php',
  'title'        => 'The 45-Day Clock in MSME Payments – Advocate Manish Jha',
  'meta'         => 'Section 15 MSMED Act explained: the appointed day, the day of acceptance and deemed acceptance, the 45-day outer limit, and how the clock drives statutory interest.',
  'h1'           => 'Section 15 of the MSMED Act: when exactly does a buyer\'s payment fall due?',
  'crumb'        => 'MSME Payments',
  'kicker'       => 'Practice Explainer · 1 January 2027',
  'sub'          => 'Every delayed-payment claim before a Facilitation Council begins with one computation: the day the money fell due. Section 15 fixes that day — and no contract can stretch it past 45 days.',
  'date'         => '2027-01-01',
  'date_display' => '1 January 2027',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">The Micro, Small and Medium Enterprises Development Act, 2006 builds its delayed-payment machinery — compound interest under Section 16, Facilitation Council references under Section 18, the 75% pre-deposit for challenges under Section 19 — on a single foundation: Section 15, which fixes the date a buyer\'s liability to pay a micro or small enterprise supplier falls due. The rule is short but precise: payment must be made on or before the agreed date, which can never exceed forty-five days from the day of acceptance or deemed acceptance; and where there is no agreement, before the "appointed day". Getting these definitions right decides when the statutory interest clock starts.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'legal-notice-replies.php' => 'Legal Notices', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['What is the "appointed day"?', 'The day following immediately after the expiry of fifteen days from the day of acceptance, or the day of deemed acceptance, of goods or services. It applies where buyer and supplier have not agreed on a payment date: the buyer must then pay within this fifteen-day window.'],
    ['What is the difference between acceptance and deemed acceptance?', 'The day of acceptance is the day of actual delivery of goods or rendering of services — or, where the buyer objects in writing within fifteen days of delivery, the day the supplier removes the objection. Deemed acceptance arises when the buyer raises no written objection within fifteen days: the day of delivery itself is then treated as the day of acceptance.'],
    ['Can a contract provide for payment in 60 or 90 days?', 'Not effectively against a registered micro or small enterprise. The proviso to Section 15 caps any agreed credit period at forty-five days from the day of acceptance or deemed acceptance. A longer contractual period is overridden — Section 24 gives Sections 15 to 23 effect notwithstanding anything inconsistent in any other law or instrument.'],
    ['What follows once the due date is crossed?', 'Section 16 makes the buyer liable, irrespective of any agreement, to pay compound interest with monthly rests at three times the bank rate notified by the RBI, from the appointed day or the agreed date. That liability feeds the Section 18 reference to the Facilitation Council and survives into any award.'],
  ],
  'sources'      => [
    ['label' => 'Micro, Small and Medium Enterprises Development Act, 2006 — official text (India Code)', 'url' => 'https://www.indiacode.nic.in/handle/123456789/2013'],
  ],
];
$BODY = <<<'HTML'
<h2>The rule in one table</h2>
<table class="law">
<tr><th>Situation</th><th>When payment falls due</th></tr>
<tr><td>No agreed payment date</td><td>Before the <strong>appointed day</strong> — i.e., within 15 days of acceptance or deemed acceptance</td></tr>
<tr><td>Agreed payment date within 45 days</td><td>On or before the agreed date</td></tr>
<tr><td>Agreed payment date beyond 45 days</td><td>Capped: due no later than <strong>45 days</strong> from acceptance or deemed acceptance</td></tr>
</table>

<h2>The three defined days</h2>
<div class="flow">
<div class="fstep"><strong>Day of delivery.</strong> The day goods are actually delivered or services rendered. Keep the delivery challan, e-way bill, installation report or service completion certificate — this is the anchor date.</div>
<div class="fstep"><strong>Day of acceptance.</strong> Normally the day of delivery. But if the buyer objects in writing to quality or quantity within fifteen days, it shifts to the day the supplier removes that objection.</div>
<div class="fstep"><strong>Day of deemed acceptance.</strong> If no written objection comes within fifteen days of delivery, the law deems the goods accepted on the day of delivery — late complaints do not move the date.</div>
</div>
<p>Two consequences follow. A buyer who wants to dispute quality must do so in writing within fifteen days; an email three months later neither shifts the acceptance date nor stops interest. And a supplier facing a genuine objection should resolve and document its removal, because the clock restarts from that day.</p>

<h2>Why the computation matters so much</h2>
<div class="check">
<p><strong>Interest.</strong> Section 16 interest — compound, monthly rests, three times the RBI bank rate — runs from the day fixed by Section 15. A few weeks of difference in the acceptance date can change the award materially in a stale claim.</p>
<p><strong>The Council's jurisdiction.</strong> A Section 17 claim and Section 18 reference presuppose an amount "due" under Section 15. Pleading the delivery, acceptance and due dates transaction-wise is the first thing a well-drafted reference does.</p>
<p><strong>Buyer-side audits.</strong> Companies must disclose dues to micro and small suppliers beyond the due date in their accounts, and Section 23 bars deducting the penal interest as a business expense — the due-date computation flows straight into the books.</p>
</div>

<h2>Common pitfalls</h2>
<p>Three recur before Facilitation Councils. First, suppliers rely on invoice dates rather than delivery-plus-acceptance dates; the statute counts from acceptance, not billing. Second, buyers treat a purchase order's "90-day credit" clause as an answer; the 45-day cap and Section 24's overriding effect defeat it. Third, both sides forget that the supplier's status — micro or small, with Udyam registration at the relevant time — is what attracts the chapter; medium enterprises supplying goods have a different, narrower position under the delayed-payment provisions.</p>
<div class="note"><p>Section 15 is deliberately supplier-protective, but it rewards discipline on both sides: documented delivery, written objections within fifteen days, and payment tracking against the statutory calendar are the difference between a clean defence and a compound-interest award.</p></div>
HTML;
include __DIR__ . '/post-layout.php';
