<?php
$P = [
  'slug'         => 'chargesheet-cid-officer-valid-victim-revision-supreme-court.php',
  'title'        => 'CID Chargesheets Valid: Supreme Court – Advocate Manish Jha',
  'meta'         => 'Supreme Court, 2026 INSC 1353: a chargesheet filed by a CID, CCB or SIT officer is not void for want of the SHO\'s forwarding — it is a curable irregularity.',
  'h1'           => 'A chargesheet filed by the CID is not void: forwarding by the SHO is ministerial',
  'crumb'        => 'Criminal Procedure',
  'kicker'       => 'Supreme Court · 14 December 2026',
  'sub'          => 'With 930 prosecutions hanging on the point in Karnataka alone, the Court holds the defect curable under Section 465 CrPC — and confirms the victim\'s independent right of revision against discharge.',
  'date'         => '2027-01-01',
  'date_display' => '1 January 2027',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>State of Karnataka v. M.G. Gopal &amp; Anr. Etc.</em>, 2026 INSC 1353, decided on 14 December 2026, a Bench of Justices Vikram Nath and Sandeep Mehta dealt with nine criminal appeals and a writ petition arising from Karnataka High Court orders that had quashed chargesheets filed by officers of the CID, CCB and SIT — on the ground that they were not forwarded by the officer-in-charge of the jurisdictional police station. The Supreme Court held that a final report under Section 173(2) CrPC (now Section 193 BNSS) filed by such an investigating officer is not non-est; the forwarding is a ministerial act, and any defect is a curable irregularity under Section 465 CrPC absent prejudice. The Court also reaffirmed that a victim may independently invoke revisional jurisdiction against a discharge.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bns-converter.php' => 'BNS Converter', 'bail-lawyer-in-delhi.php' => 'Bail Matters'],
  'faqs'         => [
    ['What was the technical objection to the chargesheets?', 'A December 2021 view that the CID is not a "police station", so its officers could not file final reports directly: reports had to be routed through the officer-in-charge of the jurisdictional station. High Court orders had quashed chargesheets or set aside cognizance on that basis, affecting — by the State\'s count — 930 cases, 824 of them pending trial.'],
    ['Why is the defect curable rather than fatal?', 'Because the forwarding of a completed report is ministerial: the investigation\'s validity does not depend on it, and the Magistrate taking cognizance applies an independent mind to the report\'s contents. Under Section 465 CrPC — the saving provision for irregularities — such a defect vitiates proceedings only where it occasions a failure of justice, and no prejudice was shown.'],
    ['Can a victim file a revision against discharge if the State already has?', 'Yes. Relying on Honnaiah T.H. v. State of Karnataka (2022), the Court confirmed that a complainant or victim can invoke Sections 397 and 401 CrPC (now Sections 438 and 442 BNSS) against a discharge order in their own right, independently of the State\'s challenge. The connected revisions were remitted on that footing.'],
    ['Was every quashing reversed?', 'No. In the 2015 case involving allegations against the head of a Math, the Court upheld the quashing: the High Court could legitimately weigh the long delay in the FIR and the omission of the allegation from earlier documents, and doing so was not a prohibited mini-trial. The plea for a CBI probe was dismissed.'],
  ],
  'sources'      => [
    ['label' => 'Judgment (full text PDF), State of Karnataka v. M.G. Gopal & Anr. Etc., 2026 INSC 1353 — Supreme Court of India, 14 December 2026', 'url' => 'https://www.verdictum.in/pdf_upload/2026/12/15/542720212026-12-14watermark-1789450.pdf'],
    ['label' => 'Report — Verdictum, 15 December 2026', 'url' => 'https://www.verdictum.in/supreme-court/state-of-karnataka-v-mg-gopal-cid-ccb-sit-chargesheet-1627787'],
  ],
];
$BODY = <<<'HTML'
<h2>Why the point mattered</h2>
<p>Specialised agencies — the CID, city Central Crime Branches, court-constituted SITs — investigate a large share of serious and complex cases. If their final reports were void unless channelled through the station house officer of the local police station, hundreds of pending trials stood exposed to collapse on a ground having nothing to do with guilt or innocence. Karnataka told the Court that the CID alone had filed chargesheets in 930 cases, of which 824 were pending trial.</p>

<h2>The holding</h2>
<div class="compare">
<div class="col old"><h3>The quashing logic</h3><p>The CID is not a "police station"; only the officer-in-charge of the jurisdictional station can file or forward a report under Section 173(2); a report filed by anyone else is non-est, so cognizance fails.</p></div>
<div class="arrow">→</div>
<div class="col new"><h3>The Supreme Court</h3><p>The investigation and the report are what matter; forwarding is a ministerial act. A report filed by the CID/CCB/SIT officer who actually investigated is valid. At worst the lapse is an irregularity, curable under Section 465 CrPC absent demonstrated prejudice.</p></div>
</div>
<p>The Magistrate's cognizance, the Court emphasised, rests on an independent application of mind to the material in the report — not on the identity of the functionary who physically transmitted it. With no failure of justice shown, the quashings on this ground could not stand, and the affected matters were remitted for fresh consideration.</p>

<h2>The victim's right of revision</h2>
<p>A second strand of the judgment confirms that a complainant or victim is not a bystander when an accused is discharged. Following <em>Honnaiah T.H. v. State of Karnataka</em>, the Court held the victim may invoke the revisional jurisdiction under Sections 397 and 401 CrPC against a discharge, even where the State has filed its own revision. Under the BNSS, the corresponding provisions are Sections 438 and 442, and Section 413 separately preserves the victim's appeal rights in specified situations.</p>

<h2>Where quashing still survived</h2>
<p>The Court declined to disturb the quashing of the 2015 prosecution arising from allegations against the head of a religious Math. The High Court had relied on the delay in lodging the FIR and the absence of the central allegation from earlier documents — an exercise the Supreme Court held permissible at the quashing stage and not a mini-trial. The writ petition seeking a CBI investigation was dismissed.</p>
<div class="note"><p>The combined message is procedural common sense: technical defects in how a genuine investigation reaches the court are curable; substantive weaknesses in the accusation itself — delay, contradictions, omissions — remain legitimate grounds to end a prosecution early. The appeals were accordingly allowed in part.</p></div>
HTML;
include __DIR__ . '/post-layout.php';
