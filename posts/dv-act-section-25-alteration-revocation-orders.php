<?php
$P = [
  'slug'         => 'dv-act-section-25-alteration-revocation-orders.php',
  'title'        => 'Changing a DV Act Order: Section 25 – Advocate Manish Jha',
  'meta'         => 'How protection, residence and monetary orders under the DV Act are altered, modified or revoked under Section 25 when circumstances change — and what that requires.',
  'h1'           => 'Section 25 of the DV Act: How Long Orders Last, and How They Are Changed',
  'crumb'        => 'DV Act Section 25',
  'kicker'       => 'Procedure Explainer · Domestic Violence Act',
  'sub'          => 'A protection order continues until the aggrieved person seeks its discharge; every other change runs through Section 25(2) and its single statutory key — a change in the circumstances.',
  'date'         => '2026-12-02',
  'date_display' => '2 December 2026',
  'category'     => 'Matrimonial & Family',
  'lead'         => '<p class="lead">Orders under the Protection of Women from Domestic Violence Act, 2005 are not frozen in time. Incomes rise and fall, parties remarry, children grow up, households reconcile. Section 25 of the Act is the provision Parliament built for exactly this: it fixes how long a protection order lasts, and it gives the Magistrate power to alter, modify or revoke any order under the Act when a change in circumstances is shown. This explainer sets out how the provision works and what an application under it must establish.</p>',
  'related'      => ['domestic-violence.php' => 'Domestic Violence', 'matrimonial-lawyer-in-delhi.php' => 'Matrimonial Law', 'child-custody.php' => 'Child Custody', 'blog.php' => 'Legal Updates'],
  'faqs'         => [
    ['How long does a protection order under Section 18 remain in force?', 'Under Section 25(1), a protection order remains in force until the aggrieved person herself applies for its discharge. It does not lapse automatically with time, with the end of a related criminal case, or with a divorce. Until discharged or set aside in appeal, its breach remains punishable under Section 31 of the Act.'],
    ['Who can apply under Section 25(2)?', 'Either side — the aggrieved person or the respondent. The aggrieved person may seek enhancement or additional protection as circumstances worsen; the respondent may seek reduction, modification or revocation where the basis of the order has genuinely changed. The application goes to the Magistrate who is seized of the matter.'],
    ['What counts as a change in circumstances?', 'The expression covers genuine developments after the order: a significant change in either side\'s income or employment, remarriage, the parties resuming cohabitation, children attaining majority, or the respondent acquiring or losing the premises covered by a residence order. What it does not cover is a re-argument of the original order on the same facts — that is the province of an appeal under Section 29, not Section 25.'],
    ['Must the Magistrate record reasons?', 'Yes. Section 25(2) requires the Magistrate to record in writing the reasons for being satisfied that a change in circumstances exists before altering, modifying or revoking any order. An unreasoned modification is vulnerable in appeal.'],
  ],
  'sources'      => [
    ['label' => 'Protection of Women from Domestic Violence Act, 2005 — Section 25 (duration and alteration of orders), official text', 'url' => 'https://indiankanoon.org/doc/723519/'],
  ],
];
$BODY = <<<'HTML'
<h2>What Section 25 says</h2>
<p>Section 25 has two limbs. Sub-section (1) deals with duration: a protection order made under Section 18 &ldquo;shall be in force till the aggrieved person applies for discharge&rdquo;. Sub-section (2) deals with change: if the Magistrate, on receipt of an application from the aggrieved person or the respondent, is satisfied that there is a change in the circumstances requiring alteration, modification or revocation of <em>any</em> order made under the Act, the Magistrate may, for reasons to be recorded in writing, pass such order as may be appropriate.</p>
<p>Two features deserve emphasis. First, sub-section (2) is not confined to protection orders — it reaches residence orders under Section 19, monetary relief under Section 20, custody orders under Section 21 and compensation orders under Section 22. Second, the power is conditioned: there must be an application, a change in circumstances, satisfaction of the Magistrate, and recorded reasons.</p>

<h2>Section 25 versus Section 29: two different doors</h2>
<div class="compare">
  <div class="col old"><strong>Appeal — Section 29</strong><br>Says the order was wrong when it was made. Lies to the Sessions Court within thirty days. Tests the original record; fresh events are largely irrelevant.</div>
  <div class="arrow">&#8646;</div>
  <div class="col new"><strong>Alteration — Section 25(2)</strong><br>Accepts the order as validly made, but says the world has since changed. Goes back to the Magistrate, on new material, at any time the change arises.</div>
</div>
<p>Choosing the wrong door is a recurring error. A respondent who lets the appeal period lapse cannot use Section 25 to re-litigate the original findings; courts consistently read &ldquo;change in the circumstances&rdquo; as something arising <em>after</em> the order sought to be altered. Conversely, a party sitting on genuinely new facts should not file a belated appeal — the Magistrate under Section 25 is the designed forum.</p>

<h2>Typical Section 25 situations</h2>
<table class="law">
  <tr><th>Situation</th><th>Likely application</th></tr>
  <tr><td>Respondent loses employment or retires; monetary relief under Section 20 fixed on the old salary</td><td>Respondent seeks reduction, with documentary proof of the changed income</td></tr>
  <tr><td>Aggrieved person&rsquo;s medical or educational expenses rise materially</td><td>Aggrieved person seeks enhancement of monetary relief</td></tr>
  <tr><td>Parties reconcile and resume the shared household</td><td>Either party seeks revocation or suitable modification of protection and residence orders</td></tr>
  <tr><td>Premises covered by a residence order are sold in execution or redeveloped</td><td>Modification of the residence order, often with alternate accommodation under Section 19(1)(f)</td></tr>
  <tr><td>Child whose custody was regulated under Section 21 attains majority</td><td>Revocation of the custody arrangement as worked out</td></tr>
</table>

<h2>How the application proceeds</h2>
<div class="flow">
  <div class="fstep">Application before the Magistrate who passed (or is enforcing) the order, setting out the specific change relied on</div>
  <div class="fstep">Notice to the other side; reply and documents — income proof, medical papers, sale deeds, as the change requires</div>
  <div class="fstep">Satisfaction of the Magistrate on the change, recorded in writing</div>
  <div class="fstep">Order altering, modifying or revoking — itself appealable under Section 29</div>
</div>
<p>Because the burden is on the applicant to establish the change, documentation decides these applications far more often than argument. A bare assertion that &ldquo;circumstances have changed&rdquo; invites dismissal; a salary slip, a discharge summary or a registered deed usually does not.</p>

<div class="note">This is a general explainer on Section 25 of the Protection of Women from Domestic Violence Act, 2005. How the provision applies turns on the facts of each case; it is not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';
