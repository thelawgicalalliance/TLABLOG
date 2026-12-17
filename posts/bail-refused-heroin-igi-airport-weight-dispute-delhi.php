<?php
$P = [
  'slug'         => 'bail-refused-heroin-igi-airport-weight-dispute-delhi.php',
  'title'        => 'Bail Refused: IGI Heroin Case – Advocate Manish Jha',
  'meta'         => 'Delhi High Court refuses bail in a 2.9 kg heroin seizure at IGI Airport: weight discrepancies and stock-witness claims are matters for trial, not bail.',
  'h1'           => 'Weight discrepancies of a few grams do not unlock Section 37: bail refused in IGI Airport heroin case',
  'crumb'        => 'NDPS Bail Refused',
  'kicker'       => 'Delhi High Court · 15 December 2026',
  'sub'          => 'Where every version of the recovered quantity was more than ten times the commercial threshold, the Court held that a variation between the panchnama weight and the weight recorded in later judicial proceedings is a matter for trial.',
  'date'         => '2026-12-17',
  'date_display' => '17 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Vipul Kumar Nayee v. Customs</em>, Bail Appln. 4499/2026, decided on 15 December 2026, Justice Girish Kathpalia of the High Court of Delhi dismissed a bail application in a prosecution under Sections 8, 21(c) and 23 of the NDPS Act arising from the alleged recovery of nearly three kilograms of heroin from a passenger arriving at IGI Airport from Nairobi in April 2023. The order shows how two familiar defence arguments — discrepancies in the recorded weight of the contraband and the use of alleged "stock witnesses" — fare at the bail stage when the recovery is massively above the commercial threshold.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Why do prosecutions at IGI Airport name Customs as the respondent?', 'Narcotics seizures at the airport are frequently effected by Customs officers, who are empowered officers under the NDPS Act. The prosecution is then conducted by the Customs department rather than Delhi Police, but the offences charged are NDPS Act offences — here Sections 8, 21(c) and 23, the latter covering illegal import into India.'],
    ['When does a discrepancy in the weight of recovered contraband matter?', 'It matters most where the variation could move the case across a statutory threshold — from commercial to intermediate quantity, for instance, since that would displace the twin conditions of Section 37. In this case the panchnama recorded about 3,001 grams and later judicial proceedings about 3,007 grams, with the prosecution attributing the difference to packaging. Since even the lowest figure was far above the 250 gram commercial threshold for heroin, the Court held the variation was a matter for trial.'],
    ['What is a "stock witness" argument?', 'The defence contended that the two public witnesses to the recovery were persons repeatedly used by the department in its cases, which would undermine the independence of the recovery proceedings. The department denied it. Because neither side could say whether those witnesses had been examined in the trial yet, the Court left the question open rather than treating it as a ground for bail.'],
    ['Does refusal of bail decide the case?', 'No. Observations at the bail stage are confined to deciding bail. The weight variation, the independence of the witnesses and every other defence remain open to be tested in cross-examination at trial.'],
  ],
  'sources'      => [
    ['label' => 'Vipul Kumar Nayee v. Customs, Bail Appln. 4499/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60815122026BA44992026_175407.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The allegation</h2>
<p>According to the prosecution, the applicant arrived at Indira Gandhi International Airport from Nairobi on 20 April 2023 and was found carrying 2,982 grams of heroin. The commercial quantity for heroin is 250 grams, so the alleged recovery was more than ten times the threshold at which Section 37 of the NDPS Act imposes its twin conditions for bail: reasonable grounds to believe the accused is not guilty, and that he is unlikely to offend while on bail.</p>

<h2>The two defence points</h2>
<div class="tiles">
<div class="tile"><h4>The weight variation</h4><p>The panchnama recorded about 3,001 grams; later judicial proceedings recorded 3,007 grams. The defence argued the discrepancy undermined the integrity of the seizure. Customs answered that the later weighing included packaging, an explanation recorded in its status report.</p></div>
<div class="tile"><h4>The witnesses</h4><p>The defence alleged that the two public witnesses were "stock witnesses" of the department, regularly produced in its cases. Customs denied the characterisation.</p></div>
</div>

<h2>How the Court dealt with them</h2>
<p>On the weight, the Court took the pragmatic view: given the size of the recovery and the explanation offered in the status report, the variation of a few grams was a matter for trial. It noted that even taking the lowest recorded quantity in the applicant's favour, the recovery remained a commercial quantity, so the rigours of Section 37 applied in full. A discrepancy argument has real purchase at the bail stage only where it could move the case below a statutory threshold; it had no such potential here.</p>
<p>On the stock-witness allegation, neither counsel could say whether the two witnesses had been examined by the trial court. The Court therefore declined to speculate and left the question open for the trial, where the witnesses' independence can be probed in cross-examination.</p>

<h2>The result</h2>
<div class="check">
<p>The Court did not find a fit case for bail, and the application was dismissed.</p>
<p>A copy of the order was directed to be sent to the Jail Superintendent for the applicant's information.</p>
</div>

<div class="note">
<p>Read together with the bail granted the same day in <em>Aasif v. State</em> — a 500 gram heroin case where six of thirty-four witnesses had been examined and a co-accused was already out — the two orders mark the working boundaries of NDPS bail practice in Delhi: parity and trial delay can open the Section 37 gate, but evidentiary quarrels that do not shift the statutory quantity category generally cannot.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
