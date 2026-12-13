<?php
$P = [
  'slug'         => 'msme-dues-buyer-cirp-moratorium-explained.php',
  'title'        => 'MSME Dues When The Buyer Enters CIRP – Advocate Manish Jha',
  'meta'         => 'What happens to a pending MSEFC reference and Samadhaan claim when the buyer enters insolvency: Section 14 IBC moratorium, claim filing, and reviving remedies later.',
  'h1'           => 'The Buyer Has Gone Into Insolvency: What Happens to Your MSME Claim?',
  'crumb'        => 'MSME & Moratorium',
  'kicker'       => 'Procedure & Practice · Explainer',
  'sub'          => 'A corporate buyer\'s admission into CIRP freezes pending proceedings against it — including MSEFC references and arbitrations under Section 18 MSMED. Here is how a supplier protects its claim through the moratorium and beyond.',
  'date'         => '2026-12-13',
  'date_display' => '13 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">MSME suppliers pursuing delayed payments through the Facilitation Council route sometimes hit an external wall: the buyer company is admitted into the Corporate Insolvency Resolution Process (CIRP) under the Insolvency and Bankruptcy Code, 2016. From the insolvency commencement date, Section 14 of the Code imposes a moratorium that prohibits the institution or continuation of suits and proceedings against the corporate debtor — and by virtue of Section 238, the Code overrides other laws, the MSMED Act, 2006 included. What should the supplier do? This explainer lays out the sequence.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters', 'legal-notice-replies.php' => 'Legal Notices'],
  'faqs'         => [
    ['Does the moratorium stop a pending MSEFC reference or Samadhaan arbitration?', 'Against the corporate debtor, yes. Section 14(1)(a) IBC bars the institution and continuation of suits and proceedings, including arbitration, against the corporate debtor during CIRP. Proceedings against third parties — such as personal guarantors of the debt or other co-obligors who are not under the same moratorium — stand on their own footing.'],
    ['How does the supplier protect the claim during CIRP?', 'By filing a claim with the interim resolution professional / resolution professional in the prescribed form within the timelines announced in the public announcement. An operational creditor\'s claim should be supported by invoices, purchase orders, delivery proof, the Udyam registration, and the interest computation under Sections 15–17 MSMED.'],
    ['Is time lost during the moratorium counted against the supplier?', 'No. Section 60(6) IBC excludes the period of the moratorium when computing limitation for any suit or application by or against the corporate debtor. If the CIRP ends without extinguishing the claim — for example, on withdrawal or where liquidation follows — the excluded period softens the limitation consequences of the pause.'],
    ['What happens to the claim in a resolution plan?', 'The claim is dealt with under the plan as an operational-creditor claim, subject to the statutory minimum under Section 30(2)(b) IBC. Once a plan is approved under Section 31, claims not part of it are extinguished per the clean-slate principle — which is why timely filing with the RP, rather than waiting on the stalled MSEFC file, is critical.'],
  ],
  'sources'      => [
    ['label' => 'Insolvency and Bankruptcy Code, 2016 — IBBI (official site: Act and regulations)', 'url' => 'https://ibbi.gov.in/legal-framework/act'],
    ['label' => 'MSME Samadhaan — delayed payment portal (Ministry of MSME, official)', 'url' => 'https://samadhaan.msme.gov.in/'],
    ['label' => 'Micro, Small and Medium Enterprises Development Act, 2006 — India Code (official repository)', 'url' => 'https://www.indiacode.nic.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>Two statutes, one collision</h2>
<p>The MSMED Act, 2006 gives suppliers a fast, interest-loaded recovery track: a reference under Section 18, conciliation, then institutional arbitration, then an award enforceable with the Section 19 pre-deposit shield against challenges. The IBC, 2016 does something structurally different: it collects <em>all</em> claims against a failing company into one process, freezes individual recovery, and distributes value by rule. When the two collide, the IBC's Section 238 non-obstante clause prevails — the MSEFC track pauses for as long as the moratorium runs.</p>

<h2>What the moratorium covers</h2>
<table class="law">
  <tr><th>Proceeding</th><th>Effect of Section 14 IBC</th></tr>
  <tr><td>Fresh Samadhaan reference against the buyer</td><td>Cannot be instituted against the corporate debtor during CIRP</td></tr>
  <tr><td>Pending MSEFC conciliation / arbitration</td><td>Cannot be continued against the corporate debtor; stands suspended</td></tr>
  <tr><td>Execution of an existing MSEFC award</td><td>Barred against the corporate debtor; the award becomes a claim to be filed</td></tr>
  <tr><td>Action against personal guarantors / co-obligors</td><td>Not covered by the corporate debtor's moratorium; assess separately</td></tr>
</table>

<h2>The supplier's sequence, start to finish</h2>
<div class="flow">
  <div class="fstep"><strong>1. Watch the public announcement.</strong> On admission, the IRP publishes a call for claims. Diarise the deadline immediately — the resolution timeline is unforgiving.</div>
  <div class="fstep"><strong>2. File as an operational creditor.</strong> Submit the prescribed claim form with invoices, POs, delivery records, ledger, Udyam certificate and the MSMED interest computation (compound, at three times the bank rate, under Section 16).</div>
  <div class="fstep"><strong>3. Flag MSME status.</strong> Resolution professionals track MSME dues distinctly; the Code also relaxes Section 29A eligibility for promoters of MSME corporate debtors, which can affect who may bid for the company.</div>
  <div class="fstep"><strong>4. Monitor the plan.</strong> Operational creditors do not vote in the committee of creditors, but a plan must pay them at least the Section 30(2)(b) floor; object at the approval stage if the plan falls short of the statutory minimum.</div>
  <div class="fstep"><strong>5. If CIRP fails.</strong> In liquidation, MSME operational dues rank in the Section 53 waterfall; alternatively, if the company exits CIRP intact (withdrawal under Section 12A), the paused MSEFC proceedings can resume, with Section 60(6) protecting limitation.</div>
</div>

<h2>Strategic notes</h2>
<div class="check">
  <p>Do not let the Samadhaan file lull you: a pending reference is not a filed claim. The CIRP claim form is a separate, mandatory act.</p>
  <p>Quantify interest under the MSMED Act in the claim itself; an unquantified claim invites under-admission.</p>
  <p>Check for guarantees: a director's personal guarantee or a group-company undertaking may offer a live recovery route outside the moratorium.</p>
  <p>Before supplying further goods to a company in CIRP, remember that dues arising during CIRP for ongoing supplies are treated as insolvency resolution process costs — a materially better rank, but only for genuinely post-commencement supplies kept properly documented.</p>
</div>
<div class="note">This explainer describes the statutory framework in general terms. The interplay in a live matter — especially where an MSEFC award pre-dates admission, or guarantors are themselves under insolvency — needs case-specific assessment.</div>
HTML;
include __DIR__ . '/post-layout.php';
