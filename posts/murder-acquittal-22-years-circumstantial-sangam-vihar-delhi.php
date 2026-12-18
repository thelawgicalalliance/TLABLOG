<?php
$P = [
  'slug'         => 'murder-acquittal-22-years-circumstantial-sangam-vihar-delhi.php',
  'title'        => 'Acquitted After 22 Years: Broken Chain – Advocate Manish Jha',
  'meta'         => 'Delhi High Court sets aside a 2004 murder conviction: unproved motive, doubtful recoveries, a broken chain of custody and a bare blood-group match.',
  'h1'           => 'Twenty-two years after conviction, the circumstantial chain finally snapped',
  'crumb'        => 'Murder Appeal: Acquittal',
  'kicker'       => 'Delhi High Court · 16 December 2026',
  'sub'          => 'A Division Bench acquitted two appellants convicted of murder and conspiracy in 2004, holding that motive failed with hostile witnesses, the recoveries were suspect, the Malkhana record was never produced, and blood group B without more identifies no one.',
  'date'         => '2026-12-18',
  'date_display' => '18 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Shokinder @ Shoki v. State</em> and <em>Rukhsana v. State</em>, CRL.A. 575/2004 and 710/2004, decided on 16 December 2026, a Division Bench of the High Court of Delhi (Justice Navin Chawla and Justice Arun Bhardwaj) set aside convictions under Sections 302 and 120B IPC recorded in July 2004, in FIR No. 498/2002 of Police Station Sangam Vihar. The appeals had waited more than two decades; the judgment that ends them is a complete audit of how a circumstantial case must be proved, and of every link that was missing.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'bail-lawyer-in-delhi.php' => 'Bail Matters'],
  'faqs'         => [
    ['What must the prosecution prove in a circumstantial case?', 'Every circumstance relied on must be fully established, the circumstances must form a complete chain consistent only with the guilt of the accused, and the chain must exclude every reasonable hypothesis of innocence. A conviction cannot rest on suspicion, however strong, or on some links while others are missing.'],
    ['Why did the recoveries fail?', 'The disclosure statements were doubtful because a police witness to them was never examined and another cited witness had not signed the seizure memo. The knife was recovered days later from a canal, with contradictions between officers about how it was retrieved, no blood recorded in the sketch or seizure memo, and no public witness joined. The blood-stained clothes were never identified as the first appellant\'s by the witness who could have done so.'],
    ['What is the chain of custody, and why did it matter?', 'It is the documented movement of seized articles from seizure to the forensic laboratory, usually proved through the Malkhana register and its in-charge. Neither was produced here, so the court could not exclude tampering or substitution between seizure and FSL examination — which stripped the forensic reports of their force.'],
    ['Is a blood-group match enough to connect an accused to a crime?', 'No. The FSL found human blood of group B on the articles, but group B is common in the population and the reports did not even record the Rh factor. Without something more — DNA, or proof the blood could only be the deceased\'s — a bare group match cannot identify the source, as the Supreme Court has repeatedly held.'],
  ],
  'sources'      => [
    ['label' => 'Shokinder @ Shoki v. State, CRL.A. 575/2004 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/NAC16122026CRLA5752004_184014.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The prosecution story</h2>
<p>The deceased was the landlord of the second appellant, a tenant running a tent-house business. The prosecution alleged that she had an illicit relationship with the first appellant, that the deceased harassed her, and that the two conspired to kill him. He was found stabbed to death in October 2002. There was no eyewitness. The case was built, as such cases are, from circumstances: disclosure statements, the recovery of blood-stained clothes from the tent house, the recovery of a knife from a canal three days later, a doctor&rsquo;s opinion that the knife could have caused the injuries, and FSL reports finding human blood of group B on the articles. The trial court convicted both accused in July 2004 and sentenced them to imprisonment for life. Twenty-five witnesses had been examined; both accused claimed false implication.</p>

<h2>The audit, link by link</h2>
<table class="law">
<tr><th>Link</th><th>What the Division Bench found</th></tr>
<tr><td>Motive</td><td>Unproved. The witness expected to establish the relationship turned hostile, and two others denied it.</td></tr>
<tr><td>Disclosure statements</td><td>Doubtful. A head constable present was never examined; the witness relied on had signed neither the disclosure nor the seizure memo.</td></tr>
<tr><td>Clothes</td><td>Never linked to the first appellant: they were not put to the witness who could identify them, and no description was recorded.</td></tr>
<tr><td>Knife</td><td>Suspicious. Recovered after unexplained delay from a public canal, with contradictions between officers about retrieval, no blood recorded in the sketch or seizure memo, and no independent witness.</td></tr>
<tr><td>Chain of custody</td><td>Broken. The Malkhana in-charge and register were not produced, so the integrity of the exhibits between seizure and FSL could not be verified.</td></tr>
<tr><td>Forensics</td><td>Inconclusive. Blood group B is common and the Rh factor was not reported; the match identified nobody.</td></tr>
</table>
<p>With motive gone and every recovery compromised, no chain remained. Relying on the Supreme Court&rsquo;s decisions in <em>Allarakha Habib Memon</em> and <em>State of Rajasthan v. Hanuman</em> on the limits of blood-group evidence, the Bench allowed both appeals, set aside the convictions and sentences, and acquitted both appellants on the benefit of doubt, with bail bonds to continue for six months under Section 481 BNSS.</p>

<h2>What twenty-two years means</h2>
<div class="note">
<p>The appeals were filed in 2004 and decided in 2026. Nothing in the judgment turns on that delay, but everything about the case was shaped by it: witnesses&rsquo; memories, the availability of records, and the lives of two people who carried a murder conviction for more than two decades before a court held the evidence had never added up. Long-pending criminal appeals are not dormant files; they are cases in which the record, fixed at trial, can and should be re-argued with the same rigour the Bench applied here.</p>
</div>

<h2>Defence lessons from the judgment</h2>
<p>The decision is a checklist for circumstantial-evidence appeals. Demand the Malkhana record; its absence is not a formality but a gap that undoes the forensics. Trace every seizure memo to a witness who actually signed it. Treat delayed recoveries from public places as inherently arguable. And never let a blood-group match pass as identification — without DNA or Rh typing, it proves only that the stain was human. Each of these points existed in 2004; it took the appellate process to give them effect.</p>
HTML;
include __DIR__ . '/post-layout.php';