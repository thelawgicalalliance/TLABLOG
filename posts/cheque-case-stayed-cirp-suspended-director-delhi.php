<?php
$P = [
  'slug'         => 'cheque-case-stayed-cirp-suspended-director-delhi.php',
  'title'        => 'Cheque Case Stayed: Director Under CIRP – Advocate Manish Jha',
  'meta'         => 'Delhi High Court stays Section 138 NI Act proceedings against a suspended director whose company was in CIRP when the cheques were issued and dishonoured.',
  'h1'           => 'Cheques Issued After CIRP Began: High Court Stays Section 138 Prosecution of Suspended Director',
  'crumb'        => 'Cheque Bounce: IBC Interface',
  'kicker'       => 'Delhi High Court · 17 December 2026',
  'sub'          => 'Where the NCLT had admitted the company into insolvency and an IRP controlled its accounts months before the cheques bounced, the High Court found the suspended director&rsquo;s quashing plea worth examining — and stayed the Rohini complaints against him in the meantime.',
  'date'         => '2026-12-21',
  'date_display' => '21 December 2026',
  'category'     => 'Commercial & Corporate',
  'lead'         => '<p class="lead">In <strong>Sandeep Sharma v. Vijay Lakshmi Mansol Pvt. Ltd.</strong>, CRL.M.C. 5283/2026 with CRL.M.C. 5564/2026, order dated 17 December 2026, Justice Sachin Datta of the High Court of Delhi issued notice on petitions under Section 528 BNSS to quash two complaints under Section 138 of the Negotiable Instruments Act and the summoning orders of 29 November 2021, and stayed further proceedings in both complaint cases against the petitioner — an erstwhile director of a company that had entered the corporate insolvency resolution process before the cheques were issued and dishonoured.</p>',
  'related'      => ['business-corporate-law.php' => 'Business &amp; Corporate Law', 'nclt-lawyer-in-delhi.php' => 'NCLT Matters', 'legal-notice-replies.php' => 'Legal Notices', 'delhi-high-court.php' => 'Delhi High Court'],
  'faqs'         => [
    ['What is the timeline that matters here?', 'The NCLT admitted VAS Data Services Pvt. Ltd. into CIRP on 9 April 2019, appointing an interim resolution professional and suspending the board. The cheques were issued on 30 June 2019 and returned &ldquo;Account Blocked&rdquo; on 22 August 2019, with the demand notice following on 17 September 2019 — every operative event after the board&rsquo;s powers stood suspended.'],
    ['Why would CIRP matter to a Section 138 case against a director?', 'Because vicarious liability under Section 141 NI Act attaches to a person in charge of and responsible for the company&rsquo;s business when the offence was committed. In Vishnoo Mittal v. Shakti Trading Co. (2025), the Supreme Court held that a director suspended on the IRP&rsquo;s appointment could not have arranged payment, since the IRP controlled the accounts — undercutting the very foundation of the prosecution.'],
    ['Did the High Court quash the complaints?', 'Not yet. It found the matter &ldquo;requires consideration,&rdquo; issued notice, gave the complainant four weeks to reply, and stayed further proceedings in both complaint cases against the petitioner until the next date, 29 March 2027. The order is interim; the quashing question remains open.'],
    ['Was there a complication about the complainant&rsquo;s knowledge?', 'Yes — the complainant had attended the second Committee of Creditors meeting in August 2019 as a COC member, whose minutes recorded the petitioner as a member of the suspended board. That the payee itself participated in the insolvency process while prosecuting the suspended director is part of what the Court will examine.'],
  ],
  'sources'      => [
    ['label' => 'Order — Delhi High Court (official PDF)', 'url' => 'https://delhihighcourt.nic.in/app/showFileJudgment/58717122026CRLMM52832026_182556.pdf'],
  ],
];
$BODY = <<<'HTML'
<h2>The collision of two statutes</h2>
<p>Section 138 of the NI Act punishes the drawer whose cheque bounces; Section 141 extends liability to those in charge of a company&rsquo;s affairs. The IBC, meanwhile, strips the board of its powers the day CIRP is admitted and vests management — including control of bank accounts — in the resolution professional. When cheques are issued or dishonoured after that date, the two regimes collide: the person prosecuted no longer had the legal capacity to prevent the dishonour or to pay within the statutory fifteen days.</p>

<h2>The petitioner&rsquo;s case</h2>
<div class="flow">
  <div class="fstep"><strong>CIRP admitted 09.04.2019.</strong> IRP appointed; board suspended; account control passed out of the directors&rsquo; hands.</div>
  <div class="fstep"><strong>Cheques of 30.06.2019 bounce on 22.08.2019.</strong> Return memo: &ldquo;Account Blocked&rdquo; — itself a consequence of the insolvency regime.</div>
  <div class="fstep"><strong>Demand notice 17.09.2019; complaints follow.</strong> The Rohini Metropolitan Magistrate summoned the petitioner on 29.11.2021.</div>
  <div class="fstep"><strong>Quashing plea invoking Vishnoo Mittal.</strong> A suspended director cannot honour a demand when the IRP alone commands the accounts; Ravindra Dhariwal (2026) was also cited.</div>
</div>

<h2>What the stay means — and what it does not</h2>
<p>An interim stay under Section 528 BNSS preserves the status quo while the High Court tests whether the prosecution&rsquo;s foundation survives the IBC overlay. It is not an acquittal, and it is personal to the petitioner: the complaints otherwise remain alive. But the issuance of notice itself signals that the point crossed the threshold of arguability — consistent with the Supreme Court&rsquo;s recent course-correction in favour of suspended directors prosecuted for post-admission dishonours.</p>

<h2>Checklist: cheque bounce cases touching insolvency</h2>
<div class="check">
  <p><strong>Fix the dates first.</strong> The decisive comparison is between the CIRP admission date and the dates of issue, presentation, dishonour and the end of the notice period. Liability questions differ sharply for pre-admission and post-admission dishonours.</p>
  <p><strong>Moratorium protects the company, not always the signatory.</strong> Under P. Mohanraj, Section 14 IBC stays Section 138 proceedings against the corporate debtor, but natural persons ordinarily remain triable — which is why the capacity argument from Vishnoo Mittal, rather than the moratorium alone, is the suspended director&rsquo;s true shield for post-admission cheques.</p>
  <p><strong>Payees should watch the COC record.</strong> A complainant who sat in the CoC with knowledge of the suspension may find that record deployed against the prosecution, as here.</p>
</div>
<div class="note">The matter is listed on 29 March 2027 with the respondent&rsquo;s reply due in four weeks. The High Court has decided nothing on merits; this report covers an interim order whose significance lies in the stay and in the framing of the CIRP-dishonour question for adjudication.</div>
HTML;
include __DIR__ . '/post-layout.php';
