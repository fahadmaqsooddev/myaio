<?php 

namespace App\Helpers;

use DOMDocument;
use DOMXPath;

class PageStructureAnalyzer
{
    private $dom;
    private $xpath;

    public function __construct(?DOMDocument $dom, ?DOMXPath $xpath)
    {
        $this->dom = $dom;
        $this->xpath = $xpath;
    }

    public function analyze(string $keyword): array
    {
        if (!$this->dom || !$this->xpath) return [];

        $bodyText = strtolower($this->dom->textContent);
        $wordCount = str_word_count($bodyText);
        $keywordCount = substr_count($bodyText, strtolower($keyword));
        $density = $wordCount > 0 ? ($keywordCount / $wordCount) * 100 : 0;

        // Keyword in H1
        $h1Count = 0;
        foreach ($this->dom->getElementsByTagName('h1') as $h1) {
            if (stripos($h1->nodeValue, $keyword) !== false) $h1Count++;
        }

        // Keyword in H2-H6
        $headingCount = 0;
        foreach (['h2','h3','h4','h5','h6'] as $tag) {
            foreach ($this->dom->getElementsByTagName($tag) as $h) {
                if (stripos($h->nodeValue, $keyword) !== false) $headingCount++;
            }
        }

        // Keyword in Title
        $titleCount = 0;
        foreach ($this->dom->getElementsByTagName('title') as $t) {
            if (stripos($t->nodeValue, $keyword) !== false) $titleCount++;
        }

        // Strong/B tags
        $strongCount = $this->dom->getElementsByTagName('strong')->length
                      + $this->dom->getElementsByTagName('b')->length;

        return [
            "page_structure" => [
                "keyword_in_body" => [
                    "keyword_in_body" => $keywordCount,
                    "advice" => "Add 3 - 6 target keywords in body."
                ],
                "keyword_density" => [
                    "keyword_density" => round($density, 2) . " target keywords per 100 words",
                    "advice" => "Add 0.4 - 2.2 target keywords per 100 words in body."
                ],
                "keyword_in_h1" => [
                    "keyword_in_h1" => $h1Count,
                    "advice" => "Add 1 target keyword in H1."
                ],
                "keyword_in_headings" => [
                    "keyword_in_headings" => $headingCount,
                    "advice" => "Add 1 target keyword in H2 to H6 tags."
                ],
                "keyword_in_title" => [
                    "keyword_in_title" => $titleCount,
                    "advice" => "Add 1 target keyword in title."
                ],
                "strong_b_tags" => [
                    "strong_b_tags" => $strongCount,
                    "advice" => "Use 6 - 24 strong/b elements."
                ]
            ]
        ];
    }
}
