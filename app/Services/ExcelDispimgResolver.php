<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMXPath;
use finfo;
use ZipArchive;

/**
 * Resolves Excel / WPS "picture in cell" formulas like =DISPIMG("ID_…") or =_xlfn.DISPIMG("ID_…",1).
 * Package parts are often xl/cellimages.xml but paths/casing vary; this class discovers them reliably.
 */
final class ExcelDispimgResolver
{
    private const REL_RELATIONSHIPS = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

    /** @var array<string, string> DISPIMG id (cNvPr/@name) → path inside zip e.g. xl/media/image1.png */
    private array $idToZipPath = [];

    private bool $indexLoaded = false;

    private bool $foundCellImagesParts = false;

    /** @var list<string> zip paths tried (for debug) */
    private array $discoveredPaths = [];

    public function __construct(private readonly string $xlsxPath) {}

    /**
     * Php uploads use temp paths like phpXXXX.tmp — still valid .xlsx (OOXML is a zip).
     */
    public function supportsArchive(): bool
    {
        if (! is_readable($this->xlsxPath)) {
            return false;
        }

        $lower = strtolower($this->xlsxPath);
        if (str_ends_with($lower, '.xlsx') || str_ends_with($lower, '.xlsm')) {
            return true;
        }

        return self::fileLooksLikeZipPackage($this->xlsxPath);
    }

    /** OOXML / Office packages are ZIP files (local file header starts with PK\x03\x04). */
    private static function fileLooksLikeZipPackage(string $path): bool
    {
        $h = @fopen($path, 'rb');
        if ($h === false) {
            return false;
        }
        $sig = fread($h, 4);
        fclose($h);

        return $sig === "PK\x03\x04";
    }

    public function preload(): void
    {
        $this->loadIndex();
    }

    public function hasCellImagesXml(): bool
    {
        $this->loadIndex();

        return $this->foundCellImagesParts;
    }

    public function mappedIdCount(): int
    {
        $this->loadIndex();

        return count($this->idToZipPath);
    }

    /**
     * @return list<string>
     */
    public function discoverySummary(): array
    {
        $this->loadIndex();

        return $this->discoveredPaths;
    }

    /**
     * @return array{binary: string, mime: string, filename: string}|null
     */
    public function getImageByDispimgId(string $dispimgId): ?array
    {
        $dispimgId = trim($dispimgId);
        if ($dispimgId === '') {
            return null;
        }

        $this->loadIndex();

        $zipInnerPath = $this->idToZipPath[strtoupper($dispimgId)] ?? null;

        if ($zipInnerPath === null) {
            return null;
        }

        $zip = new ZipArchive();
        if ($zip->open($this->xlsxPath) !== true) {
            return null;
        }

        $actualPath = $this->findZipEntryCaseInsensitive($zip, $zipInnerPath) ?? $zipInnerPath;
        $binary = $zip->getFromName($actualPath);
        $zip->close();

        if ($binary === false || $binary === '') {
            return null;
        }

        $mime = self::guessImageMime($binary);
        if ($mime === null || ! str_starts_with($mime, 'image/')) {
            return null;
        }

        $filename = basename(str_replace('\\', '/', $actualPath));

        return ['binary' => $binary, 'mime' => $mime, 'filename' => $filename];
    }

    private function loadIndex(): void
    {
        if ($this->indexLoaded) {
            return;
        }

        $this->indexLoaded = true;
        $this->idToZipPath = [];
        $this->foundCellImagesParts = false;
        $this->discoveredPaths = [];

        if (! is_readable($this->xlsxPath) || ! $this->supportsArchive()) {
            return;
        }

        $zip = new ZipArchive();
        if ($zip->open($this->xlsxPath) !== true) {
            return;
        }

        $triples = $this->discoverCellImageXmlTriples($zip);

        foreach ($triples as $triple) {
            [$cellXml, $relsXml, $relsZipPath] = $triple;
            $this->mergeCellImagesIntoIndex($zip, $cellXml, $relsXml, $relsZipPath);
        }

        if ($this->idToZipPath === []) {
            $this->mergeFromBruteForceXmlScan($zip);
        }

        $zip->close();

        $this->foundCellImagesParts = $this->discoveredPaths !== [] || $this->idToZipPath !== [];
    }

