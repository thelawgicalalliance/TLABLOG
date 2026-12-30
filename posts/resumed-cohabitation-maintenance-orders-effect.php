<?php
$P = [
  'slug'         => 'resumed-cohabitation-maintenance-orders-effect.php',
  'title'        => 'Reconciliation and Maintenance Orders – Advocate Manish Jha',
  'meta'         => 'What happens to maintenance orders under Section 144 BNSS, the DV Act and HMA when spouses reconcile or resume cohabitation — cancellation, arrears, revival.',
  'h1'           => 'When the Parties Reconcile: The Effect of Resumed Cohabitation on Maintenance Orders',
  'crumb'        => 'Reconciliation & Maintenance',
  'kicker'       => 'Practice Explainer · 30 December 2026',
  'sub'          => 'Maintenance orders are built for separation. This explainer maps what each kind of order becomes when the parties come back together — and what survives if the reunion fails.',
  'date'         => '2026-12-30',
  'date_display' => '30 December 2026',
  'category'     => 'Matrimonial & Family',
  'lead'         => '<p class="lead">Matrimonial litigation does not always end in decree; sometimes it ends in a reunion. But a maintenance order does not dissolve by itself when the parties resume living together. Each statute has its own machinery — cancellation under Section 144(5) of the BNSS (the successor to Section 125(5) CrPC), alteration under Section 25 of the DV Act, and the natural expiry of Section 24 HMA orders with the proceeding. Knowing which orders need a formal burial, and which arrears survive, prevents both unpleasant surprises in execution and unnecessary contempt exposure.</p>',
  'related'      => ['matrimonial-lawyer-in-delhi.php' => 'Matrimonial Matters', 'domestic-violence.php' => 'Domestic Violence', '498-lawyer-in-delhi.php' => 'Section 498A / BNS 85', 'blog.php' => 'Legal Articles'],
  'faqs'         => [
    ['Does a Section 144 BNSS maintenance order lapse automatically on reconciliation?', 'No. Section 144(5) BNSS requires the Magistrate to cancel the order on proof that the parties are living together — but cancellation needs an application and an order; it is not automatic. Until cancelled, the order subsists on the record, though a husband proceeded against for the cohabitation period has the obvious answer that the wife was being maintained in the shared home.'],
    ['What happens to arrears that accrued before the reconciliation?', 'They are not wiped out by the reunion. Arrears already accrued remain recoverable unless the parties settle them or the court, on an alteration or cancellation application, deals with them expressly. A compromise recording that past claims are given up should say so in terms.'],
    ['If the reconciliation fails, does the old order revive?', 'A cancelled order does not spring back; the wife must apply afresh, though the earlier record remains relevant. This is why the careful course on reconciliation is often to keep the order in abeyance by consent or to record the settlement in the pending proceedings rather than to have the order cancelled outright at the first sign of peace.'],
    ['How are DV Act monetary and residence orders handled on reconciliation?', 'Section 25(2) of the DV Act lets the Magistrate alter, modify or revoke any order on proof of a change in circumstances — resumed cohabitation is the paradigm change. Protection and residence orders are usually revoked or recast on a joint application; monetary relief for the past period stands unless expressly settled.'],
  ],
  'sources'      => [
    ['label' => 'Bharatiya Nagarik Suraksha Sanhita, 2023 — India Code', 'url' => 'https://www.indiacode.nic.in/handle/123456789/20099'],
    ['label' => 'Protection of Women from Domestic Violence Act, 2005 — India Code', 'url' => 'https://www.indiacode.nic.in/handle/123456789/2031'],
    ['label' => 'Hindu Marriage Act, 1955 — India Code', 'url' => 'https://www.indiacode.nic.in/handle/123456789/1560'],
  ],
];
$BODY = <<<'HTML'
<h2>Order by order: what reconciliation does</h2>
<table class="law">
<tr><th>Order</th><th>Statutory handle</th><th>Effect of resumed cohabitation</th></tr>
<tr><td>Monthly maintenance under Section 144 BNSS / 125 CrPC</td><td>Section 144(5) BNSS — cancellation on proof of living together</td><td>Subsists until cancelled on application; accrued arrears survive unless settled</td></tr>
<tr><td>Interim maintenance in the same proceedings</td><td>Section 144(2) BNSS framework</td><td>Usually rendered infructuous; record the position by a joint statement</td></tr>
<tr><td>DV Act monetary relief, protection and residence orders</td><td>Section 25(2) DV Act — alteration or revocation on change of circumstances</td><td>Revoked or modified on application; past monetary relief stands unless expressly given up</td></tr>
<tr><td>Section 24 HMA pendente lite</td><td>Coterminous with the matrimonial proceeding</td><td>Ends when the petition is withdrawn or disposed of on reconciliation</td></tr>
<tr><td>HAMA Section 18 decree</td><td>Civil decree</td><td>Separate-residence maintenance presupposes separation; reconciliation founds an application to vary, and execution for the cohabitation period is resisted on that footing</td></tr>
</table>

<h2>The clean way to document a reunion</h2>
<div class="flow">
<div class="fstep"><strong>Joint statement in each pending matter.</strong> Every forum seized of a proceeding — Family Court, Magistrate under the DV Act, execution court — should receive a joint statement recording the reconciliation and the parties\' position on arrears.</div>
<div class="fstep"><strong>Express treatment of arrears.</strong> Say whether accrued amounts are paid, waived or deferred. Silence breeds the next round of litigation.</div>
<div class="fstep"><strong>Decide between cancellation and abeyance.</strong> Outright cancellation under Section 144(5) is clean but unforgiving if the reunion fails; keeping the application pending with the order in abeyance by consent preserves a safety net. Courts accommodate both, and the choice is strategic.</div>
<div class="fstep"><strong>Withdrawal with liberty.</strong> Where complaints and petitions are withdrawn as part of the reconciliation, seek liberty to revive or to file afresh on a fresh cause of action, so the withdrawal is not later pressed as a bar.</div>
</div>

<h2>Points that are frequently missed</h2>
<div class="check">
<p>Section 144(4) BNSS separately disentitles a wife living in adultery, refusing without sufficient reason to live with her husband, or living separately by mutual consent — reconciliation litigation often shades into these grounds, and the distinction matters: sub-section (4) goes to entitlement, sub-section (5) to cancellation on cohabitation.</p>
<p>A fresh breakdown after reconciliation is a fresh cause of action: subsequent cruelty or violence supports new proceedings notwithstanding earlier withdrawals, and the earlier conduct remains admissible as background.</p>
<p>Children\'s maintenance stands on its own feet: the parents\' reunion does not extinguish a child\'s accrued entitlements, and any settlement purporting to bargain them away is scrutinised closely.</p>
<p>In execution, the respondent bears the burden of proving cohabitation for the period in which he claims the order should not bite; rent agreements, school records and ration or utility records are the usual proof.</p>
</div>

<div class="note">
<p>This is a general explainer on the effect of reconciliation on maintenance orders, for information only. The right course depends on the orders actually in force; nothing here is legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
