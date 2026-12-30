<?php
$P = [
  'slug'         => 'abatement-criminal-appeals-death-435-bnss.php',
  'title'        => 'Abatement of Criminal Appeals – Advocate Manish Jha',
  'meta'         => 'What happens to a criminal appeal when the accused or appellant dies: Section 435 BNSS (394 CrPC), near-relative continuation, fines and sentence appeals.',
  'h1'           => 'When the Appellant Dies: Abatement of Criminal Appeals Under Section 435 BNSS',
  'crumb'        => 'Abatement of Appeals',
  'kicker'       => 'Practice Explainer · 30 December 2026',
  'sub'          => 'Death does not always end a criminal appeal. The code preserves appeals against fines, and lets near relatives fight on to clear a dead convict\'s name — within a strict thirty-day window.',
  'date'         => '2026-12-30',
  'date_display' => '30 December 2026',
  'category'     => 'Procedure & Practice',
  'lead'         => '<p class="lead">Criminal liability is personal, so the general rule is intuitive: when the accused dies, proceedings against him die too. Section 435 of the BNSS — the successor to Section 394 CrPC in materially the same terms — codifies that rule for the appellate stage, and then carves two exceptions that matter greatly in practice: an appeal against a sentence of fine never abates, and in appeals against conviction and sentence of death or imprisonment, a near relative may obtain leave to continue the appeal after the appellant\'s death. The family\'s interest in the deceased\'s reputation, and its exposure to the fine, keep those appeals alive.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bail-lawyer-in-delhi.php' => 'Bail Matters', 'blog.php' => 'Legal Articles'],
  'faqs'         => [
    ['Which appeals abate on death, and which survive?', 'Appeals by the State or complainant against acquittal or for enhancement (under Sections 418 and 419 BNSS) abate finally on the death of the accused. Every other appeal — effectively the convict\'s own appeal — abates on the appellant\'s death, except an appeal from a sentence of fine, which continues because the fine is recoverable from the estate. Appeals against composite sentences of imprisonment and fine survive to the extent of the fine in any event.'],
    ['Who is a "near relative", and what can they do?', 'The Explanation defines near relative as a parent, spouse, lineal descendant, brother or sister. Where the appeal is against a conviction and sentence of death or of imprisonment and the appellant dies while it is pending, a near relative may, within thirty days of the death, apply to the appellate court for leave to continue the appeal; if leave is granted, the appeal does not abate and is heard to its conclusion.'],
    ['Why would a family continue a dead convict\'s appeal?', 'To vindicate reputation, and for consequences that outlive the convict: forfeiture or fine recoverable from the estate, service and pensionary consequences that turned on the conviction, and the collateral use of the conviction in other proceedings. An acquittal in the continued appeal removes the conviction with all its civil shadows.'],
    ['Does the thirty-day limit admit condonation?', 'The provision fixes thirty days from death for the leave application. Courts construe the window strictly, and the safe course is to treat it as rigid: identify the near relative, obtain the death certificate and move the application well within time. Where genuine doubt about the date of knowledge exists, the application should explain it on affidavit rather than assume condonation.'],
  ],
  'sources'      => [
    ['label' => 'Bharatiya Nagarik Suraksha Sanhita, 2023 — India Code', 'url' => 'https://www.indiacode.nic.in/handle/123456789/20099'],
  ],
];
$BODY = <<<'HTML'
<h2>The scheme in one table</h2>
<table class="law">
<tr><th>Appeal</th><th>On death of the accused / appellant</th></tr>
<tr><td>State\'s appeal against acquittal (Section 419 BNSS)</td><td>Abates finally</td></tr>
<tr><td>Appeal for enhancement of sentence (Section 418 BNSS)</td><td>Abates finally</td></tr>
<tr><td>Convict\'s appeal against sentence of fine only</td><td>Does not abate; continues, since the fine binds the estate</td></tr>
<tr><td>Convict\'s appeal against conviction and sentence of death or imprisonment</td><td>Abates, unless a near relative obtains leave within thirty days of the death to continue it</td></tr>
<tr><td>Composite sentence (imprisonment + fine)</td><td>Survives as to the fine; near-relative route available for the rest</td></tr>
</table>

<h2>Old code and new</h2>
<div class="compare">
<div class="col old"><strong>Section 394 CrPC</strong><p>Appeals under Sections 377/378 abate on the accused\'s death; other appeals (except from a fine) abate on the appellant\'s death; proviso for near relatives in death/imprisonment appeals; thirty-day leave window; Explanation defining near relative.</p></div>
<div class="arrow">→</div>
<div class="col new"><strong>Section 435 BNSS</strong><p>The same architecture carried forward, with the cross-references updated to Sections 418 and 419 BNSS. Practice under the old provision translates directly.</p></div>
</div>

<h2>Procedure when a death occurs mid-appeal</h2>
<div class="flow">
<div class="fstep"><strong>Inform the court immediately.</strong> Counsel places the death on record with the certificate; the court will not decide an appeal of a dead appellant in ignorance, and suppression helps no one.</div>
<div class="fstep"><strong>Identify the near relative and decide quickly.</strong> The thirty-day clock runs from the death, not from the next listing. The decision to continue is strategic: weigh the strength of the appeal, the fine and forfeiture exposure, and the reputational and service consequences.</div>
<div class="fstep"><strong>Apply for leave.</strong> A short application under the proviso to Section 435, supported by the death certificate and the relationship proof, seeking leave to continue the appeal. On leave, the near relative effectively steps into the record for the purpose of prosecuting the appeal.</div>
<div class="fstep"><strong>If no one applies, abatement is recorded.</strong> The conviction then stands unexamined — which is precisely what the continuation mechanism exists to prevent in deserving cases.</div>
</div>

<h2>Related situations counsel should distinguish</h2>
<div class="check">
<p>Death of the accused during trial ends the trial against him; abatement under Section 435 is an appellate concept.</p>
<p>In a revision, the High Court\'s supervisory powers are not governed by Section 435 in terms, but analogous principles are applied; the fine-and-estate logic carries weight there too.</p>
<p>Where the deceased was one of several appellants, the appeal abates only as to him; co-appellants continue unaffected.</p>
<p>Compensation orders under Section 395 BNSS, having civil texture, raise distinct questions in execution against the estate — take them into account when advising on continuation.</p>
</div>

<div class="note">
<p>This is a general explainer on abatement of criminal appeals under Section 435 of the BNSS, for information only. It is not legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