    /**
     * @return list<array{0: string, 1: string, 2: string}> [cellXml, relsXml, relsZipPath]
     */
    private function discoverCellImageXmlTriples(ZipArchive $zip): array
    {
        $out = [];
        $seen = [];

        $tryAdd = function (string $cellPathInZip, string $relsPathInZip) use (&$out, &$seen, $zip): void {
            $cellActual = $this->findZipEntryCaseInsensitive($zip, $cellPathInZip) ?? $cellPathInZip;
            $relsActual = $this->findZipEntryCaseInsensitive($zip, $relsPathInZip) ?? $relsPathInZip;
            $key = $cellActual.'|'.$relsActual;
            if (isset($seen[$key])) {
                return;
            }
            $cx = $zip->getFromName($cellActual);
            $rx = $zip->getFromName($relsActual);
            if ($cx !== false && $rx !== false && $cx !== '') {
                $seen[$key] = true;
                $out[] = [$cx, $rx, $relsActual];
                $this->discoveredPaths[] = $cellActual.' + '.$relsActual;
            }
        };

        // 1) [Content_Types].xml → Override PartName
        $ct = $zip->getFromName('[Content_Types].xml');
        if ($ct !== false && $ct !== '') {
            $dom = new DOMDocument();
            if (@$dom->loadXML($ct)) {
                $xp = new DOMXPath($dom);
                foreach ($xp->query('//*[local-name()="Override"]') as $el) {
                    if (! $el instanceof DOMElement) {
                        continue;
                    }
                    $part = ltrim(str_replace('\\', '/', $el->getAttribute('PartName')), '/');
                    if ($part === '' || stripos($part, 'cellimages.xml') === false) {
                        continue;
                    }
                    $rels = $this->relsPathForOfficePart($part);
                    $tryAdd($part, $rels);
                }
            }
        }

        // 2) xl/_rels/workbook.xml.rels → Relationship Target for cellImages
        $wrelsPath = $this->findZipEntryCaseInsensitive($zip, 'xl/_rels/workbook.xml.rels');
        if ($wrelsPath !== null) {
            $wrels = $zip->getFromName($wrelsPath);
            if ($wrels !== false && $wrels !== '') {
                $dom = new DOMDocument();
                if (@$dom->loadXML($wrels)) {
                    $xp = new DOMXPath($dom);
                    foreach ($xp->query('//*[local-name()="Relationship"]') as $rel) {
                        if (! $rel instanceof DOMElement) {
                            continue;
                        }
                        $type = $rel->getAttribute('Type');
                        $target = $rel->getAttribute('Target');
                        if ($target === '') {
                            continue;
                        }
                        $lt = strtolower($type);
                        $tt = strtolower($target);
                        if (str_contains($lt, 'cellimage') || str_contains($tt, 'cellimage')) {
                            $resolved = self::normalizeOfficeTarget('xl/workbook.xml', $target);
                            $rels = $this->relsPathForOfficePart($resolved);
                            $tryAdd($resolved, $rels);
                        }
                    }
                }
            }
        }

        // 3) Default paths + case-insensitive filename walk
        foreach (['xl/cellimages.xml', 'xl/cellImages.xml'] as $def) {
            $actual = $this->findZipEntryCaseInsensitive($zip, $def);
            if ($actual !== null) {
                $rels = $this->relsPathForOfficePart($actual);
                $tryAdd($actual, $rels);
            }
        }

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = str_replace('\\', '/', $zip->getNameIndex($i));
            if (preg_match('#(^|/)cellimages\.xml$#i', $name)) {
                $rels = $this->relsPathForOfficePart($name);
                $tryAdd($name, $rels);
            }
        }

