<?php

namespace App\Support;

use App\Models\Invitation;
use Illuminate\Http\Response;
use ZipArchive;

class RecapExporter
{
    /**
     * Build normalized recap rows and summary totals for an invitation.
     */
    public static function buildRecapData(Invitation $invitation): array
    {
        $invitation->loadMissing(['guests.rsvps', 'rsvps', 'wishes']);

        $rsvpsByGuest = $invitation->rsvps
            ->whereNotNull('guest_id')
            ->sortByDesc('id')
            ->groupBy('guest_id');

        $wishesByGuest = $invitation->wishes
            ->whereNotNull('guest_id')
            ->sortByDesc('id')
            ->groupBy('guest_id');

        $rows = [];
        $hadirCount = 0;
        $tidakHadirCount = 0;
        $raguCount = 0;
        $belumRsvpCount = 0;
        $totalPeople = 0;

        foreach ($invitation->guests as $guest) {
            $latestRsvp = $rsvpsByGuest->get($guest->id)?->first();
            $latestWish = $wishesByGuest->get($guest->id)?->first();

            $attendance = $latestRsvp?->attendance;
            $statusLabel = match ($attendance) {
                'attending', 'hadir' => 'Hadir',
                'not_attending', 'tidak_hadir' => 'Tidak Hadir',
                'undecided', 'ragu' => 'Ragu-ragu',
                default => 'Belum RSVP',
            };

            if ($statusLabel === 'Hadir') {
                $hadirCount++;
                $totalPeople += (int) ($latestRsvp?->guest_count ?? 1);
            } elseif ($statusLabel === 'Tidak Hadir') {
                $tidakHadirCount++;
            } elseif ($statusLabel === 'Ragu-ragu') {
                $raguCount++;
            } else {
                $belumRsvpCount++;
            }

            $rows[] = [
                'nama_tamu' => $guest->name,
                'no_hp' => $guest->phone ?: '-',
                'status_kirim' => $guest->is_invited ? 'Sudah Dikirim' : 'Belum Dikirim',
                'status_kehadiran' => $statusLabel,
                'jumlah_orang' => $latestRsvp ? (int) $latestRsvp->guest_count : 0,
                'ucapan' => $latestWish?->message ?: ($latestRsvp?->message ?: '-'),
            ];
        }

        // Include public (non-guest-linked) RSVPs as well
        $publicRsvps = $invitation->rsvps->whereNull('guest_id');
        foreach ($publicRsvps as $rsvp) {
            $statusLabel = match ($rsvp->attendance) {
                'attending', 'hadir' => 'Hadir',
                'not_attending', 'tidak_hadir' => 'Tidak Hadir',
                default => 'Ragu-ragu',
            };

            if ($statusLabel === 'Hadir') {
                $hadirCount++;
                $totalPeople += (int) ($rsvp->guest_count ?? 1);
            } elseif ($statusLabel === 'Tidak Hadir') {
                $tidakHadirCount++;
            } else {
                $raguCount++;
            }

            $rows[] = [
                'nama_tamu' => $rsvp->guest_name . ' (Tamu Umum)',
                'no_hp' => $rsvp->phone ?: '-',
                'status_kirim' => 'Link Umum',
                'status_kehadiran' => $statusLabel,
                'jumlah_orang' => (int) ($rsvp->guest_count ?? 1),
                'ucapan' => $rsvp->message ?: '-',
            ];
        }

        return [
            'rows' => $rows,
            'summary' => [
                'total_tamu' => $invitation->guests->count(),
                'hadir' => $hadirCount,
                'tidak_hadir' => $tidakHadirCount,
                'ragu' => $raguCount,
                'belum_rsvp' => $belumRsvpCount,
                'total_orang_hadir' => $totalPeople,
                'total_ucapan' => $invitation->wishes->count(),
            ],
        ];
    }

