<?php
$P = [
  'slug'         => 'murder-bail-cdr-not-incriminating-delhi.php',
  'title'        => 'Murder Bail After Nearly 7 Years: CDRs Alone – Advocate Manish Jha',
  'meta'         => 'Delhi High Court grants bail in a murder case after almost seven years of custody, holding that call detail records without more are not incriminating and CCTV did not show reconnaissance.',
  'h1'           => 'Nearly Seven Years in Custody, a Confession and Some CDRs: Bail in the Kanjhawala Murder Case',
  'crumb'        => 'Murder Bail',
  'kicker'       => 'Delhi High Court · 27 November 2026',
  'sub'          => 'Justice Girish Kathpalia holds that call detail records without corroborating material are not incriminating on their own, and that the CCTV footage did not prima facie show the applicant conducting reconnaissance.',
  'date'         => '2026-11-30',
  'date_display' => '30 November 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Ajit Kumar alias Meddy v. State Govt. of NCT of Delhi</em> (Bail Appln. 4825/2025, decided 27 November 2026), the Delhi High Court granted regular bail to a man who had spent about six years and ten months in custody in a murder conspiracy case built on a co-accused&rsquo;s custodial confession, mobile location data, CDRs and CCTV footage. The order is a compact statement of how thin electronic connectivity evidence looks when it stands alone.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bns-converter.php' => 'BNS Converter'],
  'faqs'         => [
    ['What was the allegation against the applicant?', 'In FIR No. 67/2020 of PS Kanjhawala, under Sections 302, 120B, 201 and 34 IPC and Section 25 of the Arms Act, the prosecution alleged that the applicant reconnoitred the area before one Anchil was shot dead, at the behest of a co-accused who had enmity with the deceased.'],
    ['Why were the CDRs not enough?', 'The court held that call detail records, without the customer application form or any interception of content, are not incriminating by themselves. Connectivity between phones proves contact, not conspiracy — a point that recurs across Delhi High Court bail jurisprudence on electronic evidence.'],
    ['What about the CCTV footage?', 'The court observed, prima facie and expressly without prejudice to the trial, that the person seen in the footage did not appear to be carrying out reconnaissance. With the co-accused&rsquo;s custodial confession carrying limited evidentiary value, the court found no other material against the applicant.'],
    ['What conditions were imposed?', 'Release on a personal bond of Rs 15,000 with one surety of the same amount, to the satisfaction of the trial court or duty magistrate. The grant of bail does not affect the trial, where the evidence will be tested in full.'],
  ],
  'sources'      => [
    ['label' => 'Ajit Kumar alias Meddy v. State Govt. of NCT of Delhi, Bail Appln. 4825/2025 (Delhi High Court, 27 November 2026) — official judgment PDF', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60827112026BA48252025_162919.pdf'],
    ['label' => 'High Court of Delhi — judgments portal', 'url' => 'https://delhihighcourt.nic.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>The case against the &ldquo;reconnaissance man&rdquo;</h2>
<p>The prosecution&rsquo;s theory in FIR No. 67/2020 (PS Kanjhawala) was that the deceased, Anchil, was shot dead at the behest of a co-accused nursing enmity against him, and that the applicant&rsquo;s role was to reconnoitre the area beforehand. The material offered to prove that role: a confession by a co-accused recorded while in custody, mobile location data, call detail records, and CCTV footage. The applicant had been in jail for roughly six years and ten months when the application was decided.</p>

<h2>Testing each strand</h2>
<div class="tiles">
  <div class="tile"><strong>Custodial confession</strong><br>A co-accused&rsquo;s confession to police carries limited evidentiary value and cannot, alone, sustain continued detention.</div>
  <div class="tile"><strong>CDRs</strong><br>Without the customer application form or intercepted content, call records show contact — not criminality.</div>
  <div class="tile"><strong>CCTV</strong><br>Prima facie, the person in the footage did not appear to be conducting reconnaissance.</div>
  <div class="tile"><strong>Anything else?</strong><br>&ldquo;There is no other evidence against the accused/applicant.&rdquo;</div>
</div>
<p>Justice Kathpalia was careful to ring-fence the observations: the prima facie view on the CCTV footage &ldquo;must not prejudice either side at trial&rdquo;. But for bail purposes, the aggregation of weak strands did not amount to a strong case &mdash; and nearly seven years of incarceration pressed on the other side of the scale.</p>

<h2>Electronic connectivity evidence at the bail stage</h2>
<p>The order joins a consistent line of Delhi High Court decisions treating bare CDR connectivity with scepticism at the bail stage. The pattern is familiar in conspiracy prosecutions: once a shooter is identified, the chargesheet expands to everyone whose phone was in contact with his. The question that matters &mdash; at bail and, eventually, at trial &mdash; is what the contact <em>shows</em>. A call proves a call. Location data proves presence in a cell-tower radius. Neither, without corroboration tying the accused to the criminal design, establishes membership of a conspiracy to murder.</p>

<h2>Custody duration as the multiplier</h2>
<p>Standing alone, weak evidence might only have produced a closer contest. What made the outcome clear was time: six years and ten months of pre-conviction custody. The longer an undertrial remains inside, the more exacting courts become about the quality of the material justifying detention &mdash; the same Article 21 logic the Supreme Court has repeatedly affirmed for prolonged incarceration. Defence counsel should present both variables together: the evidentiary audit strand by strand, and the custody-to-trial-progress arithmetic.</p>

<div class="note">The court&rsquo;s observations are confined to the bail application and will not bind the trial court. This report is based on the order as published on the Delhi High Court website; it is general information, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';
