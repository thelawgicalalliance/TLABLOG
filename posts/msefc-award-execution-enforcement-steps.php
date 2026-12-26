<?php
$P = [
  'slug'         => 'msefc-award-execution-enforcement-steps.php',
  'title'        => 'Enforcing an MSEFC Award: The Steps – Advocate Manish Jha',
  'meta'         => 'How an MSME supplier enforces a Facilitation Council award: where to execute, what the buyer&rsquo;s 75% pre-deposit means, interest computation and common obstacles.',
  'h1'           => 'Winning Is Half the Battle: Executing an MSE Facilitation Council Award',
  'crumb'        => 'MSME: Award Execution',
  'kicker'       => 'Procedure &amp; Practice · MSMED Act',
  'sub'          => 'An MSEFC award is an arbitral award in law — enforceable as a decree once the challenge window closes, and shielded by the buyer&rsquo;s obligation to deposit 75% before any challenge is even entertained.',
  'date'         => '2026-12-26',
  'date_display' => '26 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">Micro and small enterprises that fight a delayed-payment reference through the MSE Facilitation Council often treat the award as the finish line. It is not. The award must be executed — and the MSMED Act, 2006 gives the supplier structural advantages at this stage that many award-holders never fully use: a steep pre-deposit barrier against challenges, compound interest that keeps running, and execution through the ordinary decree machinery. This explainer maps the route from award to recovery.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'legal-notice-replies.php' => 'Legal Notices', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters', 'blog.php' => 'Legal Updates'],
  'faqs'         => [
    ['How is an MSEFC award enforced?', 'As an arbitral award. A Council award (or an award by the institution to which the Council refers the dispute) is made under Section 18(3) of the MSMED Act read with the Arbitration and Conciliation Act, 1996, so once the period for a Section 34 challenge passes — or a challenge fails — it is enforced under Section 36 of the 1996 Act in the same manner as a decree of the court.'],
    ['Which court executes the award?', 'The commercial court / commercial division that would have jurisdiction over the arbitration&rsquo;s subject matter by value and territory. Execution can also be pursued where the judgment-debtor&rsquo;s assets are located, since an award, like a decree, can be executed where the money or property is.'],
    ['What is the 75% pre-deposit rule?', 'Section 19 of the MSMED Act bars any application to set aside a Council award unless the challenger deposits 75% of the award amount. Courts can release part of that deposit to the supplier pending the challenge. The requirement is mandatory and is the Act&rsquo;s main shield against dilatory challenges.'],
    ['What interest does the supplier get?', 'Section 16 provides compound interest, with monthly rests, at three times the RBI-notified bank rate, from the &ldquo;appointed day&rdquo; (the day after the agreed credit period, capped at 45 days, expires). Section 23 adds teeth: the buyer cannot deduct this interest as a business expense under income-tax law.'],
  ],
  'sources'      => [
    ['label' => 'MSME Samadhaan — delayed payment monitoring portal (Ministry of MSME)', 'url' => 'https://samadhaan.msme.gov.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>From reference to award: a quick recap</h2>
<p>Under Section 18, a supplier with unpaid dues files a reference to the Facilitation Council (commonly through the Samadhaan portal). The Council first attempts conciliation; failing settlement, the dispute goes to arbitration — by the Council itself or an institution it designates — and the Arbitration and Conciliation Act, 1996 applies as if there were an arbitration agreement. Section 18(5) sets a 90-day aspiration for disposal. The output is an award for the principal and Section 16 interest.</p>

<h2>The enforcement sequence</h2>
<div class="flow">
  <div class="fstep"><strong>1. Certified copy and limitation check.</strong> Obtain the signed award; the buyer&rsquo;s three-month window (plus 30 days&rsquo; condonable period) for a Section 34 challenge runs from receipt.</div>
  <div class="fstep"><strong>2. If challenged: insist on Section 19.</strong> No set-aside application can be entertained without deposit of 75% of the award amount. Move for release of a reasonable part of the deposit towards the award during pendency.</div>
  <div class="fstep"><strong>3. Execution petition.</strong> Once enforceable, file under Section 36 of the 1996 Act read with Order XXI CPC before the competent commercial court — where the subject matter lies or where the buyer&rsquo;s assets are.</div>
  <div class="fstep"><strong>4. Asset discovery and attachment.</strong> Seek the judgment-debtor&rsquo;s examination on assets (Order XXI Rule 41), attachment of bank accounts and receivables, and garnishee orders against the buyer&rsquo;s own debtors.</div>
  <div class="fstep"><strong>5. Keep interest running.</strong> Section 16 interest — compounded monthly at three times the bank rate — continues until payment; compute it to the date of each recovery.</div>
</div>

<h2>Common obstacles, and the answers</h2>
<table class="law">
  <tr><th>Obstacle</th><th>Answer</th></tr>
  <tr><td>Buyer files Section 34 without deposit</td><td>Object at the threshold: Section 19 makes the 75% deposit a precondition to entertaining the challenge</td></tr>
  <tr><td>Buyer seeks instalments on the deposit</td><td>Courts have discretion on the deposit&rsquo;s modalities, but the supplier can press for release of part of the deposited amount pending decision</td></tr>
  <tr><td>Buyer in CIRP / moratorium</td><td>Execution halts against a corporate debtor under IBC moratorium; the supplier files its claim with the resolution professional as an operational creditor instead</td></tr>
  <tr><td>Assets outside the award court&rsquo;s territory</td><td>Seek transfer of the execution to the court where assets lie, as with any decree</td></tr>
  <tr><td>Buyer disputes MSME status in execution</td><td>Status objections belong to the reference and challenge stages; execution courts do not sit in appeal over the award</td></tr>
</table>

<h2>Three numbers every supplier should compute before filing</h2>
<div class="tiles">
  <div class="tile"><strong>The appointed day.</strong> The day after the credit period ends — and no agreement can stretch the credit period beyond 45 days from acceptance of goods or services. Interest runs from here.</div>
  <div class="tile"><strong>The interest multiple.</strong> Three times the RBI bank rate, compounded with monthly rests. On old dues this frequently exceeds the principal; claim it precisely, with a calculation sheet.</div>
  <div class="tile"><strong>The 75% figure.</strong> Knowing what the buyer must deposit to challenge often changes settlement posture overnight. Put the number in the first post-award communication.</div>
</div>

<div class="note">This explainer describes the enforcement framework under the Micro, Small and Medium Enterprises Development Act, 2006 (Sections 15 to 23) and the Arbitration and Conciliation Act, 1996 as applied by courts in Delhi. It is informational, not legal advice; execution strategy depends on the buyer&rsquo;s asset position and any parallel insolvency or challenge proceedings.</div>
HTML;
include __DIR__ . '/post-layout.php';
