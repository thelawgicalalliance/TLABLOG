<?php
$P = [
  'slug'         => 'maintenance-evidence-email-trail-family-court-delhi.php',
  'title'        => 'Email Trail Allowed in Maintenance Case – Advocate Manish Jha',
  'meta'         => 'Delhi High Court lets a husband file an email trail in a Section 125 CrPC maintenance case, using Section 528 BNSS despite the interlocutory bar.',
  'h1'           => 'Interlocutory bar, inherent powers and Section 14 Family Courts Act: email trail taken on record in maintenance case',
  'crumb'        => 'Maintenance Evidence',
  'kicker'       => 'Delhi High Court · 15 December 2026',
  'sub'          => 'A revision against an order refusing additional documents was barred — but inherent powers were not, and the Family Court\'s wide evidentiary latitude under Section 14 did the rest, at a cost of Rs 20,000.',
  'date'         => '2026-12-17',
  'date_display' => '17 December 2026',
  'category'     => 'Matrimonial & Family',
  'lead'         => '<p class="lead">In <em>Rachit Sareen v. Bhavya Sharma</em>, CRL.REV.P.(MAT.) 288/2026, pronounced on 15 December 2026, Justice Mini Pushkarna of the High Court of Delhi allowed a husband to place an email trail on record in his wife\'s maintenance petition under Section 125 CrPC pending before the Family Court, reversing the Family Court\'s refusal. The judgment is a compact lesson in three recurring problems of matrimonial litigation: the interlocutory bar on criminal revisions, the reach of inherent powers under Section 528 BNSS, and the special evidentiary regime of Section 14 of the Family Courts Act, 1984.</p>',
  'related'      => ['matrimonial-lawyer-in-delhi.php' => 'Matrimonial Matters', 'domestic-violence.php' => 'Domestic Violence', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['Why was the revision itself barred?', 'An order refusing to admit additional documents is interlocutory — it decides no right finally. Revisions under Section 438 BNSS (corresponding to Section 397 CrPC) do not lie against interlocutory orders. But the petition had also invoked Section 528 BNSS (Section 482 CrPC), and following Madhu Limaye, the statutory bar does not fetter the High Court\'s inherent powers where intervention is needed to prevent abuse of process or secure the ends of justice.'],
    ['What is special about evidence before a Family Court?', 'Section 14 of the Family Courts Act allows a Family Court to receive any report, statement, document or information that in its opinion assists it to deal effectually with the dispute — whether or not it would be admissible under the Evidence Act. The provision exists precisely so that technical admissibility battles do not obscure the truth-finding function in family disputes.'],
    ['Was the six-year delay in producing the emails fatal?', 'No. Relying on Billa Jagan Mohan Reddy, Sugandhi, Varsha Garg and Rajendra Prasad, the Court held that procedural delay is not an absolute bar and that "filling a lacuna" is only a subsidiary factor. The governing test is whether the material is essential for a just decision. The emails — which concerned how disputed WhatsApp chats were exported and transmitted — met that test because the chats\' provenance was itself in issue.'],
    ['What protections did the wife get?', 'Costs of Rs 20,000 payable within two weeks; the right to cross-examine the husband on the email trail, since his cross-examination is still ongoing; and the right to lead rebuttal evidence confined to the email trail. The Court expressed no view on the genuineness, mode of proof or admissibility of the material.'],
  ],
  'sources'      => [
    ['label' => 'Rachit Sareen v. Bhavya Sharma, CRL.REV.P.(MAT.) 288/2026 — Delhi High Court (official judgment PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/59215122026CRLRMAT2882026_215056.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>The dispute</h2>
<p>The parties married in April 2018 and separated within six months. The husband obtained an ex parte divorce in Uttar Pradesh in 2023 and has remarried; litigation between the parties continues on several fronts, including the wife's maintenance petition of 2020, a domestic violence complaint and cross-FIRs. The Family Court granted interim maintenance of Rs 15,000 per month in 2020, which the husband has been paying.</p>
<p>In his 2020 reply to the maintenance petition, the husband had filed WhatsApp chats said to be between the wife and a third person, supported by a Section 65B certificate. In May 2026 — with his own cross-examination still under way — he applied to place on record the email trail showing how those chats were exported and transmitted. The Family Court dismissed the application on 13 May 2026: no cogent reason for the delay, and an impermissible attempt to fill gaps in evidence.</p>

<h2>The three-step reasoning</h2>
<div class="flow">
<div class="fstep"><h4>Step 1 — The bar</h4><p>The refusal to admit documents is an interlocutory order, so the revision under Section 438 BNSS was barred.</p></div>
<div class="fstep"><h4>Step 2 — The bypass</h4><p>Section 528 BNSS preserves inherent powers notwithstanding the bar, per <em>Madhu Limaye</em>, where needed to secure the ends of justice.</p></div>
<div class="fstep"><h4>Step 3 — The merits</h4><p>Under Section 14 Family Courts Act, the Family Court may receive assisting material even if otherwise inadmissible. The emails were sent by the wife herself, her own pleading disputed the chats' ownership, and the trail was directly relevant to that dispute.</p></div>
</div>

<h2>Delay and "filling lacunae"</h2>
<p>The wife's strongest point was chronology: emails of 2018, chats filed in 2020, and the trail produced only in 2026. The Court answered with the Supreme Court's additional-evidence jurisprudence: the question is not when the material surfaces but whether it is essential for a just decision; the lacuna objection is subsidiary, and prejudice is cured where the opposite party retains a full opportunity to test and rebut. Since cross-examination was ongoing, both safeguards were available.</p>

<h2>The result</h2>
<div class="check">
<p>Petition allowed subject to costs of Rs 20,000 payable to the wife within two weeks.</p>
<p>The email trail, with its Section 65B certificate, to be taken on record and tendered before the Court Commissioner recording evidence.</p>
<p>The wife may cross-examine on the documents and lead rebuttal evidence confined to them.</p>
<p>All questions of genuineness, mode of proof and admissibility left open.</p>
</div>

<div class="note">
<p>For practitioners on both sides of a maintenance case, the decision confirms that electronic evidence fights are rarely lost at the threshold in Family Court: the real battleground is authenticity and weight, tested in cross-examination. The corresponding maintenance provision under the new code is Section 144 BNSS, though proceedings instituted under Section 125 CrPC continue under that framework.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
