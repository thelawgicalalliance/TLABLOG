<?php
$P = [
  'slug'         => 'limited-notice-slp-supreme-court-practice.php',
  'title'        => 'Limited Notice in SLPs, Explained – Advocate Manish Jha',
  'meta'         => 'What limited notice means in a Supreme Court SLP: how the Court narrows the questions at admission, what each side should argue, and enlargement of scope.',
  'h1'           => 'Limited notice in special leave petitions: when the Supreme Court narrows the case at the door',
  'crumb'        => 'Supreme Court Practice',
  'kicker'       => 'Practice Explainer · 1 January 2027',
  'sub'          => 'Not every SLP that survives admission survives in full. A large share proceed on notice confined to one question — and the order sheet\'s wording controls everything that follows.',
  'date'         => '2027-01-01',
  'date_display' => '1 January 2027',
  'category'     => 'Procedure & Practice',
  'lead'         => '<p class="lead">When a special leave petition under Article 136 of the Constitution is listed for admission, the Supreme Court has more options than "dismiss" or "issue notice". A frequent middle course is <em>limited notice</em>: notice confined to a specified question — the quantum of sentence, the rate of interest, one of several reliefs, or a single legal issue — leaving the rest of the impugned judgment undisturbed. For petitioners, respondents and the courts below, the scope of that notice defines the litigation from that day forward. This explainer covers how limited notice works, what it forecloses, and the Court\'s power to enlarge it.</p>',
  'related'      => ['delhi-high-court.php' => 'Delhi High Court', 'criminal-law.php' => 'Criminal Law', 'civil-law.php' => 'Civil Law', 'bail-lawyer-in-delhi.php' => 'Bail Matters'],
  'faqs'         => [
    ['What does a limited-notice order look like?', 'The admission order itself states the confinement — for example, "Issue notice confined to the question of sentence" or "limited to the issue of interest". Everything outside the stated question stands impliedly declined at the threshold, and the respondent is called upon to answer only the notified issue.'],
    ['Can the petitioner argue the excluded points at the final hearing?', 'Ordinarily not. The final hearing proceeds within the boundary of the notice, and arguments beyond it are usually turned away. The discipline works both ways: the respondent, too, prepares and briefs the matter on the notified question alone.'],
    ['Can the Supreme Court later widen a limited notice?', 'Yes. Article 136 discretion is the Court\'s own, and a Bench hearing the matter can enlarge the notice if justice requires — typically by a specific order after hearing. But a party cannot assume enlargement; the prudent course is to seek it expressly, early, by an application explaining why the excluded issue is inseparable.'],
    ['Does dismissal of the excluded part operate as a merits affirmation?', 'The settled position is that a non-speaking refusal of special leave does not merge the High Court judgment into a Supreme Court decision or amount to approval of its reasoning; the High Court judgment continues to hold the field on those points. A limited notice leaves the untouched portions in the same position.'],
  ],
  'sources'      => [
    ['label' => 'Constitution of India, Article 136 — official text (India Code)', 'url' => 'https://www.indiacode.nic.in/handle/123456789/2263'],
    ['label' => 'Supreme Court Rules, 2013 — Supreme Court of India', 'url' => 'https://www.sci.gov.in/rules-2/'],
  ],
];
$BODY = <<<'HTML'
<h2>Why the Court limits notice</h2>
<p>Article 136 is discretionary at two levels: whether to interfere at all, and how much. A petition may disclose an arguable grievance on one facet — a sentence disproportionate to the conviction, an interest rate out of line, a single misapplied precedent — while the rest of the judgment below is unexceptionable. Limited notice lets the Court correct the part that needs correction without reopening everything, conserving judicial time and sparing the respondent a full re-litigation.</p>

<h2>Common patterns</h2>
<div class="tiles">
<div class="tile"><strong>Sentence only.</strong> In criminal SLPs, notice confined to the quantum or nature of sentence — leaving the conviction beyond challenge.</div>
<div class="tile"><strong>Quantum only.</strong> In compensation and commercial matters, notice on the computation, interest rate or one head of damages.</div>
<div class="tile"><strong>One question of law.</strong> Where several points were pressed below but only one merits examination.</div>
<div class="tile"><strong>One party or one relief.</strong> Notice qua one respondent, or one of several connected reliefs, with the rest dismissed.</div>
</div>

<h2>The consequences, stage by stage</h2>
<div class="flow">
<div class="fstep"><strong>At admission.</strong> The unnotified grounds stand refused. If the petitioner believes an excluded issue is inseparable from the notified one, the time to say so is immediately — by seeking clarification or enlargement, not by silence.</div>
<div class="fstep"><strong>Pleadings.</strong> Counter-affidavits are confined to the notified question. Respondents should resist the temptation to re-argue the whole case; it concedes relevance to excluded issues.</div>
<div class="fstep"><strong>Interim orders.</strong> Stay, if granted, is usually co-extensive with the notice — a stay "of the operation of the sentence" does not suspend the conviction's other consequences unless said.</div>
<div class="fstep"><strong>Final hearing.</strong> Leave, if granted, converts the SLP into an appeal on the notified question. The judgment disposes of that question; the rest of the High Court's decision stands untouched and operative.</div>
</div>

<h2>Strategic notes</h2>
<div class="check">
<p><strong>For petitioners:</strong> draft the SLP so the strongest question stands out — limited notice often follows the petition's own architecture. If notice comes limited, take an immediate decision on seeking enlargement; raising the excluded point years later at final hearing rarely works.</p>
<p><strong>For respondents:</strong> read the notice before the petition. Your brief, your evidence-culling and your costs all shrink to the notified issue. If the petitioner strays, the limited notice is your first and best objection.</p>
<p><strong>For execution and courts below:</strong> the unnotified parts of the decree or conviction attain finality and can be acted upon, subject only to any interim order. The order sheet's language — not the petition's prayers — governs.</p>
</div>
<div class="note"><p>A related practice is tagging: an SLP raising a question already pending is ordered to be heard with the lead matter. Tagging synchronises listing, but it is not a merits signal, and interim protection in the lead matter does not automatically extend to tagged cases — each order sheet speaks for itself.</p></div>
HTML;
include __DIR__ . '/post-layout.php';
