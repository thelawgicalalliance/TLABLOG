<?php
$P = [
  'slug'         => 'traffic-challan-smishing-bail-law-student-delhi.php',
  'title'        => 'Challan SMS Scam: Law Student Gets Bail – Advocate Manish Jha',
  'meta'         => 'Delhi High Court grants bail in a fake traffic-challan SMS fraud after settlement with the complainant, three months\' custody and bail to co-accused persons.',
  'h1'           => 'The fake traffic-challan message: anatomy of a smishing case, and a bail order',
  'crumb'        => 'Smishing Case Bail',
  'kicker'       => 'Delhi High Court · 18 December 2026',
  'sub'          => 'One click on a "pending challan" link cost the complainant Rs 2.21 lakh; the investigation traced reward-app SMS blasts, mule accounts and seventy NCRP complaints — but a settled complainant, a filed chargesheet and co-accused on bail secured the young petitioner\'s release.',
  'date'         => '2026-12-20',
  'date_display' => '20 December 2026',
  'category'     => 'Cyber & Fraud',
  'lead'         => '<p class="lead">In <em>Harsh Pal v. State NCT of Delhi</em>, Bail Appln. 4646/2026, decided on 18 December 2026, Justice Mini Pushkarna of the High Court of Delhi granted regular bail under Section 483 BNSS in E-FIR No. 89/2025 of Cyber Police Station, South West — a case that documents, step by step, how the fake traffic-challan SMS fraud operates. The petitioner, a law student with three months in custody and a chargesheet already filed, had settled with the complainant for Rs 2.5 lakh without admission of guilt, and two co-accused already stood enlarged on bail.</p>',
  'related'      => ['online-fraud-lawyer-in-delhi.php' => 'Online Fraud', 'cyber-law.php' => 'Cyber Law', 'bail-lawyer-in-delhi.php' => 'Bail Matters', 'banking-fraud.php' => 'Banking Fraud'],
  'faqs'         => [
    ['How did the fraud work?', 'The complainant received an SMS warning of an unpaid traffic violation fine with a link. Clicking it triggered an unauthorised transaction of Rs 2,21,629 on his HDFC credit card. Investigation revealed a reward-points application that silently sent 60-70 such messages daily from unsuspecting users\' phones, with the proceeds routed through mule accounts — one of which, in the name of an OPC company, attracted seventy NCRP cybercrime complaints.'],
    ['What connected the petitioner to the case?', 'IP records and location mapping: the email ID linked to the mule account was repeatedly accessed over an internet connection of a mobile number registered to the petitioner, whose location matched the account activity in Noida and Lucknow. On his interrogation, the police alleged long-running operation of mule current accounts, and seized bank kits, debit cards, company stamps and QR scanners. He was chargesheeted under Sections 318(4), 319(2), 61(2) and 3(5) BNS.'],
    ['Why was bail granted despite those allegations?', 'The Court applied the settled principles that seriousness alone cannot justify indefinite pre-trial detention and that detention is not punishment, citing Sanjay Chandra v. CBI. The chargesheet was filed, custody of about three months had been undergone, the petitioner was a young law student with no antecedents, co-accused had bail from the trial courts, and the complainant — settled at Rs 2.5 lakh by demand draft — recorded no objection to bail.'],
    ['Does a settlement with the complainant end the criminal case?', 'No. Cheating offences are not automatically closed by settlement; the trial continues on the State\'s evidence. A settlement can, however, weigh in favour of bail — as it did here — and may ground a separate quashing petition, which the court decides on its own standards.'],
  ],
  'sources'      => [
    ['label' => 'Harsh Pal v. State, Bail Appln. 4646/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/59218122026BA46462026_202703.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>From one SMS to a network</h2>
<div class="flow">
<div class="fstep"><h4>1. The bait</h4><p>A text message: your traffic violation fine is unpaid, settle promptly to avoid penalties — with a shortened link.</p></div>
<div class="fstep"><h4>2. The hit</h4><p>On clicking, Rs 2,21,629 moved out through the complainant&rsquo;s credit card without authorisation.</p></div>
<div class="fstep"><h4>3. The SMS engine</h4><p>The sending number traced to a user whose nephew had installed a &ldquo;reward redemption&rdquo; app. While his screen locked for thirty seconds, the app silently blasted challan, delivery-verification and bonus-point messages to strangers — 60-70 a day — paying him Rs 1-3 per redemption.</p></div>
<div class="fstep"><h4>4. The mule accounts</h4><p>His small credits flowed onward into a Bank of Maharashtra account, remitted from an Axis Bank account of an OPC company against which seventy NCRP complaints stood registered.</p></div>
<div class="fstep"><h4>5. The accused</h4><p>IP records and location mapping of two mobile numbers led to the petitioner; a search allegedly yielded account kits, debit cards, firm stamps and QR scanners, and onward to a co-accused with ten phones, thirty-seven debit cards and sixteen cheque books.</p></div>
</div>

<h2>The bail analysis</h2>
<p>By the time the High Court heard the third bail attempt — two having failed before the trial court — the investigation qua the petitioner was complete and the chargesheet of September 2026 stood filed. Justice Pushkarna anchored the analysis in two propositions: seriousness of the offence is not by itself a ground to keep an undertrial in custody indefinitely (<em>Shah Alam v. State</em>, 2023 SCC OnLine Del 3549), and pre-trial detention must not become punishment, its object being only to secure attendance and a fair trial (<em>Sanjay Chandra v. CBI</em>, (2012) 1 SCC 40).</p>
<p>Three case-specific factors then did the work. The petitioner was a young LL.B. student with clean antecedents whose continued custody would damage his education. Two co-accused — including those linked to the account that actually received payouts — had been granted bail by the Patiala House courts in November 2026. And the complainant had, by a Compromise-cum-Settlement Deed, received Rs 2.5 lakh by demand draft without any admission of liability, recording in terms that he had no objection to bail. Bail followed on a Rs 50,000 bond with one surety and standard conditions.</p>

<h2>What this case teaches both sides of the docket</h2>
<div class="tiles">
<div class="tile"><h4>For the public</h4><p>Genuine challan alerts come from official handles and lead to government portals. A payment demand over SMS with a shortened link is the signature of smishing — report it on the 1930 helpline and the NCRP immediately, because freezing mule accounts quickly is what makes recovery possible.</p></div>
<div class="tile"><h4>For the defence</h4><p>Document custody period, the stage of investigation, parity with co-accused and any settlement. Courts distinguish between the architecture of a syndicate and the role actually attributed to the applicant.</p></div>
<div class="tile"><h4>For complainants</h4><p>A settlement recovered through bail-stage negotiation is lawful and common, but it does not end the prosecution; the State remains in the driver&rsquo;s seat of the trial.</p></div>
</div>
<div class="note">
<p>The order closes with the usual discipline: observations are confined to bail, and any fresh offence or tampering invites cancellation at the State&rsquo;s instance.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
