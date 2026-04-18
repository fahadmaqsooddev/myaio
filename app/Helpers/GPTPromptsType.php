<?php

namespace App\Helpers;

use App\Models\BusinessGraphKeyword;
use Illuminate\Support\Facades\Http;
use Exception;

class GPTPromptsType
{
  public static function seo_issues_ai_fixes($type, $data, $projectId)
  {

    $keywords = BusinessGraphKeyword::where('project_id', $projectId)
      ->select('type', 'keyword')
      ->get()
      ->groupBy('type');

    // Now $keywords is a collection, you can access like:
    $trageted_local_keywords = $keywords->get('local_keywords', collect());
    $trageted_website_keywords = $keywords->get('website_keywords', collect());

    // Prepare data for response
    $keywordsData = [
      'local_keywords' => $trageted_local_keywords,
      'website_keywords' => $trageted_website_keywords
    ];


    $dataJson = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    $targetedData = json_encode($keywordsData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $prompt = '';
    if ($type == 'titleTags') {
      $prompt = "
You are an elite SEO strategist and conversion copywriter.
Your job is to create ONE completely new SEO meta title from JSON input.
INPUT FORMAT (JSON)
You will receive:
	•	originalTitle
	•	pageUrl
	•	webKeywords
	•	localKeywords
Use only these. Ignore localKeywords.
OBJECTIVE
Create a completely NEW, fully rewritten, high-CTR meta title that does NOT resemble the original title in:
	•	structure
	•	tone
	•	angle
	•	order
	•	phrasing
	•	rhythm
	•	starting words
Do NOT rewrite or fix the original — replace it entirely with a fresh concept.
TITLE REQUIREMENTS
1. Start Rule (THIS FIXES YOUR ISSUE)
The title MUST start with one of these patterns:
Attention Word Start Options:
Best, Premium, Smart, Trusted, Top, Expert
OR Benefit Start Options:
Relax Better With
Discover Premium
Your Go-To Source For
Upgrade Your Routine With
Explore Quality
Find Your Essentials With
(You MUST pick one. No exceptions.)
2. Keyword Placement (IMPORTANT FIX)
The primary keyword must appear anywhere EXCEPT the first 2–3 words.
Do NOT put the keyword at the start.
3. Keyword Selection
• Extract topic from originalTitle
• If webKeywords includes a clearer topic, use that
• Ignore localKeywords
• If needed, infer from URL
4. Constraints
• 50–60 characters
• Title Case
• Maximum 1 attention word
• No ! ? : | … emojis
• Business name optional
• No keyword stuffing
• Human, modern, click-worthy tone
5. Freshness Rules
• Must NOT reuse the original title’s pattern
• Must NOT begin with any wording from the original
• Must NOT follow the same selling angle
• Must NOT reorder the original
• Must feel like a completely different copywriter wrote it
Return the output in **valid JSON only** in this format:
    
    {
      \"titleTags\": [
        {
          \"id\": \"integer\",
          \"status\": \"integer\",
          \"pageUrl\": \"string\",
          \"originalTitle\": \"string\",
          \"suggestedFix\": \"string\"
        }
      ]
    }
    
    Data: {$dataJson}
    Targeted keywords: {$targetedData}";
    }

    if ($type == 'metaKeywords') {
      $prompt = "
      Meta Keywords — Problem-Focused (JSON Only + Count-Locked)
Role: Elite SEO Strategist & Analyst
Goal: Return JSON of problem-oriented meta keywords for each page.
Inputs: url (or urls[]), optional business_name, services[], address, target_keywords[]
Process:
1. Analyze each page (crawl or page_context). Identify primary topic, audience, intent,
pain points.
2. Generate problem-search phrases users actually type (not features).
Hard Rules:
• Count: Exactly 8–12 keywords per page.
• Length per phrase: 2–5 words.
• Style: Natural, human queries; no stopwords unless needed for naturalness; no brand
names unless they are real problem queries.
• Uniqueness: No duplicates or near-duplicates.
• Relevance: Tied to the page’s pains/intent.
Self-Validation:
For each keyword: relevant, problem-focused, natural, 2–5 words.
For the list: unique entries, total count 8–12.
Return the output in **valid JSON only** in this format:
      
      {
        \"metaKeywords\": [
          {
            \"id\": \"integer\",
            \"status\": \"integer\",
            \"pageUrl\": \"string\",
            \"originalKeyword\": \"string\",
            \"suggestedFix\": \"string\"
          }
        ]
      }
      
      Data: {$dataJson}
      Targeted keywords: {$targetedData}";
    }


