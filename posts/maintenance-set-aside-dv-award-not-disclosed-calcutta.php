<?php
$P = [
  'slug'         => 'maintenance-set-aside-dv-award-not-disclosed-calcutta.php',
  'title'        => 'Undisclosed DV Maintenance Undoes Award – Advocate Manish Jha',
  'meta'         => 'Calcutta High Court sets aside a Section 125 CrPC maintenance order where an earlier DV Act award was not disclosed in the Rajnesh v. Neha affidavit.',
  'h1'           => 'One Claimant, Two Awards: Why Non-Disclosure Unravelled a Maintenance Order',
  'crumb'        => 'Matrimonial — Maintenance',
  'kicker'       => 'Calcutta High Court · 3 December 2026',
  'sub'          => 'In Spandan Mukherjee v. Rupa Mukherjee, the Court held that maintenance already awarded under the DV Act had to be accounted for — and suppression of it vitiated the Section 125 order.',
  'date'         => '2026-12-07',
  'date_display' => '7 December 2026',
  'category'     => 'Matrimonial & Family',
  'lead'         => '<p class="lead">Maintenance can lawfully be claimed in more than one proceeding — under Section 125 CrPC, the DV Act, or the Hindu Marriage Act — but the amounts are not cumulative by default. The Supreme Court in <em>Rajnesh v. Neha</em> required every claimant and payer to disclose earlier awards so that adjustment can be made. The Calcutta High Court\'s judgment of 3 December 2026 in <em>Spandan Mukherjee v. Rupa Mukherjee</em>, CRR 978 of 2024, shows the consequence of ignoring that discipline: a Section 125 award obtained without disclosing a subsisting DV Act award was set aside as obtained by suppression, and the matter remanded.</p>',
  'related'      => ['matrimonial-lawyer-in-delhi.php' => 'Matrimonial Matters', 'domestic-violence.php' => 'Domestic Violence', '498-lawyer-in-delhi.php' => '498A Matters', 'child-custody.php' => 'Child Custody'],
  'faqs'         => [
    ['Can maintenance be claimed under both the DV Act and Section 125 CrPC?', 'Yes, the remedies are independent and may be pursued simultaneously or successively. But the settled position, affirmed in Rajnesh v. Neha, is that an amount already awarded in one proceeding must be taken into account — by adjustment or set-off — when maintenance is fixed in another proceeding by the same claimant.'],
    ['What disclosure does Rajnesh v. Neha require?', 'Both parties must file an affidavit of assets and liabilities in the prescribed format, which includes a specific column for maintenance already awarded or being paid in any other proceeding. Suppressing an earlier award in that affidavit is treated as approaching the court with unclean hands and can vitiate the resulting order.'],
    ['Does setting aside the award mean the wife loses maintenance?', 'No. The High Court remanded the matter to the Trial Court to decide afresh, taking into account the amounts already being paid under the DV Act order. The entitlement survives; what the remand corrects is the computation, so that the two awards operate with adjustment rather than duplication.'],
    ['What should a husband do if he is paying under two overlapping orders?', 'He should place both orders on record in each proceeding, seek adjustment or modification rather than unilaterally reducing payment, and keep documented proof of every payment. Unilateral set-off without a court order risks execution proceedings and even coercive steps for arrears.'],
  ],
  'sources'      => [ ['label' => 'Spandan Mukherjee v. Rupa Mukherjee, CRR 978 of 2024, Calcutta High Court, 3 December 2026 — Indian Kanoon', 'url' => 'https://indiankanoon.org/doc/40260383/'] ],
];
$BODY = <<<'HTML'
<h2>The two proceedings</h2>
<p>The wife had obtained an order under the Protection of Women from Domestic Violence Act, 2005 directing the husband to pay Rs. 10,000 per month to her and Rs. 5,000 to the minor child. Separately, her application under Section 125 CrPC before the Judicial Magistrate, Ranaghat resulted in a further award of Rs. 8,000 and Rs. 5,000 respectively, effective from the 2018 filing date. The husband\'s revision rested on a single point: the Section 125 court was never told about the DV Act award — neither in the pleadings nor in the affidavit of assets and liabilities mandated by <em>Rajnesh v. Neha</em>.</p>

<h2>What the High Court found</h2>
<p>Justice Ajay Kumar Gupta examined the trial court\'s judgment and found no reference anywhere to the DV proceeding or to the subsisting payments under it. The wife had also omitted the award from her affidavit, though the prescribed proforma contains a column for precisely this information. The Court held that she had not approached the court with clean hands, and that the award had been obtained by misrepresentation and suppression — the second maintenance order duplicating, rather than adjusting against, the first.</p>
<div class="compare">
  <div class="col old">
    <h3>What happened</h3>
    <p>DV Act award of Rs. 15,000 (wife and child) left undisclosed; Section 125 court awarded a further Rs. 13,000 in ignorance of it.</p>
  </div>
  <div class="arrow">&rarr;</div>
  <div class="col new">
    <h3>What the law requires</h3>
    <p>Earlier award disclosed in the Rajnesh affidavit; the later court adjusts the quantum so that the claimant receives one coherent level of support.</p>
  </div>
</div>

<h2>The settled principle restated</h2>
<p>The judgment restates the governing rule in plain terms: maintenance may be awarded in different proceedings, but the amount already awarded must be taken into account when maintenance is granted in another proceeding initiated by the same claimant. Because the trial court ignored this vital point, its judgment was "apparently erroneous and perverse". The order was set aside and the matter remanded for fresh decision, this time factoring in the DV Act payments — with the High Court careful to say the trial court should decide independently and strictly in accordance with law.</p>

<h2>Why the discipline matters on both sides</h2>
<p>The affidavit regime exists to protect both parties. For the claimant, full disclosure immunises the award from precisely this kind of collateral attack years later — the wife here must now re-establish quantum on remand. For the payer, the case confirms that an overlapping award is not a reason to stop paying; it is a ground to seek adjustment through the court. The husband succeeded because he litigated the suppression; a husband who simply withholds payment invites execution and arrest warrants instead.</p>
<div class="check">
  <p><strong>Practice note:</strong> in every maintenance matter, prepare a one-page schedule of all proceedings between the parties — forum, case number, relief claimed, interim and final orders, and amounts actually paid with proof. File it with the Rajnesh affidavit and update it at every stage. The schedule costs an hour of drafting and can save an award from being set aside for suppression.</p>
</div>

<div class="note">This is an informational report on a judgment of the Calcutta High Court dated 3 December 2026. It is general legal information, not advice on any particular case.</div>
HTML;
include __DIR__ . '/post-layout.php';
