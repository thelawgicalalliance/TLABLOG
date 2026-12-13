<?php
$P = [
  'slug'         => 'bail-refused-stab-spinal-injury-mandawali-delhi.php',
  'title'        => 'Bail Refused: Stab Wound To Spinal Cord – Advocate Manish Jha',
  'meta'         => 'Delhi High Court refuses bail where a stab wound damaged the complainant\'s spinal cord; minor contradictions and missing CDRs held inconsequential at this stage.',
  'h1'           => 'Gravity of Injury Outweighs Minor Contradictions: Bail Refused',
  'crumb'        => 'Bail: Stabbing Case',
  'kicker'       => 'Delhi High Court · 11 December 2026',
  'sub'          => 'In Jeeshan Khan v. State, the Delhi High Court declined bail to an accused alleged to have stabbed the complainant near a railway line, noting that the lower-back wound damaged the spinal cord and the complainant is yet to be examined at trial.',
  'date'         => '2026-12-13',
  'date_display' => '13 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Jeeshan Khan v. State of NCT of Delhi</em> (BAIL APPLN. 4627/2026, decided 11 December 2026), Justice Girish Kathpalia of the High Court of Delhi dismissed a bail application in FIR No. 155/2026, PS Mandawali Fazal Pur, registered under Section 109(1) read with Section 3(5) of the Bharatiya Nyaya Sanhita, 2023 — attempt to murder with common intention (corresponding to Sections 307/34 IPC). The deciding factor: medical records showing that a stab to the lower back had damaged the complainant\'s spinal cord, leaving him unable to walk properly.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['What was the allegation in the FIR?', 'That on 6 June 2026 the accused telephoned the complainant, arrived on a scooty with an associate, took the complainant to a deserted area near a railway line, stabbed him on the back and left arm, and fled after threatening him when passersby intervened.'],
    ['What defence points were urged for bail?', 'Two main points: the investigating officer had not collected call detail records to prove the phone call that allegedly lured the complainant, and the FIR\'s claim that the accused took the scooty keys was falsified because the keys were later found with the complainant himself.'],
    ['Why did those points fail?', 'The complainant had explained in a later statement that he mistakenly alleged the keys were taken — the court found this no major contradiction. The missing CDRs were held inconsequential at the bail stage. What mattered was the manner of assault and the medical evidence: incised wounds, a neurological expert\'s opinion that the injuries were grievous, and spinal cord damage affecting the complainant\'s ability to walk.'],
    ['Does this refusal mean the accused cannot seek bail later?', 'No. Bail was refused "at this stage": charges were yet to be framed and the complainant yet to depose. A fresh application on changed circumstances — for example, after the complainant\'s evidence is recorded or on grounds of prolonged trial — remains legally permissible.'],
  ],
  'sources'      => [
    ['label' => 'Jeeshan Khan v. State of NCT of Delhi, BAIL APPLN. 4627/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60811122026BA46272026_172509.pdf'],
  ],
];
$BODY = <<<'HTML'
<h2>The incident alleged</h2>
<p>According to the FIR, the complainant received a call from the accused on 6 June 2026. The accused came on a scooty with another boy, took the complainant to a deserted stretch near a railway line, and stabbed him on the back and the left arm. Passersby intervened; the accused and his associate fled after threatening the complainant. The chargesheet has been filed, and it includes photographs and a video of the injuries.</p>

<h2>The rival contentions</h2>
<div class="compare">
  <div class="col old">
    <h3>For the applicant</h3>
    <p>No call detail records were collected to prove the phone call said to have lured the complainant to the spot. The FIR alleged the accused took the scooty keys, yet the keys were later found with the complainant — a contradiction going to the root of the story.</p>
  </div>
  <div class="arrow">→</div>
  <div class="col new">
    <h3>For the State</h3>
    <p>The MLC records incised wounds on the left arm and lower back. A hospital neurological expert opined the injuries grievous. Photographs and video of the injuries form part of the chargesheet. The injury profile matches the allegation of a targeted knife attack.</p>
  </div>
</div>

<h2>How the court weighed it</h2>
<div class="flow">
  <div class="fstep"><strong>The keys point failed.</strong> In a subsequent statement the complainant explained that he had mistakenly alleged the taking of the keys. The court did not treat this as a major contradiction capable of denting the prosecution case at the bail stage.</div>
  <div class="fstep"><strong>CDRs — inconsequential for now.</strong> Gaps in the investigation of the luring call were held not to assist the accused at this stage; they are matters for trial.</div>
  <div class="fstep"><strong>The injury was decisive.</strong> Medical records showed the lower-back stab damaged the spinal cord, impairing the complainant's walking. Coupled with the manner of the assault — a deserted spot, a companion, threats to the victim — the court found it not a fit case for bail.</div>
  <div class="fstep"><strong>Stage of trial.</strong> Charges were yet to be framed and the complainant yet to be examined; releasing the accused now carried an evident risk to the unrecorded testimony.</div>
</div>
<table class="law">
  <tr><th>Point</th><th>Detail</th></tr>
  <tr><td>Case</td><td>Jeeshan Khan v. State of NCT of Delhi</td></tr>
  <tr><td>Number</td><td>BAIL APPLN. 4627/2026</td></tr>
  <tr><td>FIR</td><td>155/2026, PS Mandawali Fazal Pur</td></tr>
  <tr><td>Offences</td><td>Section 109(1)/3(5) BNS (attempt to murder, common intention)</td></tr>
  <tr><td>Judge</td><td>Justice Girish Kathpalia</td></tr>
  <tr><td>Decided</td><td>11 December 2026 — bail dismissed</td></tr>
</table>

<h2>The larger pattern in bail jurisprudence</h2>
<p>Bail courts routinely separate contradictions that destroy a prosecution case from those that merely texture it. A complainant correcting himself on a peripheral detail — who ended up with the scooty keys — belongs to the second category. By contrast, the nature of injuries is objective, medically documented, and squarely relevant to both the gravity of the offence and the likelihood of witness intimidation, two of the classic considerations in bail adjudication.</p>
<div class="note">For the defence, the order is a reminder that investigative lapses (like uncollected CDRs) rarely carry a bail application on their own when the medical evidence is stark. The more productive window often opens after the injured witness has been examined — when the testimony, not the MLC, becomes the measure of the case.</div>
HTML;
include __DIR__ . '/post-layout.php';
