<?php
$P = [
  'slug'         => 'section-11-appointment-limitation-left-to-tribunal-calcutta.php',
  'title'        => 'Section 11: Two Questions Only – Advocate Manish Jha',
  'meta'         => 'Calcutta High Court appoints an arbitrator under a 2007 power purchase agreement, leaving limitation and Electricity Act objections to the tribunal under Section 16.',
  'h1'           => 'Two Questions, Nothing More: Section 11 After Krish Spinning',
  'crumb'        => 'Commercial — Arbitration',
  'kicker'       => 'Calcutta High Court · 4 December 2026',
  'sub'          => 'In Damodar Valley Corporation v. Maa Lilori Ispat, the Court confined itself to the existence of the arbitration agreement and the limitation of the Section 11 application — and respected the three-arbitrator clause.',
  'date'         => '2026-12-07',
  'date_display' => '7 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">The referral court\'s role under Section 11 of the Arbitration and Conciliation Act, 1996 has been pared down to a short checklist: does an arbitration agreement prima facie exist, and was the Section 11 application itself filed within three years of the right to apply accruing? Everything else — including whether the substantive claims are time-barred — belongs to the arbitral tribunal. The Calcutta High Court\'s judgment of 4 December 2026 in <em>Damodar Valley Corporation v. Maa Lilori Ispat Private Limited</em>, AP-COM 207 of 2026, applies that discipline to electricity dues crystallised by tariff orders years after supply ended.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate', 'legal-notice-replies.php' => 'Legal Notices', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['What does the referral court examine under Section 11 now?', 'Following the Supreme Court\'s decision in Krish Spinning, only two things: the prima facie existence of an arbitration agreement, and whether the Section 11 application was filed within three years of the right to apply accruing — generally the expiry of thirty days from the Section 21 notice. Whether the claims themselves are stale or dead is for the tribunal, if necessary as a preliminary issue under Section 16.'],
    ['Does termination of the contract kill the arbitration clause?', 'No. By virtue of the separability principle in Section 16(1)(a), the arbitration clause is an agreement independent of the contract\'s other terms and survives its termination or discharge. The respondent\'s plea that the power purchase agreement ceased on disconnection in 2018 therefore did not affect the existence of the arbitration agreement.'],
    ['Why were the limitation objections not decided?', 'Because they involved mixed questions of fact and law — when the cause of action arose, the effect of tariff orders passed in 2020-2022, the COVID limitation exclusion, and whether Section 56(2) of the Electricity Act extinguished the dues. Such intricate enquiries are precisely what the referral court must leave to the tribunal, unless the claims are ex facie dead, which these were not.'],
    ['Can the court appoint a sole arbitrator when the clause provides for three?', 'No. Section 11(6) empowers the court to secure appointment where a party fails to follow the agreed procedure; it does not permit rewriting that procedure. The petitioner\'s nomination stood, the Court appointed an arbitrator on behalf of the defaulting respondent, and the two will appoint the presiding arbitrator as the clause provides.'],
  ],
  'sources'      => [ ['label' => 'Damodar Valley Corporation v. Maa Lilori Ispat Pvt. Ltd., AP-COM 207 of 2026, Calcutta High Court, 4 December 2026 — Indian Kanoon', 'url' => 'https://indiankanoon.org/doc/143894921/'] ],
];
$BODY = <<<'HTML'
<h2>Dues that crystallised years after supply</h2>
<p>DVC supplied electricity to the respondent under a 2007 power purchase agreement until disconnection in February 2018. Retail tariffs for 2006-2009, 2009-2013 and 2017-2018 were finally determined by the regulatory commission only in 2020 and 2022, following writ proceedings. Differential invoices followed — a principal of over Rs. 9.14 crore — which remained unpaid. DVC invoked Clause 24 of the PPA in February 2025 and, the respondent having neither agreed to a sole arbitrator nor nominated its own, applied under Section 11(5) and (6).</p>

<h2>The respondent\'s objections — and where they went</h2>
<p>The respondent argued that the PPA ceased to exist on disconnection; that the cause of action arose in 2018, making the 2025 invocation time-barred; and that the dues stood extinguished under Section 56(2) of the Electricity Act, 2003. Justice Gaurang Kanth\'s treatment is a model of the post-<em>Krish Spinning</em> allocation of functions: the separability doctrine answered the first objection; the second and third were held to involve mixed questions of fact and law — turning on billing records, tariff history and the COVID exclusion — that the referral court is forbidden to decide, since the claims founded on 2021-2022 invoices could not be called ex facie dead.</p>
<div class="flow">
  <div class="fstep"><strong>Q1: Agreement?</strong><br>Clause 24 of the PPA — prima facie an arbitration agreement under Section 7; survives termination.</div>
  <div class="fstep"><strong>Q2: Application in time?</strong><br>Right to apply arose 30 days after the Section 21 notice; application filed well within three years.</div>
  <div class="fstep"><strong>Everything else</strong><br>Limitation of claims, Section 56(2) Electricity Act — to the tribunal under Section 16, possibly as a preliminary issue.</div>
</div>

<h2>Respecting the agreed tribunal structure</h2>
<p>One further point deserves attention. DVC prayed for a sole arbitrator; the clause stipulated three. The Court declined to substitute the agreed procedure: DVC\'s nomination of its arbitrator (made in the alternative in its own notice) stood; a retired Judge was appointed as the respondent\'s arbitrator in view of its failure to nominate within thirty days; and the two arbitrators are to appoint the presiding arbitrator within two weeks. Disclosures under Section 12 were directed, with fees per the Fourth Schedule or as agreed.</p>

<h2>Takeaways for recovery of regulated dues</h2>
<p>The judgment is useful well beyond electricity: wherever a claim quantifies only upon a later event — a tariff order, an audit, a final measurement — the respondent\'s "cause of action arose at supply" objection will usually present a triable limitation question rather than an ex facie dead claim, and will not stall the reference. Equally, the costs warning is real: the tribunal may decide limitation as a preliminary issue and can visit a claimant pursuing stale claims with the costs of the arbitration.</p>
<div class="check">
  <p><strong>Practice note:</strong> draft the Section 21 notice with the clause\'s structure in mind — if it provides for three arbitrators, nominate yours in the alternative even while proposing a sole arbitrator, as DVC did; the nomination survives and accelerates constitution. Respondents who sit out the thirty-day window lose the choice of their own arbitrator to the court.</p>
</div>

<div class="note">This is an informational report on a judgment of the Calcutta High Court dated 4 December 2026. It is general legal information, not advice on any particular case.</div>
HTML;
include __DIR__ . '/post-layout.php';
