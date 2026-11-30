<?php
$P = [
  'slug'         => 'state-appeal-acquittal-upheld-identification-delhi.php',
  'title'        => 'State Appeal Fails: A Possible View Stands – Advocate Manish Jha',
  'meta'         => 'Delhi High Court dismisses a State appeal against acquittal in a 2011 grievous hurt case, applying the Mallappa standard: a reasonably possible view of the evidence cannot be reversed.',
  'h1'           => 'Rs 300, a Fractured Face and a Fifteen-Year-Old Case: Why the State&rsquo;s Appeal Against Acquittal Failed',
  'crumb'        => 'Appeal Against Acquittal',
  'kicker'       => 'Delhi High Court · 27 November 2026',
  'sub'          => 'Justice Madhu Jain applies Mallappa and the Sheo Swarup line: where the trial court&rsquo;s acquittal rests on a reasonably possible view — shaky identification, an unnamed assailant in the MLC, no independent witness — the appellate court does not interfere.',
  'date'         => '2026-11-30',
  'date_display' => '30 November 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>State (NCT of Delhi) v. Deepak Chaudhary</em> (CRL.A. 640/2016, decided 27 November 2026), the Delhi High Court dismissed the State&rsquo;s appeal against a 2014 acquittal under Section 325 IPC. The case — a Rs 300 mobile-phone debt, a night-time beating in 2011, a facial fracture — is small; the doctrine it applies governs every appeal against acquittal in the system.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bail-lawyer-in-delhi.php' => 'Bail Matters', 'bns-converter.php' => 'BNS Converter'],
  'faqs'         => [
    ['What was the case?', 'The complainant said the accused owed him Rs 300 for a mobile phone, and that when he went to collect it near Jal Board Park, Ghonda Chowk on the night of 6 April 2011, the accused beat him and fractured his face. The DD entry was of 7 April 2011, but FIR No. 188/2011 (PS Zafrabad) was registered only on 28 June 2011 after the MLC opined the injuries grievous. The Magistrate acquitted in December 2014.'],
    ['Why did the trial court acquit?', 'Unreliable identification and inconsistencies: the complainant&rsquo;s testimony diverged from his complaint on the genesis of the incident, the MLC did not name the assailant, and no independent witness was examined despite a public place.'],
    ['What standard governs appeals against acquittal?', 'The double-presumption framework: the accused starts with the presumption of innocence, reinforced by the acquittal. Under Mallappa v. State of Karnataka (2024) 3 SCC 544, Sanjeev v. State of H.P. (2022) 6 SCC 294 and the Privy Council&rsquo;s Sheo Swarup (1934), an appellate court reverses only where the trial court&rsquo;s view is impossible or perverse — not where it is one reasonable reading of the record.'],
    ['Can a sole injured witness ever sustain a conviction?', 'Yes — quality over quantity, per Vadivelu Thevar (AIR 1957 SC 614) and Pankaj v. State of Rajasthan (2016) 16 SCC 192. But the witness must be wholly reliable. Here the inconsistencies placed the complainant in the category needing corroboration, and none existed.'],
  ],
  'sources'      => [
    ['label' => 'State (NCT of Delhi) v. Deepak Chaudhary, CRL.A. 640/2016 (Delhi High Court, 27 November 2026) — official judgment PDF', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/75527112026CRLA6402016_212011.pdf'],
    ['label' => 'High Court of Delhi — judgments portal', 'url' => 'https://delhihighcourt.nic.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>A small case that took fifteen years</h2>
<p>The timeline tells its own story: incident in April 2011, FIR in June 2011 after the MLC graded the injuries grievous, acquittal by the Metropolitan Magistrate at Karkardooma in December 2014, State appeal admitted in 2016, decision in November 2026. Through all of it, the underlying dispute was a Rs 300 debt for a mobile phone.</p>

<h2>What the record showed</h2>
<table class="law">
  <tr><th>Evidence</th><th>The difficulty</th></tr>
  <tr><td>Complainant&rsquo;s testimony (PW-1)</td><td>Inconsistent with his own complaint on how the incident began</td></tr>
  <tr><td>MLC from GTB Hospital</td><td>Proved grievous injury — but named no assailant</td></tr>
  <tr><td>Independent witnesses</td><td>None examined, despite a public spot near Ghonda Chowk</td></tr>
  <tr><td>Medical opinion (PW-4)</td><td>Established the fracture; silent on identity</td></tr>
</table>
<p>The medical evidence, in other words, proved that an offence occurred &mdash; not who committed it. Identification rested on a single, internally inconsistent account.</p>

<h2>The appellate standard did the rest</h2>
<p>Justice Madhu Jain applied the framework consolidated in <em>Mallappa</em> (2024) 3 SCC 544 and traceable to <em>Sheo Swarup</em> (1934): an appellate court reviewing an acquittal asks not whether it would have convicted, but whether the trial court&rsquo;s view was a possible one. The conclusion: &ldquo;The view taken by the learned Trial Court is a reasonably possible view emerging from the evidence on record.&rdquo; On the sole-witness question, the court invoked <em>Vadivelu Thevar</em>&rsquo;s classic triage &mdash; wholly reliable, wholly unreliable, or requiring corroboration &mdash; and placed the complainant in the third category, with no corroboration to be had. The acquittal stood.</p>

<h2>Practical significance</h2>
<p>For complainants and prosecutors, the case is a catalogue of avoidable gaps: the two-and-a-half-month lag between DD entry and FIR, the failure to canvass independent witnesses at a public place, and an MLC that was never supplemented by a prompt, named accusation. Each gap was survivable alone; together they created the reasonable alternative reading that doomed the appeal. For defence counsel resisting State appeals, the judgment is a reminder that the double presumption of innocence is the strongest structural advantage in criminal appellate law &mdash; the battle is won by showing the trial court&rsquo;s reasoning was <em>possible</em>, not that it was right.</p>

<div class="note">This report is based on the judgment as published on the Delhi High Court website. Appellate outcomes turn on the specific record; this is general information, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';