        return $out;
    }

    /**
     * Scan xl subtree XML for parts containing cellImage markup (WPS / odd packaging).
     */
    private function mergeFromBruteForceXmlScan(ZipArchive $zip): void
    {
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = str_replace('\\', '/', $zip->getNameIndex($i));
            if (! preg_match('#^xl/.+\.xml$#i', $name)) {
                continue;
            }
            $xml = $zip->getFromIndex($i);
            if ($xml === false || $xml === '' || stripos($xml, 'cellImage') === false) {
                continue;
            }

            $relsPath = $this->relsPathForOfficePart($name);
            $relsActual = $this->findZipEntryCaseInsensitive($zip, $relsPath);
            if ($relsActual === null) {
                continue;
            }
            $relsXml = $zip->getFromName($relsActual);
            if ($relsXml === false || $relsXml === '') {
                continue;
            }

            $before = count($this->idToZipPath);
            $this->mergeCellImagesIntoIndex($zip, $xml, $relsXml, $relsActual);
            if (count($this->idToZipPath) > $before) {
                $this->discoveredPaths[] = 'scan:'.$name;
            }
        }
    }

    private function mergeCellImagesIntoIndex(ZipArchive $zip, string $cellImagesXml, string $relsXml, string $relsZipPath): void
    {
        $rIdToTarget = $this->parseRelationshipTargets($relsXml);

        $dom = new DOMDocument();
        $loaded = @$dom->loadXML($cellImagesXml, LIBXML_NONET | LIBXML_COMPACT);
        if ($loaded === false) {
            $this->regexMergeCellImagesIntoIndex($zip, $cellImagesXml, $rIdToTarget, $relsZipPath);

            return;
        }

        $xpath = new DOMXPath($dom);
        $cellImages = $xpath->query('//*[local-name()="cellImage"]');

        if ($cellImages !== false) {
            foreach ($cellImages as $cellImage) {
                if (! $cellImage instanceof DOMElement) {
                    continue;
                }

                $this->mapOneCellImageDom($zip, $xpath, $cellImage, $rIdToTarget, $relsZipPath);
            }
        }

        // Regex supplements DOM when namespaces/prefixes hide r:embed (Excel 365).
        $this->regexMergeCellImagesIntoIndex($zip, $cellImagesXml, $rIdToTarget, $relsZipPath);
    }

    private function mapOneCellImageDom(
        ZipArchive $zip,
        DOMXPath $xpath,
        DOMElement $cellImage,
        array $rIdToTarget,
        string $relsZipPath,
    ): void {
        $cNvPr = $xpath->query('.//*[local-name()="cNvPr"]', $cellImage)->item(0);
        if (! $cNvPr instanceof DOMElement) {
            return;
        }

        $dispName = $this->extractDispimgIdStringFromCNvPr($cNvPr);
        if ($dispName === '') {
            return;
        }

        $embed = $this->findEmbedOrLinkRid($cellImage);

        if ($embed === null || $embed === '') {
            return;
        }

        $this->attachDispimgToZipPath($zip, $dispName, $embed, $rIdToTarget, $relsZipPath);
    }

    /** DISPIMG key appears on name/descr/title or embedded in attribute values. */
    private function extractDispimgIdStringFromCNvPr(DOMElement $cNvPr): string
    {
        foreach (['name', 'descr', 'title'] as $attrName) {
            $v = trim($cNvPr->getAttribute($attrName));
            if ($v !== '' && preg_match('/^(ID_[A-F0-9]{8,})$/i', $v, $m)) {
                return $m[1];
            }
        }

        foreach ($cNvPr->attributes as $attr) {
            $v = trim((string) $attr->value);
            if (preg_match('/\b(ID_[A-F0-9]{8,})\b/i', $v, $m)) {
                return $m[1];
            }
        }

        return '';
    }

    /**
     * Walk subtree for r:embed / r:link on blip, pic, etc.
     * Do not filter by namespace URI — DrawingML uses varying prefixes.
     */
    private function findEmbedOrLinkRid(DOMElement $root): ?string
    {
        $stack = [$root];
        while ($stack !== []) {
            $n = array_pop($stack);
            if (! $n instanceof DOMElement) {
                continue;
            }

            foreach ($n->attributes as $attr) {
                $ln = $attr->localName ?? '';
                if ($ln !== 'embed' && $ln !== 'link') {
                    continue;
                }
                $v = trim((string) $attr->value);
                if ($v !== '' && preg_match('/^rId\d+$/i', $v)) {
                    return $v;
                }
            }

            foreach ($n->childNodes as $child) {
                if ($child instanceof DOMElement) {
                    $stack[] = $child;
                }
            }
        }

        return null;
    }

    /**
     * Fallback when DOM namespaces/prefixes hide attributes (common with Excel 365 exports).
     *
     * @param  array<string, string>  $rIdToTarget
     */
    private function regexMergeCellImagesIntoIndex(
        ZipArchive $zip,
        string $cellImagesXml,
        array $rIdToTarget,
        string $relsZipPath,
    ): void {
        if ($rIdToTarget === [] || ! preg_match('/cellImage/i', $cellImagesXml)) {
            return;
        }

        $parts = preg_split('/<\s*(?:[\w.]+:)?cellImage\b[^>]*>/i', $cellImagesXml);
        if ($parts === false || count($parts) < 2) {
            return;
        }

        array_shift($parts);

        foreach ($parts as $inner) {
            $dispName = null;
            $embed = null;

            if (preg_match('/name\s*=\s*["\'](ID_[^"\']+)["\']/i', $inner, $nm)) {
                $dispName = $nm[1];
            }

            if (preg_match('/(?:[\w.]+:)?embed\s*=\s*["\'](rId\d+)["\']/i', $inner, $em)) {
                $embed = $em[1];
            } elseif (preg_match('/embed\s*=\s*["\'](rId\d+)["\']/i', $inner, $em)) {
                $embed = $em[1];
            } elseif (preg_match('/<[^>]*\bblip\b[^>]*?(?:embed|link)\s*=\s*["\'](rId\d+)["\']/i', $inner, $em)) {
                $embed = $em[1];
            }

            if ($dispName !== null && $embed !== null && $embed !== '') {
                $this->attachDispimgToZipPath($zip, $dispName, $embed, $rIdToTarget, $relsZipPath);
            }
        }

        foreach ($parts as $inner) {
            if (! preg_match_all('/\b(ID_[A-F0-9]{8,})\b/i', $inner, $im)) {
                continue;
            }
            if (! preg_match_all('/(?:embed|link)\s*=\s*["\'](rId\d+)["\']/i', $inner, $rm)) {
                continue;
            }

            $ids = array_values(array_unique($im[1]));
            $rids = array_values(array_unique($rm[1]));
            $n = min(count($ids), count($rids));
            for ($i = 0; $i < $n; $i++) {
                $this->attachDispimgToZipPath($zip, $ids[$i], $rids[$i], $rIdToTarget, $relsZipPath);
            }
        }
    }

    /**
     * @param  array<string, string>  $rIdToTarget
     */
    private function attachDispimgToZipPath(
        ZipArchive $zip,
        string $dispName,
        string $embedRid,
        array $rIdToTarget,
        string $relsZipPath,
    ): void {
        $normKey = strtoupper($dispName);
        if (isset($this->idToZipPath[$normKey])) {
            return;
        }

        $target = $rIdToTarget[$embedRid] ?? null;
        if ($target === null || $target === '') {
            foreach ($rIdToTarget as $rid => $t) {
                if (strcasecmp((string) $rid, $embedRid) === 0) {
                    $target = $t;
                    break;
                }
            }
        }
        if ($target === null || $target === '') {
            return;
        }

        foreach ($this->candidateZipPathsForRelationshipTarget($relsZipPath, $target) as $resolved) {
            $finalPath = $this->findZipEntryCaseInsensitive($zip, $resolved) ?? $resolved;
            $blob = $zip->getFromName($finalPath);
            if ($blob !== false && $blob !== '') {
                $this->idToZipPath[$normKey] = $finalPath;

                return;
            }
        }
    }

    /**
     * OOXML: Relationship Target for xl/_rels/cellimages.xml.rels is usually ../media/x.png
     * (relative to xl/_rels/) OR media/x.png (relative to xl/). Wrong base yields xl/_rels/media/… and breaks lookups.
     *
     * @return list<string>
     */
    private function candidateZipPathsForRelationshipTarget(string $relsZipPath, string $target): array
    {
        $target = str_replace('\\', '/', trim($target));
        $target = ltrim($target, '/');

        $out = [];

        if (preg_match('#^xl/#i', $target)) {
            $out[] = $target;

            return array_values(array_unique($out));
        }

        // Standard: ../media/image1.png from xl/_rels/*.rels → xl/media/image1.png
        $out[] = self::resolveZipPathRelativeTo($relsZipPath, $target);

        // Targets relative to xl/ (no ".."): media/foo.png → xl/media/foo.png (NOT xl/_rels/media/foo.png)
        if (! str_starts_with($target, '..') && preg_match('#^(media|drawings)/#i', $target)) {
            $out[] = 'xl/'.$target;
        }

        return array_values(array_unique(array_filter($out)));
    }

    private function relsPathForOfficePart(string $partPathInZip): string
    {
        $partPathInZip = str_replace('\\', '/', $partPathInZip);
        $dir = dirname($partPathInZip);
        $base = basename($partPathInZip);

        return $dir.'/_rels/'.$base.'.rels';
    }

    private function findZipEntryCaseInsensitive(ZipArchive $zip, string $wanted): ?string
    {
        $wantedNorm = strtolower(str_replace('\\', '/', $wanted));
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $n = str_replace('\\', '/', $zip->getNameIndex($i));
            if (strtolower($n) === $wantedNorm) {
                return $n;
            }
        }

        return null;
    }

    /**
     * @return array<string, string> rId → Target (relative path from rels file directory)
     */
    private function parseRelationshipTargets(string $relsXml): array
    {
        $map = [];
        $dom = new DOMDocument();
        if (@$dom->loadXML($relsXml) === false) {
            return $map;
        }

        $xpath = new DOMXPath($dom);
        $rels = $xpath->query('//*[local-name()="Relationship"]');
        if ($rels === false) {
            return $map;
        }

        foreach ($rels as $rel) {
            if (! $rel instanceof DOMElement) {
                continue;
            }
            $id = $rel->getAttribute('Id');
            if ($id === '') {
                $id = $rel->getAttribute('id');
            }
            $target = str_replace('\\', '/', trim($rel->getAttribute('Target')));
            if ($id !== '' && $target !== '') {
                $map[$id] = $target;
            }
        }

        return $map;
    }

    /** Resolve workbook / content-part Relationship @Target (may be absolute-like xl/...). */
    private static function normalizeOfficeTarget(string $basePartPath, string $target): string
    {
        $target = str_replace('\\', '/', trim($target));
        $target = ltrim($target, '/');
        if ($target === '') {
            return $target;
        }
        if (preg_match('#^xl/#i', $target)) {
            return $target;
        }

        return self::resolveZipPathRelativeTo($basePartPath, $target);
    }

    /**
     * Resolve Target="../media/x.png" relative to xl/_rels/cellimages.xml.rels → xl/media/x.png.
     */
    private static function resolveZipPathRelativeTo(string $relsFileInZip, string $target): string
    {
        $relsFileInZip = str_replace('\\', '/', $relsFileInZip);
        $target = str_replace('\\', '/', $target);

        $dir = dirname($relsFileInZip);
        $segments = $dir === '.' || $dir === '' ? [] : explode('/', $dir);

        foreach (explode('/', $target) as $seg) {
            if ($seg === '' || $seg === '.') {
                continue;
            }
            if ($seg === '..') {
                array_pop($segments);
            } else {
                $segments[] = $seg;
            }
        }

        return implode('/', $segments);
    }

    private static function guessImageMime(string $binary): ?string
    {
        if (! function_exists('finfo_open')) {
            return null;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->buffer($binary);

        return $mime ?: null;
    }
}
