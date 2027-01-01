<?php
$P = [
  'slug'         => 'section-230-bnss-supply-documents-accused.php',
  'title'        => 'Copies the Accused Must Get: S.230 BNSS – Advocate Manish Jha',
  'meta'         => 'Section 230 BNSS (old 207 CrPC): the documents every accused must receive free of cost after a chargesheet, the 14-day timeline, and why the stage matters.',
  'h1'           => 'Section 230 BNSS: the documents an accused is entitled to before the case goes anywhere',
  'crumb'        => 'Criminal Procedure',
  'kicker'       => 'Practice Explainer · 1 January 2027',
  'sub'          => 'Charge arguments, bail strategy and the defence itself all begin with the chargesheet bundle. The BNSS fixes what must be supplied, to whom, and now — within fourteen days.',
  'date'         => '2027-01-01',
  'date_display' => '1 January 2027',
  'category'     => 'Procedure & Practice',
  'lead'         => '<p class="lead">Once a police report is filed and the Magistrate takes cognizance, the first substantive right of the accused is documentary: Section 230 of the Bharatiya Nagarik Suraksha Sanhita, 2023 — the successor to Section 207 CrPC — obliges the court to furnish the accused and the victim (if represented by an advocate), free of cost and without delay, copies of the police report and the core investigation records. The BNSS adds two modern touches: an outer timeline of fourteen days from production or appearance of the accused, and an express provision that supply in electronic form counts as due compliance. This explainer lists what the bundle must contain, what can be withheld, and why the stage is tactically important.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'bail-lawyer-in-delhi.php' => 'Bail Matters', 'bns-converter.php' => 'BNS Converter', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Which documents must be supplied under Section 230?', 'The police report (chargesheet); the FIR recorded under Section 173 BNSS; the statements of all persons the prosecution proposes to examine as witnesses, recorded under Section 180(3); confessions and statements recorded under Section 183; and any other document or relevant extract forwarded to the Magistrate with the police report under Section 193(6). The supply is free of cost.'],
    ['Can the police withhold any part of a witness statement?', 'Where the police have requested exclusion of a part of a statement under Section 193(7), the Magistrate examines the request and, after considering the reasons, decides whether to furnish that portion. Exclusion is the exception and operates only to the extent the Magistrate allows it.'],
    ['Is supplying soft copies enough?', 'Yes. The proviso to Section 230 states that supply of documents in electronic form shall be considered duly furnished. In practice, voluminous records — call detail records, bank statements, digital forensics — are routinely given on pen drives or through e-filing systems.'],
    ['What if the documents are not supplied or the bundle is incomplete?', 'The accused should raise it at once, by an application before the same court, because charge arguments cannot fairly proceed without the record. Deficient supply is a recognised ground to seek time, re-supply or relied-upon documents, and committal to Sessions under Section 232 BNSS presupposes that Section 230 compliance is complete.'],
  ],
  'sources'      => [
    ['label' => 'Bharatiya Nagarik Suraksha Sanhita, 2023 — official text (India Code)', 'url' => 'https://www.indiacode.nic.in/handle/123456789/20099'],
  ],
];
$BODY = <<<'HTML'
<h2>The bundle, item by item</h2>
<table class="law">
<tr><th>Document</th><th>BNSS source</th><th>CrPC equivalent</th></tr>
<tr><td>Police report (chargesheet)</td><td>Section 193</td><td>Section 173</td></tr>
<tr><td>First Information Report</td><td>Section 173</td><td>Section 154</td></tr>
<tr><td>Witness statements to police</td><td>Section 180(3)</td><td>Section 161(3)</td></tr>
<tr><td>Confessions / statements before Magistrate</td><td>Section 183</td><td>Section 164</td></tr>
<tr><td>Documents forwarded with the report</td><td>Section 193(6)</td><td>Section 173(5)</td></tr>
</table>
<p>Two features distinguish the BNSS text from its predecessor: the supply must be completed within fourteen days from the date of production or appearance of the accused, and the victim — where represented by an advocate — is expressly entitled to the same copies. Both changes respond to old complaints: indefinite drift at the copies stage, and victims litigating blind.</p>

<h2>Why this stage decides more than it seems</h2>
<div class="check">
<p><strong>Charge arguments.</strong> Discharge under Section 250 BNSS (Sessions) or Section 262 (warrant cases) is argued on the record supplied under Section 230. An incomplete bundle means arguing the most important motion in the case without the evidence.</p>
<p><strong>Bail.</strong> After the chargesheet, bail argument shifts to the material actually collected: the statements, the recoveries, the forensic reports. The Section 230 bundle is where the defence first sees how strong — or thin — the case really is.</p>
<p><strong>Trial preparation.</strong> Cross-examination is built on prior statements under Section 180(3). Missing pages discovered mid-trial cause adjournments and, occasionally, recalls that a complete bundle would have avoided.</p>
</div>

<h2>Withheld portions and untendered documents</h2>
<p>The scheme contemplates two narrow qualifications. First, where the police have asked under Section 193(7) that part of a witness statement be kept back, the Magistrate rules on the request; only the portion the Magistrate excludes may be withheld. Second, where a document is voluminous, the proviso permits the court to allow inspection in court — personally or through counsel — instead of physical copies, with the electronic-supply route now the standard answer to bulk. Documents gathered in investigation but not relied upon stand on a different footing: the accused may seek their production at the appropriate stage, and courts have leaned in favour of disclosure where the material is manifestly relevant to the defence.</p>

<h2>Committal follows compliance</h2>
<p>In offences triable exclusively by the Court of Session, Section 232 BNSS requires the Magistrate to commit the case after complying with Section 230 — within ninety days of taking cognizance, extendable to one hundred and eighty for recorded reasons. Defence counsel should therefore audit the bundle at the first hearing: the copies stage is the one point where incompleteness is cheap to cure and costly to ignore.</p>
<div class="note"><p>For matters still governed by the CrPC — proceedings that began before 1 July 2024 — the corresponding regime is Sections 207, 208 and 209 CrPC, without the fourteen-day outer limit; the substance of the entitlement is the same.</p></div>
HTML;
include __DIR__ . '/post-layout.php';
