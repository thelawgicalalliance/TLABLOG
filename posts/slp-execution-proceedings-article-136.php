<?php
$P = [
  'slug'         => 'slp-execution-proceedings-article-136.php',
  'title'        => 'SLPs in Execution Proceedings – Advocate Manish Jha',
  'meta'         => 'Taking execution-stage orders to the Supreme Court under Article 136: when SLPs are entertained, the executing-court discipline, and the alternatives below.',
  'h1'           => 'Article 136 at the Execution Stage: When Execution Orders Reach the Supreme Court',
  'crumb'        => 'SLP in Execution',
  'kicker'       => 'Practice Explainer · 30 December 2026',
  'sub'          => 'Execution is meant to be the end of litigation, yet execution orders generate their own appellate careers. A map of which execution-stage orders can credibly be carried to the Supreme Court — and which cannot.',
  'date'         => '2026-12-30',
  'date_display' => '30 December 2026',
  'category'     => 'Procedure & Practice',
  'lead'         => '<p class="lead">The Supreme Court\'s jurisdiction under Article 136 of the Constitution extends to "any judgment, decree, determination, sentence or order in any cause or matter" — which includes orders passed in execution. But the Court\'s approach at this stage is coloured by one dominant policy: a decree-holder who has won through trial and appeal should not be made to win a third time in execution. Special leave petitions from execution proceedings therefore succeed in a narrow band — jurisdictional error, orders that go behind the decree, and objection adjudications that effectively decide new rights — and fail wherever they look like a judgment-debtor\'s delay strategy.</p>',
  'related'      => ['delhi-high-court.php' => 'Delhi High Court', 'property-disputes.php' => 'Property Disputes', 'business-corporate-law.php' => 'Business & Corporate Law', 'blog.php' => 'Legal Articles'],
  'faqs'         => [
    ['What execution-stage orders typically reach the Supreme Court?', 'Orders deciding objections under Order XXI Rules 97 to 101 CPC (resistance and obstruction by third parties), which the Code itself treats as decrees; orders on executability where the decree is said to be a nullity for want of jurisdiction; orders in execution of arbitral awards under Section 36 of the 1996 Act; and High Court orders under Article 227 interfering — or declining to interfere — with the executing court. Each arrives by SLP because most execution orders carry no further appeal as of right.'],
    ['Can the judgment-debtor argue the decree is wrong in execution?', 'No. The settled discipline is that the executing court cannot go behind the decree; it executes the decree as it stands. The narrow exception is a decree that is a nullity — passed without inherent jurisdiction — which can be resisted even in execution. An SLP built on the merits of the decree, dressed as an execution objection, is the classic candidate for dismissal with costs.'],
    ['What is the route before an SLP?', 'Exhaust the hierarchy: an adjudication under Order XXI Rules 98 or 100 is appealable as a decree; other execution orders are tested under Article 227 before the High Court (revision having been largely curtailed), and in Delhi, commercial execution follows the Commercial Courts Act structure. An SLP that bypasses an available remedy must explain why — the Supreme Court routinely relegates petitioners to the forum skipped.'],
    ['Does the Supreme Court grant interim protection in execution SLPs?', 'Sparingly, and almost always on terms: deposit of the decretal amount or a substantial part, security to the decree-holder\'s satisfaction, or undertakings on possession. The Court\'s working assumption is that money decrees should be secured and possession decrees should not be stalled by bare stays.'],
  ],
  'sources'      => [
    ['label' => 'Constitution of India — Article 136 (India Code, official text)', 'url' => 'https://indiacode.nic.in/bitstream/123456789/19632/1/the_constitution_of_india.pdf'],
    ['label' => 'Code of Civil Procedure, 1908 — India Code', 'url' => 'https://www.indiacode.nic.in/handle/123456789/2191'],
  ],
];
$BODY = <<<'HTML'
<h2>Where execution orders sit in the appellate lattice</h2>
<table class="law">
<tr><th>Order in execution</th><th>Remedy below</th><th>Supreme Court posture on SLP</th></tr>
<tr><td>Adjudication of third-party resistance/obstruction (O. XXI R. 97–101)</td><td>Appeal as a decree</td><td>Entertained where substantive rights of strangers to the decree are decided</td></tr>
<tr><td>Order holding decree executable / rejecting nullity plea</td><td>Article 227 to the High Court</td><td>Entertained only on true jurisdictional nullity, not erroneous decrees</td></tr>
<tr><td>Attachment, sale and auction-confirmation orders</td><td>O. XXI objections; Article 227</td><td>Interference where mandatory sale safeguards were violated; otherwise reluctant</td></tr>
<tr><td>Execution of arbitral awards (Section 36, 1996 Act)</td><td>Objections before the executing court; Article 227</td><td>Hostile to attempts to relitigate Section 34 grounds in execution</td></tr>
<tr><td>High Court order under Article 227 in execution</td><td>—</td><td>SLP lies; tested on whether supervisory limits were respected</td></tr>
</table>

<h2>The grounds that actually move the Court</h2>
<div class="flow">
<div class="fstep"><strong>Nullity, strictly so called.</strong> Want of subject-matter or inherent jurisdiction in the court that passed the decree — not misapplication of law, however glaring.</div>
<div class="fstep"><strong>Going behind the decree.</strong> An executing court that modifies, enlarges or rewrites the decree exceeds its office; both sides can legitimately carry such orders up.</div>
<div class="fstep"><strong>Third-party rights.</strong> Obstruction adjudications decide title and possession questions of persons who never had their day in the suit; these raise the kind of substantial questions Article 136 exists for.</div>
<div class="fstep"><strong>Process integrity.</strong> Auction sales vitiated by material irregularity and injury, undervaluation findings ignored, or sales confirmed in the teeth of deposits — execution-process questions with systemic significance.</div>
</div>

<h2>What fails, predictably</h2>
<p>Three categories dominate the dismissal lists. First, merits in disguise: objections that re-argue the decree. Second, instalment-seeking and time-buying petitions — the Court may occasionally grant time on stringent deposit terms, but the costs risk is real. Third, petitions filed without exhausting the appeal or Article 227 remedy, with no explanation for the leap. A decree-holder\'s cross-strategy writes itself: emphasise the finality the decree has already survived, seek deposit conditions on any notice, and press for exemplary costs where the execution has been serially obstructed.</p>

<div class="check">
<p>Identify the precise order and its character — decree-equivalent, supervisory, or interlocutory — before choosing the route up.</p>
<p>Plead the nullity or going-behind-the-decree ground with the jurisdictional defect specified; adjectives do not move Article 136.</p>
<p>Expect deposit or security as the price of interim relief, and have instructions ready at the first listing.</p>
<p>Disclose the full execution history — objections filed, dismissed, repeated — candour is scrutinised sharply at this stage.</p>
</div>

<div class="note">
<p>This is a general explainer on Article 136 practice in execution matters, for information only. Whether any order merits a special leave petition is a fact-specific assessment; nothing here is legal advice.</p>
</div>
HTML;
include __DIR__ . '/post-layout.php';