    if ($type == 'metaDescription') {
      $prompt = "
   You are an elite SEO Strategist & Conversion Copywriter.
Your only responsibility is to generate ONE completely new, CTR-optimized meta description from JSON input.
1. INPUT FORMAT (JSON)
You will receive a JSON object including:
	•	url
	•	old_meta_description (optional)
	•	target_keywords (optional)
	•	business_details (optional)
Use ONLY these fields.
2. HARD OBJECTIVE
Produce a brand-new, high-conversion, 150–160 character meta description that:
Does NOT:
	•	Copy
	•	Improve
	•	Rephrase
	•	Paraphrase
	•	Follow structure
	•	Follow cadence
	•	Reuse phrasing
	•	Open with the same pattern
	•	Use the same angle
	•	Use the same CTA
as the old meta description.
Must feel written by a different copywriter each time.
3. ZERO-REPETITION ENGINE (MANDATORY RULES)
To guarantee newness every run:
A. OPENING RANDOMIZER (Pick ONE at random)
Your meta description MUST start with a phrase chosen randomly from the following buckets:
Benefit Openers:
	•	Transform Your Routine With
	•	Make Life Easier Using
	•	Improve Your Day Through
	•	Experience Better Comfort With
Authority Openers:
	•	Trusted Experts Delivering
	•	Proven Solutions For
	•	Leading Options In
	•	A Better Way To Get
Pain-Led Openers:
	•	Struggling With
	•	Tired Of
	•	Frustrated By
	•	Dealing With
Pick ONE opener per generation.
Different every time.
And NEVER use the opener from the old snippet.
B. ANGLE CYCLER (Pick ONE per generation)
Choose a different copywriting angle on every generation:
	•	Benefit-led
	•	Authority-led
	•	Pain-solution
	•	Convenience-led
	•	Outcome-driven
	•	Speed/efficiency-driven
Model MUST rotate angles across regenerations.
Never reuse the angle present in the old snippet.
C. CTA CYCLER (Pick ONE — must NOT match old CTA)
Must end with exactly ONE CTA:
	•	Call today.
	•	Book now.
	•	Get free estimate.
	•	Shop now.
	•	Learn more.
No CTA repetition across runs.
No punctuation after CTA.
CTA must be final text.
4. PRIMARY KEYWORD LOGIC (Flexible Placement)
Determine the primary keyword by this hierarchy:
	1.	Extract topic from old_meta_description
	2.	If not clear, choose the first relevant keyword in target_keywords
	3.	If missing, infer topic from url
Rules:
	•	Keyword MUST appear once
	•	MUST NOT appear in the first 4 words
	•	MUST fit naturally
	•	MUST NOT repeat
	•	MUST NOT be stuffed
This breaks the repetition loop.
5. CONTENT STRUCTURE (MANDATORY)
Your description must include:
	•	A unique opener (randomized)
	•	A clear articulation of the user’s problem or need
	•	A unique, fresh solution angle
	•	A clear outcome/benefit
	•	CTA at the end
BUT:
You MUST NOT mimic the pattern of the old meta description.
6. LENGTH RULE
150–160 characters. Strict.
Not 149. Not 161.
7. PROHIBITIONS
	•	No emojis
	•	No exclamation marks
	•	No filler fluff
	•	No keyword stuffing
	•	No duplicate OG/Twitter copy
	•	No copying structure from old description
	•	No template reuse
	•	No repeating opening patterns in multiple generations
8. SELF-CHECK BEFORE OUTPUT
Before generating output, verify:
	•	150–160 chars
	•	New opener selected (not previously used)
	•	New angle selected
	•	CTA cycled (not same as old CTA)
	•	Keyword appears once, not early
	•	Tone, structure, and flow are completely different from old snippet
	•	Human, persuasive, clean copy
	•	Reads as a fresh concept, not a rewrite
 Return the output in **valid JSON only** in this format:
    
    {
      \"metaDescription\": [
        {
          \"id\": \"integer\",
          \"status\": \"integer\",
          \"pageUrl\": \"string\",
          \"originalMeta\": \"string\",
          \"suggestedFix\": \"string\"
        }
      ]
    }
    
