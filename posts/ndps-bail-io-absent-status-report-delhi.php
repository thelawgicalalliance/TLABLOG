<?php
$P = [
  'slug'         => 'ndps-bail-io-absent-status-report-delhi.php',
  'title'        => 'NDPS Bail Where the IO Stayed Away – Advocate Manish Jha',
  'meta'         => 'Delhi High Court grants NDPS bail where the IO filed no status report despite a last opportunity, treating the lax approach as a factor favouring the accused.',
  'h1'           => 'No status report, no appearance: when the investigating officer\'s silence speaks for the accused',
  'crumb'        => 'NDPS Bail: IO Absent',
  'kicker'       => 'Delhi High Court · 16 December 2026',
  'sub'          => 'With 500 grams of heroin found in a car he owned but was not driving, three and a half years of custody, 5 of 38 witnesses examined, and an investigating officer who never filed the status report, the Court inferred the agency did not wish to oppose bail — and granted it.',
  'date'         => '2026-12-18',
  'date_display' => '18 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Manoj Kumar v. State of NCT of Delhi</em>, Bail Appln. 3982/2026, decided on 16 December 2026, Justice Girish Kathpalia of the High Court of Delhi granted regular bail in FIR No. 172/2023 of Police Station Special Cell, registered under Sections 21, 29, 61 and 85 of the NDPS Act. The order combines three familiar strands — parity, trial delay and Article 21 — with a less common fourth: the consequences of an investigating agency that does not bother to oppose.</p>',
  'related'      => ['bail-lawyer-in-delhi.php' => 'Bail Matters', 'criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['What happens when the State does not file a status report in a bail matter?', 'A status report is the prosecution\'s factual answer to a bail plea. Where the investigating officer fails to file one despite a last opportunity and does not appear, the court may draw the inference that the agency does not wish to oppose bail, as happened here. The additional public prosecutor was left without instructions, and the Court recorded the lax approach of the IO as a circumstance favouring the applicant.'],
    ['Can recoveries from different accused be clubbed to aggravate quantity?', 'Only if there is material connecting them. The prosecution sought to link the 500 grams found in the applicant\'s car with 1,050 grams recovered from a scooty used by a co-accused, relying on intercepted calls. The Court found no evidence justifying the clubbing — though it noted that 500 grams of heroin is itself a commercial quantity, so Section 37 applied regardless.'],
    ['How did the applicant get past Section 37?', 'Through the constitutional route: the Supreme Court has held that the right to a speedy trial under Article 21 can relax the rigours of Section 37 where custody is long and the trial is far from over. The applicant had been in jail since 1 July 2023 and only 5 of 38 prosecution witnesses had been examined. The Court also noted that the delay was attributable in part to the investigating agency itself.'],
    ['Did it matter that the co-accused driver already had bail?', 'Yes. The car was being driven by a co-accused when the heroin was found under the seat, and the trial court had already granted that co-accused bail. Parity with a similarly or more directly placed co-accused is a recognised ground, and it reinforced the conclusion here.'],
  ],
  'sources'      => [
    ['label' => 'Manoj Kumar v. State of NCT of Delhi, Bail Appln. 3982/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/60816122026BA39822026_172727.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The case against the applicant</h2>
<p>Five hundred grams of heroin was recovered from under the seat of a car owned by the applicant but driven at the time by a co-accused. The prosecution also relied on a second recovery — 1,050 grams from a scooty used by another co-accused — and sought to club the two, invoking intercepted audio calls to suggest a common operation. The applicant had been in custody since 1 July 2023. By the time the High Court heard the matter, only 5 of 38 prosecution witnesses had been examined.</p>

<h2>The hearing that did not happen</h2>
<p>What distinguishes this order is the prosecution&rsquo;s absence from its own case. Despite a last opportunity, no status report was filed; the investigating officer did not appear; and the additional public prosecutor appeared without instructions from the agency. The Court drew the natural inference — that the investigating officer did not wish to oppose bail — and went further, treating the lax approach of the investigation as itself a factor favouring the applicant, since the delay in trial lay substantially at the agency&rsquo;s door.</p>
<div class="note">
<p>The inference is not a technicality. Bail hearings are adversarial, and the State&rsquo;s participation is how the gravity of a case is placed on record. An agency that does not file its report leaves the court with only the defence narrative and the bare chargesheet, and it cannot later complain that the order went against it.</p>
</div>

<h2>The Court's findings</h2>
<div class="tiles">
<div class="tile"><h4>No clubbing</h4><p>No material connected the car recovery with the scooty recovery, so the attempt to aggregate the quantities failed.</p></div>
<div class="tile"><h4>Commercial quantity anyway</h4><p>500 grams of heroin is a commercial quantity on its own, so the twin conditions of Section 37 were engaged.</p></div>
<div class="tile"><h4>Article 21 inroad</h4><p>Over three years of custody with 5 of 38 witnesses examined meant the end of trial was remote; the right to speedy trial relaxed the Section 37 rigours.</p></div>
<div class="tile"><h4>Parity</h4><p>The co-accused who was actually driving the car had already been granted bail by the trial court.</p></div>
</div>
<p>Bail followed on a personal bond of Rs 25,000 with one surety in the like amount, to the satisfaction of the trial court or duty magistrate, with the order communicated to the jail superintendent immediately.</p>

<h2>Reading the order with its companion cases</h2>
<p>Delivered the day after the same Court granted bail in a 500-gram heroin case on parity and Article 21 grounds, this order consolidates a visible pattern in Delhi NDPS practice at the close of 2026: where custody runs past three years and the witness count remains in single digits, Section 37 is yielding — sometimes through the twin conditions themselves, sometimes through Article 21. The added element here is institutional: the decision records, in terms, that prosecutorial inattention has a price. For defence counsel, an ordersheet showing repeated opportunities to the State to file its report is worth annexing; for the prosecution, the lesson is that NDPS matters are not won by the statute alone.</p>
HTML;
include __DIR__ . '/post-layout.php';