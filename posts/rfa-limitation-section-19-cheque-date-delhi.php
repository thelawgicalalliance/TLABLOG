<?php
$P = [
  'slug'         => 'rfa-limitation-section-19-cheque-date-delhi.php',
  'title'        => 'Limitation Runs from Cheque Date – Advocate Manish Jha',
  'meta'         => 'Delhi High Court allows a first appeal: under Section 19 Limitation Act, part-payment by cheque extends limitation from the cheque\'s date alone.',
  'h1'           => 'Part-payment by cheque: the fresh limitation period runs from the cheque\'s date, not encashment',
  'crumb'        => 'RFA Limitation',
  'kicker'       => 'Delhi High Court · 15 December 2026',
  'sub'          => 'A recovery decree from 2014 fell because the suit was filed a month too late: dishonour and re-presentation of a cheque cannot stretch Section 19 of the Limitation Act.',
  'date'         => '2026-12-17',
  'date_display' => '17 December 2026',
  'category'     => 'Civil & Property',
  'lead'         => '<p class="lead">In <em>ATM Fibercom Pvt Ltd v. Orsus India Pvt Ltd</em>, RFA 148/2015, pronounced on 15 December 2026, Justice Saurabh Banerjee of the High Court of Delhi allowed a defendant\'s first appeal against a money decree of Rs 3,70,000 passed by the Additional District Judge, Tis Hazari, holding the underlying suit barred by limitation. The judgment settles, for the parties, a question that recurs in recovery practice: when a debtor makes part-payment by cheque, from what date does the fresh period of limitation under Section 19 of the Limitation Act run?</p>',
  'related'      => ['civil-law.php' => 'Civil Law', 'business-corporate-law.php' => 'Business & Corporate', 'legal-notice-replies.php' => 'Legal Notices'],
  'faqs'         => [
    ['What does Section 19 of the Limitation Act provide?', 'Where part-payment of a debt is made before the limitation period expires, by the debtor or his agent, a fresh period of limitation is computed from the time when the payment was made — provided (for part-payments) an acknowledgment of the payment appears in the debtor\'s handwriting or a writing signed by him. A cheque satisfies the writing requirement; the question is which date counts as "when the payment was made".'],
    ['What did the Court hold about cheque payments?', 'The fresh period runs from the later of the cheque\'s delivery date or the date the cheque bears — not from the date of its encashment. In this case the last cheque was dated 8 August 2006, so the three-year period ended around 7 August 2009; the suit filed on 8 September 2009 was time-barred. The trial court had wrongly computed from encashment, relying on authority the High Court found inapplicable while distinguishing the governing principle in Harcharan Singh.'],
    ['Can dishonour and re-presentation extend limitation?', 'No. An earlier cheque in the series had been dishonoured, then re-presented and encashed in September 2006. The Court held that later dishonour and re-presentation cannot extend limitation: the payment relates to the cheque\'s date, and the creditor cannot gain time from the banking history of the instrument.'],
    ['Was the "contingent contract" defence accepted?', 'No. The debtor had agreed in 2004 letters to pay once it received payment from its principal (Sify). The Court held the letters were not contingent contracts under Sections 31-32 of the Contract Act — they fixed the timing of payment, not its existence — and nothing showed the amounts were not received. The appeal succeeded on limitation, and the 24% interest rate was in any event held exorbitant and unproven.'],
  ],
  'sources'      => [
    ['label' => 'ATM Fibercom v. Orsus India, RFA 148/2015 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/59115122026RFA1482015_174141.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The transaction</h2>
<p>Orsus India worked as a sub-contractor installing telecom towers for ATM Fibercom in 2003-04. By an exchange of letters in March 2004, ATM agreed to pay Rs 14,99,839 for the tower work once it received payment from its principal. Between 2004 and 2006 it paid Rs 13,03,150, leaving Rs 1,96,689 outstanding. Two cheques mark the tail of the account: one for Rs 40,000, dishonoured in July 2006 but re-presented and encashed in September 2006, and a final cheque for Rs 50,000 dated 8 August 2006, duly encashed. Orsus sued for the balance on 8 September 2009; the trial court decreed Rs 3,70,000 — principal plus pre-suit interest at 24% — with pendente lite interest at the same rate, and ATM appealed.</p>

<h2>The limitation arithmetic</h2>
<table class="law">
<tr><th>Event</th><th>Date</th><th>Limitation effect</th></tr>
<tr><td>Last part-payment cheque</td><td>Dated 08.08.2006</td><td>Fresh three-year period under Section 19 begins</td></tr>
<tr><td>Three years expire</td><td>On or about 07.08.2009</td><td>Suit must be filed by this date</td></tr>
<tr><td>Suit filed</td><td>08.09.2009</td><td>About a month late — barred</td></tr>
</table>
<p>The decisive proposition: under Section 19, the fresh period runs from the later of the cheque's delivery or the date it bears — never from encashment. The trial court's contrary computation, resting on authority the High Court found misapplied, could not stand; nor could the creditor borrow time from the earlier cheque's dishonour and re-presentation.</p>

<h2>The other findings</h2>
<div class="tiles">
<div class="tile"><h4>No contingency</h4><p>The 2004 letters tying payment to receipts from the principal fixed timing, not liability — they were not contingent contracts under Sections 31-32 of the Contract Act.</p></div>
<div class="tile"><h4>Interest cut down</h4><p>The 24% rate was exorbitant and the invoices carrying it unproven; the rate was set aside.</p></div>
<div class="tile"><h4>Unargued issues affirmed</h4><p>Findings on the issues not argued were left undisturbed.</p></div>
</div>

<h2>The result</h2>
<div class="check">
<p>Appeal allowed; the judgment and decree of 29 September 2014 set aside.</p>
<p>Parties to bear their own costs.</p>
</div>

<div class="note">
<p>For creditors, the lesson is unforgiving: diarise limitation from the date each part-payment cheque bears, not from when it clears, and treat a dishonoured cheque as buying no time at all. A legal notice and suit filed within three years of the last cheque's date would have saved this claim. For debtors defending stale recovery suits, the cheque dates in the bank statement are often the whole defence.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
