<?php
$P = [
  'slug'         => 'murder-acquittal-eyewitness-medical-mismatch-supreme-court.php',
  'title'        => 'SC Acquits: Eyewitnesses Disbelieved – Advocate Manish Jha',
  'meta'         => 'Supreme Court sets aside murder convictions where related eyewitnesses clashed with the medical evidence: eleven injuries did not match the two blows described.',
  'h1'           => 'Two blows described, eleven injuries found: the Supreme Court acquits where testimony and medicine diverge',
  'crumb'        => 'SC Murder Acquittal',
  'kicker'       => 'Supreme Court · 15 December 2026',
  'sub'          => 'Related witnesses whose presence was doubtful, injuries the ocular account could not explain, unexamined forensic material and a delayed FIR: the Court set aside concurrent findings of two courts — and dismissed the informant\'s appeal against two co-accused\'s acquittals.',
  'date'         => '2026-12-18',
  'date_display' => '18 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Pramod Yadav v. State of Uttar Pradesh</em>, Criminal Appeal No. 2276 of 2025 with connected appeals, 2026 INSC 1356, decided on 15 December 2026, a Bench of Justices J.B. Pardiwala and K. Vinod Chandran set aside murder convictions arising from a 2010 attack, acquitting two appellants whom the trial court and the Allahabad High Court had both held guilty under Sections 302 and 34 IPC. The judgment is a reminder that Article 136 is not merely a third round of appreciation — but where ocular evidence collides with the medical record and the investigation left its own gaps unfilled, concurrent findings will not save a conviction.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'bail-lawyer-in-delhi.php' => 'Bail Matters', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Does the Supreme Court reappreciate evidence in a criminal appeal?', 'Sparingly. Under Article 136 the Court does not routinely reweigh evidence that two courts have accepted, but it interferes where the findings are perverse, the evidence is inherently improbable, or material circumstances were ignored. Here the mismatch between the eyewitness account and the injuries, the doubtful presence of the witnesses and the uninvestigated forensic material crossed that threshold.'],
    ['Why were the eyewitnesses disbelieved?', 'Both were close relatives of the deceased — the brother (also the first informant) and the brother-in-law. The Court found the brother-in-law had arrived after the attack; the brother\'s clothes bore no bloodstains despite his claimed proximity; no independent witness from a populated area was produced; and the eleven injuries on the deceased could not be reconciled with the two-blow account the witnesses gave.'],
    ['What investigative gaps weighed with the Court?', 'The bloodstained sand and the weapon said to have been recovered were never forensically confirmed; the FIR reached the jurisdictional court late without explanation; and the motive evidence was undocumented. Each gap might have been survivable alone, but together they left the prosecution structure unsupported once the ocular account faltered.'],
    ['What happened to the informant\'s appeal against the acquitted accused?', 'It was dismissed. Two co-accused had been acquitted by the High Court for want of motive, and the first informant appealed. Having found the core ocular evidence unreliable, the Supreme Court declined to restore convictions against anyone, applying the reinforced presumption of innocence that protects an acquitted person.'],
  ],
  'sources'      => [
    ['label' => 'Pramod Yadav v. State of Uttar Pradesh, 2026 INSC 1356 — Supreme Court of India (judgments portal)', 'url' => 'https://www.sci.gov.in/judgements-case-no/'],
    ['label' => 'Full text — Pramod Yadav v. State of U.P. (AdvocateKhoj judgment library)', 'url' => 'https://www.advocatekhoj.com/library/judgments/index.php?go=2026/december/pramod-yadav-vs-state-of-uttar-pradesh-41'],
  ],
];
$BODY = <<<'HTML'
<h2>The case below</h2>
<p>The deceased was attacked with a cutting weapon at a godown one evening in January 2010. Five accused stood trial: the trial court convicted the principal accused of murder, sentenced four to life imprisonment, and convicted a doctor for issuing a false certificate said to support an alibi. The High Court confirmed the principal convictions but acquitted two accused for want of motive. Three streams of appeal reached the Supreme Court: two convicts challenging their convictions, and the first informant — the deceased&rsquo;s brother — challenging the two acquittals.</p>

<h2>Where the prosecution case came apart</h2>
<div class="tiles">
<div class="tile"><h4>Presence in doubt</h4><p>The brother-in-law, on the Court&rsquo;s reading, arrived after the attack; the brother&rsquo;s clothing carried no bloodstains despite the proximity he claimed. Both were interested witnesses, and no independent person from a populated locality was examined.</p></div>
<div class="tile"><h4>Medicine versus memory</h4><p>The post-mortem recorded eleven injuries. The ocular account described two blows. The gap went unexplained, and an ocular narrative that cannot account for the injuries loses the very advantage it usually enjoys over medical opinion.</p></div>
<div class="tile"><h4>Forensics never completed</h4><p>Bloodstained sand lifted from the scene and the weapon attributed to the attack were never confirmed by forensic examination — evidence collected but not converted.</p></div>
<div class="tile"><h4>Paper trail delayed</h4><p>The FIR&rsquo;s journey to the jurisdictional magistrate was delayed without explanation, and the motive evidence rested on assertion rather than documentation.</p></div>
</div>
<p>The alibi — surgery performed by the co-accused doctor — was not what carried the day; the Court did not treat it as decisive. The convictions fell because the prosecution&rsquo;s own structure could not stand, which is the orthodox order of analysis: the prosecution must prove its case before the defence need explain anything.</p>

<h2>The result</h2>
<div class="check">
<p>The appeals of the two convicts were allowed and their convictions and sentences set aside, together with the judgments of the trial court and the High Court against them. The first informant&rsquo;s appeals against the acquittal of the two co-accused were dismissed, and pending applications were disposed of.</p>
</div>

<h2>Reading the judgment from a defence chair</h2>
<p>Concurrent findings are commonly presented as the end of the road, and usually they are. This decision maps the exceptions with precision: interested witnesses whose physical presence the record itself undermines; an injury chart the testimony cannot explain; collected exhibits never sent for examination; and an FIR whose paper trail suggests deliberation. None of these is new law, but their cumulative treatment — sixteen years after the occurrence — shows the Supreme Court willing to do granular record work where the courts below did not. For appellate counsel, the checklist writes itself: reconcile every injury with the narrative, trace every exhibit to a report, and time-stamp every document&rsquo;s journey to court.</p>
HTML;
include __DIR__ . '/post-layout.php';