<?php
$P = [
  'slug'         => 'stay-of-arbitral-award-section-36-explained.php',
  'title'        => 'Stay of Arbitral Awards: S.36 – Advocate Manish Jha',
  'meta'         => 'Filing a Section 34 challenge does not stop enforcement. How stay of an arbitral award works under Section 36 — the deposit discipline and the fraud exception.',
  'h1'           => 'The Award Does Not Wait: Enforcement and Stay Under Section 36 of the Arbitration Act',
  'crumb'        => 'Stay of Award',
  'kicker'       => 'Practice Explainer · 29 December 2026',
  'sub'          => 'Since the 2015 amendment, a Section 34 petition by itself stays nothing. The award-debtor must seek a stay, usually at a price — and only proof of fraud or corruption buys an unconditional one.',
  'date'         => '2026-12-29',
  'date_display' => '29 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">A recurring and expensive misunderstanding in commercial practice is the belief that challenging an arbitral award suspends it. It does not. Under Section 36 of the Arbitration and Conciliation Act, 1996, once the three-month window for a Section 34 challenge expires, the award is enforced like a decree of the court — and Section 36(2) states in terms that merely filing a setting-aside application does not by itself render the award unenforceable. The award-debtor who wants breathing room must apply for a stay under Section 36(3), and in money awards that application usually carries a price tag. This explainer sets out the mechanics as they operate in the Delhi High Court and the commercial courts.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'delhi-high-court.php' => 'Delhi High Court', 'legal-notice-replies.php' => 'Legal Notices & Replies'],
  'faqs'         => [
    ['Does filing a Section 34 petition stop execution of the award?', 'No. Section 36(2), inserted by the 2015 amendment, makes clear that filing a Section 34 application does not by itself make the award unenforceable, unless the court grants a stay by a separate order on a separate application under Section 36(3). Without that order, the award-holder can execute.'],
    ['What conditions do courts impose for staying a money award?', 'The proviso to Section 36(3) directs the court to have due regard to the CPC provisions governing stay of money decrees. In practice, courts commonly condition stay on deposit or security of the awarded amount or a substantial part of it — frequently the principal, sometimes with interest — with the deposited sum often permitted to be withdrawn by the award-holder against security, or kept in an interest-bearing deposit.'],
    ['When is an unconditional stay available?', 'Under the second proviso to Section 36(3), inserted in 2021 with retrospective effect from 23 October 2015, the court must grant an unconditional stay if a prima facie case is made out that the arbitration agreement or the contract on which the award is based, or the making of the award itself, was induced or effected by fraud or corruption. This is a narrow gateway requiring a prima facie showing, not mere allegation.'],
    ['Can the court record reasons summarily?', 'Section 36(3) requires the court to record reasons in writing when granting a stay, and the stay may be subject to such conditions as the court deems fit. An order granting or refusing stay is interlocutory in the Section 34 proceeding; the real battle remains the setting-aside application itself.'],
  ],
  'sources'      => [
    ['label' => 'Arbitration and Conciliation Act, 1996 — Section 36 (India Code, official text)', 'url' => 'https://www.indiacode.nic.in/handle/123456789/1978'],
  ],
];
$BODY = <<<'HTML'
<h2>The structure of Section 36</h2>
<table class="law">
<tr><th>Provision</th><th>Effect</th></tr>
<tr><td>Section 36(1)</td><td>After the Section 34 limitation expires, the award is enforced in accordance with the CPC, in the same manner as a decree</td></tr>
<tr><td>Section 36(2)</td><td>Filing a Section 34 application does not by itself stay enforcement; a stay needs a separate application and a specific order</td></tr>
<tr><td>Section 36(3)</td><td>The court may stay, for reasons recorded, on conditions it deems fit; for money awards, due regard to CPC principles on staying money decrees</td></tr>
<tr><td>Second proviso to 36(3)</td><td>Unconditional stay where a prima facie case shows the agreement, the underlying contract or the making of the award was induced by fraud or corruption — retrospective to 23 October 2015</td></tr>
</table>

<h2>How the stay application is fought</h2>
<div class="flow">
<div class="fstep"><strong>File with the Section 34 petition.</strong> The stay application is typically moved alongside the challenge. Until it is allowed, the award-holder may initiate execution, including under Order XXI — attachment, garnishee steps and disclosure of assets.</div>
<div class="fstep"><strong>Argue the deposit.</strong> The hearing usually narrows to quantum and form: full awarded amount or principal only; cash deposit or bank guarantee; withdrawal by the award-holder against security or retention in fixed deposit. The strength of the Section 34 grounds colours the condition — a challenge that looks arguable on patent illegality may earn softer terms than one that re-argues the merits.</div>
<div class="fstep"><strong>Fraud gateway, if available.</strong> Where the record discloses a prima facie case of fraud or corruption in the agreement, the contract or the making of the award, the second proviso mandates an unconditional stay. Pleading fraud loosely, without prima facie material, achieves nothing.</div>
<div class="fstep"><strong>Live with the order.</strong> Non-compliance with a deposit condition dissolves the stay, and execution resumes. Compliance converts the dispute into a fight over the deposited fund.</div>
</div>

<h2>Government parties and public money</h2>
<p>A frequent battleground is whether State entities deserve gentler deposit terms. The statutory text makes no separate rule for government award-debtors, and the trend in commercial courts is to apply the same deposit discipline to public bodies, while occasionally moulding the form of security. Award-holders dealing with public-sector debtors should price the time value of a contested stay into settlement talks: even a successful execution often follows months of stay litigation.</p>

<h2>Strategy notes</h2>
<div class="tiles">
<div class="tile"><strong>For award-holders.</strong> File execution early. The pendency of a Section 34 petition without a stay order is not a reason to wait, and an early execution often accelerates the debtor's stay application onto terms.</div>
<div class="tile"><strong>For award-debtors.</strong> Budget for the deposit before filing the challenge. A Section 34 petition without the means to meet a deposit condition can end up strengthening the award-holder's position.</div>
<div class="tile"><strong>For both.</strong> The deposited amount is commonly invested in interest-bearing form; who ultimately takes the interest follows the fate of the challenge — worth addressing expressly in the stay order.</div>
</div>

<div class="note">
<p>This is a general explainer on Section 36 of the Arbitration and Conciliation Act, 1996, as amended in 2015 and 2021, for information only. Stay conditions are discretionary and fact-specific; nothing here is legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
