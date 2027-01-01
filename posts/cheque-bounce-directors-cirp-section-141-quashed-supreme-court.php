<?php
$P = [
  'slug'         => 'cheque-bounce-directors-cirp-section-141-quashed-supreme-court.php',
  'title'        => 'Cheque Case Against Directors Fails: CIRP – Advocate Manish Jha',
  'meta'         => 'Supreme Court quashes a Section 138 NI Act complaint against directors: the offence completes when the demand period expires, and CIRP had already taken over the company.',
  'h1'           => 'When is a cheque-bounce offence "committed"? The Supreme Court\'s answer decides director liability',
  'crumb'        => 'Cheque Bounce',
  'kicker'       => 'Supreme Court · 14 December 2026',
  'sub'          => 'In Ravindra Banthia v. Sree Minerals, 2026 INSC 1352, the Court holds that directors stripped of control by insolvency before the statutory demand period expired cannot be prosecuted under Section 141.',
  'date'         => '2027-01-01',
  'date_display' => '1 January 2027',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>Ravindra Banthia &amp; Anr. v. M/s Sree Minerals</em>, 2026 INSC 1352, decided on 14 December 2026, a three-Judge Bench of the Supreme Court (Vikram Nath, Sandeep Mehta and A.K. Singh, JJ.) quashed a complaint under Section 138 of the Negotiable Instruments Act, 1881 against two directors of a company that had entered the corporate insolvency resolution process. The Court held that the Section 138 offence is constituted only when the drawer fails to pay within fifteen days of receiving the demand notice — and since management of the company had by then vested in the insolvency professional under Section 17 IBC, the directors were in no position to make the payment. The complaint against them could not survive.</p>',
  'related'      => ['business-corporate-law.php' => 'Business & Corporate Law', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters', 'legal-notice-replies.php' => 'Legal Notices', 'criminal-law.php' => 'Criminal Law'],
  'faqs'         => [
    ['When exactly is a Section 138 offence committed?', 'Not on dishonour. The offence is complete only when the drawer fails to pay the cheque amount within fifteen days of receiving the statutory demand notice. That timing matters for limitation, for territorial questions — and, as this case shows, for deciding who was "in charge of" the company when the offence was committed under Section 141.'],
    ['Does the IBC moratorium protect directors from cheque cases?', 'No. The Section 14 moratorium protects the corporate debtor, and the Supreme Court has held it does not by itself shield natural persons such as directors. What mattered here was different: Section 17 IBC vests management in the resolution professional, so the directors factually lost the control — including over bank accounts — needed to pay within the demand period.'],
    ['What must a complaint allege against a director?', 'Specific averments that the director was in charge of, and responsible to, the company for the conduct of its business at the time the offence was committed. Holding office, or being a non-signatory director, is not enough. The burden of pleading these ingredients lies on the complainant and cannot be outsourced to the accused.'],
    ['Did the company or the signatory escape liability?', 'The Court quashed the proceedings only as against the appellant directors. It did not decide the underlying debt, and the position of the signatory — and a cheque drawn on a personal account, which the Court noted would stand differently — was left untouched.'],
  ],
  'sources'      => [
    ['label' => 'Judgment (full text PDF), Ravindra Banthia & Anr. v. M/s Sree Minerals, 2026 INSC 1352 — Supreme Court of India, 14 December 2026', 'url' => 'https://www.verdictum.in/pdf_upload/2026/12/21/62639202617150377145judgement14-dec-2026watermark-1789836.pdf'],
    ['label' => 'Report — Verdictum, 21 December 2026', 'url' => 'https://www.verdictum.in/supreme-court/ravindra-banthia-v-sree-minerals-negotiable-instruments-act-directors-1628201'],
  ],
];
$BODY = <<<'HTML'
<h2>The timeline that decided the case</h2>
<div class="flow">
<div class="fstep"><strong>2017.</strong> A financing arrangement is secured by a post-dated cheque of Rs 25 lakh, signed by the company's Managing Director.</div>
<div class="fstep"><strong>December 2018.</strong> The NCLT admits the company into CIRP. An interim resolution professional takes over management under Section 17 IBC; the board's powers stand suspended.</div>
<div class="fstep"><strong>August 2019.</strong> The cheque is presented and dishonoured for insufficient funds. The demand notice follows; the copy sent to the appellant directors is returned unserved.</div>
<div class="fstep"><strong>The critical gap.</strong> The fifteen-day demand period — the moment the offence would be complete — expires roughly eight months after the directors lost control of the company and its accounts.</div>
</div>

<h2>What the Court held</h2>
<p>The Bench anchored the analysis in the structure of Section 138: dishonour alone does not constitute the offence; it is the failure to pay within fifteen days of receipt of the notice that completes it. Vicarious liability under Section 141 attaches to those in charge of and responsible for the company's business <em>at the time the offence was committed</em> — that is, at the expiry of the demand period, not at the date of the cheque or the dishonour.</p>
<p>By that date, the company was under CIRP. Management had vested in the resolution professional, and the directors could not have operated the accounts to make the payment, whatever their intent. The Court was careful to preserve the distinction: the Section 14 moratorium does not immunise directors from prosecution, but the Section 17 vesting of management bears directly on whether a director was "in charge" when the offence crystallised.</p>

<h2>The pleading failure</h2>
<p>The complaint also failed a more conventional test. It contained no specific averment that the appellants — non-signatory directors — were in charge of and responsible for the conduct of the company's business at the relevant time. The Karnataka High Court had refused to quash, drawing an adverse inference from the directors' failure to produce the company's constitutional documents. The Supreme Court rejected that approach: the burden of pleading Section 141's ingredients rests on the complainant, and no adverse inference could be drawn from silence, particularly where the demand notice was never validly served on the appellants. Continuing the proceedings, the Court said, would amount to an abuse of the process of law, and it quashed them as against the appellants.</p>

<div class="note"><p>The Court flagged one caveat for future cases: the position would differ if the cheque had been drawn on the director's own account — there the drawer's personal liability under Section 138 operates directly, without the Section 141 superstructure.</p></div>

<h2>Practical significance</h2>
<div class="check">
<p><strong>For complainants:</strong> plead the Section 141 ingredients specifically, verify who controlled the company at the expiry of the demand period, and serve every proposed accused with the statutory notice properly.</p>
<p><strong>For directors of stressed companies:</strong> the date of CIRP admission relative to the demand-period expiry is now a first-order defence. Preserve the NCLT record and the IRP's takeover documents.</p>
<p><strong>For lenders holding post-dated cheques:</strong> present early. A cheque presented after insolvency intervenes may leave only the corporate debtor — shielded by the moratorium — and a signatory, as viable accused.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