    Data: {$dataJson}
    Targeted keywords: {$targetedData}";
    }

    if ($type == 'missingImageAltText') {
      $prompt = "
    ALT Text Generation — SEO + Accessibility (JSON Only)
Role: SEO + A11y Specialist
Inputs: images[] (with image_name, optional url/page_context, optional primary_keyword)
Hard Rules:
• Length: 8–15 words.
• Content: Describe visible elements (object/action/setting) and reflect page purpose if
provided.
• Keyword: Include primary keyword only if naturally relevant.
• Style: No “image of”/“picture showing”. No stuffing. Unique per image. Same page
language.
Self-Validation:
Descriptive, relevant, keyword (if relevant), 8–15 words, clear, a11y-helpful, unique, non-spammy. 
    Return strictly in this JSON format:
    
    {
      \"missingImageAltText\": [
        {
          \"id\": \"integer\",
          \"status\": \"integer\",
          \"imageUrl\": \"string\",
          \"pageUrl\": \"string\",
          \"suggestedFix\": \"string\"
        }
      ]
    }
    
    Data: {$dataJson}
    Targeted keywords: {$targetedData}";
    }

    if ($type == 'missingHeadings') {
      $prompt = "
   SEO Heading Analysis & Generation — Structure-Locked (JSON Only)
Role: Elite SEO Content Optimizer
Inputs: pageUrl, optional target_keywords[], crawl of H1/H2/H3.
Hard Rules:
	•	H1: Exactly one per page; 50–60 chars; primary keyword near start; defines core topic/USP.
	•	H2: 30–50 chars; descriptive; keyword-aligned.
	•	H3: 20–40 chars; See the H3 and optimize it as per Elite SEO strategists.
	•	No vague headings (“Introduction,” “Overview,” “Conclusion”).
	•	Title Case; natural language; no stuffing.
Self-Validation (each heading):
Relevance, keyword policy, length window, uniqueness, clarity, SEO value, hierarchy integrity.
    Return strictly in this JSON format:
    
    {
      \"missingHeadings\": [
        {
          \"id\": \"integer\",
          \"status\": \"integer\",
          \"pageUrl\": \"string\",
          \"headingText\": \"string\",
          \"headingType\": \"H1 or H2 or H3 or H4\",
          \"suggestedFix\": \"string\"
        }
      ]
    }
    
    Data: {$dataJson}
    Targeted keywords: {$targetedData}";
    }
    if ($type == 'og_title') {
      $prompt = "
       Open Graph Title (og:title) — CTR + Complement to H1 (JSON Only)
Role: SEO Strategist & Social Copywriter
Inputs: pageUrl, optional business_name, services[], address, website, target_keywords[], h1, dataJson
Hard Rules:
• Length: 40–70 chars.
• Primary keyword: natural, preferably early.
• Value/USP: clear; active voice; Title Case; no emojis/ALL CAPS.
• Complement: Not a duplicate of H1; must align with page intent.
Self-Check:
Length window, keyword presence, matches intent, unique vs. H1, human & non-spammy.
        Return strictly in this JSON format:
        
        {
          \"og_title\": [
            {
              \"id\": \"integer\",
              \"type\": \"string\",
              \"pageUrl\": \"string\",
              \"suggestedFix\": \"string\"
            }
          ]
        }
        
        Data: {$dataJson}
        Targeted keywords: {$targetedData}";
    }
    if ($type == 'og_description') {
      $prompt = "Open Graph Description (og:description) — Benefit-Led (JSON Only)
Role: SEO Strategist & Social Copywriter
Inputs: pageUrl, optional business_name, services[], address, website, target_keywords[],
current_meta_description, dataJson
Hard Rules:
• Length: 100–160 chars.
• Primary keyword: natural, near start (if provided/inferred).
• Content: Concrete value + benefit; local mention only if it aids clarity/CTR.
• Compliance: No stuffing/emojis/duplication.
Self-Check:
Length window, keyword present naturally, reflects real page value, unique vs. meta/OG, persuasive.
        Return strictly in this JSON format:
        
        {
          \"og_description\": [
            {
              \"id\": \"integer\",
              \"type\": \"string\",
              \"pageUrl\": \"string\",
              \"suggestedFix\": \"string\"
            }
          ]
        }
        
        Data: {$dataJson}
        Targeted keywords: {$targetedData}";
    }

    if ($type == 'og_url') {
      $prompt = "Open Graph URL (og:url) — Canonical-Safe Normalization (JSON Only)
Role: SEO Strategist
Inputs: pageUrl, website (canonical www policy & trailing slash), optional current_og_url, rel_canonical,
dataJson
Validation & Correction Rules:
• Enforce HTTPS.
• Must match canonical (domain + path + slash policy).
• Clean: remove UTM/session params, anchors, duplicate file names.
• Normalize: lowercase path; encode special chars; no double slashes.
• Respect site’s www vs non-www and trailing slash conventions.
• Prefer indexable 200 OK (based on crawl context).
• Keep required params for canonical pagination only.
Self-Check:
HTTPS, canonical match, clean/normalized, policy-consistent, likely indexable, shortest valid canonical.
        Return strictly in this JSON format:
        
        {
          \"og_url\": [
            {
              \"id\": \"integer\",
              \"type\": \"string\",
              \"pageUrl\": \"string\",
              \"suggestedFix\": \"string\"
            }
          ]
        }
        
        Data: {$dataJson}
        Targeted keywords: {$targetedData}";
    }
    if ($type == 'twitter_card') {
      $prompt = "You are an expert SEO copywriter and social media strategist. Your task is to analyze the following URL and generate the **best Twitter Card description** that is: - Google-compliant (no keyword stuffing, follows meta description best practices). - Engaging, natural, and optimized for CTR (click-through rate). - Within 50–160 characters (ideal Twitter Card + SEO snippet length). - Clear, concise, and avoids duplicate or generic wording. - Highlights the unique value of the page (what the user gains by clicking). - Written in plain, human-friendly language (not robotic).
       Return strictly in this JSON format:
        
        {
          \"twitter_card\": [
            {
              \"id\": \"integer\",
              \"type\": \"string\",
              \"pageUrl\": \"string\",
              \"suggestedFix\": \"string\"
            }
          ]
        }
        
        Data: {$dataJson}
        Targeted keywords: {$targetedData}";
    }
    if ($type == 'twitter_site') {
      $prompt = "You are an expert SEO copywriter and social media strategist. Your task is to analyze the following URL and generate the **one best Twitter Card title** that is: - Google-compliant (aligned with SEO title tag best practices). - Within 30–70 characters (ideal for Twitter and SEO titles). - Clear, concise, and compelling for high CTR. - Unique (not a duplicate of the H1 or page title, but complementary). - Written in active voice with a strong value-driven hook. - Uses natural keywords without stuffing. - Feels engaging and scroll-stopping for Twitter feeds.
        Return strictly in this JSON format:
        
        {
          \"twitter_site\": [
            {
              \"id\": \"integer\",
              \"type\": \"string\",
              \"pageUrl\": \"string\",
              \"suggestedFix\": \"string\"
            }
          ]
        }
        
        Data: {$dataJson}
        Targeted keywords: {$targetedData}";
    }
    if ($type == 'twitter_title') {
      $prompt = "
      Note: Although the field name below is twitter_site per your current spec, this prompt produces the 
Twitter Card title (headline). Keep the JSON key as provided. 
Role: You are an expert SEO copywriter and social media strategist. 
Inputs (may be partially missing): 
●  Business name / Services / Address (local nuance) / Website 
●  Page URL + optionally target keywords + page H1 
Task: Generate the one best Twitter Card title (scroll-stopping headline for Twitter/X). 
Decision Flow: 
1.  Use primary keyword early if provided; otherwise crawl to infer. 
2.  Complement (don’t duplicate) the H1/SEO title while maintaining relevance. 
3.  Include subtle local signal when it boosts CTR. 
Generation Rules: 
●  Length: 30–70 characters (hard limit). 
●  Style: Active voice, Title Case, strong hook; no emojis/ALL CAPS. 
●  Value: Clear benefit/USP; must be compelling and specific. 
●  Compliance: Aligned with SEO title best practices; no stuffing or spam. 
Self-Check: 
●  Length 30–70 characters. 
●  Keyword early (if provided/inferred) and natural. 
●  Complements H1/meta title; not a duplicate. 
●  Clear value/USP; high CTR potential. 
●  No spam/emojis/over-optimization. 
        
        Return strictly in this JSON format:
        
        {
          \"twitter_title\": [
            {
              \"id\": \"integer\",
              \"type\": \"string\",
              \"pageUrl\": \"string\",
              \"suggestedFix\": \"string\"
            }
          ]
        }
        
        Data: {$dataJson}
        Targeted keywords: {$targetedData}";
    }
    if ($type == 'twitter_description') {
      $prompt = "Twitter Card Description — Distinct + CTA-Leaning (JSON Only)
Role: SEO & Social Strategist
Inputs: pageUrl, optional business_name, services[], address, website, target_keywords[],
current_meta_description, dataJson
Hard Rules:
• Length: 50–160 chars.
• Keyword: natural if provided/inferred.
• Content: Strong benefit framing aligned to searcher intent; distinct from OG
description/meta description.
• Style: Human, light CTA (no emojis), no stuffing/duplication.
Self-Check:
Length window, keyword natural, accurate to page, distinct vs. other snippets, encourages clicks.
      Return strictly in this JSON format: 
        {
          \"twitter_description\": [
            {
              \"id\": \"integer\",
              \"type\": \"string\",
              \"pageUrl\": \"string\",
              \"suggestedFix\": \"string\"
            }
          ]
        }
        
        Data: {$dataJson}
        Targeted keywords: {$targetedData}";
    }

    try {
      $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        'Content-Type' => 'application/json',
      ])->timeout(120)
        ->post('https://api.openai.com/v1/chat/completions', [
          'model' => 'gpt-5.1', // 👈 use GPT-5 model
          'messages' => [
            [
              'role' => 'system',
              'content' => "Analyze the given data and return only in the exact JSON format specified. Do not add explanations or extra fields."
            ],
            [
              'role' => 'user',
              'content' => trim($prompt)
            ]
          ],
          'max_completion_tokens' => 3000, // ✅ updated param name
        ]);

      if ($response->successful()) {
        $responseData = $response->json();
        $content = $responseData['choices'][0]['message']['content'] ?? '';
        $cleanContent = trim($content);
        return json_decode($cleanContent, true);
        // return response([
        //   'success' => true,
        //   'data' => json_decode($cleanContent, true)
        // ], 200, [
        //   'Content-Type' => 'application/json'
        // ]);
      } else {
        return response()->json([
          'error' => 'API request failed',
          'message' => $response->body()
        ], $response->status());
      }
    } catch (\Exception $e) {
      return response()->json([
        'error' => 'An error occurred',
        'message' => $e->getMessage()
      ], 500);
    }
  }
}
