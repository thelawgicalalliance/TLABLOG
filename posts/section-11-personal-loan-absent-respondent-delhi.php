<?php
$P = [
  'slug'         => 'section-11-personal-loan-absent-respondent-delhi.php',
  'title'        => 'Silent Borrower, Arbitrator Appointed – Advocate Manish Jha',
  'meta'         => 'Delhi High Court appoints a DIAC sole arbitrator in a personal loan dispute where the served borrower neither appeared nor contested, keeping all defences open.',
  'h1'           => 'Ignoring the Section 11 Notice Does Not Stop the Clock: Arbitrator Appointed in a Loan Default',
  'crumb'        => 'Section 11 Appointment',
  'kicker'       => 'Delhi High Court · 30 November 2026',
  'sub'          => 'Justice Manoj Jain refers an NBFC&rsquo;s Rs 26 lakh personal-loan claim to DIAC arbitration: the borrower was served, had even promised repayment by e-mail, but never appeared — and non-participation is no impediment at the referral stage.',
  'date'         => '2026-12-02',
  'date_display' => '2 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>Axis Finance Ltd. v. Sapna Ramaswamy Suddala</em> (ARB.P. 1854/2026, decided 30 November 2026), the Delhi High Court allowed a Section 11(6) petition by a lender whose borrower had gone silent at every stage: no response to the invocation notice, no appearance despite proved service of the petition, only an e-mail promising to regularise the account on finding a job. The order is routine in outcome and precisely for that reason useful &mdash; it shows what a lender must actually establish for an appointment, and what a respondent&rsquo;s silence does and does not concede.</p>',
  'related'      => ['business-corporate-law.php' => 'Business &amp; Corporate', 'banking-fraud.php' => 'Banking Fraud', 'delhi-high-court.php' => 'Delhi High Court', 'legal-notice-replies.php' => 'Legal Notices'],
  'faqs'         => [
    ['What did the lender have to show?', 'Four things, each visible in the order: an arbitration agreement — the loan agreement of 23 January 2026 providing for arbitration seated in Delhi or Mumbai; a dispute — disbursal of Rs 25,16,347 and outstanding dues of Rs 26,17,760; invocation — a notice to which the borrower gave no response; and service of the petition, proved by affidavit.'],
    ['Why did the Delhi High Court have jurisdiction?', 'The loan agreement was executed in Delhi and the parties agreed the seat of arbitration would be Delhi or Mumbai. With Delhi as an agreed seat and the agreement executed here, the Section 11 petition lay before the Delhi High Court.'],
    ['Does the appointment decide that the borrower owes the money?', 'No. The order expressly leaves all rights and contentions — including arbitrability of the claim, preliminary objections, and the merits of claim and counter-claim — open before the arbitrator. The borrower&rsquo;s e-mail promising repayment was noticed, but the appointment rests on the arbitration clause, not on any finding of liability.'],
    ['How will the arbitration proceed?', 'Under the aegis of the Delhi International Arbitration Centre (DIAC) and its Rules, with fees per the DIAC fee schedule. The arbitrator must furnish a Section 12 disclosure before entering reference, and the parties were directed to approach DIAC within two weeks. If the borrower stays absent, the tribunal can proceed ex parte under Section 25 — but must still test the claim on evidence.'],
  ],
  'sources'      => [
    ['label' => 'Axis Finance Ltd. v. Sapna Ramaswamy Suddala, ARB.P. 1854/2026 (Delhi High Court, 30 November 2026) — judgment text', 'url' => 'https://indiankanoon.org/doc/156185449/'],
  ],
];
$BODY = <<<'HTML'
<h2>The anatomy of an uncontested Section 11</h2>
<p>NBFC and fintech lending has made the uncontested Section 11 petition one of the most common filings on the Delhi High Court&rsquo;s arbitration board. This order shows the pattern at its cleanest. The lender disbursed a personal loan of Rs 25,16,347 under an agreement of 23 January 2026; the account slipped; dues climbed to Rs 26,17,760. The arbitration clause was invoked by notice; the borrower did not reply. The petition was filed, notice issued, and an affidavit of service placed on record. The borrower&rsquo;s only communication was an e-mail to the lender promising to regularise the account once she found employment &mdash; and then silence.</p>

<h2>What silence concedes, and what it does not</h2>
<div class="compare">
  <div class="col old"><strong>Concedes</strong><br>The referral. A served respondent who never appears leaves the arbitration clause, the invocation and the existence of disputes uncontroverted; the court &ldquo;sees no impediment&rdquo; and appoints.</div>
  <div class="arrow">&#8646;</div>
  <div class="col new"><strong>Does not concede</strong><br>The claim. Every defence — quantum, interest, penal charges, arbitrability, even the validity of the clause — remains open before the arbitrator, and the award must still rest on proof.</div>
</div>
<p>Justice Manoj Jain was &ldquo;mindful of the reply sent by the respondent through email&rdquo;, but correctly treated it as irrelevant to the limited referral question. The disputes were referred to a sole arbitrator under the DIAC&rsquo;s aegis, with a Section 12 declaration to precede the reference and the parties to approach the Centre within two weeks.</p>

<h2>Notes for borrowers on the receiving end</h2>
<div class="check">
  <p>Ignoring an invocation notice or a Section 11 petition does not stall the process; it only removes your voice from the stage where an arbitrator&rsquo;s identity and the institutional framework are settled.</p>
  <p>Hardship e-mails to the lender are not a defence filed anywhere; if restructuring is genuinely on the table, it must be negotiated before the reference or raised before the tribunal.</p>
  <p>After the award, the window under Section 34 is three months (plus a strict thirty days) — a borrower who slept through the arbitration rarely gets relief against enforcement later.</p>
</div>

<h2>Notes for lenders</h2>
<div class="check">
  <p>The affidavit of service decided this petition as much as the clause did; impeccable service records at every stage — notice, petition, tribunal proceedings — are what keep an eventual ex parte award enforceable.</p>
  <p>Institutional arbitration under DIAC rules, with its fee schedule and timelines, has become the Delhi default for retail-loan portfolios; drafting clauses to match it avoids seat and fee disputes downstream.</p>
</div>

<div class="note">All contentions, including on the merits of the claim, remain open before the arbitrator. This report is general information based on the published order, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';
