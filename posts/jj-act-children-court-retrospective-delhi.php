<?php
$P = [
  'slug'         => 'jj-act-children-court-retrospective-delhi.php',
  'title'        => 'Children\'s Court Takes Over JJ Cases – Advocate Manish Jha',
  'meta'         => 'Delhi High Court answers a criminal reference: Section 86(4) JJ Act applies retrospectively, moving pending JJ Act trials from Magistrates to Children\'s Courts.',
  'h1'           => 'Who Tries Offences Against Children? A Reference Answered',
  'crumb'        => 'Criminal Law',
  'kicker'       => 'Delhi High Court · 23 November 2026',
  'sub'          => 'On a reference from a POCSO court, a Division Bench holds that the 2021 amendment to Section 86 of the JJ Act operates retrospectively — but general BNS offences with child victims do not automatically go to the Children\'s Court.',
  'date'         => '2026-12-09',
  'date_display' => '9 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">Which court tries offences under the Juvenile Justice (Care and Protection of Children) Act, 2015 — and does the answer change for cases already pending when Parliament rewrote the rule? In <em>Court on its Own Motion v. State Govt. of NCT of Delhi</em>, CRL.REF. 1/2026, pronounced on 23 November 2026, a Division Bench of the Delhi High Court (Justice Navin Chawla, who authored the judgment, and Justice Arun Bhardwaj) answered a reference made under Section 436 BNSS by a Special Judge (POCSO) at Saket. The holding: Section 86(4) of the JJ Act, inserted with effect from 1 September 2022, operates retrospectively, so JJ Act offences pending before Magistrates stand transferred to the Children\'s Court — but ordinary penal offences do not migrate there merely because the victim is a child.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'delhi-high-court.php' => 'Delhi High Court', 'child-custody.php' => 'Child Custody', 'bns-converter.php' => 'BNS Converter'],
  'faqs'         => [
    ['What does Section 86(4) of the JJ Act now provide?', 'Following the Juvenile Justice (Care and Protection of Children) Amendment Act, 2021, effective 1 September 2022, all offences under the JJ Act are triable exclusively by the Children\'s Court, irrespective of the sentence they carry. Before the amendment, trial forums varied with the gravity of the offence.'],
    ['Does the amendment apply to cases instituted before 1 September 2022?', 'Yes. The Division Bench held that Section 86(4) has retrospective effect, so JJ Act trials pending before a Judicial Magistrate under the unamended scheme stand transferred to the Children\'s Court. Forum provisions of this kind are procedural, and no accused has a vested right to a particular forum.'],
    ['If the victim of an ordinary offence is a child, must the Children\'s Court try it?', 'No. The second question in the reference was answered in the negative: general offences under the BNS/IPC are not exclusively triable by a Children\'s Court by force of Section 25 of the Commissions for Protection of Child Rights Act, 2005, unless some other statute specifically so provides.'],
    ['What is a criminal reference under Section 436 BNSS?', 'It is the mechanism, corresponding to Section 395 CrPC, by which a subordinate court that faces a substantial question of law — here, the validity and reach of a forum provision — refers the question to the High Court for an authoritative answer before proceeding.'],
  ],
  'sources'      => [ ['label' => 'Court on its Own Motion v. State Govt. of NCT of Delhi, CRL.REF. 1/2026 (Delhi High Court DB, 23 November 2026) — full text, Indian Kanoon', 'url' => 'https://indiankanoon.org/doc/172377135/'] ],
];
$BODY = <<<'HTML'
<h2>How the question reached the High Court</h2>
<p>The Additional Sessions Judge-06 (POCSO), South-East District, Saket — seized of Sessions Case 741/2025 arising from FIR 479/2021 of PS Lajpat Nagar — made a reference under Section 436 of the BNSS. Two questions were framed. First: does Section 86(4) of the JJ Act, which since 1 September 2022 makes every JJ Act offence exclusively triable by the Children\'s Court, apply retrospectively to prosecutions pending before Magistrates? Second: must general penal offences be tried by the Children\'s Court whenever the victim is a minor, given Section 25 of the Commissions for Protection of Child Rights Act, 2005?</p>

<h2>The answers</h2>
<div class="compare">
  <div class="col old"><strong>Question 1 — Yes.</strong><br>Section 86(4) is retrospective. Pending JJ Act trials before Judicial Magistrates under the unamended Act stand transferred to the Children\'s Court.</div>
  <div class="arrow">→</div>
  <div class="col new"><strong>Question 2 — No.</strong><br>General BNS/IPC offences with a child victim are not exclusively triable by the Children\'s Court under Section 25 CPCR Act, unless another statute so provides.</div>
</div>
<p>The Court heard an amicus curiae and examined the architecture of the JJ Act — including the definition of the Children\'s Court in Section 2(20) — alongside the CPCR Act. The reference was disposed of with a direction that a copy go to the referring court for the pending matters.</p>

<h2>What changes on the ground</h2>
<p>The first answer has immediate housekeeping consequences across Delhi\'s district courts. Offences under the JJ Act itself — the Act\'s penal provisions include, among others, cruelty to children in institutional care, employment of children for begging, and the sale of intoxicants to children — can no longer be tried by Magistrates even in old cases; pending files move to the designated Children\'s Court. Counsel with such matters should expect transfer orders rather than trial dates before the Magistrate, and should verify where their case now stands listed.</p>
<p>The second answer is a boundary stone. The Children\'s Court is a creature of statute with a defined docket: JJ Act offences, and offences that specific statutes (such as the POCSO Act, through its Special Courts, or the CPCR Act for designated child-rights offences) route to special forums. The mere fact that the victim of a theft, hurt or cheating case is a minor does not re-route the trial. That keeps the ordinary criminal courts\' jurisdiction intact and prevents the Children\'s Courts from being flooded with every case involving a young victim.</p>
<div class="check">
  <p><strong>Practice note:</strong> forum questions of this kind are jurisdictional — a trial conducted in the wrong court risks being set aside altogether. Where a pending JJ Act matter is still shown before a Magistrate, an application invoking this reference answer is the clean route; where a general-offence case has been sent to a Children\'s Court only because the victim is a child, the converse objection is now equally available.</p>
</div>
<div class="note">This is an informational report on a judgment of the Delhi High Court dated 23 November 2026, read from the full text available on Indian Kanoon. It is general legal information, not advice on any particular case.</div>
HTML;
include __DIR__ . '/post-layout.php';
