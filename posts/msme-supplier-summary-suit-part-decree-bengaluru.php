<?php
$P = [
  'slug'         => 'msme-supplier-summary-suit-part-decree-bengaluru.php',
  'title'        => 'MSME Supplier\'s Summary Suit Decreed – Advocate Manish Jha',
  'meta'         => 'A Bengaluru Commercial Court partly decrees an MSME grocery supplier&rsquo;s Order XXXVII suit: endorsed invoices succeed, an unsigned ledger and a missing cheque fail.',
  'h1'           => 'What an Ex Parte Decree Still Demands: An MSME Supplier&rsquo;s Recovery Suit, Audited Line by Line',
  'crumb'        => 'MSME Recovery',
  'kicker'       => 'Commercial Court, Bengaluru · 30 November 2026',
  'sub'          => 'Even with the buyer ex parte, the court decreed only the invoice amounts bearing the defendant&rsquo;s endorsement — trimming the claim from Rs 5.58 lakh to Rs 3.64 lakh and the interest from 18% to 15%.',
  'date'         => '2026-12-02',
  'date_display' => '2 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>M/s Dheer Hospitality India Pvt. Ltd. v. M/s Dharmi Retreat Ltd.</em> (Com.O.S. No. 1107/2026, LXXXII Addl. City Civil &amp; Sessions Judge / Commercial Court, Bengaluru, decided 30 November 2026), an MSME-registered grocery distributor sued under Order XXXVII CPC for Rs 5,58,313 in unpaid supplies. The defendants never appeared and were placed ex parte &mdash; yet the court decreed only Rs 3,63,994, at 15% rather than the claimed 18%. The judgment, delivered in four months and ten days, is a compact lesson in what documentation actually carries a commercial recovery claim, and what falls away even when nobody contests it.</p>',
  'related'      => ['business-corporate-law.php' => 'Business &amp; Corporate', 'legal-notice-replies.php' => 'Legal Notices', 'civil-law.php' => 'Civil Law', 'blog.php' => 'Legal Updates'],
  'faqs'         => [
    ['What was the claim built on?', 'A running account for groceries supplied on credit: six invoices from November–December 2025 totalling Rs 5,33,830, of which Rs 4,51,637 remained outstanding; a cheque of Rs 2,00,000 that bounced for insufficient funds in February 2026; a legal notice of 01.04.2026 claiming the principal with 18% interest; and pre-institution mediation (PIM No. 1074/2026) that failed when the defendants stayed away.'],
    ['Why was the decree only partial if the defendants were ex parte?', 'Because an ex parte plaintiff must still prove the claim. The court accepted only the invoices bearing the defendant&rsquo;s endorsement in the recipient column — totalling Rs 3,63,994. The ledger statement was unsigned by the defendant and held not trustworthy, and the original dishonoured cheque and return memo were never produced, so the larger figures failed.'],
    ['Did the MSME registration matter?', 'The plaintiff pleaded and exhibited its MSME certificate, and suppliers registered under the MSMED Act also have the Facilitation Council route under Section 18 with statutory compound interest under Sections 15–17. Here the supplier chose the Commercial Court instead; the court awarded 15% simple interest from the legal notice date — a reminder that the MSMED interest regime does not apply automatically in an ordinary suit.'],
    ['What is the role of pre-institution mediation here?', 'Section 12A of the Commercial Courts Act makes pre-institution mediation mandatory for commercial suits not seeking urgent interim relief. The plaintiff&rsquo;s PIM attempt — and the defendants&rsquo; absence from it — both cleared the statutory gate and supported the narrative of a debtor avoiding engagement.'],
  ],
  'sources'      => [
    ['label' => 'M/s Dheer Hospitality v. M/s Dharmi Retreat, Com.O.S. No. 1107/2026 (Commercial Court, Bengaluru, 30 November 2026) — judgment text', 'url' => 'https://indiankanoon.org/doc/176332024/'],
  ],
];
$BODY = <<<'HTML'
<h2>The anatomy of the claim</h2>
<p>The plaintiff, a private limited company registered under the MSMED Act and engaged in grocery distribution, supplied goods on credit to the defendant company on a running account. When dues accumulated, the defendants issued a cheque of Rs 2,00,000 which was dishonoured for insufficient funds. A legal notice followed on 1 April 2026, then pre-institution mediation before the District Legal Services Authority &mdash; which the defendants simply did not attend &mdash; and finally a summary suit under Order XXXVII Rule 2 read with Section 26 CPC, filed on 20 July 2026, claiming Rs 5,58,313 with future interest at 18%.</p>

<h2>Where each document landed</h2>
<table class="law">
  <tr><th>Evidence</th><th>Court&rsquo;s treatment</th></tr>
  <tr><td>Invoices endorsed by the defendant in the recipient column (four of six)</td><td>Accepted — Rs 3,63,994 proved</td></tr>
  <tr><td>Remaining invoices without endorsement</td><td>Not carried into the decree</td></tr>
  <tr><td>Ledger statement maintained by the plaintiff</td><td>Unsigned by the defendant — &ldquo;not trustworthy&rdquo;</td></tr>
  <tr><td>Dishonoured cheque and bank return memo</td><td>Originals not produced — claim based on them failed</td></tr>
  <tr><td>MSME certificate, GST certificate, PIM order, postal proof of notice</td><td>Established status, notice and the mediation attempt</td></tr>
</table>
<p>The result: suit decreed in part, with costs &mdash; Rs 3,63,994 with interest at 15% per annum from the notice date of 01.04.2026 till realisation, and the judgment to be e-mailed to the parties as Order XX Rule 1 CPC, as amended for commercial courts, requires.</p>

<h2>The lessons for suppliers</h2>
<div class="check">
  <p>Get every delivery acknowledged on the invoice itself. The four endorsed invoices were decreed; the unendorsed paper was not — the single clearest dividing line in the judgment.</p>
  <p>A self-maintained ledger proves little without the counterparty&rsquo;s signature, a reconciliation e-mail, or an account confirmation. Build periodic balance confirmations into the credit relationship.</p>
  <p>Preserve originals. A bounced cheque is powerful evidence — and a separate cause of action — but only if the cheque and return memo can be produced.</p>
  <p>Choose the forum deliberately: a Commercial Court suit gives a decree on ordinary interest; a Section 18 MSMED reference carries the statutory compound-interest regime. The two routes price delay very differently.</p>
</div>

<h2>Speed worth noting</h2>
<p>Institution to judgment took four months and ten days &mdash; summary procedure, an absent defendant and the Commercial Courts Act&rsquo;s timelines working as designed. For MSME suppliers weighing whether modest dues are worth pursuing, the case is an encouraging data point: with clean paper, small-value commercial recovery can be fast even when it is only partly successful.</p>

<div class="note">This report is based on the published judgment of the Commercial Court, Bengaluru. Forum choice and documentation strategy depend on each supplier&rsquo;s facts; this is general information, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';
