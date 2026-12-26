<?php
$P = [
  'slug'         => 'msme-limitation-delayed-payment-claims-silpi.php',
  'title'        => 'Time Limits on MSME Payment Claims – Advocate Manish Jha',
  'meta'         => 'Limitation applies to MSME delayed-payment references, per the Supreme Court in Silpi Industries: the three-year clock and the ways suppliers extend it.',
  'h1'           => 'The Clock Runs on MSME Dues Too: Limitation in Facilitation Council References After Silpi Industries',
  'crumb'        => 'MSME: Limitation',
  'kicker'       => 'Procedure &amp; Practice · MSMED Act',
  'sub'          => 'The MSMED Act gives suppliers extraordinary interest and a dedicated forum — but no exemption from the Limitation Act. A supplier who sleeps over invoices for years can find the Council powerless to help.',
  'date'         => '2026-12-26',
  'date_display' => '26 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">A persistent myth among small suppliers is that dues registered with the MSE Facilitation Council never go stale. The Supreme Court put that to rest in <strong>M/s Silpi Industries v. Kerala State Road Transport Corporation</strong> (Civil Appeal Nos. 1570-1578 of 2021, decided 29 June 2021): the Limitation Act, 1963 applies to arbitrations under Section 18(3) of the MSMED Act, because Section 43 of the Arbitration and Conciliation Act, 1996 applies the Limitation Act to arbitrations as it applies to court proceedings. For recovery of unpaid invoices, that ordinarily means a three-year clock.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'legal-notice-replies.php' => 'Legal Notices', 'delhi-high-court.php' => 'Delhi High Court Practice', 'blog.php' => 'Legal Updates'],
  'faqs'         => [
    ['When does limitation start running on an unpaid invoice?', 'Generally from when the debt falls due — under the MSMED Act, the &ldquo;appointed day&rdquo;: the day after the agreed credit period (capped at 45 days from acceptance) expires. Each invoice typically carries its own limitation period, though running-account dealings can alter the computation.'],
    ['Does filing on the Samadhaan portal stop the clock?', 'Making the Section 18 reference is the step that matters: limitation is tested against the date the claim is initiated. Conciliation time does not revive an already-dead claim — a claim barred before the reference remains barred.'],
    ['Can acknowledgment or part-payment extend limitation?', 'Yes. A written acknowledgment of liability before expiry (Section 18, Limitation Act) or a part-payment (Section 19) starts a fresh period. Balance confirmations, emails admitting the outstanding, GST reconciliations and TDS entries are the usual raw material — preserve them.'],
    ['What else did Silpi Industries decide?', 'Two more points: counterclaims and set-off are maintainable in MSEFC arbitrations; and to claim the Act&rsquo;s benefits the supplier should be registered under the MSMED Act as on the date of the contract — registration obtained later operates prospectively only.'],
  ],
  'sources'      => [
    ['label' => 'Silpi Industries v. Kerala SRTC, C.A. Nos. 1570-1578 of 2021 — Supreme Court of India (official judgment PDF, sci.gov.in)', 'url' => 'https://api.sci.gov.in/supremecourt/2017/36008/36008_2017_35_1501_28105_Judgement_29-Jun-2021.pdf'],
    ['label' => 'MSME Samadhaan — delayed payment monitoring portal (Ministry of MSME)', 'url' => 'https://samadhaan.msme.gov.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>Why the question arose at all</h2>
<p>The MSMED Act is a special statute with an overriding clause (Section 24), and for years suppliers argued that its recovery mechanism — conciliation, then arbitration before the Facilitation Council under Section 18 — stood outside the ordinary law of limitation. The argument had surface appeal: the Act nowhere mentions limitation, and its object is protective. The Supreme Court&rsquo;s answer in <em>Silpi Industries</em> was textual: Section 18(3) imports the Arbitration and Conciliation Act, 1996 wholesale, and Section 43 of that Act applies the Limitation Act to arbitrations as it applies to proceedings in court. What is imported includes the clock.</p>

<h2>The practical timeline for a supplier</h2>
<div class="flow">
  <div class="fstep"><strong>Day 0.</strong> Goods or services delivered and accepted (or deemed accepted — objections must come within 15 days).</div>
  <div class="fstep"><strong>The appointed day.</strong> The day after the credit period ends; by Section 15, no agreement can push payment beyond 45 days from acceptance. Statutory interest under Section 16 starts here.</div>
  <div class="fstep"><strong>Within 3 years.</strong> The window for initiating recovery — a Section 18 reference, or a suit — subject to extension by acknowledgment or part-payment.</div>
  <div class="fstep"><strong>After 3 years (unextended).</strong> The claim is ordinarily barred. Interest entitlement on paper does not resurrect a time-barred principal.</div>
</div>

<h2>Keeping old dues alive — lawfully</h2>
<div class="tiles">
  <div class="tile"><strong>Annual balance confirmations.</strong> A signed or emailed confirmation of the outstanding balance is an acknowledgment under Section 18 of the Limitation Act and restarts the period from that date.</div>
  <div class="tile"><strong>Part-payments in writing.</strong> Where the buyer pays something against the account, record the appropriation; Section 19 gives a fresh start from payment acknowledged in the payer&rsquo;s hand or records.</div>
  <div class="tile"><strong>Ledger discipline.</strong> GST returns, e-invoices, TDS credits and account statements fix dates objectively — the materials Councils and courts actually rely on.</div>
  <div class="tile"><strong>Do not bank on conciliation time.</strong> Begin the reference well before year three; disputes over when the clock started are fought on the buyer&rsquo;s documents, not the supplier&rsquo;s hopes.</div>
</div>

<h2>Three Silpi holdings, one table</h2>
<table class="law">
  <tr><th>Question</th><th>Holding</th><th>Practical consequence</th></tr>
  <tr><td>Does limitation apply to S.18(3) arbitration?</td><td>Yes — via Section 43 of the 1996 Act</td><td>Reference must be within limitation; stale claims fail</td></tr>
  <tr><td>Are counterclaims maintainable before the Council?</td><td>Yes</td><td>Buyers can plead quality/short-supply claims in the same arbitration</td></tr>
  <tr><td>Does later registration help?</td><td>No — registration must exist as on the contract date; it operates prospectively</td><td>Register on Udyam before taking the order, not after the default</td></tr>
</table>

<h2>A note on Delhi practice</h2>
<p>Delhi&rsquo;s Facilitation Council dockets, and the High Court&rsquo;s Section 34 and writ benches, see limitation raised routinely by buyers — often together with challenges to the supplier&rsquo;s registration date. The two Silpi holdings travel together: a supplier whose Udyam registration post-dates the contract, or whose invoices crossed three years without acknowledgment, should assess the ordinary civil and summary-suit routes rather than presume the Council can overlook the defects.</p>

<div class="note">This explainer is based on the Supreme Court&rsquo;s judgment in Silpi Industries v. Kerala SRTC, dated 29 June 2021 — read from the official copy linked below — and the Micro, Small and Medium Enterprises Development Act, 2006. It is informational and not legal advice; limitation questions are decided on the documents of each account.</div>
HTML;
include __DIR__ . '/post-layout.php';
