<?php
$P = [
  'slug'         => 'order-7-rule-11-territorial-jurisdiction-commercial-delhi.php',
  'title'        => 'O7R11 Cannot Decide Territory – Advocate Manish Jha',
  'meta'         => 'Delhi High Court holds a territorial objection is no ground to reject a plaint under Order VII Rule 11 CPC; it must be treated under Rule 10 instead.',
  'h1'           => 'Rejection or return? The High Court untangles Order VII Rules 10 and 11 in a commercial recovery suit',
  'crumb'        => 'Commercial Jurisdiction',
  'kicker'       => 'Delhi High Court · 15 December 2026',
  'sub'          => 'The Commercial Court leaned on Section 19 CPC without first asking whether the claim was for a wrong to movable property or for the price of goods — and treated a returnable plaint as an unrejectable one.',
  'date'         => '2026-12-17',
  'date_display' => '17 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>M/s Relcom Technology Pvt. Ltd. v. M/s De Novo</em>, CM(M) 1045/2026, pronounced on 15 December 2026, Justice Ajay Digpaul of the High Court of Delhi set aside an order of the District Judge (Commercial Court), Dwarka, that had dismissed a defendant\'s application under Order VII Rule 11 CPC in a suit for recovery of Rs 15,33,764 for supplied industrial goods. The judgment sorts three objections that are routinely bundled together — territorial jurisdiction, Order II Rule 2, and the status of a sole proprietorship — into their correct procedural boxes.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate', 'civil-law.php' => 'Civil Law', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Why is territorial jurisdiction not a ground under Order VII Rule 11?', 'Rule 11 rejects plaints that are defective in themselves — no cause of action, undervaluation, deficient court fee, or a suit barred by law. An objection that the suit is filed in the wrong place does not make the plaint defective; it means the plaint belongs elsewhere. The remedy is return of the plaint under Order VII Rule 10 for presentation to the proper court, not rejection.'],
    ['What was wrong with the trial court\'s reliance on Section 19 CPC?', 'Section 19 deals with suits for compensation for wrongs to the person or movable property. The trial court applied it merely because the defendant\'s registered office is in Delhi, without first characterising the claim — which, as a demand for the price of goods supplied, would ordinarily fall to be tested under Section 20 CPC (where the defendant resides or the cause of action arises). The High Court held that the characterisation must come first.'],
    ['What happened to the Order II Rule 2 objection?', 'The defendant argued the new suit was barred because an earlier suit over the same goods had sought injunction and mesne profits with an alternative prayer for their value. The High Court held the trial court was wrong to dismiss the objection on the ground that the earlier suit was before an ordinary civil court — but also held that Order II Rule 2 is a defence requiring proof, so it cannot be decided at the Rule 11 stage. The plea remains open.'],
    ['What did the High Court finally order?', 'The impugned order was set aside; the application is to be treated as one under Order VII Rule 10 on territorial jurisdiction, which the trial court must decide afresh within four weeks after hearing both sides. The High Court — exercising the supervisory jurisdiction under Article 227 — declined to decide the territorial question itself, since that would involve fact-finding.'],
  ],
  'sources'      => [
    ['label' => 'Relcom Technology v. De Novo, CM(M) 1045/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/67915122026CMM10452026_203804.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The suit and the objections</h2>
<p>De Novo, a sole proprietorship, sued Relcom Technology before the Commercial Court at Dwarka for Rs 15,33,764 with interest, as the price of commercial gas burners, PID controllers and gas filters supplied to the defendant. The defendant moved under Order VII Rule 11 CPC with three objections: the suit was barred by Order II Rule 2 because an earlier suit over the same goods had sought injunction and mesne profits with an alternative money prayer; Delhi courts lacked territorial jurisdiction because the goods were delivered and installed at Bahadurgarh; and a sole proprietorship is not a juristic person capable of suing. The Commercial Court rejected all three, and the defendant invoked Article 227.</p>

<h2>The High Court's sorting exercise</h2>
<div class="tiles">
<div class="tile"><h4>Territory → Rule 10</h4><p>A territorial objection cannot reject a plaint; it can only return it. The application must be treated under Order VII Rule 10 and decided on its own terms.</p></div>
<div class="tile"><h4>Section 19 v. Section 20</h4><p>Before applying Section 19 CPC (wrongs to person or movable property), the court must ask what the claim really is. A claim for the contractual price of goods points to Section 20, and the analysis differs accordingly.</p></div>
<div class="tile"><h4>Order II Rule 2 → trial</h4><p>The bar applies regardless of whether the earlier suit was before an ordinary civil court — but it is a defence the defendant must prove, so it cannot be resolved at the threshold.</p></div>
</div>

<h2>Why the distinction matters</h2>
<p>The difference between rejection and return is not academic. A plaint rejected under Rule 11 ends the suit (subject to a fresh filing); a plaint returned under Rule 10 continues its life before the proper court, with consequences for limitation governed by Section 14 of the Limitation Act. Treating a territorial objection as a Rule 11 ground either kills a suit that deserved only redirection, or — as happened here — produces a reasoned order upholding jurisdiction on the wrong statutory test. In commercial litigation, where Order VII applications are often the first major battle, getting the procedural vehicle right determines what the court may lawfully do.</p>

<h2>The disposition</h2>
<div class="check">
<p>Petition allowed; the order of 11 April 2026 set aside.</p>
<p>The application to be treated as an Order VII Rule 10 objection to territorial jurisdiction and decided afresh, preferably within four weeks.</p>
<p>The Order II Rule 2 plea left open for trial; no view expressed on the merits of either question.</p>
</div>

<div class="note">
<p>On the third objection — that a sole proprietorship cannot sue — the practice is settled: a proprietorship is not a juristic person, but a suit in the trade name is in substance a suit by the proprietor, and the point is curable by description, as the plaint here reflected in suing "through its sole proprietor". The real contests, as the High Court's order confirms, lie in territory and Order II Rule 2.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
