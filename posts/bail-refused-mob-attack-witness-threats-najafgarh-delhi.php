<?php
$P = [
  'slug'         => 'bail-refused-mob-attack-witness-threats-najafgarh-delhi.php',
  'title'        => 'Mob Attack Bail Plea Rejected – Advocate Manish Jha',
  'meta'         => 'Delhi High Court refuses bail in a Najafgarh mob-violence murder case, citing documented threats to witnesses and eyewitnesses still to be examined at trial.',
  'h1'           => 'Witness Threats on the Record: Why Bail Failed in a Mob-Violence Murder',
  'crumb'        => 'Bail Refused: Threats',
  'kicker'       => 'Delhi High Court · 8 December 2026',
  'sub'          => 'In Taiyab Ali @ Pintu v. State, the Delhi High Court refused regular and interim bail where a mob attack had killed one man, a trial court order recorded threats to witnesses, and eyewitnesses remained unexamined.',
  'date'         => '2026-12-12',
  'date_display' => '12 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Taiyab Ali @ Pintu v. State of NCT Delhi</em> (BAIL APPLN. 4648/2026, decided 8 December 2026), Justice Girish Kathpalia of the High Court of Delhi dismissed both regular and interim bail applications in a murder case arising from a 2023 mob attack in Najafgarh. The order shows how a documented record of witness intimidation — not just an apprehension of it — can decide a bail application, even against three years of custody.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['What weight do threats to witnesses carry at the bail stage?', 'Decisive weight, when they are on record. Here a trial court order dated 30 July 2026 recorded that two prosecution witnesses had received threats. That converted the usual prosecution apprehension of tampering into a documented fact, and the High Court treated it as a central reason to refuse release.'],
    ['The witness could not identify the accused in court — why did that not help?', 'The Court examined the context: the witness\'s mistake was tied to where the accused happened to be standing in the courtroom, while the rest of his examination-in-chief strongly supported the prosecution. A slip of that kind, explained by circumstance, does not demolish an identification that also rests on CCTV footage and a test identification parade.'],
    ['Does three years of custody not justify bail by itself?', 'Prolonged custody is always relevant, and the Supreme Court has granted bail on delay in grave cases. But it is weighed against the nature of the offence, the stage of trial and the risks of release. A fatal mob attack, threats already conveyed to witnesses, and eyewitnesses still to depose outweighed the custody period here.'],
    ['What is the difference between regular and interim bail?', 'Regular bail is release for the duration of the trial. Interim bail is short-term release for a specific purpose or while the main application is decided. Both were refused in this case; interim bail follows the same risk assessment, compressed to the proposed period of liberty.'],
  ],
  'sources'      => [
    ['label' => 'Taiyab Ali @ Pintu v. State of NCT Delhi, BAIL APPLN. 4648/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60808122026BA46482026_180245.pdf'],
  ],
];
$BODY = <<<'HTML'
<h2>The occurrence</h2>
<p>FIR No. 510/2023, PS Najafgarh, invoked Sections 302, 307, 308, 147, 148, 149 and 34 of the Indian Penal Code — murder, attempt to murder, and the unlawful-assembly and rioting provisions. On 29 October 2023, police received two PCR calls about a stabbing. The prosecution case, built on an eyewitness account, was that a suspected thief had been caught at a godown; a man named Dharmender then arrived, and a mob of eight to ten people — the applicant among them — attacked the group with lathis, knives and axes. Three people were seriously injured. Dharmender died.</p>
<p>The applicant was identified through CCTV footage and other material, and was picked out at a test identification parade.</p>

<h2>The competing arguments</h2>
<table class="law">
  <tr><th>For the applicant</th><th>For the State</th></tr>
  <tr><td>Innocence and false implication.</td><td>The attack was violent and fatal; the applicant was identified on CCTV and in a TIP.</td></tr>
  <tr><td>Prosecution witness Vipin could not correctly identify him during trial testimony.</td><td>A trial court order of 30 July 2026 records that witnesses Shubham and Vipin received threats.</td></tr>
  <tr><td>About three years in custody.</td><td>Other eyewitnesses are still to be examined — bail now is premature.</td></tr>
</table>

<h2>The Court's reasoning</h2>
<p>Justice Girish Kathpalia dismissed both applications. Three strands run through the order:</p>
<div class="flow">
  <div class="fstep"><strong>The nature of the violence.</strong> A mob attack with lathis, knives and axes, causing one death and three serious injuries, weighed heavily against release.</div>
  <div class="fstep"><strong>Documented intimidation.</strong> The threats to witnesses were not a prosecutorial talking point but a matter of record in the trial court's own order. Releasing the applicant while eyewitnesses awaited their turn in the box would put the deposition process at risk.</div>
  <div class="fstep"><strong>The identification issue, in context.</strong> Vipin's courtroom error was tied to where the accused was standing; his examination-in-chief otherwise strongly supported the prosecution. The Court declined to treat the slip as a collapse of the identification evidence, which also included CCTV and the TIP.</div>
</div>

<h2>What the order teaches about contested identification</h2>
<p>Defence strategy in mob-violence cases often concentrates on dock identification — with good reason, since large-crowd incidents genuinely produce misattribution. But this order illustrates the limits of that attack at the bail stage. Where identification is layered — CCTV footage, a test identification parade, and substantive testimony — a single courtroom stumble, explicable by seating position, will not carry a bail application. The layered material remains a question for cross-examination and final arguments, not a bail-stage knockout.</p>

<h2>Practical notes</h2>
<div class="check">
  <p>Check the trial court record for any order recording threats or witness-protection directions before filing a bail application — it will be the first thing the prosecutor cites.</p>
  <p>If identification is the weak point, the productive forum is a focused cross-examination of each identifying witness, building a record for final arguments or a later application.</p>
  <p>A refusal grounded on unexamined eyewitnesses carries an implicit timetable: once those witnesses depose, the landscape changes and a fresh application on changed circumstances becomes tenable.</p>
</div>
<div class="note">As in all bail orders, the Court's observations bind no one at trial. The applicant remains presumed innocent, and the trial court will evaluate the identification and eyewitness evidence on its own terms.</div>
HTML;
include __DIR__ . '/post-layout.php';
