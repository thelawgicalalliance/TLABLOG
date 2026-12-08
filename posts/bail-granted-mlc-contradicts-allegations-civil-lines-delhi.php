<?php
$P = [
  'slug'         => 'bail-granted-mlc-contradicts-allegations-civil-lines-delhi.php',
  'title'        => 'The MLC Did Not Match: Bail Granted – Advocate Manish Jha',
  'meta'         => 'Delhi High Court grants regular bail in an attempt-to-culpable-homicide case where the medico-legal record did not support the alleged head injury by brick.',
  'h1'           => 'When the MLC Does Not Match the Allegation: Bail Granted',
  'crumb'        => 'Criminal Law — Bail',
  'kicker'       => 'Delhi High Court · 7 December 2026',
  'sub'          => 'In Tarun v. State, eight months of custody ended once the medico-legal certificate was laid beside the FIR — and the State, in fairness, did not dispute the mismatch.',
  'date'         => '2026-12-08',
  'date_display' => '8 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">The medico-legal certificate is often the quietest document on a criminal file, and sometimes the most decisive. In <em>Tarun v. State NCT of Delhi</em>, BAIL APPLN. 5232/2026, decided on 7 December 2026, the Delhi High Court granted regular bail to a man accused of a group assault once it emerged that the injuries recorded in the MLC did not sit with the specific role attributed to him. The order is a compact illustration of how objective medical records are used at the bail stage.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bns-converter.php' => 'BNS Converter'],
  'faqs'         => [
    ['What offences were alleged?', 'The FIR invoked Sections 109(1) and 3(5) of the Bharatiya Nyaya Sanhita, 2023 — attempt to murder (corresponding to Section 307 IPC) with common intention (corresponding to Section 34 IPC). The allegation was a group assault in which specific roles, including a brick blow to the head, were attributed to individual accused.'],
    ['Why did the MLC matter so much?', 'The MLC recorded two slash wounds on the face, with the remaining injuries below the neck, and no head injury consistent with a brick blow. Where the objective medical record does not bear out the specific overt act attributed to an accused, the prima facie case against that accused weakens, and that is a legitimate consideration at the bail stage.'],
    ['Does bail here mean the accused is innocent?', 'No. Bail decides only whether custody during trial is justified. The trial court will evaluate the full evidence — eyewitness accounts, medical records, recoveries — independently, and the observations in a bail order do not bind that assessment.'],
    ['What conditions were imposed?', 'Release was ordered on a personal bond of Rs. 10,000 with one surety in the like amount, to the satisfaction of the trial court or duty magistrate. At the State\'s request, the Court specifically directed the accused not to attempt to contact the prosecution witness in any manner.'],
  ],
  'sources'      => [ ['label' => 'Tarun v. State NCT of Delhi, BAIL APPLN. 5232/2026, Delhi High Court, 7 December 2026 — official judgment PDF', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60807122026BA52322026_184054.pdf'] ],
];
$BODY = <<<'HTML'
<h2>The incident alleged</h2>
<p>FIR No. 101/2026 of Police Station Civil Lines recorded that on 31 March 2026, at about 8:30 in the evening, the applicant and his associates assaulted the complainant. The roles were described with particularity: one assailant was said to have hit the complainant on the head with a brick, co-accused Amrit was alleged to have slashed his left cheek with a surgical blade, and co-accused Abhishek was alleged to have beaten his waist and head with a rod. The complainant was treated and discharged from hospital the same day.</p>

<h2>The argument that worked</h2>
<p>Counsel for the applicant took the Court to the medico-legal certificate. It showed only two slash wounds, both on the face; the remaining injuries were below the neck. There was no head injury of the kind a brick blow would ordinarily leave. The applicant had, by then, spent more than eight months in jail. Significantly, the Additional Public Prosecutor — "in all fairness", as the order records — did not dispute the applicant's account of where the injuries actually were.</p>
<div class="compare">
  <div class="col old"><strong>The FIR's account</strong><br>Brick blow to the head; rod blows to waist and head; blade slashes to the cheek.</div>
  <div class="arrow">→</div>
  <div class="col new"><strong>The MLC's record</strong><br>Two slash wounds on the face; other injuries below the neck; no brick-type head injury.</div>
</div>

<h2>The decision</h2>
<p>Justice Girish Kathpalia found "no reason to deprive further liberty to the accused/applicant". Bail was granted on a personal bond of Rs. 10,000 with one surety in the like amount, to the satisfaction of the trial court or duty magistrate. One condition was added at the State's instance: the accused must not attempt to contact the prosecution witness Vishal in any manner. The order was directed to be sent to the Jail Superintendent.</p>

<h2>The larger point: objective records at the bail stage</h2>
<p>Bail courts do not conduct mini-trials, but they do test the prosecution's version against the objective material already on record. Three kinds of documents do most of that work: the MLC, which fixes the nature and location of injuries; the site plan and CCTV, which fix geography; and the call detail records, which fix presence. Where the specific role attributed to an accused is contradicted by one of these — as the brick-blow allegation was contradicted here by the MLC — the case for continued custody loses much of its force, particularly when the custody already undergone is substantial.</p>
<div class="check">
  <p><strong>Practice note:</strong> a bail application in an assault case should map each overt act alleged against the applicant onto the MLC, injury by injury. A clean, visual correlation — or the absence of one — is often more persuasive than extended argument on the law. Prosecutors, equally, serve the court by conceding what the record plainly shows, as the APP did here.</p>
</div>

<h2>What remains for trial</h2>
<p>The charge under Section 109(1) BNS remains to be tried, and nothing in the bail order determines whether the assault occurred or who participated. The eyewitness account, the weapon recoveries, if any, and the medical evidence will all be weighed at trial. The bail order decides a narrower question: whether, on the material as it stands, keeping this accused in custody for the duration of that exercise was justified. The Court's answer was no.</p>

<div class="note">This is an informational report on an order of the Delhi High Court dated 7 December 2026. It is general legal information, not advice on any particular case.</div>
HTML;
include __DIR__ . '/post-layout.php';
