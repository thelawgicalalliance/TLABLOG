<?php
$P = [
  'slug'         => 'proving-msme-delayed-payment-claim-evidence.php',
  'title'        => 'Proving an MSME Delayed-Payment Claim – Advocate Manish Jha',
  'meta'         => 'The documents that win a Section 18 MSMED reference: Udyam proof, purchase orders, invoices, delivery acceptance, ledgers and the interest computation.',
  'h1'           => 'The evidence that wins a delayed-payment claim before the Facilitation Council',
  'crumb'        => 'MSME Recovery',
  'kicker'       => 'Practice Explainer · 2 January 2027',
  'sub'          => 'MSEFC proceedings are summary in character, so the paper-trail decides. A working checklist of what to assemble before filing a Samadhaan reference — and the gaps buyers most often exploit.',
  'date'         => '2027-01-02',
  'date_display' => '2 January 2027',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">A reference under Section 18 of the Micro, Small and Medium Enterprises Development Act, 2006 is not a civil suit: there is no elaborate discovery, evidence is largely documentary, and the Facilitation Council moves — first through conciliation, then arbitration — on the strength of the record the supplier files. Claims with complete paper trails settle early or end in awards; claims filed on a ledger printout and hope are where buyers\' objections flourish. This explainer sets out the documents that matter, why each one matters, and how to compute the statutory interest that is the Act\'s real leverage.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'legal-notice-replies.php' => 'Legal Notices', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters', 'blog.php' => 'All Articles'],
  'faqs'         => [
    ['Is Udyam registration enough to prove supplier status?', 'It is the starting point, not the whole proof. The certificate should be on record along with material showing the enterprise\'s classification at the time of the supplies in question. Where registration was obtained after the supplies, the buyer will contest coverage — a contested question on which courts have ruled in different fact situations — so the safest course is registration before supply, and full disclosure of dates either way.'],
    ['What establishes the "appointed day" from which interest runs?', 'Proof of delivery and of acceptance or deemed acceptance. If the buyer raised no written objection within fifteen days of delivery of goods or rendering of services, acceptance is deemed. Interest under Section 16 then runs from the agreed credit date (which the statute caps at forty-five days from acceptance or deemed acceptance) or, absent an agreement, from the expiry of fifteen days from acceptance.'],
    ['How is the statutory interest computed?', 'Under Section 16, compound interest with monthly rests at three times the bank rate notified by the Reserve Bank of India, from the appointed day or the agreed date. A month-wise computation sheet filed with the claim — principal, due date, rate, monthly compounding — makes the award\'s arithmetic verifiable, and Section 24 gives Sections 15 to 23 overriding effect over anything inconsistent in any other law.'],
    ['Does an arbitration clause in the contract defeat the reference?', 'The reference survives. The statutory mechanism under Section 18 operates notwithstanding contrary agreements, and if conciliation fails the Council itself arbitrates or refers the dispute to an institution. The buyer\'s remedy against an award is a challenge subject to the seventy-five per cent pre-deposit under Section 19.'],
  ],
  'sources'      => [
    ['label' => 'Micro, Small and Medium Enterprises Development Act, 2006 — official text (India Code)', 'url' => 'https://www.indiacode.nic.in/handle/123456789/2013'],
    ['label' => 'MSME Samadhaan — delayed payment monitoring portal (Ministry of MSME)', 'url' => 'https://samadhaan.msme.gov.in/'],
  ],
];
$BODY = <<<'HTML'
<h2>Why the record decides</h2>
<p>The Council's process has two stages: conciliation (Section 18(2)) and, failing settlement, arbitration (Section 18(3)) to which the Arbitration and Conciliation Act, 1996 applies as if under an arbitration agreement. At both stages the supplier's credibility is its file. Buyers defending references rarely dispute that goods moved; they dispute quality belatedly, deny acceptance, re-characterise the supplier, or attack the interest arithmetic. Each of those defences is answered by a document the supplier either kept or did not.</p>

<h2>The checklist</h2>
<div class="tiles">
<div class="tile"><h3>1. Status documents</h3><p>Udyam registration certificate; classification details for the period of supply. They anchor jurisdiction: only a supplier that was a micro or small enterprise for the supplies in question gets the Chapter V machinery.</p></div>
<div class="tile"><h3>2. The contract trail</h3><p>Purchase orders, work orders, rate contracts, email confirmations. These fix what was ordered, at what price, and on what credit terms — remembering that no agreement can stretch payment beyond forty-five days from acceptance.</p></div>
<div class="tile"><h3>3. Performance proof</h3><p>Invoices bearing PO references; delivery challans signed by the buyer's receiving staff; e-way bills, lorry receipts or courier PODs; for services, completion reports or time-sheets acknowledged by the buyer.</p></div>
<div class="tile"><h3>4. Acceptance or silence</h3><p>Any buyer communication within fifteen days of delivery objecting in writing — or its absence. Silence for fifteen days converts delivery into deemed acceptance, and late-blooming quality complaints lose their sting.</p></div>
<div class="tile"><h3>5. The money trail</h3><p>Ledger of the buyer's account, part-payment entries with dates (part-payments matter: they are appropriated and they evidence acknowledgment), bank statements, TDS certificates and GST returns showing the buyer reported the very invoices it now disputes.</p></div>
<div class="tile"><h3>6. The computation</h3><p>A month-wise interest sheet under Section 16 — principal, appointed day, bank rate notified by RBI, three-times multiplier, monthly compounding — carried to the filing date and updated at the award stage.</p></div>
</div>

<h2>Common gaps, and what they cost</h2>
<div class="check">
<p><strong>Unsigned challans.</strong> Delivery becomes deniable, and with it the appointed day. If receiving staff will not sign, contemporaneous emails or transporter PODs fill the gap.</p>
<p><strong>Invoices without PO linkage.</strong> Buyers argue the supplies were under a different, disputed arrangement. Cross-reference every invoice to its order.</p>
<p><strong>Round-figure claims.</strong> A claim that does not reconcile with the ledger invites the Council to treat the whole file as loose. Reconcile first, claim second.</p>
<p><strong>Ignoring the buyer's set-off story.</strong> If debit notes or quality claims exist, address them in the statement of claim with the fifteen-day timeline, rather than leaving the Council to hear them first from the buyer.</p>
</div>

<h2>Filing mechanics</h2>
<p>References are filed online on the MSME Samadhaan portal with the supporting documents uploaded; the matter then lands before the Facilitation Council having jurisdiction where the supplier is located. The application itself is brief — the annexures are the case. File the Udyam certificate, the contract trail, invoice set, delivery proof, ledger and interest computation as separate, indexed annexures, and keep originals ready for the arbitration stage.</p>

<div class="note"><p>This article states the general statutory scheme for awareness; it is not advice on any particular claim. Contested questions — registration obtained mid-relationship, works contracts, quality disputes raised in time — turn on their own facts and the current state of the case law, and deserve specific consideration before filing.</p></div>
HTML;
include __DIR__ . '/post-layout.php';
