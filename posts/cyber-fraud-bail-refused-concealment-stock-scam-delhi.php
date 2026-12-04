<?php
$P = [
  'slug'         => 'cyber-fraud-bail-refused-concealment-stock-scam-delhi.php',
  'title'        => 'Cyber Bail Refused: Hidden Cases – Advocate Manish Jha',
  'meta'         => 'Delhi High Court refuses bail in a fake stock-market investment scam where the applicant concealed similar FIRs in two other States and account credits crossed Rs 50 lakh.',
  'h1'           => 'Concealment Has a Price: Bail Refused in a Fake Stock-Investment Scam',
  'crumb'        => 'Cyber Fraud Bail',
  'kicker'       => 'Delhi High Court · 2 December 2026',
  'sub'          => 'Justice Girish Kathpalia declines bail to an alleged first-layer account holder in an investment fraud, citing the scale of linked complaints and the suppression of similar cases pending in Karnataka and Maharashtra.',
  'date'         => '2026-12-04',
  'date_display' => '4 December 2026',
  'category'     => 'Cyber & Fraud',
  'lead'         => '<p class="lead">In <em>Sanjay v. State of NCT of Delhi</em> (BAIL APPLN. 3670/2026, decided 2 December 2026), the Delhi High Court dismissed a bail application in a cyber-fraud case arising from FIR No. 49/2025 of the Cyber Police Station, registered under Sections 318(4), 319 and 340 of the Bharatiya Nyaya Sanhita, 2023. The complainant had lost Rs 14,33,000 to a fake stock-market investment scheme, and the money trail ran through a company account opened in the applicant&rsquo;s name. What sealed the outcome was scale and candour: credit entries exceeding Rs 50 lakh linked to a dozen complaints, two more accounts in his name attracting dozens of further complaints, and the concealment of similar FIRs in Karnataka and Maharashtra from his own affidavit.</p>',
  'related'      => ['online-fraud-lawyer-in-delhi.php' => 'Online Fraud', 'cyber-law.php' => 'Cyber Law', 'bail-lawyer-in-delhi.php' => 'Bail Matters', 'banking-fraud.php' => 'Banking Fraud'],
  'faqs'         => [
    ['What is a "first-layer" account in cyber-fraud cases?', 'It is the bank account that directly receives the victim\'s money before it is dispersed onward. Investigators treat the first layer as the most proximate link to the fraud, and courts scrutinise the account holder\'s explanation closely. Here, the account belonged to a private limited company in which the applicant was a director, and it was opened in his name.'],
    ['What defence was offered?', 'The applicant said he was an alcoholic who had been tricked into signing the company documents, and that the mobile phone linked to the account was not his. The court weighed this against the prosecution material showing multiple accounts and complaints connected to him.'],
    ['Why did the concealment matter?', 'The prosecution told the court that the applicant\'s affidavit suppressed similar cases in Karnataka and Maharashtra, in one of which he had even been in custody. Suppression of antecedents in a bail affidavit undermines the applicant\'s credibility and can itself weigh decisively against bail.'],
    ['Is this the end of the road for the accused?', 'No. Dismissal of a bail application does not decide guilt, and a fresh application can be filed if circumstances change — for instance, on completion of the investigation or a material change in the state of the evidence.'],
  ],
  'sources'      => [
    ['label' => 'Sanjay v. State of NCT of Delhi, BAIL APPLN. 3670/2026 (Delhi High Court, 2 December 2026) — order text', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60802122026BA36702026_175004.pdf'],
  ],
];
$BODY = <<<'HTML'
<h2>The allegation</h2>
<p>The complainant was drawn into a fake stock-market investment scheme and transferred Rs 14,33,000, which landed in a bank account of a private limited company. The applicant was a director of that company, and the account stood in his name — making him, on the prosecution case, the first-layer beneficiary of the fraud. The FIR was registered at the Cyber Police Station under Sections 318(4) (cheating), 319 (cheating by personation) and 340 (forged documents) of the BNS.</p>

<h2>What the status report revealed</h2>
<div class="tiles">
  <div class="tile"><strong>Scale.</strong> The Additional Public Prosecutor informed the court that credit entries exceeding Rs 50,00,000 in the account were linked to 12 complaints.</div>
  <div class="tile"><strong>Spread.</strong> Two more accounts in the applicant&rsquo;s name attracted 40 and 32 complaints respectively — the signature pattern of mule-account networks.</div>
  <div class="tile"><strong>Suppression.</strong> The applicant&rsquo;s affidavit was silent about similar cases in Karnataka (FIR 18/2025, PS Chitradurga) and Maharashtra (FIR 26/2025, PS Cyber Pimpri Chinchwad) — in one of which he had been in custody.</div>
  <div class="tile"><strong>Stage.</strong> Two more members of the alleged racket had just been arrested, and the investigation was active.</div>
</div>

<h2>The court&rsquo;s weighing exercise</h2>
<p>The defence portrayed the applicant as a signature lent, not a fraud run — an alcoholic tricked into incorporation papers, with the linked phone not his own. The court, however, looked at the vast scale of the alleged offences, the deliberate concealment of other cases, and the stage of the investigation, and concluded this was not a fit case for bail. The order is brief and cites no precedent; its logic is the familiar bail calculus applied to cyber-fraud: where the applicant sits at the receiving end of the money trail and the network is still being unravelled, liberty can wait for the investigation to catch up.</p>

<h2>Takeaways for cyber-fraud bail practice</h2>
<p>Three practical lessons emerge. First, candour is not optional: a bail affidavit that hides pending cases hands the prosecution its strongest argument. Second, the &ldquo;my account was misused&rdquo; defence requires early, documented substantiation — complaints to the bank, to the police, or evidence of identity theft — to carry weight at the bail stage. Third, the aggregation effect is real: a single complaint of Rs 14 lakh looks very different once the account is linked to dozens of complaints across States, and courts will view the applicant through the wider lens.</p>

<div class="check">
  <p>Disclose every pending case, however distant, in the bail affidavit — suppression is frequently fatal.</p>
  <p>Where the defence is account misuse, gather contemporaneous proof before the bail hearing, not after.</p>
</div>

<div class="note">This report summarises a published order of the Delhi High Court refusing bail at a particular stage; it implies nothing about the eventual outcome of the trial. General information, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';