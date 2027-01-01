<?php
$P = [
  'slug'         => 'section-23-dv-act-interim-ex-parte-orders.php',
  'title'        => 'Interim Orders Under Section 23 DV Act – Advocate Manish Jha',
  'meta'         => 'How Magistrates grant interim and ex parte relief under Section 23 of the DV Act: what can be ordered, the affidavit route, safeguards and challenges.',
  'h1'           => 'Section 23 of the DV Act: interim and ex parte orders, explained',
  'crumb'        => 'Domestic Violence',
  'kicker'       => 'Practice Explainer · 1 January 2027',
  'sub'          => 'The provision that makes the DV Act work in real time: immediate protection, residence and monetary orders — sometimes before the respondent is even heard.',
  'date'         => '2027-01-01',
  'date_display' => '1 January 2027',
  'category'     => 'Matrimonial & Family',
  'lead'         => '<p class="lead">Most of the relief the Protection of Women from Domestic Violence Act, 2005 provides — protection orders, residence orders, monetary relief, custody and compensation — takes time to decide. Section 23 is the bridge. It empowers the Magistrate to grant any of those reliefs on an interim basis while the main application under Section 12 is pending, and, in urgent situations, to grant them ex parte — without first hearing the respondent — on the strength of the aggrieved person\'s affidavit. This explainer sets out what Section 23 permits, how the ex parte power is exercised, and the safeguards that balance it.</p>',
  'related'      => ['domestic-violence.php' => 'Domestic Violence', 'matrimonial-lawyer-in-delhi.php' => 'Matrimonial Matters', '498-lawyer-in-delhi.php' => '498A Matters', 'child-custody.php' => 'Child Custody'],
  'faqs'         => [
    ['What reliefs can be granted at the interim stage?', 'Any relief the Act provides finally can be granted provisionally: a protection order under Section 18, a residence order under Section 19 (including restraining dispossession from the shared household), monetary relief under Section 20 such as interim maintenance and rent, temporary custody under Section 21 and compensation under Section 22. The test is a prima facie disclosure of domestic violence and the need for immediate protection.'],
    ['When can the order be passed without hearing the respondent?', 'Section 23(2) permits an ex parte order where the application, supported by the aggrieved person\'s affidavit in the prescribed form, prima facie discloses that the respondent is committing, has committed, or is likely to commit an act of domestic violence. Urgency is the justification: notice first can defeat the protection itself — for instance where dispossession or violence is imminent.'],
    ['Is an ex parte interim order final?', 'No. The respondent is served and heard thereafter, and the Magistrate can confirm, modify or vacate the order. Section 25 separately allows alteration, modification or revocation of any order on a change of circumstances, and Section 29 provides an appeal to the Court of Session within thirty days.'],
    ['Does an interim maintenance order under the DV Act affect other maintenance cases?', 'The remedies coexist with Section 125 CrPC (Section 144 BNSS) and Section 24 HMA, but courts adjust overlapping amounts so the same period is not paid twice, following Rajnesh v. Neha. Earlier orders must be disclosed in each proceeding.'],
  ],
  'sources'      => [
    ['label' => 'Protection of Women from Domestic Violence Act, 2005 — official text (India Code)', 'url' => 'https://www.indiacode.nic.in/handle/123456789/2031'],
  ],
];
$BODY = <<<'HTML'
<h2>Where Section 23 sits in the scheme</h2>
<p>An application under Section 12 starts the case, but Section 12 proceedings take months even on the statutory timeline. Section 23(1) therefore lets the Magistrate pass "such interim order as he deems just and proper" at any stage — which the courts have consistently read as the power to grant, provisionally, every species of final relief the Act contains. The interim order holds the field until the main application is decided.</p>

<h2>The two limbs</h2>
<div class="compare">
<div class="col old"><h3>Section 23(1): interim, on notice</h3><p>The ordinary course. The respondent is served, both sides are heard summarily, and the Magistrate passes interim directions — most commonly interim monetary relief and a restraint on dispossession — pending final adjudication.</p></div>
<div class="arrow">→</div>
<div class="col new"><h3>Section 23(2): ex parte</h3><p>The urgent course. On the aggrieved person's affidavit (Form III of the Rules), disclosing that domestic violence is occurring or imminent, the Magistrate may grant relief under Sections 18 to 22 without prior notice to the respondent.</p></div>
</div>

<h2>What Magistrates look for</h2>
<div class="check">
<p><strong>A prima facie case.</strong> The application and affidavit must themselves disclose acts fitting the Section 3 definition — physical, verbal, emotional, sexual or economic abuse. Bald assertions invite refusal; dated, specific instances carry the day.</p>
<p><strong>Urgency proportionate to the relief.</strong> A restraint against violence or dispossession is granted readily ex parte; orders with heavier consequences — removing the respondent from the household under Section 19(1)(b), or substantial monetary directions — are usually reserved for the on-notice stage.</p>
<p><strong>The domestic relationship and shared household.</strong> The jurisdictional facts must appear: the parties lived, or have lived, together in a domestic relationship.</p>
</div>

<h2>After the ex parte order</h2>
<p>The order is served with the notice of the main application. The respondent may contest it at the next hearing, seek its modification or vacation, invoke Section 25 on changed circumstances, or appeal to the Sessions Court under Section 29 within thirty days. Because the proceedings are governed, by default, by the summary procedure of the CrPC (now the BNSS) with the flexibility Section 28(2) allows, the confirmation hearing is intended to be quick — the interim arrangement should not harden into a de facto final order through delay.</p>
<div class="note"><p>Breach has teeth: violating a protection order, interim or final, is itself a cognizable offence under Section 31 of the Act. A respondent who disregards an ex parte protection order risks prosecution in addition to the pending proceedings, so the safe course on being served is to appear and contest, never to ignore.</p></div>

<h2>Practical pointers</h2>
<p>For applicants: file the Form III affidavit with the Section 12 application, plead the latest incident with dates, and seek only the interim reliefs the urgency actually supports — overbroad prayers slow everything down. For respondents: appear at the first opportunity, place income documents on record early where monetary relief is claimed, and remember that the interim stage is not the trial — the fuller answer belongs in the reply to the main application.</p>
HTML;
include __DIR__ . '/post-layout.php';
