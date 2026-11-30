<?php
$P = [
  'slug'         => 'murder-bail-ballistic-mismatch-parity-delhi.php',
  'title'        => 'Wrong Bore: Ballistics Mismatch Wins Bail – Advocate Manish Jha',
  'meta'         => 'Delhi High Court grants bail in a Bawana murder case where the recovered pistol was .32 bore but the fatal bullets were .315 — and co-accused were already out on bail.',
  'h1'           => 'A .32 Pistol and .315 Bullets: Ballistic Mismatch and Parity Produce Bail in a Blind-FIR Murder Case',
  'crumb'        => 'Murder Bail',
  'kicker'       => 'Delhi High Court · 26 November 2026',
  'sub'          => 'Justice Girish Kathpalia grants bail where the FSL report cut against the recovery and the State could not dispute parity with co-accused already enlarged.',
  'date'         => '2026-11-30',
  'date_display' => '30 November 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Sanjay @ Maandu v. The State NCT of Delhi</em> (Bail Appln. 4069/2026, decided 26 November 2026), the Delhi High Court granted regular bail in a murder case under Sections 302/201/34 IPC and Sections 25/27 of the Arms Act. Two facts decided it: the forensic report showed the fatal bullets were of a calibre no recovered weapon could fire, and co-accused stood admitted to bail with the State unable to dispute parity.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bns-converter.php' => 'BNS Converter'],
  'faqs'         => [
    ['How did the case begin?', 'As a blind FIR: FIR No. 743/2020 of PS Bawana was registered on the father&rsquo;s statement that his son had not come home; the son was later found dead. Investigation concluded he had been shot twice with a pistol.'],
    ['What was the ballistic problem?', 'The pistol recovered from the applicant was .32 bore, but the FSL report showed the bullets recovered were .315 bore — and no .315 weapon was recovered from any accused. The seized weapon therefore could not be connected to the killing, stripping the recovery of its incriminating force.'],
    ['How did parity operate?', 'Co-accused Aman had been granted bail in February 2026, and the State did not dispute the applicant&rsquo;s parity with him and another co-accused already enlarged. Parity is not a mechanical rule, but where the roles attributed are comparable and the State concedes the comparison, it weighs decisively.'],
    ['What conditions were imposed?', 'Release on a personal bond of Rs 10,000 with one surety of the same amount, to the satisfaction of the trial court or duty magistrate, with the Jail Superintendent to be informed immediately. The trial will proceed on the full evidence.'],
  ],
  'sources'      => [
    ['label' => 'Sanjay @ Maandu v. The State NCT of Delhi, Bail Appln. 4069/2026 (Delhi High Court, 26 November 2026) — official judgment PDF', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60826112026BA40692026_174407.pdf'],
    ['label' => 'High Court of Delhi — judgments portal', 'url' => 'https://delhihighcourt.nic.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>A blind FIR and its reconstruction</h2>
<p>The case began with an absence: a father reporting that his son had not returned home. The body was found; the post-mortem and investigation established death by two gunshots from a pistol. From there, the prosecution assembled accused, recoveries and a narrative &mdash; the ordinary architecture of a blind-FIR murder investigation. The applicant&rsquo;s link to the case rested substantially on the pistol said to have been recovered from him.</p>

<h2>When the forensics contradict the recovery</h2>
<p>The FSL report dismantled that link. The recovered pistol was .32 bore; the bullets that killed the deceased were .315 bore; and no .315 weapon had been recovered from any accused at all. A recovery that cannot be connected to the crime is, at the bail stage, close to no recovery &mdash; it proves possession of <em>a</em> weapon, not use of <em>the</em> weapon. With the State unable to dispute parity with co-accused Aman @ Prince (on bail since February 2026) and Abhishek @ Shekhu, Justice Kathpalia allowed the application: &ldquo;The bail application is allowed and accused/applicant is directed to be released on bail&rdquo;.</p>

<div class="tiles">
  <div class="tile"><strong>.32 bore</strong><br>Calibre of the pistol recovered from the applicant.</div>
  <div class="tile"><strong>.315 bore</strong><br>Calibre of the bullets recovered — per the FSL report.</div>
  <div class="tile"><strong>No match</strong><br>No .315 weapon recovered from any accused in the case.</div>
  <div class="tile"><strong>Parity conceded</strong><br>The State did not dispute parity with two co-accused already on bail.</div>
</div>

<h2>Ballistics at the bail stage</h2>
<p>Courts are rightly cautious about conducting mini-trials at the bail stage, but an internal contradiction in the prosecution&rsquo;s own scientific evidence is different from a disputed question of fact: it requires no weighing of testimony, only reading the FSL report against the seizure memo. Delhi courts have repeatedly treated such objective mismatches &mdash; calibre discrepancies, negative serology, unmatched chance prints &mdash; as legitimate prima facie considerations. For defence counsel, the lesson is to obtain and scrutinise the FSL report early; the single most valuable document in a firearms case is often the one the prosecution itself filed.</p>
<p>The parity limb adds the second familiar principle: once comparable co-accused are enlarged and the State cannot articulate a distinguishing role, continued detention of the remaining accused becomes difficult to justify.</p>

<div class="note">Bail-stage observations do not decide the trial, where the recoveries and forensic evidence will be proved and tested in full. This report is based on the order as published on the Delhi High Court website; it is general information, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';
