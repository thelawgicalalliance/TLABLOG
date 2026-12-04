<?php
$P = [
  'slug'         => 'electricity-theft-acquittal-upheld-foundational-facts-delhi.php',
  'title'        => 'Electricity Theft: Acquittal Holds – Advocate Manish Jha',
  'meta'         => 'Delhi High Court upholds an acquittal under Section 135 of the Electricity Act: the statutory presumption cannot operate until the foundational fact of unauthorised tapping is proved.',
  'h1'           => 'Presumption Needs a Foundation: An Electricity-Theft Acquittal Upheld',
  'crumb'        => 'Criminal Appeal',
  'kicker'       => 'Delhi High Court · 2 December 2026',
  'sub'          => 'Justice Madhu Jain holds that proving wires inside the premises is not proving a connection to the feeder pillar — and without that foundational fact, the Section 135 presumption cannot fill the gap.',
  'date'         => '2026-12-04',
  'date_display' => '4 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>BSES Rajdhani Power Ltd v. Gaurav Malhotra</em> (CRL.A. 1000/2019, decided 2 December 2026), the Delhi High Court dismissed a distribution licensee&rsquo;s appeal against an acquittal under Section 135 of the Electricity Act, 2003. Justice Madhu Jain held that recovery of wires inside the premises proved only their presence, not that they were connected to the feeder pillar — and that the statutory presumption of dishonest abstraction under the third proviso to Section 135(1) cannot operate until that foundational fact is first established. Missing public witnesses, an absent Section 65B certificate and an unexamined videographer sealed the result.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court Practice', 'civil-law.php' => 'Civil Law'],
  'faqs'         => [
    ['What does Section 135 of the Electricity Act punish?', 'Section 135 punishes dishonest abstraction, consumption or use of electricity — electricity theft. Section 135(1)(a) covers dishonest tapping of a licensee\'s lines, and the third proviso creates a presumption of dishonest abstraction in certain circumstances.'],
    ['Why did the presumption not help the licensee?', 'Because a statutory presumption depends on a foundational fact. The presumption under the third proviso arises only once unauthorised use is first proved. The court held that proving wires inside the premises did not prove they were connected to the feeder pillar, so the foundational fact was missing and the presumption could not be invoked to supply it.'],
    ['What evidentiary gaps were fatal?', 'No independent public witness was joined; the witnesses were inconsistent about the accused\'s presence; the alleged connection was not captured on the videography; the videographer was not examined; and there was no Section 65B certificate for the electronic record (Arjun Panditrao Khotkar). Together these were fatal, though non-joinder of public witnesses alone would not be.'],
    ['What is the standard for interfering with an acquittal?', 'Following Chandrappa v. State of Karnataka, an appellate court does not disturb an acquittal merely because another view is possible; it interferes only if the acquittal is perverse or the only possible view is of guilt. Here the acquittal was a reasonably possible view.'],
  ],
  'sources'      => [
    ['label' => 'BSES Rajdhani Power Ltd v. Gaurav Malhotra, CRL.A. 1000/2019 (Delhi High Court, 2 December 2026) — judgment text', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/75502122026CRLA10002019_182035.pdf'],
  ],
];
$BODY = <<<'HTML'
<h2>The theft allegation</h2>
<p>An inspection team found wires drawn through a wall hole towards the feeder pillar at a plastic unit, and assessed a substantial connected load, generating a theft bill running to lakhs. The accused was tried under Section 135 of the Electricity Act before the Special Electricity Court and acquitted. The licensee appealed.</p>

<h2>The presumption and its foundation</h2>
<p>The licensee&rsquo;s case leaned heavily on the third proviso to Section 135(1), which presumes dishonest abstraction in defined circumstances. But a presumption is a conclusion the law permits once a foundational fact is proved; it is not a substitute for that fact. The court held that recovering wires <em>inside</em> the premises established their presence, not that they had been connected to the licensee&rsquo;s feeder pillar in an unauthorised way. Without proof of that unauthorised connection, the foundational fact was absent, and the presumption could not be pressed into service to supply what the evidence had not.</p>
<div class="compare">
  <div class="col old"><strong>Licensee&rsquo;s theory</strong><br>Wires recovered at the premises + statutory presumption = dishonest abstraction proved.</div>
  <div class="arrow">&rarr;</div>
  <div class="col new"><strong>Court&rsquo;s analysis</strong><br>Presence of wires &ne; proof of connection to the feeder pillar. Foundational fact unproved &rarr; presumption does not arise.</div>
</div>

<h2>The evidentiary gaps</h2>
<div class="flow">
  <div class="fstep">No independent public witness joined to the inspection</div>
  <div class="fstep">Prosecution witnesses inconsistent on the accused&rsquo;s presence</div>
  <div class="fstep">The alleged connection not captured on videography; the videographer not examined</div>
  <div class="fstep">No Section 65B certificate for the electronic record — the Arjun Panditrao Khotkar bar</div>
</div>
<p>The court was careful to say that non-joinder of public witnesses, standing alone, would not be fatal. It was the combination — inconsistency, the missing videographic proof, the unexamined videographer, and the absent Section 65B certificate — that left the prosecution short. The accused&rsquo;s explanation under Section 313 did not relieve the prosecution of its burden, and Section 106 of the Evidence Act did not shift it either.</p>

<h2>Why it matters beyond this case</h2>
<p>Electricity-theft prosecutions are a staple of the Special Electricity Courts, and licensees often rely on the statutory presumption as if it did the heavy lifting. This judgment is a disciplined reminder that the presumption is downstream of proof, not a shortcut around it. For licensees, the practical message is to secure the foundational evidence at the inspection stage — independent witnesses, clear videography of the actual connection, and a proper Section 65B certificate for every electronic record. For the defence, the foundational-fact point is the first line of attack, and the appellate standard protects a reasonable acquittal from being reopened merely because the prosecution would have preferred a different reading.</p>

<div class="note">This report summarises a published judgment of the Delhi High Court upholding an acquittal. General information, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';