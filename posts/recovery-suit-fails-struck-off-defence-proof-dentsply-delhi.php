<?php
$P = [
  'slug'         => 'recovery-suit-fails-struck-off-defence-proof-dentsply-delhi.php',
  'title'        => 'No Defence Filed, Suit Still Fails – Advocate Manish Jha',
  'meta'         => 'Delhi High Court affirms dismissal of a Rs 40.8 lakh recovery suit despite the defence being struck off: unproved invoices, no delivery proof and a defective ledger sank the claim.',
  'h1'           => 'A Struck-Off Defence Is Not a Decree: Recovery Appeal Fails on the Plaintiff&rsquo;s Own Evidence',
  'crumb'        => 'Commercial: Proof in Recovery Suits',
  'kicker'       => 'Delhi High Court · 21 December 2026',
  'sub'          => 'In RFA(COMM) 389/2025, a Division Bench held that even where no written statement is filed and the defence is struck off, the plaintiff must still prove delivery and the account — photocopied invoices, a defective Section 65B certificate and bare ledger entries do not make a money decree.',
  'date'         => '2026-12-28',
  'date_display' => '28 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">Commercial plaintiffs often treat an absent defendant as a won case. A Division Bench of the High Court of Delhi (Justice Avneesh Jhingan and Justice Aditi Choudhary) has reiterated why that assumption fails. In an appeal under Section 13(1A) of the Commercial Courts Act, 2015 against the dismissal of a recovery suit for Rs. 40,82,905 — principal of Rs. 23,33,088 plus interest at 30% per annum — the supplier had every procedural advantage: the defendants&rsquo; application under Section 8 of the Arbitration Act was dismissed, no written statement was filed, and the defence was struck off. The suit still failed, and on 21 December 2026 the appeal failed with it, because the plaintiff&rsquo;s own evidence could not prove delivery of the goods or the correctness of its account.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'legal-notice-replies.php' => 'Legal Notices', 'delhi-high-court.php' => 'Delhi High Court Practice', 'banking-fraud.php' => 'Banking Fraud'],
  'faqs'         => [
    ['If the defendant files no written statement, is the suit decreed automatically?', 'No. Non-filing of a written statement is not an admission of the claim. Even with the defence struck off, the plaintiff must prove its case on its own evidence — here, the Bench held the authorities cited for treating silence as admission were distinguishable.'],
    ['What was wrong with the invoices?', 'Three of the sixteen invoices were unproved photocopies. For the remaining thirteen there was no proof of delivery at all — no purchase orders, no e-way bills, no airway bills, although the invoices themselves recited despatch by air.'],
    ['Why did the ledger fail as evidence?', 'The &ldquo;Ledger Account&rdquo; looked like an emailed communication rather than books of account, carried no debit or credit entries, and its Section 65B certificate did not identify who took the printout or from which computer. Under Section 34 of the Evidence Act, book entries alone cannot fasten liability — independent evidence of the transactions is required.'],
    ['What is the lesson for suppliers?', 'Build the delivery trail contemporaneously: purchase orders, signed delivery challans or POD receipts, e-way bills, GST returns matching the invoices, and a properly certified electronic ledger. In a commercial suit, the gaps cannot be patched in argument.'],
  ],
  'sources'      => [
    ['label' => 'Judgment, RFA(COMM) 389/2025 — High Court of Delhi (21 December 2026)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/77921122026RFAC3892025_170952.pdf'],
  ],
];
$BODY = <<<'HTML'
<h2>The suit and its collapse</h2>
<p>The plaintiff, a Delhi dental-equipment supplier, sued a partnership firm and its partners for goods supplied between September 2019 and May 2020, claiming Rs. 23,33,088 as unpaid principal and Rs. 17,49,816 as interest at 30% per annum. The defendants tried arbitration (the Section 8 application was dismissed), then filed no written statement, and their defence was struck off. The plaintiff led evidence through one witness, sixteen invoices and a ledger printout backed by a Section 65B certificate. The Commercial Court dismissed the suit; the Division Bench affirmed.</p>

<h2>Where the evidence failed</h2>
<div class="flow">
  <div class="fstep"><strong>Photocopied invoices.</strong> Three invoices were photocopies, never proved in original or by secondary-evidence foundation.</div>
  <div class="fstep"><strong>No delivery trail.</strong> For the other thirteen invoices there were no purchase orders, no proof of delivery and no e-way or airway bills — though the invoices recited air despatch. Sale means delivery; invoices alone show billing, not receipt.</div>
  <div class="fstep"><strong>A ledger that was not a ledger.</strong> The exhibited &ldquo;Ledger Account&rdquo; resembled an emailed communication, lacked debit and credit entries, and failed the basic form of books of account.</div>
  <div class="fstep"><strong>A defective 65B certificate.</strong> The certificate did not say who generated the printout or from which computer system — the foundational facts that make electronic records admissible.</div>
  <div class="fstep"><strong>Section 34 Evidence Act.</strong> Even properly kept books of account cannot, alone, fasten liability; independent evidence of the underlying transactions is indispensable. The plaintiff&rsquo;s witness compounded matters by admitting accounts had been cleared in June 2019.</div>
</div>

<h2>The principle, restated</h2>
<div class="compare">
  <div class="col old"><strong>The plaintiff&rsquo;s assumption</strong><br>Defence struck off + uncontested evidence = decree. Silence of the defendant proves the claim.</div>
  <div class="arrow">→</div>
  <div class="col new"><strong>The law</strong><br>The burden never shifts merely because the defendant is absent. The court must still be satisfied, on the plaintiff&rsquo;s evidence, that the goods were delivered and the account is true.</div>
</div>

<h2>A compliance checklist for recovery claims</h2>
<div class="check">
  <p><strong>Documents of the deal:</strong> purchase orders or written confirmations matching each invoice.</p>
  <p><strong>Documents of movement:</strong> delivery challans signed by the recipient, transporter receipts, e-way bills, airway bills — whatever the invoice recites, the record should contain.</p>
  <p><strong>Documents of account:</strong> a real ledger maintained in the ordinary course, GST and tax filings consistent with the claimed supplies, and a Section 65B certificate identifying the person, the computer and the process behind every electronic printout.</p>
  <p><strong>Documents of demand:</strong> invoices bearing agreed interest terms, a pre-suit demand notice, and the defendant&rsquo;s replies or acknowledgments, if any.</p>
</div>

<p>The judgment is also a quiet caution on claimed interest: a 30% per annum rate nearly doubled the claim, but interest rises or falls with the contract and the proof — neither of which survived here long enough to matter.</p>

<div class="note">This report is based on the judgment of the High Court of Delhi in Dentsply India Pvt Ltd v. Raya Impex &amp; Ors., RFA(COMM) 389/2025, pronounced on 21 December 2026. It is an informational case note, not legal advice, and does not relate to any matter handled by this chamber.</div>
HTML;
include __DIR__ . '/post-layout.php';
