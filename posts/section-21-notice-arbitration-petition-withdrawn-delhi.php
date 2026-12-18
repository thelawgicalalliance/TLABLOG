<?php
$P = [
  'slug'         => 'section-21-notice-arbitration-petition-withdrawn-delhi.php',
  'title'        => 'No Section 21 Notice, No Petition – Advocate Manish Jha',
  'meta'         => 'A Delhi High Court arbitration petition is withdrawn to first issue a Section 21 notice — a reminder that invocation precedes appointment under the 1996 Act.',
  'h1'           => 'Withdrawn to start again: the Section 21 notice that must come before a Section 11 petition',
  'crumb'        => 'Section 21 Invocation Notice',
  'kicker'       => 'Delhi High Court · 16 December 2026',
  'sub'          => 'When a petitioner sought leave to withdraw an arbitration petition with liberty to return after issuing a notice under Section 21, the Court granted it — a short order that marks a long-standing rule of arbitration practice.',
  'date'         => '2026-12-18',
  'date_display' => '18 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>Ramesh Suri v. TS Realtech Private Limited</em>, ARB.P. 1865/2026, decided on 16 December 2026, Justice Om Prakash Shukla of the High Court of Delhi allowed the petitioner to withdraw an arbitration petition with liberty to file afresh after issuing a notice under Section 21 of the Arbitration and Conciliation Act, 1996. The order is procedural and brief — and precisely because such orders recur, the rule behind them deserves a full statement: arbitral proceedings commence with the invocation notice, and a court petition for appointment filed without one is built on air.</p>',
  'related'      => ['business-corporate-law.php' => 'Commercial Law', 'legal-notice-replies.php' => 'Legal Notices', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['What does Section 21 of the Arbitration Act actually say?', 'That unless the parties agree otherwise, arbitral proceedings in respect of a dispute commence on the date the respondent receives a request for that dispute to be referred to arbitration. The notice fixes the commencement date — which in turn matters for limitation — and defines the disputes that are being referred.'],
    ['Why does a Section 11 petition need a prior Section 21 notice?', 'Because the court\'s power under Section 11 is premised on the appointment procedure having failed: a party must first call on the other side to arbitrate (and, where the clause prescribes one, to act on the agreed appointment mechanism), and only when thirty days pass or the mechanism fails does the cause of action for a court appointment arise. Without the notice, there is no refusal and nothing for the court to remedy.'],
    ['What happens if the respondent ignores the Section 21 notice?', 'Silence helps the claimant. Once the notice is received and the agreed procedure is not followed within thirty days, the petitioner can move the High Court (for domestic arbitrations seated in Delhi) under Section 11, and the referral court will examine little beyond the existence of the arbitration agreement. A respondent cannot stall arbitration by declining to answer.'],
    ['Is withdrawal with liberty better than risking dismissal?', 'Usually, yes. Seeking leave to withdraw with liberty — as the petitioner did here — preserves the ability to return after curing the defect. Fighting the objection and losing may cost months and invite arguments about the conduct of the petition, while the Section 21 notice itself can be issued the same week.'],
  ],
  'sources'      => [
    ['label' => 'Ramesh Suri v. TS Realtech Pvt. Ltd., ARB.P. 1865/2026 — Delhi High Court (official order PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/75216122026AA18652026_115146.pdf'],
    ['label' => 'Delhi High Court — judgments portal', 'url' => 'https://delhihighcourt.nic.in/web/judgement/fetch-data'],
  ],
];
$BODY = <<<'HTML'
<h2>What happened in court</h2>
<p>The petition came up before the roster judge on 16 December 2026. Counsel for the petitioner sought leave to withdraw it, with liberty to file afresh after issuing a notice under Section 21 of the 1996 Act. The Court granted leave, dismissed the petition as withdrawn, and disposed of the pending application. Nothing in the order discusses the underlying dispute — a realty matter, going by the parties — because nothing needed to be: without the invocation notice, the petition could not progress.</p>

<h2>The sequence the Act requires</h2>
<div class="flow">
<div class="fstep"><strong>Dispute arises.</strong> A claim surfaces under a contract containing an arbitration clause.</div>
<div class="fstep"><strong>Section 21 notice.</strong> The claimant serves a request that the dispute be referred to arbitration. Proceedings commence, and limitation stops running for the claims referred, on the date the respondent receives it.</div>
<div class="fstep"><strong>The clause&rsquo;s own machinery.</strong> If the agreement names an appointing authority or a method, that mechanism must be invoked and allowed its thirty days.</div>
<div class="fstep"><strong>Section 11 petition.</strong> Only when the other side fails to act does the petition for court appointment lie — in the High Court for domestic arbitrations, on a prima facie look at the existence of the agreement.</div>
</div>

<h2>Why the notice is more than a formality</h2>
<div class="tiles">
<div class="tile"><h4>It fixes commencement</h4><p>Section 21 sets the date arbitral proceedings begin — the date against which limitation for the claims is tested. A missing notice can cost a claim its life, not just a hearing date.</p></div>
<div class="tile"><h4>It defines the reference</h4><p>The disputes described in the notice frame what goes to the arbitrator. Claims never invoked can face objections later, so the notice should be drafted with the statement of claim in mind.</p></div>
<div class="tile"><h4>It creates the cause of action</h4><p>The failure to respond or appoint within thirty days of receipt is what entitles the claimant to the court&rsquo;s intervention. The petition pleads that failure; without a notice there is nothing to plead.</p></div>
<div class="tile"><h4>It disciplines both sides</h4><p>For respondents, the notice is the moment to raise objections to the clause or propose names. Ignoring it forfeits influence over who is appointed.</p></div>
</div>

<h2>Drafting the notice well</h2>
<p>A sound Section 21 notice identifies the contract and its arbitration clause; sets out each dispute and the amounts claimed, in heads that will match the eventual statement of claim; invokes the clause in terms and calls on the respondent to join in appointing the tribunal the clause describes; fixes the thirty-day window from receipt; and is served at the contractual address for notices, with proof of delivery preserved. Where the clause prescribes pre-arbitration steps — negotiation or mediation windows, as many modern clauses do — the notice should show those steps exhausted or explain why they are not applicable, because referral courts in Delhi have been enforcing tiered clauses according to their terms. The petitioner here loses little by starting again; the lesson is for everyone who has not yet filed.</p>
HTML;
include __DIR__ . '/post-layout.php';