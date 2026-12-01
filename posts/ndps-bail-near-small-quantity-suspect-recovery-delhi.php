<?php
$P = [
  'slug'         => 'ndps-bail-near-small-quantity-suspect-recovery-delhi.php',
  'title'        => 'NDPS Bail: 2 kg Ganja, Doubtful Recovery – Advocate Manish Jha',
  'meta'         => 'Delhi High Court grants bail where 2.092 kg ganja neared small quantity, the recovery followed the arrest, and WhatsApp screenshots and call logs showed no incriminating content.',
  'h1'           => 'Arrest First, Raid Later: Bail Where the NDPS Recovery Itself Looked Suspicious',
  'crumb'        => 'NDPS Bail',
  'kicker'       => 'Delhi High Court · 30 November 2026',
  'sub'          => 'Justice Girish Kathpalia holds that a recovery made only after the accused was arrested on a co-accused&rsquo;s custodial disclosure creates suspicion, and that call logs and a one-line chat prove connectivity, not conspiracy.',
  'date'         => '2026-12-01',
  'date_display' => '1 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Narender Kumar v. State (NCT of Delhi)</em> (Bail Appln. 4219/2026, decided 30 November 2026), the Delhi High Court granted regular bail in an NDPS case built on a chain of custodial disclosures. The quantity allegedly recovered from the applicant &mdash; 2.092 kg of ganja &mdash; was nearing small quantity, far below the 20 kg commercial threshold, so Section 37 NDPS Act did not apply. What makes the order worth reading is its treatment of the sequence of investigation: the applicant was arrested first, and his house was searched only afterwards.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bns-converter.php' => 'BNS Converter'],
  'faqs'         => [
    ['What was the prosecution case?', 'In FIR No. 442/2025 of PS Ambedkar Nagar, under Sections 20 and 25 of the NDPS Act, a co-accused apprehended during patrolling with 1.781 kg ganja led police, through successive disclosure statements, to three others. One of them allegedly named the applicant as his source, after which the applicant was arrested on 01.10.2025 and 2.092 kg ganja was then recovered from his residence.'],
    ['Why did the recovery create suspicion?', 'The court found substance in the submission that the recovery was carried out after the arrest. The applicant was arrested solely on a co-accused&rsquo;s custodial confession, instead of the police first raiding his house to look for evidence against him. That inversion of the normal investigative sequence weighed in favour of bail.'],
    ['What about the WhatsApp chats and call logs?', 'The screenshots showed a single sentence asking one &ldquo;Narender&rdquo; to call, saved under a name not shown to be any accused. The court reiterated that call records establish telephonic connectivity at best; without interception of content, they are not incriminating evidence of conspiracy.'],
    ['What conditions were imposed?', 'Release on a personal bond of Rs 20,000 with one surety in the like amount, to the satisfaction of the trial court or duty magistrate. The court added the usual rider that its observations are confined to the bail stage and will not bind the trial court.'],
  ],
  'sources'      => [
    ['label' => 'Narender Kumar v. State (NCT of Delhi), Bail Appln. 4219/2026 (Delhi High Court, 30 November 2026) — official judgment PDF', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60830112026BA42192026_173523.pdf'],
    ['label' => 'Judgment text — Indian Kanoon', 'url' => 'https://indiankanoon.org/doc/35050925/'],
  ],
];
$BODY = <<<'HTML'
<h2>A chain of disclosures, then an arrest, then a recovery</h2>
<p>The prosecution story began with police patrolling on 27.09.2025, when a man was caught carrying 1.781 kg of ganja. His disclosure statement led to two more arrests; recoveries of 676 grams and 35.34 kg followed from the houses of those two. One of them then allegedly disclosed that he had procured the ganja from the applicant. On that statement alone, the applicant was arrested on 01.10.2025 &mdash; and only <em>after</em> the arrest was his residence searched, yielding 2.092 kg.</p>
<p>Justice Kathpalia also recorded an unusual preliminary observation: the prosecution side did not appear seriously interested in opposing the application. Neither the Investigating Officer nor the SHO appeared with complete facts.</p>

<h2>Why each strand failed at the bail stage</h2>
<div class="tiles">
  <div class="tile"><strong>Quantity</strong><br>2.092 kg of ganja is nearing small quantity; commercial quantity is 20 kg. The rigours of Section 37 NDPS Act did not operate.</div>
  <div class="tile"><strong>Recovery</strong><br>Carried out after arrest, on the strength of a co-accused&rsquo;s custodial confession &mdash; a sequence the court found created suspicion.</div>
  <div class="tile"><strong>Chats</strong><br>One sentence asking &ldquo;some Narender&rdquo; to call, saved under the name &ldquo;Ant2&rdquo;, with nothing to link that handle to any accused.</div>
  <div class="tile"><strong>Call logs</strong><br>Connectivity between two phones, without intercepted content, is not incriminating material &mdash; a point the court said has been repeatedly held.</div>
</div>

<h2>Conspiracy cannot be assumed &ldquo;in such a simplistic manner&rdquo;</h2>
<p>The State&rsquo;s answer to the weak recovery was conspiracy: the applicant, it said, was part of a supply chain, and the mobile phones of all accused had been sent to the FSL. The court was unimpressed. If the Investigating Officer could photograph one of the phones for the hearing, there was no explanation why Call Detail Records and Customer Application Forms had still not been collected to show that the phones belonged to the accused and were connected to each other in an incriminating way. A conspiracy charge, the court held, cannot be assumed on that record &mdash; least of all at the bail stage.</p>

<h2>Takeaways for practice</h2>
<div class="check">
  <p>Three features of this order recur across Delhi High Court NDPS bail jurisprudence and are worth presenting together in any similar application:</p>
  <p>First, quantify the recovery against the statutory thresholds at the outset; once the quantity is below commercial, Section 37 drops away and ordinary bail principles govern.</p>
  <p>Second, scrutinise the sequence of investigation. A recovery that follows the arrest, rather than preceding or prompting it, invites the inference that the case was built backwards from a custodial disclosure &mdash; which is itself of limited evidentiary value.</p>
  <p>Third, test the electronic material for content, not volume. Screenshots and call logs that show contact but no incriminating exchange prove only that two phones spoke to each other.</p>
</div>

<div class="note">The court&rsquo;s observations were recorded only for deciding bail; the trial court will arrive at independent findings on the evidence. This report is based on the judgment as published by the Delhi High Court; it is general information, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';
