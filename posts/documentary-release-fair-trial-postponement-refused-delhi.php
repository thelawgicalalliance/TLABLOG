<?php
$P = [
  'slug'         => 'documentary-release-fair-trial-postponement-refused-delhi.php',
  'title'        => 'Documentary Release Not Stayed – Advocate Manish Jha',
  'meta'         => 'Delhi High Court declines to postpone a documentary about an undertrial, applying the Sahara v. SEBI test of real and substantial risk to trial fairness.',
  'h1'           => 'Postponement orders and OTT releases: why the High Court declined to stay a documentary about an undertrial',
  'crumb'        => 'Fair Trial & Media',
  'kicker'       => 'Delhi High Court · 15 December 2026',
  'sub'          => 'An undertrial who had not seen the film could show only conjectural prejudice; trained judges, sworn witnesses and a sub judice disclaimer were held sufficient safeguards.',
  'date'         => '2026-12-17',
  'date_display' => '17 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Sukash Chandrashekhar @ Sukesh v. Union of India &amp; Ors.</em>, W.P.(CRL) 3783/2026, decided on 15 December 2026, Justice Sachin Datta of the High Court of Delhi declined to postpone the scheduled release of a streaming documentary about the petitioner, an undertrial facing multiple prosecutions. The judgment applies the Supreme Court\'s postponement-order doctrine from <em>Sahara India Real Estate Corpn. v. SEBI</em> to the OTT era, and maps the remedies that remain open when a person facing trial objects to media content about his case.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'cyber-law.php' => 'Cyber Law'],
  'faqs'         => [
    ['What did the petitioner seek?', 'Postponement of the documentary\'s release until the end of January 2027, or alternatively a pre-release screening, deletion of portions, disclosure on affidavit of interviewees and any official involvement, a bar on the use of his photograph and descriptors such as "scam" or "conman", and a direction to the Ministry of Information and Broadcasting to examine the film under the IT Rules.'],
    ['What is the test for a postponement order?', 'Under Sahara v. SEBI, a court may postpone publicity about a pending case only where the applicant demonstrates a real and substantial risk of prejudice to the fairness of the trial, and the restraint must be necessary and proportionate — a narrowly tailored, temporary measure of last resort. The petitioner, who had not seen the film, could show only conjectural prejudice, which does not meet the standard.'],
    ['What safeguards did the Court rely on?', 'That criminal trials are conducted by trained judges who decide on legally admissible evidence, not media narratives, and that witnesses depose on oath subject to cross-examination — reasoning drawn from Zee News v. Navjot Sandhu. The platform\'s proposed disclaimer and closing slate, stating the proceedings are sub judice, were taken on record, and the Court noted similar programmes had aired previously.'],
    ['What remedies remain open?', 'The Ministry of Information and Broadcasting was directed to decide the petitioner\'s pending representations, including whether to refer the film to the Inter-Departmental Committee under the IT Rules; the petitioner may challenge that decision, pursue civil remedies such as defamation, or move the trial courts, which retain full power to pass any orders needed to secure a fair trial. The remedy also remains open if the released film is shown actually to interfere with pending trials.'],
  ],
  'sources'      => [
    ['label' => 'Sukash Chandrashekhar v. Union of India, W.P.(CRL) 3783/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/58715122026CRLW37832026_211311.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The setting</h2>
<p>The petitioner is an undertrial in several prosecutions; in the main trial, only 12 of 403 cited witnesses have been examined. A streaming platform scheduled a documentary about him for release on 18 December 2026. His legal notice to the producers went unanswered on his terms, and his complaint to the Ministry of Information and Broadcasting was forwarded to the platform, which replied that the film is based on public record and does not impute guilt. With his further representation of 2 December 2026 still undecided, he petitioned the High Court.</p>

<h2>The balance the Court struck</h2>
<div class="compare">
<div class="col old"><h4>The petitioner's apprehension</h4><p>That a film styled around words like "scam", released mid-trial with hundreds of witnesses yet to depose, would shape public perception, prejudice the proceedings and brand him before verdict.</p></div>
<div class="arrow"></div>
<div class="col new"><h4>The Court's answer</h4><p>Prior restraint on expression requires a real and substantial risk to trial fairness, shown concretely. A petitioner who has not seen the film asserts conjecture, not risk. Judges decide on evidence; witnesses are sworn and cross-examined; a sub judice disclaimer will accompany the film. Restraint was neither necessary nor proportionate — even for the limited period sought.</p></div>
</div>

<h2>What the Court ordered instead</h2>
<div class="flow">
<div class="fstep"><h4>MIB to decide</h4><p>The Ministry must decide the petitioner's representations, including whether to refer the film to the Inter-Departmental Committee under the IT Rules.</p></div>
<div class="fstep"><h4>Disclaimer binding</h4><p>The platform must comply with the disclaimer and closing slate it proposed, recording that the proceedings are sub judice.</p></div>
<div class="fstep"><h4>Remedies preserved</h4><p>Challenge to the MIB's decision, civil proceedings, and applications before the trial courts all remain open — and the trial courts retain plenary power to protect the fairness of trial.</p></div>
</div>

<h2>The doctrinal point</h2>
<p>Postponement orders occupy a narrow constitutional space between the free speech guarantee of Article 19(1)(a) and the fair trial guarantee of Article 21. <em>Sahara</em> made them available but exceptional; this judgment confirms that the exceptionality survives the shift from news studios to streaming platforms. The practical lesson for litigants is timing and proof: an application built on the content of a film actually seen, demonstrating specific prejudice to specific pending proceedings, stands on different footing from one filed in anticipation. And because the trial court remains seized of the fairness of its own proceedings, that forum — not a writ petition against the release — is often the more precise instrument.</p>

<div class="note">
<p>The petition was disposed of with the Court expressly stating that nothing in the judgment is a comment on the merits of the pending trials. The allegations against the petitioner in those trials remain allegations, to be decided on evidence.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
