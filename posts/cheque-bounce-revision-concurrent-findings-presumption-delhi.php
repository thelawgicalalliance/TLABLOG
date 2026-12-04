<?php
$P = [
  'slug'         => 'cheque-bounce-revision-concurrent-findings-presumption-delhi.php',
  'title'        => 'Cheque Case Revision: Narrow Window – Advocate Manish Jha',
  'meta'         => 'Delhi High Court dismisses a Section 138 revision: two courts concurrently found the cheque issued and the presumption unrebutted; revision is not a third look at the evidence.',
  'h1'           => 'Two Courts, One Conclusion: A Section 138 Revision Dismissed',
  'crumb'        => 'Criminal Revision',
  'kicker'       => 'Delhi High Court · 25 November 2026',
  'sub'          => 'Justice Sachin Datta holds that where the conviction rests on concurrent findings and an unrebutted statutory presumption, revisional interference is confined to perversity, no-evidence or manifest legal error.',
  'date'         => '2026-12-04',
  'date_display' => '4 December 2026',
  'category'     => 'Criminal Law',
  'lead'         => '<p class="lead">In <em>Sameer Bhalla v. Devjyot Singh &amp; Anr.</em> (CRL.REV.P.(NI) 26/2025, decided 25 November 2026), the Delhi High Court dismissed a revision against a cheque-bounce conviction under Section 138 of the Negotiable Instruments Act. Justice Sachin Datta reiterated that revisional jurisdiction does not re-appreciate evidence: where two courts have concurrently found the cheque issued and the Section 139 presumption unrebutted, interference is confined to perversity, a finding resting on no evidence, or a manifest error of law. The accused&rsquo;s own bank records and his conduct at trial had undermined his &ldquo;stolen cheque&rdquo; defence.</p>',
  'related'      => ['criminal-law.php' => 'Criminal Law', 'banking-fraud.php' => 'Banking Fraud', 'delhi-high-court.php' => 'Delhi High Court Practice'],
  'faqs'         => [
    ['What is the presumption under Section 139 of the NI Act?', 'Section 139 presumes that the holder of a cheque received it for the discharge, in whole or part, of a debt or liability. Read with Section 118(a), the law presumes consideration. The burden shifts to the accused to rebut the presumption on a standard of preponderance of probabilities, not proof beyond reasonable doubt.'],
    ['How far can a revisional court go in a cheque case?', 'Not far. Revisional courts do not re-weigh evidence. They interfere only where the concurrent findings are perverse, rest on no evidence, or reflect a manifest legal error. A plausible, evidence-based conviction affirmed in appeal is not reopened simply because the accused disagrees with it.'],
    ['Why did the "stolen cheque" defence fail?', 'The bank\'s report showed the accused had changed his signature, and the signature matched the partnership deed. He led no defence evidence and did not enter the witness box. On that record, two courts found the presumption unrebutted.'],
    ['What happened to the deposited amount?', 'The accused had deposited Rs 10 lakh when his sentence was suspended, and it was released to the complainant. The revision being dismissed, that amount is to be adjusted against the fine imposed.'],
  ],
  'sources'      => [
    ['label' => 'Sameer Bhalla v. Devjyot Singh & Anr., CRL.REV.P.(NI) 26/2025 (Delhi High Court, 25 November 2026) — judgment text', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/58725112026CRLRNI262025_194633.pdf'],
  ],
];
$BODY = <<<'HTML'
<h2>The conviction under challenge</h2>
<p>The parties had been partners in a vehicle-trading business. A cheque for Rs 28,40,000 issued by the accused was returned unpaid for insufficient funds. He was convicted under Section 138 of the NI Act; the appellate court upheld the conviction and sentence. He then came in revision, running a defence that the cheque had been stolen and that he had never signed it.</p>

<h2>Why the revision could not succeed</h2>
<p>The court set the scope of revision at the outset. Two courts had concurrently found the cheque issued and the statutory presumption unrebutted. Revisional jurisdiction does not permit a third appreciation of the evidence; it is confined to perversity, findings resting on no evidence, or a manifest error of law. None was shown.</p>
<div class="tiles">
  <div class="tile"><strong>The bank&rsquo;s own report</strong> showed the accused had changed his signature, and the disputed signature matched the partnership deed — undercutting the &ldquo;stolen, never signed&rdquo; story.</div>
  <div class="tile"><strong>His conduct at trial</strong> — leading no defence evidence and not entering the witness box — left the Section 139 presumption standing.</div>
  <div class="tile"><strong>Late arguments</strong> about an earlier tax-return figure and financial incapacity were rejected: the complainant was never cross-examined on the former, and incapacity was never pleaded in reply to the statutory notice.</div>
</div>

<h2>Rebutting the presumption: timing and method</h2>
<p>The judgment is instructive on <em>how</em> a Section 139 presumption must be met. A financial-incapacity defence — that the complainant lacked the means to advance the sum — has to be raised at the right time, ideally in the reply to the statutory demand notice, and supported by material; it cannot be sprung for the first time in rejoinder or revision. The court distinguished the <em>Basalingappa</em> line on lender capacity because the point had not been laid in the foundation. Equally, an accused who stays out of the witness box forgoes the most direct means of rebuttal.</p>

<h2>The practical frame</h2>
<p>For a drawer defending a cheque case, this decision marks the outer limits of the revisional remedy. Once a conviction is affirmed in appeal on concurrent findings, revision is a narrow door. The rebuttal of the presumption must be built at trial — through pleadings in the notice reply, cross-examination of the complainant on consideration, and, where possible, the accused&rsquo;s own testimony. A defence assembled after conviction, on points never put to the complainant, will rarely clear the perversity threshold. The deposited sum, meanwhile, stands adjusted against the fine, a routine consequence once the challenge fails.</p>

<div class="note">This report summarises a published judgment of the Delhi High Court. General information, not legal advice.</div>
HTML;
include __DIR__ . '/post-layout.php';