<?php
$P = [
  'slug'         => 'hotel-room-tv-music-licence-iprs-supreme-court.php',
  'title'        => 'Hotel Room TVs Need a Music Licence – Advocate Manish Jha',
  'meta'         => 'Supreme Court upholds an injunction against a hotel offering cable TV in guest rooms without an IPRS licence: guests are not subscribers, hotels are not homes.',
  'h1'           => 'Cable in 46 guest rooms: why the hotel could not hide behind its cable operator\'s subscription',
  'crumb'        => 'Hotel TV Copyright',
  'kicker'       => 'Supreme Court · 16 December 2026',
  'sub'          => 'The cable operator held no licence from the copyright society, the broadcaster\'s licence expressly excluded hotels, and the Copyright Act treats commercial establishments differently from homes — the interim injunction stood, with the trial to finish within a year.',
  'date'         => '2026-12-18',
  'date_display' => '18 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <em>Hotel Appolo &amp; Tours Pvt. Ltd. v. The Indian Performing Right Society Ltd.</em>, Civil Appeal No. 15973 of 2026 (arising out of SLP (C) No. 28489 of 2026), 2026 INSC 1368, decided on 16 December 2026, a Bench of Justices K.V. Viswanathan and Arun Palli dismissed a hotel\'s challenge to an interim injunction restraining it from communicating IPRS-administered musical works to the public through cable-connected televisions in its guest rooms without a licence. The judgment is interim in form but consequential in substance for every hotel, restaurant and commercial establishment that relays broadcast content to customers.</p>',
  'related'      => ['business-corporate-law.php' => 'Commercial Law', 'legal-notice-replies.php' => 'Legal Notices', 'cyber-law.php' => 'Cyber Law'],
  'faqs'         => [
    ['Why is playing cable TV in hotel rooms a copyright issue at all?', 'Because providing television to guests is a communication of the underlying literary and musical works to the public. IPRS, a copyright society registered under Section 33(3) of the Copyright Act, administers the public performance and communication rights in its members\' works; commercial communication of those works requires a licence under Section 30, enforceable by injunction under Section 51(a)(i).'],
    ['The hotel paid its cable operator — why was that not enough?', 'Two gaps. The cable operator, it emerged, held no licence from IPRS at all, a point the hotel conceded after the society\'s counter-affidavit. And the broadcaster\'s own licence expressly excluded communication to the public at hotels, including in hotel rooms — so there was no upstream authorisation for the hotel to inherit.'],
    ['Are hotel guests not just viewers like anyone at home?', 'The Court held not. Under Section 2(i) of the Cable Television Networks (Regulation) Act, a subscriber receives the signal without passing it on to others; a hotel that relays the signal to its guest rooms is doing exactly what a subscriber does not. And Section 52(1)(k) of the Copyright Act, which exempts certain communications in residential premises, treats hotels differently: television as an in-room amenity adds commercial value, which the Court described as commercial exploitation.'],
    ['Is the question finally settled?', 'The ruling upholds an interim injunction and expressly leaves all questions open for trial, which the trial court has been requested to complete within one year. The Court declined to rule on the broader distribution-chain questions, and invited industry stakeholders — including hotel federations, the broadcaster and the cable operators — to seek impleadment before the trial court. The money the hotel had deposited, Rs 12 lakh with interest, goes to the trial court in fixed deposit.'],
  ],
  'sources'      => [
    ['label' => 'Hotel Appolo & Tours Pvt. Ltd. v. IPRS, 2026 INSC 1368 — Supreme Court of India (judgments portal)', 'url' => 'https://www.sci.gov.in/judgements-case-no/'],
    ['label' => 'Full text — Hotel Appolo & Tours Pvt. Ltd. v. IPRS (AdvocateKhoj judgment library)', 'url' => 'https://www.advocatekhoj.com/library/judgments/index.php?go=2026/december/hotel-appolo-tours-pvt-ltd-vs-the-indian-performing-right-society-ltd-51'],
  ],
];
$BODY = <<<'HTML'
<h2>How the dispute arose</h2>
<p>The appellant runs a 46-room hotel in Siliguri, each room fitted with a cable-connected television. In 2017, IPRS demanded a licence fee for the communication of its repertoire. The hotel moved first, suing for a declaration that it owed nothing; the society answered with its own suit for a permanent injunction under Section 51(a)(i) of the Copyright Act. The trial court refused IPRS an interim injunction in 2024; the High Court reversed, finding commercial exploitation; and the hotel carried the matter to the Supreme Court by special leave.</p>

<h2>The hotel's defence, and where it failed</h2>
<div class="compare">
<div class="col old"><h4>The defence</h4><p>We merely receive a licensed signal: the cable operator holds the licence, we pay our subscription, and our guests watch what any subscriber watches.</p></div>
<div class="arrow">→</div>
<div class="col new"><h4>The record</h4><p>The cable operator had no IPRS licence — conceded after the counter-affidavit. The broadcaster&rsquo;s licence expressly carved out hotels, including hotel rooms. There was nothing upstream to pass down.</p></div>
</div>
<p>With the factual foundation gone, the statutory architecture took over. A &ldquo;subscriber&rdquo; under the Cable Television Networks (Regulation) Act receives a signal without retransmitting it; a hotel wiring the signal into its inventory of rooms is passing it to others. And the Copyright Act&rsquo;s own exemption scheme — Section 52(1)(k) — distinguishes residential premises from commercial establishments, which told against the hotel: in-room television is an amenity sold with the room, and the Court was content to call that commercial exploitation at the interim stage.</p>

<h2>What the Court carefully did not decide</h2>
<div class="note">
<p>The Bench declined to pronounce on the larger questions about licensing across the broadcast distribution chain and left the correctness of the competing lines of authority to the trial. Every observation was made provisional; the trial court was requested to decide the society&rsquo;s suit within a year; and stakeholders across the industry — hotel and restaurant associations, the broadcaster, the multi-system and local cable operators — were given liberty to seek impleadment. The judgment thus sets up a comprehensive trial rather than pre-empting it.</p>
</div>

<h2>What establishments should take from it</h2>
<p>First, a subscription is not a licence. The paper that matters is the chain of authorisation from the copyright society (or the rights holder) down to the establishment, and the establishment bears the risk of a gap anywhere above it. Second, exclusions matter: broadcaster and operator licences routinely carve out hotels, gyms, restaurants and public venues, and the carve-out defeats the defence even where everyone upstream is otherwise licensed. Third, the interim stage is decisive in practice — an injunction against in-room entertainment is commercially intolerable for a hotel, which is why the deposit-and-trial arrangement ordered here, with Rs 12 lakh secured in fixed deposit, is the realistic template for parties caught mid-dispute. Establishments in Delhi and elsewhere relaying music or broadcast content to customers should audit their licences now, before a demand letter arrives.</p>
HTML;
include __DIR__ . '/post-layout.php';