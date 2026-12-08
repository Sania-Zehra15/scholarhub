<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Guides (FR-07)
            [
                'type' => Article::TYPE_GUIDE,
                'slug' => 'document-attestation-checklist',
                'title' => 'Document Checklist & Attestation Guide (IBCC, HEC, MOFA)',
                'excerpt' => 'Essential academic, identity, and attestation documents Pakistani students should prepare early.',
                'body' => <<<'MD'
## Core Academic & Identity Documents

- Valid Pakistani Passport (at least 12 months validity recommended) and CNIC
- Matric & Intermediate certificates and marksheets
- Bachelor's / Master's degrees and official transcripts
- Updated academic CV (1–2 pages)
- 2–3 academic or professional recommendation letters
- Statement of Purpose / Motivation Letter

## Attestation Order in Pakistan

1. **IBCC** for Matric and Intermediate certificates when required by foreign embassies or degree equivalence bodies.
2. **HEC** for Bachelor's and Master's degrees and transcripts.
3. **MOFA (Ministry of Foreign Affairs)** after IBCC/HEC verification when embassy legalization is requested.

Always check the official scholarship call before paying for apostille or embassy attestation.
MD,
            ],
            [
                'type' => Article::TYPE_GUIDE,
                'slug' => 'ielts-and-english-proficiency-certificate-guide',
                'title' => 'IELTS vs English Proficiency Certificate (EPC)',
                'excerpt' => 'How to check when IELTS is mandatory and when an English Proficiency Certificate from your Pakistani university is accepted.',
                'body' => <<<'MD'
## When Is IELTS Required?

Many national scholarships and several government fellowships waive IELTS if your previous degree was taught completely in English. Others—especially competitive programs in Australia, the UK, Canada, and the USA—require an official IELTS Academic or TOEFL iBT score.

## Preparing an English Proficiency Certificate

- Request an official letter on university letterhead signed by the Registrar or Controller of Examinations.
- Ensure the letter explicitly states that the **medium of instruction and examination was English** throughout your degree.
- Keep a scanned PDF ready, and check each university/scholarship portal before relying on an EPC.
MD,
            ],
            [
                'type' => Article::TYPE_GUIDE,
                'slug' => 'how-to-email-a-professor-for-supervision',
                'title' => 'How to Email a Professor for Supervision or Acceptance',
                'excerpt' => 'A focused approach for Master\'s by research and PhD applicants contacting potential supervisors.',
                'body' => <<<'MD'
## Before Sending Your Email

- Read 2–3 recent papers by the professor so your message shows genuine alignment.
- Prepare a concise 1–2 page CV and a brief 1-page research idea summary.

## Email Structure

1. **Clear Subject Line:** e.g. `Prospective PhD Student — [Research Topic] (Funding: [Scholarship Name])`
2. **Short Introduction:** Your degree, university, and core technical/research background.
3. **Why Their Lab:** Mention a specific paper or research theme and how your skills connect.
4. **Funding Note:** Mention the external scholarship you are applying for.
5. **Attachments:** Attach your CV and a short research summary (never huge zip archives).
MD,
            ],
            [
                'type' => Article::TYPE_GUIDE,
                'slug' => 'avoiding-scholarship-scams',
                'title' => 'How to Avoid Scholarship Scams',
                'excerpt' => 'Red flags to watch for so you never lose money or sensitive documents to fake scholarship agents.',
                'body' => <<<'MD'
## Key Warning Signs

- Anyone claiming a **guaranteed** government or university scholarship in exchange for a fee.
- Unofficial Gmail/WhatsApp contacts asking you to transfer processing fees to personal bank accounts.
- Websites that do not match the official `.gov`, `.edu`, or verified host agency domain.

## Safe Verification Rule

Always click through to the **official scholarship portal** and verify deadlines, fee rules, and contact emails directly before submitting personal documents.
MD,
            ],
            // Sample Letters (FR-08)
            [
                'type' => Article::TYPE_SAMPLE,
                'slug' => 'sample-motivation-letter',
                'title' => 'Sample Motivation Letter Template',
                'excerpt' => 'A structured motivation letter outline you can adapt to your own background and target scholarship.',
                'body' => <<<'MD'
## Structure

- **Opening:** State the exact program, host university/country, and why your academic path leads to this degree.
- **Academic & Project Fit:** Highlight 1–2 concrete projects, grades, or research achievements.
- **Why This Program & Country:** Reference specific coursework, labs, or faculty expertise.
- **Post-Study Impact:** Explain clearly what problem you aim to work on after graduating.

> Replace every bracketed detail with your authentic experience—never copy generic templates word-for-word.
MD,
            ],
            [
                'type' => Article::TYPE_SAMPLE,
                'slug' => 'sample-statement-of-purpose',
                'title' => 'Sample Statement of Purpose (SOP) Outline',
                'excerpt' => 'A clear 4-paragraph SOP blueprint for Master\'s and PhD scholarship applications.',
                'body' => <<<'MD'
## Recommended 4-Part Outline (700–1,000 Words)

1. **Motivation & Turning Point:** What sparked your interest in this field.
2. **Academic Foundation & Skills:** Key coursework, final-year project, or publications.
3. **Research/Career Direction:** Specific questions or technical areas you want to pursue.
4. **Program Fit & Future Contribution:** Why this scholarship/university is the right next step.
MD,
            ],
            [
                'type' => Article::TYPE_SAMPLE,
                'slug' => 'sample-academic-cv-structure',
                'title' => 'Academic CV Structure for Scholarships',
                'excerpt' => 'Section order and formatting tips for an easy-to-scan scholarship CV.',
                'body' => <<<'MD'
## Recommended Sections

- Contact Information (Name, City/Country, Email, LinkedIn/ORCID/GitHub)
- Education (Reverse chronological, GPA/Percentage, Thesis title)
- Research Experience & Academic Projects
- Publications / Conferences (if any)
- Work or Internship Experience
- Honors, Awards & Technical Skills
- Languages & Referees (2 academic references)
MD,
            ],
            [
                'type' => Article::TYPE_SAMPLE,
                'slug' => 'sample-recommendation-letter-request',
                'title' => 'Recommendation Letter Request & Structure Guide',
                'excerpt' => 'What to send your referee and what a strong academic recommendation letter includes.',
                'body' => <<<'MD'
## What to Share With Your Professor

- Updated CV and transcript
- Target scholarship name, link, and submission deadline
- Reminder of the courses, thesis, or projects you completed with them

## What Strong Letters Cover

- How long and in what capacity the referee has known you
- Specific examples of analytical ability, teamwork, or research rigor
- Clear endorsement for graduate study or fellowship selection
MD,
            ],
            [
                'type' => Article::TYPE_SAMPLE,
                'slug' => 'sample-research-proposal-outline',
                'title' => 'Research Proposal Outline for Master\'s & PhD',
                'excerpt' => 'Standard sections expected by scholarship selection committees and prospective supervisors.',
                'body' => <<<'MD'
## Core Sections (1,500–2,500 Words)

1. **Working Title** (clear and specific)
2. **Background & Problem Statement** (gap in current literature)
3. **Research Objectives / Questions**
4. **Proposed Methodology & Data/Tools**
5. **Expected Contribution & Timeline**
6. **Key References** (concise, up-to-date citations)
MD,
            ],
        ];

        foreach ($items as $item) {
            Article::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'type' => $item['type'],
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'body' => $item['body'],
                    'published_at' => now(),
                ]
            );
        }
    }
}
