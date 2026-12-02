<?php
$P = [
  'slug'         => 'software-piracy-suit-jurisdiction-section-62-copyright-delhi.php',
  'title'        => 'Software Piracy Suit Stays in Delhi – Advocate Manish Jha',
  'meta'         => 'Delhi High Court rejects a plea to return a software piracy plaint to Hyderabad: Section 62 Copyright Act lets the owner sue where its Indian subsidiary has its sole office.',
  'h1'           => '&ldquo;Subject to Hyderabad Jurisdiction&rdquo; Could Not Move the Case: Copyright Suits and Section 62',
  'crumb'        => 'Copyright Jurisdiction',
  'kicker'       => 'Delhi High Court · 30 November 2026',
  'sub'          => 'Justice Vikas Mahajan dismisses an Order VII Rule 10 application in Bentley Systems&rsquo; piracy suit against Pennar Industries, applying Sanjay Dalia and Ultra Home: the plaintiff&rsquo;s sole Indian office is in Delhi, and that is where it may sue.',
  'date'         => '2026-12-02',
  'date_display' => '2 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>Bentley Systems Inc. &amp; Anr. v. Pennar Industries Ltd. &amp; Anr.</em> (CS(COMM) 474/2025, decided 30 November 2026), the Delhi High Court dismissed the defendants&rsquo; application under Order VII Rule 10 CPC for return of the plaint in a software-piracy suit. The defendants, based in Hyderabad, argued that the alleged infringement &mdash; detected through the plaintiffs&rsquo; &ldquo;phone home&rdquo; technology down to MAC addresses and 396 infringement hits &mdash; occurred in Hyderabad, and that work orders stamped &ldquo;SUBJECT TO HYDERABAD JURISDICTION&rdquo; sealed the question. The Court held otherwise: Section 62(2) of the Copyright Act lets the copyright owner sue where it carries on business, and the Indian subsidiary&rsquo;s sole office is in New Delhi.</p>',
  'related'      => ['business-corporate-law.php' => 'Business &amp; Corporate', 'cyber-law.php' => 'Cyber Law', 'delhi-high-court.php' => 'Delhi High Court', 'legal-notice-replies.php' => 'Legal Notices'],
  'faqs'         => [
    ['What is "phone home" detection?', 'Security code built into the software that records usage details of the host computer and transmits them to the owner&rsquo;s servers, which cross-check whether the licence key is genuine. Each unauthorised use is logged as an "infringement hit". Bentley pleaded that this system revealed continuing use of unlicensed Plaxis 2D, Plaxis 3D, RAM Connection and STAAD.Pro at the defendants&rsquo; Hyderabad systems.'],
    ['Why did the Hyderabad-jurisdiction clause not apply?', 'The clause appeared in work orders for software the defendants had legitimately purchased. The suit, however, concerned copyright infringement by use of software outside any licence — a statutory cause of action, not a contractual one. The question was decided on Section 62 of the Copyright Act and the Sanjay Dalia line of authority, not on the ouster clause printed on purchase documents.'],
    ['How does Section 62(2) change ordinary jurisdiction rules?', 'Section 20 CPC generally sends a plaintiff to the defendant&rsquo;s location or the place of the cause of action. Section 62(2) of the Copyright Act adds a plaintiff-friendly forum: the district where the owner "carries on business". Per Ultra Home Construction (Delhi, 2016), where the plaintiff has only a principal office and no branch at the cause-of-action site, it may sue where that principal office is.'],
    ['What tipped the factual question?', 'Bentley&rsquo;s Indian subsidiary — a wholly-owned marketing arm and plaintiff no. 2 — has its registered and sole office in New Delhi, proved by the MCA record and, strikingly, by the defendants&rsquo; own credit note, which displayed the Delhi address. There was no Bentley office in Hyderabad. The suit therefore stays in Delhi.'],
  ],
  'sources'      => [
    ['label' => 'Bentley Systems Inc. v. Pennar Industries Ltd., CS(COMM) 474/2025 (Delhi High Court, 30 November 2026) — judgment text', 'url' => 'https://indiankanoon.org/doc/157490565/'],
  ],
];
$BODY = <<<'HTML'
<h2>The suit and the application</h2>
<p>Bentley Systems, the Delaware-based infrastructure-software maker, and its wholly-owned Indian subsidiary sued Pennar Industries for permanent injunction and relief against the use of pirated versions of their engineering software. Pennar moved under Order VII Rule 10 CPC: the parties&rsquo; commercial relationship, it said, was governed by work orders expressly &ldquo;SUBJECT TO HYDERABAD JURISDICTION&rdquo;; the alleged deployment of pirated software &mdash; traced by the plaintiffs&rsquo; own infringement report to Hyderabad MAC addresses, user e-mails and the techpennar.com domain &mdash; happened in Hyderabad; and a Delhi sales office, website and social-media presence could not manufacture jurisdiction here.</p>

<h2>Two regimes, one suit</h2>
<div class="compare">
  <div class="col old"><strong>Contract claims</strong><br>Where parties have agreed on an exclusive forum for disputes under their purchase documents, that clause governs claims arising from those contracts.</div>
  <div class="arrow">&#8646;</div>
  <div class="col new"><strong>Statutory infringement claims</strong><br>Copyright infringement by unlicensed use is a cause of action under the Copyright Act; Section 62(2) gives the owner the additional forum of the district where it carries on business.</div>
</div>
<p>The suit was of the second kind: the plaintiffs&rsquo; grievance concerned software for which no licence had been taken at all. The forum question therefore ran through <em>IPRS v. Sanjay Dalia</em> (SC, 2015) and <em>Ultra Home Construction v. Purushottam Kumar Chaubey</em> (Delhi DB, 2016), which map four situations balancing the plaintiff&rsquo;s statutory forum against abuse of it.</p>

<h2>The first Ultra Home situation</h2>
<p>Sanjay Dalia curbs one mischief: a plaintiff with a head office in one city cannot ignore its own branch at the place where the cause of action arose and drag the defendant to the head-office forum. But where the plaintiff has <em>no</em> office at the cause-of-action site, the principal office forum remains open. That was this case: plaintiff no. 1 is American with no Delhi office; plaintiff no. 2&rsquo;s registered and sole office is in New Delhi, with no subordinate office in Hyderabad. The MCA printout proved it, and the defendants&rsquo; own credit note &mdash; bearing the Delhi address &mdash; &ldquo;fortified&rdquo; it. The plaintiffs, the Court held, &ldquo;cannot be compelled to travel to the place where the defendants reside&rdquo;; they are within their statutory right under Section 62(2).</p>

<h2>Practice pointers</h2>
<div class="check">
  <p>Jurisdiction clauses on invoices and work orders travel only as far as the contract they belong to; they do not capture statutory IP claims about products never licensed.</p>
  <p>For IP owners structuring Indian operations: the location of the subsidiary&rsquo;s registered office is a forum decision — a sole office fixes where Section 62 suits can be anchored.</p>
  <p>For defendants: an Order VII Rule 10 application must engage with the Ultra Home matrix; arguing only the place of infringement concedes half the board.</p>
</div>

<div class="note">The judgment decides territorial jurisdiction only; the infringement claim itself remains to be tried. This report is general information based on the published judgment, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';
