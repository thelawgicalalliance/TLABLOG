<?php
$P = [
  'slug'         => 'transfer-of-pocso-cases-courts-procedure.php',
  'title'        => 'Transferring a POCSO Case – Advocate Manish Jha',
  'meta'         => 'When and how POCSO trials move between Special Courts: the BNSS transfer powers, who may apply, the grounds courts accept, and the child-centred factors that dominate.',
  'h1'           => 'Moving a POCSO Trial: Transfer Powers, Grounds and the Child\'s Interest',
  'crumb'        => 'POCSO',
  'kicker'       => 'Procedure Explainer · POCSO & BNSS',
  'sub'          => 'POCSO trials run before designated Special Courts, but they are not immovable. The BNSS transfer powers apply to them as to any criminal case — with one organising difference: every factor is read through the child\'s interest.',
  'date'         => '2026-12-14',
  'date_display' => '14 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">The Protection of Children from Sexual Offences Act, 2012 channels trials to Special Courts designated under Section 28, chosen for child-friendly procedure and speed. Occasionally, though, the designated forum itself becomes the problem — a surcharged local atmosphere, security risks, witnesses living far away, or an apprehension that a fair trial is not possible where the case stands. The transfer powers of the Bharatiya Nagarik Suraksha Sanhita, 2023 then come into play: the Supreme Court between states, the High Court within the state, and the Sessions Judge within the sessions division. This explainer maps those powers onto POCSO practice.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'child-custody.php' => 'Child Custody', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Which courts can transfer a POCSO case?', 'Three levels under the BNSS: the Supreme Court may transfer cases between High Courts or between courts in different states (Section 446, formerly Section 406 CrPC); the High Court may transfer within its state (Section 447, formerly Section 407); and the Sessions Judge within the sessions division (Section 448, formerly Section 408). The transferee court must itself be a POCSO-designated Special Court.'],
    ['Who can apply for transfer?', 'The Attorney-General or Advocate-General for the State, the prosecution, the accused — and, through the prosecution or directly as an interested person, the child\'s guardian. In practice, transfer pleas in POCSO matters come as often from the victim\'s side, citing intimidation or local influence of the accused, as from the defence.'],
    ['Does a transfer restart the trial?', 'No. The case proceeds from the stage it has reached, and evidence already recorded remains on the record. Courts crafting transfer orders usually say so expressly, precisely to prevent the transfer becoming a device for delay — a concern with particular force in POCSO cases, where Section 35 expects evidence and trial to move on a tight clock.'],
    ['How does the child\'s convenience weigh against the accused\'s plea?', 'Heavily. A transfer that would force a child victim to travel long distances for every deposition, or strip away the support structure around the child, will rarely be granted on the accused\'s asking; conversely, a transfer sought to protect the child from a hostile local environment finds a receptive court. The child\'s interest is the organising principle the statute builds into every procedural choice.'],
  ],
  'sources'      => [
    ['label' => 'Protection of Children from Sexual Offences Act, 2012 — India Code', 'url' => 'https://www.indiacode.nic.in/'],
    ['label' => 'District Courts of Delhi', 'url' => 'https://delhidistrictcourts.nic.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>The three transfer powers, in POCSO terms</h2>
<table class="law">
  <tr><th>Power</th><th>Provision (BNSS)</th><th>Reach</th><th>Typical POCSO use</th></tr>
  <tr><td>Supreme Court</td><td>Section 446 (ex-406 CrPC)</td><td>Between states; between High Courts</td><td>Inter-state relocation where local atmosphere or a party's standing imperils fair trial</td></tr>
  <tr><td>High Court</td><td>Section 447 (ex-407 CrPC)</td><td>Within the state, between sessions divisions or courts</td><td>Moving a trial between districts; assigning to a different Special Court</td></tr>
  <tr><td>Sessions Judge</td><td>Section 448 (ex-408 CrPC)</td><td>Within the sessions division</td><td>Reassignment between Special Courts in the same division, often for witness convenience or recusal situations</td></tr>
</table>
<p>Alongside these judicial powers, High Courts also move cases on the administrative side — redistributing dockets between designated courts. An administrative reassignment needs no party's application, but it cannot resolve a fair-trial grievance; that requires the judicial route with notice to the other side.</p>

<h2>Grounds that persuade — and grounds that fail</h2>
<div class="compare">
  <div class="col old">
    <h3>Usually insufficient</h3>
    <p>Generalised distrust of the local judiciary; inconvenience to the accused alone; apprehensions pleaded without particulars; a desire to escape a judge after adverse interim orders.</p>
  </div>
  <div class="arrow">→</div>
  <div class="col new">
    <h3>Taken seriously</h3>
    <p>Documented intimidation of the child or family; the accused's demonstrable local influence; security assessments against safe participation; a surcharged atmosphere evidenced by concrete incidents; genuine logistical impossibility for the child witness.</p>
  </div>
</div>
<p>The common thread is particularity. Transfer jurisprudence demands a reasonable apprehension grounded in facts, not unease — and in POCSO matters the facts that count most concern the child: whether the child can depose safely, promptly and without re-traumatisation at the current venue.</p>

<h2>Procedure and safeguards</h2>
<div class="flow">
  <div class="fstep"><strong>Application with particulars.</strong> Supported by affidavit, setting out the incidents founding the apprehension, and served on the other side and the prosecution.</div>
  <div class="fstep"><strong>Interim arrangements.</strong> Courts may stay the trial briefly, but POCSO timelines discourage long pauses; applicants should propose a schedule that keeps the trial moving.</div>
  <div class="fstep"><strong>Stage preserved.</strong> The transfer order specifies that the trial continues from its existing stage before the transferee Special Court.</div>
  <div class="fstep"><strong>Child-protection continuity.</strong> Support persons, in-camera arrangements, screening of the child from the accused and identity protection under Section 23 travel with the case to the new court.</div>
</div>

<h2>Practical notes</h2>
<div class="check">
  <p>Plead the child's situation first — safety, schooling, distance, support structure — whichever side applies; it is the lens through which every other factor is read.</p>
  <p>Propose a specific transferee court that is POCSO-designated and practically reachable for the child and witnesses.</p>
  <p>Oppose delay-driven transfers by offering recorded-evidence continuity and early dates; showing the trial will move faster after transfer, or stall without it, often decides the application.</p>
</div>
<div class="note">This is a general explainer on transfer powers as they bear on POCSO trials; it does not discuss any pending matter, and identities of children in such proceedings are protected by law from disclosure.</div>
HTML;
include __DIR__ . '/post-layout.php';
