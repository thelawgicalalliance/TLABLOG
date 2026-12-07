<?php
$P = [
  'slug'         => 'deleted-arbitration-clause-section-11-refused-bombay.php',
  'title'        => 'A Deleted Arbitration Clause Stays Deleted – Advocate Manish Jha',
  'meta'         => 'Bombay High Court refuses to appoint an arbitrator where special conditions deleted the GCC arbitration clause and conciliation rules could not revive it.',
  'h1'           => 'No Clause, No Arbitrator: When Special Conditions Delete the GCC\'s Arbitration Machinery',
  'crumb'        => 'Commercial — Arbitration',
  'kicker'       => 'Bombay High Court · 5 December 2026',
  'sub'          => 'In S.P. Construction v. Indian Oil Corporation, a Section 11 application failed because the parties\' special terms had deleted the arbitration clause — and a conciliation scheme is not an agreement to arbitrate.',
  'date'         => '2026-12-07',
  'date_display' => '7 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">Public-sector contracts increasingly delete the arbitration clause of their own general conditions, leaving contractors with conciliation schemes and, failing those, the civil court. Can a contractor nonetheless obtain an arbitrator under Section 11? The Bombay High Court\'s judgment of 5 December 2026 in <em>S.P. Construction v. Indian Oil Corporation Limited</em>, Comm. Arbitration Application No. 408 of 2026, answers no: where the special terms and conditions expressly deleted the GCC\'s arbitration machinery, neither the conciliation rules nor the respondent\'s failure to appoint an arbitrator can conjure an arbitration agreement into existence.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate', 'legal-notice-replies.php' => 'Legal Notices', 'delhi-high-court.php' => 'Delhi High Court', 'civil-law.php' => 'Civil Law'],
  'faqs'         => [
    ['What was the dispute about?', 'The contractor claimed about Rs. 1.9 crore deducted from its bills on the allegation that it had not supplied and mixed the required quantity of murrum with graded stone filling under two work orders. The merits — including the voluntariness of a No Claim Certificate — were expressly left undecided; the application failed purely on the absence of an arbitration agreement.'],
    ['Why did the conciliation rules not amount to an arbitration agreement?', 'Because conciliation and arbitration are distinct processes. The special terms retained only conciliation under the corporation\'s Conciliation Rules, and the clause permitting parties to "proceed for arbitration" after failed conciliation operates only where an arbitration agreement otherwise exists; it does not itself create one. Section 7 of the Act requires an agreement to submit disputes to arbitration, which the deletion had removed.'],
    ['Does a respondent\'s failure to appoint an arbitrator within 30 days help?', 'No. That failure triggers the court\'s power under Section 11 only where an arbitration agreement exists. Silence or refusal cannot create an agreement; it merely completes the cause of action when one is already in place.'],
    ['What remedies survive for the contractor?', 'The judgment preserves them expressly: the claims about the deductions, joint measurements and the No Claim Certificate were not decided, and the applicant remains free to pursue any other available remedy — ordinarily a civil or commercial suit — subject to the respondent\'s defences, including limitation.'],
  ],
  'sources'      => [ ['label' => 'S.P. Construction v. Indian Oil Corporation Ltd., Comm. Arb. Application No. 408/2026, Bombay High Court, 5 December 2026 — Indian Kanoon', 'url' => 'https://indiankanoon.org/doc/6104039/'] ],
];
$BODY = <<<'HTML'
<h2>The contractual architecture</h2>
<p>The work orders incorporated the corporation\'s General Conditions of Contract, whose Clause 9.0 contained a full arbitration mechanism — a sole arbitrator drawn from a panel nominated by the owner. But the Special Terms and Conditions, which prevailed in case of conflict, provided in Clause 32.1(e) that the entire arbitration and alternative dispute resolution machinery of the GCC stood deleted, retaining in Clause 32.2 only conciliation under the corporation\'s Conciliation Rules, 2014. When deductions of Rs. 1,89,62,688 were made from its bills, the contractor invoked arbitration; the corporation replied that no arbitration clause survived.</p>

<h2>The applicant\'s reconstruction — and why it failed</h2>
<p>Before Justice Amit Borkar, the contractor argued that deleting the GCC\'s appointment procedure did not extinguish the parties\' underlying consensus to arbitrate, which could be worked through the Conciliation Rules — whose Clause 6(h) contemplates parties proceeding to arbitration where conciliation fails — and relied on the Supreme Court\'s decision in <em>Hindustan Construction Co. v. Bihar Rajya Pul Nirman Nigam</em>. The Court distinguished that authority precisely: it concerns removal of an invalid appointment procedure where the agreement to arbitrate itself survives. Here the main arbitration clause had been deleted wholesale. The Conciliation Rules "only permit the parties to proceed for arbitration in accordance with an agreement which is in existence between them"; they do not direct every failed conciliation into arbitration.</p>
<div class="compare">
  <div class="col old">
    <h3>Procedure defect</h3>
    <p>Appointment mechanism invalid or unworkable — the agreement to arbitrate survives, and the court can cure the procedure.</p>
  </div>
  <div class="arrow">&rarr;</div>
  <div class="col new">
    <h3>Clause deleted</h3>
    <p>Special conditions strike out the arbitration machinery itself — no Section 7 agreement remains, and Section 11 cannot supply one.</p>
  </div>
</div>

<h2>The ancillary arguments</h2>
<p>Two further contentions were addressed. An exclusive-jurisdiction clause in favour of Mumbai courts, the Court held, identifies the forum for permissible proceedings; it says nothing about arbitrating disputes. And the corporation\'s failure to appoint an arbitrator within thirty days of the invocation notice could matter only after an arbitration agreement is established — a failure to appoint cannot create an agreement where none exists. Exchanged correspondence showing the parties\' differing readings of the special conditions equally did not amount to a fresh agreement to arbitrate.</p>

<h2>A door closed, others left open</h2>
<p>The Court was at pains to confine its findings: nothing decided touches the legality of the deductions, the voluntariness of the No Claim Certificate of May 2024, or the amounts payable; the contractor may pursue other remedies before the competent forum, subject to all defences including limitation. The application was nonetheless dismissed — a reminder that in tendered contracts, the special conditions govern, and a contractor\'s dispute-resolution rights are fixed at the moment of signing.</p>
<div class="check">
  <p><strong>Practice note:</strong> before invoking arbitration under a public-sector contract, map the dispute-resolution clauses across every layer — GCC, special conditions, work orders — and identify which prevails. Where the arbitration clause is deleted, consider conciliation promptly and guard limitation for a suit in parallel; months spent on a doomed Section 11 application are not excluded from limitation for the money claim.</p>
</div>

<div class="note">This is an informational report on a judgment of the Bombay High Court dated 5 December 2026. It is general legal information, not advice on any particular case.</div>
HTML;
include __DIR__ . '/post-layout.php';
