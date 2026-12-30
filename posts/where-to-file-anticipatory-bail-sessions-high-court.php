<?php
$P = [
  'slug'         => 'where-to-file-anticipatory-bail-sessions-high-court.php',
  'title'        => 'Where to File Anticipatory Bail – Advocate Manish Jha',
  'meta'         => 'Sessions Court or High Court first? Concurrent jurisdiction under Section 482 BNSS, the Delhi practice, and when direct approach to the High Court is justified.',
  'h1'           => 'Anticipatory Bail: Choosing Between the Sessions Court and the High Court',
  'crumb'        => 'AB: Choice of Forum',
  'kicker'       => 'Practice Explainer · 30 December 2026',
  'sub'          => 'Section 482 BNSS gives two courts the same power. Which one to approach, in what order, and with what consequences for the second application — a forum map for pre-arrest protection in Delhi.',
  'date'         => '2026-12-30',
  'date_display' => '30 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">Section 482 of the BNSS — like Section 438 CrPC before it — vests the power to grant anticipatory bail concurrently in the Court of Session and the High Court. Concurrent jurisdiction means an applicant could, in theory, go to either. In practice, the choice is structured by a settled judicial convention, by the arithmetic of a second opportunity, and by a small class of situations in which Delhi courts accept a direct approach to the High Court. Getting the sequence wrong wastes the most valuable asset an apprehended-arrest client has: time.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'blog.php' => 'Legal Articles'],
  'faqs'         => [
    ['Does the law require going to the Sessions Court first?', 'The statute does not; the jurisdiction is concurrent. But the long-standing convention, consistently applied in Delhi, is that the Sessions Court should ordinarily be approached first. A petition filed directly in the High Court without special reasons is usually met with the question "why not Sessions?", and is often withdrawn with liberty — costing days.'],
    ['What counts as a special reason for coming straight to the High Court?', 'Recognised examples include: the apprehended arrest arises from an order or observation that itself emanates from the Sessions Court; a closely connected co-accused\'s matter is already pending in the High Court; questions of law alone are involved; or circumstances of real urgency where the Sessions route is demonstrably unworkable. The reason should be pleaded expressly in the petition.'],
    ['If the Sessions Court rejects, is the High Court application an appeal?', 'No. The application before the High Court is a fresh, independent exercise of the concurrent power — though the High Court will read the Sessions order, expect full disclosure of it, and look for what has changed or what was overlooked. Concealing the earlier rejection is treated as suppression and can be fatal.'],
    ['Can interim protection be sought while the application is pending?', 'Yes. Both courts routinely consider interim protection from arrest pending the final hearing of the anticipatory bail application, usually coupled with a direction to join the investigation. The interim order lapses or merges with the final order.'],
  ],
  'sources'      => [
    ['label' => 'Bharatiya Nagarik Suraksha Sanhita, 2023 — India Code', 'url' => 'https://www.indiacode.nic.in/handle/123456789/20099'],
  ],
];
$BODY = <<<'HTML'
<h2>The standard sequence in Delhi</h2>
<div class="flow">
<div class="fstep"><strong>Step 1 — Sessions Court.</strong> The application under Section 482 BNSS is filed before the Sessions Court having jurisdiction over the police station of the FIR — in Delhi, the district court complex for that district (Tis Hazari, Karkardooma, Saket, Patiala House, Rohini, Dwarka or Rouse Avenue, as the case may be). A status report is called; interim protection may be granted meanwhile.</div>
<div class="fstep"><strong>Step 2 — High Court.</strong> If the Sessions Court declines, a fresh application lies to the Delhi High Court. The Sessions order is annexed, and the petition confronts its reasoning rather than ignoring it.</div>
<div class="fstep"><strong>Step 3 — Supreme Court.</strong> Against a High Court refusal, the remedy is a special leave petition under Article 136 — a discretionary jurisdiction with a materially higher threshold.</div>
</div>

<h2>Why the convention favours Sessions first</h2>
<p>Three practical reasons sustain the rule of practice. First, it preserves a second opportunity: an applicant who starts in the High Court and fails has only the Supreme Court left, while one who starts in Sessions keeps the High Court in reserve. Second, the Sessions Court is faster to move in urgent matters — listing is same-day or next-day, and the Investigating Officer is locally available for the status report. Third, the High Court benefits from a considered first-instance order, which disciplines the record. The convention is about judicial propriety and efficiency, not jurisdiction — which is why genuine special circumstances can displace it.</p>

<h2>Forum choice at a glance</h2>
<table class="law">
<tr><th>Situation</th><th>Sensible forum</th></tr>
<tr><td>Ordinary FIR, no special features</td><td>Sessions Court first</td></tr>
<tr><td>Co-accused\'s matter pending in the High Court</td><td>High Court, pleading the connection</td></tr>
<tr><td>Pure question of law on the FIR\'s face</td><td>High Court, with the point pleaded as the special reason</td></tr>
<tr><td>Sessions rejection on merits</td><td>Fresh application to the High Court, disclosing the rejection</td></tr>
<tr><td>High Court rejection</td><td>SLP under Article 136; surrender-and-regular-bail as the parallel track</td></tr>
</table>

<h2>Drafting and disclosure discipline</h2>
<div class="check">
<p>Always disclose every earlier application — pending, withdrawn or rejected — in this or any other forum. Parallel applications before two courts at once are treated as an attempt to hoodwink the court and can sink both.</p>
<p>Plead the FIR number, police station and offences precisely; where the FIR is not traced, seek protection on the basis of the complaint and the apprehension, and say why the apprehension is reasonable.</p>
<p>In the High Court after a Sessions rejection, engage the rejection: what it overlooked, what has changed, what new material exists.</p>
<p>Keep the client ready to join the investigation at short notice — willingness to cooperate is the most persuasive fact in pre-arrest matters.</p>
</div>

<div class="note">
<p>This is a general explainer on choice of forum in anticipatory bail practice, for information only. The right course in any matter depends on its facts; nothing here is legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