    /**
     * Generate genuine OOXML .xlsx file using PHP ZipArchive (zero external package required).
     */
    public static function downloadXlsx(Invitation $invitation): Response
    {
        $data = self::buildRecapData($invitation);
        $summary = $data['summary'];

        $sheetRows = [
            ['REKAP TAMU, RSVP & UCAPAN - ' . ($invitation->title ?: 'Undangan Pernikahan')],
            ['Mempelai', ($invitation->groom_full_name ?: '-') . ' & ' . ($invitation->bride_full_name ?: '-')],
            ['Tanggal Ekspor', now()->format('d/m/Y H:i')],
            [],
            ['RINGKASAN TOTAL', ''],
            ['Total Tamu Terdaftar', $summary['total_tamu']],
            ['Hadir', $summary['hadir']],
            ['Tidak Hadir', $summary['tidak_hadir']],
            ['Ragu-ragu', $summary['ragu']],
            ['Belum RSVP', $summary['belum_rsvp']],
            ['Total Perkiraan Orang Hadir', $summary['total_orang_hadir']],
            ['Total Ucapan', $summary['total_ucapan']],
            [],
            ['No', 'Nama Tamu', 'Nomor HP', 'Status Kirim', 'Status Kehadiran', 'Jumlah Orang', 'Ucapan'],
        ];

        $no = 1;
        foreach ($data['rows'] as $row) {
            $sheetRows[] = [
                $no++,
                $row['nama_tamu'],
                $row['no_hp'],
                $row['status_kirim'],
                $row['status_kehadiran'],
                $row['jumlah_orang'],
                $row['ucapan'],
            ];
        }

        if (count($data['rows']) === 0) {
            $sheetRows[] = ['-', 'Belum ada data tamu atau RSVP', '-', '-', '-', 0, '-'];
        }

        $xlsxBinary = self::buildXlsxBinary($sheetRows);
        $filename = 'rekap-tamu-rsvp-' . ($invitation->slug ?: $invitation->id) . '.xlsx';

        return response($xlsxBinary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Generate a clean, valid PDF 1.4 document with summary and guest/RSVP table.
     */
    public static function downloadPdf(Invitation $invitation): Response
    {
        $data = self::buildRecapData($invitation);
        $summary = $data['summary'];

        $lines = [
            ['text' => 'REKAP TAMU, RSVP & UCAPAN', 'size' => 15, 'bold' => true],
            ['text' => ($invitation->title ?: 'Undangan Pernikahan') . ' (' . ($invitation->groom_nickname ?: $invitation->groom_full_name) . ' & ' . ($invitation->bride_nickname ?: $invitation->bride_full_name) . ')', 'size' => 11, 'bold' => true],
            ['text' => 'Dicetak pada: ' . now()->format('d/m/Y H:i'), 'size' => 9, 'bold' => false],
            ['text' => str_repeat('-', 96), 'size' => 9, 'bold' => false],
            ['text' => sprintf(
                'Ringkasan: Total Tamu: %d | Hadir: %d (%d org) | Tidak Hadir: %d | Ragu: %d | Belum RSVP: %d',
                $summary['total_tamu'],
                $summary['hadir'],
                $summary['total_orang_hadir'],
                $summary['tidak_hadir'],
                $summary['ragu'],
                $summary['belum_rsvp']
            ), 'size' => 9.5, 'bold' => true],
            ['text' => str_repeat('-', 96), 'size' => 9, 'bold' => false],
            ['text' => sprintf('%-4s %-24s %-15s %-14s %-13s %-5s %-22s', 'No', 'Nama Tamu', 'No. HP', 'Status Kirim', 'Kehadiran', 'Org', 'Ucapan'), 'size' => 8.5, 'bold' => true],
            ['text' => str_repeat('-', 96), 'size' => 9, 'bold' => false],
        ];

        $no = 1;
        foreach ($data['rows'] as $row) {
            $wish = preg_replace('/\s+/', ' ', (string) $row['ucapan']);
            $lines[] = [
                'text' => sprintf(
                    '%-4s %-24s %-15s %-14s %-13s %-5s %-22s',
                    $no++,
                    self::clip($row['nama_tamu'], 23),
                    self::clip($row['no_hp'], 14),
                    self::clip($row['status_kirim'], 13),
                    self::clip($row['status_kehadiran'], 12),
                    (string) $row['jumlah_orang'],
                    self::clip($wish, 22)
                ),
                'size' => 8.5,
                'bold' => false,
            ];
        }

        if (count($data['rows']) === 0) {
            $lines[] = ['text' => 'Belum ada data tamu atau konfirmasi RSVP pada undangan ini.', 'size' => 9.5, 'bold' => false];
        }

        $pdfBinary = self::buildPdfBinary($lines);
        $filename = 'rekap-tamu-rsvp-' . ($invitation->slug ?: $invitation->id) . '.pdf';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private static function clip(string $text, int $max): string
    {
        $clean = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
        $clean = preg_replace('/[^\x20-\x7E]/', '', $clean);
        if (strlen($clean) <= $max) {
            return $clean;
        }

        return substr($clean, 0, max(1, $max - 2)) . '..';
    }

    private static function buildXlsxBinary(array $rows): string
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($tmpPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Rekap Tamu &amp; RSVP" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1A3C34"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>'
            . '<col min="1" max="1" width="8" customWidth="1"/>'
            . '<col min="2" max="2" width="28" customWidth="1"/>'
            . '<col min="3" max="3" width="18" customWidth="1"/>'
            . '<col min="4" max="4" width="16" customWidth="1"/>'
            . '<col min="5" max="5" width="18" customWidth="1"/>'
            . '<col min="6" max="6" width="14" customWidth="1"/>'
            . '<col min="7" max="7" width="42" customWidth="1"/>'
            . '</cols><sheetData>';

        foreach ($rows as $rowIndex => $cols) {
            $r = $rowIndex + 1;
            $styleAttr = ($r === 1 || $r === 5 || $r === 14) ? ' s="1"' : '';
            $sheetXml .= '<row r="' . $r . '">';
            foreach ($cols as $colIndex => $val) {
                $colLetter = self::colName($colIndex);
                $ref = $colLetter . $r;
                if (is_int($val) || is_float($val)) {
                    $sheetXml .= '<c r="' . $ref . '"' . $styleAttr . '><v>' . $val . '</v></c>';
                } else {
                    $escaped = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                    $sheetXml .= '<c r="' . $ref . '" t="inlineStr"' . $styleAttr . '><is><t>' . $escaped . '</t></is></c>';
                }
            }
            $sheetXml .= '</row>';
        }

        $sheetXml .= '</sheetData></worksheet>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rels);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/styles.xml', $styles);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $binary = file_get_contents($tmpPath);
        @unlink($tmpPath);

        return $binary ?: '';
    }

    private static function colName(int $index): string
    {
        $name = '';
        $n = $index + 1;
        while ($n > 0) {
            $mod = ($n - 1) % 26;
            $name = chr(65 + $mod) . $name;
            $n = intdiv($n - 1, 26);
        }

        return $name;
    }

    private static function buildPdfBinary(array $lines): string
    {
        $pageHeight = 842; // A4 portrait
        $pageWidth = 595;
        $marginLeft = 36;
        $yStart = 800;
        $yMin = 42;
        $lineHeight = 14;

        $pages = [];
        $currentStream = '';
        $y = $yStart;

        foreach ($lines as $line) {
            if ($y < $yMin) {
                $pages[] = $currentStream;
                $currentStream = '';
                $y = $yStart;
            }

            $font = !empty($line['bold']) ? '/F2' : '/F1';
            $size = $line['size'] ?? 9.5;
            $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], self::clip($line['text'], 110));

            $currentStream .= "BT {$font} {$size} Tf {$marginLeft} {$y} Td ({$text}) Tj ET\n";
            $y -= $lineHeight;
        }
        $pages[] = $currentStream;

        // Build PDF objects: 1=Catalog, 2=Pages, 3=Font F1 (Courier), 4=Font F2 (Courier-Bold), then pairs of Page/Contents
        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";

        $pageRefs = [];
        $nextId = 5;
        foreach ($pages as $stream) {
            $pageId = $nextId++;
            $contentId = $nextId++;
            $pageRefs[] = "{$pageId} 0 R";

            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$pageWidth} {$pageHeight}] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents {$contentId} 0 R >>";
            $len = strlen($stream);
            $objects[$contentId] = "<< /Length {$len} >>\nstream\n{$stream}endstream";
        }

        $objects[2] = "<< /Type /Pages /Kids [" . implode(' ', $pageRefs) . "] /Count " . count($pageRefs) . " >>";
        $objects[3] = "<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>";
        $objects[4] = "<< /Type /Font /Subtype /Type1 /BaseFont /Courier-Bold >>";
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0 => 0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
