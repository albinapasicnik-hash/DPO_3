<?php

class SitemapGenerator
{
    private array $sections = [];
    private array $children = [];

    public function process(array $lines): string
    {
        foreach ($lines as $line) {
            $parts = explode(';', trim($line));
            if (count($parts) < 4) continue;

            $id = (int)$parts[0];
            $url = $parts[1];
            $parentId = (int)$parts[2];
            $time = (int)$parts[3];

            $this->sections[$id] = [
                'id' => $id,
                'url' => $url,
                'parent_id' => $parentId,
                'time' => $time,
            ];

            $this->children[$parentId][] = $id;
        }

        foreach (array_keys($this->sections) as $id) {
            $this->calculateMaxTime($id);
        }

        ksort($this->sections);

        return $this->generateXml();
    }

    private function calculateMaxTime(int $id): int
    {
        $maxTime = $this->sections[$id]['time'];

        if (isset($this->children[$id])) {
            foreach ($this->children[$id] as $childId) {
                $maxTime = max($maxTime, $this->calculateMaxTime($childId));
            }
        }

        $this->sections[$id]['max_time'] = $maxTime;
        return $maxTime;
    }

    private function generateXml(): string
    {
        $xml = '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($this->sections as $section) {
            $xml .= '<url>'
                  . '<loc>' . $this->escapeXml($section['url']) . '</loc>'
                  . '<lastmod>' . $this->formatTimestamp($section['max_time']) . '</lastmod>'
                  . '</url>';
        }

        $xml .= '</urlset>';
        return $xml;
    }

    private function formatTimestamp(int $timestamp): string
    {
        return gmdate('Y-m-d\TH:i:s', $timestamp + 3 * 3600) . '+03:00';
    }

    private function escapeXml(string $string): string
    {
        return str_replace(
            ['&', '<', '>', '"', "'"],
            ['&amp;', '&lt;', '&gt;', '&quot;', '&apos;'],
            $string
        );
    }
}

$lines = [];
while ($line = fgets(STDIN)) {
    $line = trim($line);
    if ($line === '') break;
    $lines[] = $line;
}

$generator = new SitemapGenerator();
echo $generator->process($lines) . "\n";

?>