<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Support\WilayahAnggota;
use Illuminate\Http\UploadedFile;
use ZipArchive;

class AnggotaSpreadsheetService
{
    /**
     * Membuat templat CSV dengan kolom data anggota.
     */
    public function buatTemplatCsv(): string
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['NO', 'NO ANGG', 'NAMA', 'ALAMAT', 'NO HP', 'WILAYAH'], ',', '"', '');
        rewind($stream);
        $content = stream_get_contents($stream);
        fclose($stream);

        return "\xEF\xBB\xBF".rtrim($content, "\r\n")."\r\n";
    }

    /**
     * Mengekspor daftar anggota ke format CSV.
     *
     * @param  iterable<int, Anggota>  $daftarAnggota
     */
    public function buatEksporCsv(iterable $daftarAnggota): string
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, ['NO', 'NO ANGG', 'NAMA', 'ALAMAT', 'NO HP', 'WILAYAH', 'STATUS', 'TAMPIL DI SITUS'], ',', '"', '');

        $nomor = 1;
        foreach ($daftarAnggota as $anggota) {
            fputcsv($stream, [
                $nomor,
                $this->amanUntukSpreadsheet((string) $anggota->nomor_anggota),
                $this->amanUntukSpreadsheet((string) $anggota->nama),
                $this->amanUntukSpreadsheet((string) ($anggota->alamat ?? '')),
                $this->amanUntukSpreadsheet((string) ($anggota->telepon ?? '')),
                $this->amanUntukSpreadsheet((string) ($anggota->wilayah ?? '')),
                $this->labelStatus((string) $anggota->status),
                $anggota->tampil_di_situs ? 'Ya' : 'Tidak',
            ], ',', '"', '');
            $nomor++;
        }

        rewind($stream);
        $content = stream_get_contents($stream);
        fclose($stream);

        return "\xEF\xBB\xBF".rtrim($content, "\r\n")."\r\n";
    }

    /**
     * Mengekspor daftar anggota ke format Excel (.xlsx).
     *
     * @param  iterable<int, Anggota>  $daftarAnggota
     */
    public function buatEksporXlsx(iterable $daftarAnggota): string
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_exp_');
        $zip = new ZipArchive;
        $zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
        $zip->addFromString('_rels/.rels', $rootRels);

        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="Data Anggota" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>';
        $zip->addFromString('xl/workbook.xml', $workbook);

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="2">
    <font><sz val="11"/><color theme="1"/><name val="Segoe UI"/></font>
    <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>
  </fonts>
  <fills count="4">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF103D2B"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFF6F9F6"/></patternFill></fill>
  </fills>
  <borders count="2">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border>
      <left style="thin"><color rgb="FFD1DBD4"/></left>
      <right style="thin"><color rgb="FFD1DBD4"/></right>
      <top style="thin"><color rgb="FFD1DBD4"/></top>
      <bottom style="thin"><color rgb="FFD1DBD4"/></bottom>
    </border>
  </borders>
  <cellStyleXfs count="1">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
  </cellStyleXfs>
  <cellXfs count="3">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">
      <alignment horizontal="center" vertical="center" wrapText="1"/>
    </xf>
    <xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>
  </cellXfs>
</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        $zip->addFromString('xl/worksheets/sheet1.xml', $this->buatXmlEksporAnggota($daftarAnggota));
        $zip->close();

        $content = file_get_contents($tempFile);
        @unlink($tempFile);

        return $content;
    }

    /**
     * Membuat XML lembar kerja untuk ekspor data anggota.
     *
     * @param  iterable<int, Anggota>  $daftarAnggota
     */
    protected function buatXmlEksporAnggota(iterable $daftarAnggota): string
    {
        $headers = [
            'A1' => 'NO',
            'B1' => 'NO ANGG',
            'C1' => 'NAMA',
            'D1' => 'ALAMAT',
            'E1' => 'NO HP',
            'F1' => 'WILAYAH',
            'G1' => 'STATUS',
            'H1' => 'TAMPIL DI SITUS',
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <cols>
    <col min="1" max="1" width="8" customWidth="1"/>
    <col min="2" max="2" width="18" customWidth="1"/>
    <col min="3" max="3" width="30" customWidth="1"/>
    <col min="4" max="4" width="42" customWidth="1"/>
    <col min="5" max="5" width="20" customWidth="1"/>
    <col min="6" max="6" width="38" customWidth="1"/>
    <col min="7" max="7" width="14" customWidth="1"/>
    <col min="8" max="8" width="18" customWidth="1"/>
  </cols>
  <sheetData>
    <row r="1" ht="28" customHeight="1">';

        foreach ($headers as $cellRef => $title) {
            $xml .= '<c r="'.$cellRef.'" s="1" t="inlineStr"><is><t>'.$this->escapeXml($title).'</t></is></c>';
        }
        $xml .= '</row>';

        $cols = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        $rowNum = 2;
        $nomor = 1;

        foreach ($daftarAnggota as $anggota) {
            $styleId = ($rowNum % 2 === 0) ? '0' : '2';
            $baris = [
                (string) $nomor,
                $this->amanUntukSpreadsheet((string) $anggota->nomor_anggota),
                $this->amanUntukSpreadsheet((string) $anggota->nama),
                $this->amanUntukSpreadsheet((string) ($anggota->alamat ?? '')),
                $this->amanUntukSpreadsheet((string) ($anggota->telepon ?? '')),
                $this->amanUntukSpreadsheet((string) ($anggota->wilayah ?? '')),
                $this->labelStatus((string) $anggota->status),
                $anggota->tampil_di_situs ? 'Ya' : 'Tidak',
            ];

            $xml .= '<row r="'.$rowNum.'" ht="22" customHeight="1">';
            foreach ($baris as $colIdx => $val) {
                $cellRef = $cols[$colIdx].$rowNum;
                $xml .= '<c r="'.$cellRef.'" s="'.$styleId.'" t="inlineStr"><is><t>'.$this->escapeXml($val).'</t></is></c>';
            }
            $xml .= '</row>';
            $rowNum++;
            $nomor++;
        }

        $xml .= '
  </sheetData>
</worksheet>';

        return $xml;
    }

    protected function labelStatus(string $status): string
    {
        return match ($status) {
            'aktif' => 'Aktif',
            'nonaktif' => 'Nonaktif',
            'wafat' => 'Wafat',
            default => ucfirst($status),
        };
    }

    protected function amanUntukSpreadsheet(string $nilai): string
    {
        if ($nilai !== '' && in_array($nilai[0], ['=', '+', '-', '@'], true)) {
            return "'".$nilai;
        }

        return $nilai;
    }

    /**
     * Membuat templat impor Excel (.xlsx).
     */
    public function buatTemplatXlsx(): string
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_tmpl_');
        $zip = new ZipArchive;
        $zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        // 1. [Content_Types].xml
        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>';
        $zip->addFromString('[Content_Types].xml', $contentTypes);

        // 2. _rels/.rels
        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
        $zip->addFromString('_rels/.rels', $rootRels);

        // 3. xl/_rels/workbook.xml.rels
        $wbRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>';
        $zip->addFromString('xl/_rels/workbook.xml.rels', $wbRels);

        // 4. xl/workbook.xml
        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="Data Anggota" sheetId="1" r:id="rId1"/>
    <sheet name="Petunjuk &amp; Wilayah" sheetId="2" r:id="rId2"/>
  </sheets>
</workbook>';
        $zip->addFromString('xl/workbook.xml', $workbook);

        // 5. xl/styles.xml
        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="4">
    <font><sz val="11"/><color theme="1"/><name val="Segoe UI"/></font>
    <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Segoe UI"/></font>
    <font><b/><sz val="14"/><color rgb="FF103D2B"/><name val="Segoe UI"/></font>
    <font><i/><sz val="10"/><color rgb="FF6B7D72"/><name val="Segoe UI"/></font>
  </fonts>
  <fills count="5">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF103D2B"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFE1F3E8"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFF6F9F6"/></patternFill></fill>
  </fills>
  <borders count="2">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border>
      <left style="thin"><color rgb="FFD1DBD4"/></left>
      <right style="thin"><color rgb="FFD1DBD4"/></right>
      <top style="thin"><color rgb="FFD1DBD4"/></top>
      <bottom style="thin"><color rgb="FFD1DBD4"/></bottom>
    </border>
  </borders>
  <cellStyleXfs count="1">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
  </cellStyleXfs>
  <cellXfs count="6">
    <!-- 0: Regular cell -->
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1"/>
    <!-- 1: Header (Dark green, bold white text, center) -->
    <xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">
      <alignment horizontal="center" vertical="center" wrapText="1"/>
    </xf>
    <!-- 2: Regular cell with light background -->
    <xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>
    <!-- 3: Big title -->
    <xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1"/>
    <!-- 4: Subtitle/Instruction text -->
    <xf numFmtId="0" fontId="3" fillId="0" borderId="0" xfId="0" applyFont="1"/>
    <!-- 5: Section header (Light sage green) -->
    <xf numFmtId="0" fontId="0" fillId="3" borderId="1" xfId="0" applyFill="1" applyBorder="1" applyAlignment="1">
      <alignment horizontal="left" vertical="center"/>
    </xf>
  </cellXfs>
</styleSheet>';
        $zip->addFromString('xl/styles.xml', $styles);

        // 6. xl/worksheets/sheet1.xml (Data Anggota)
        $sheet1 = $this->buatXmlLembarData();
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet1);

        // 7. xl/worksheets/sheet2.xml (Petunjuk & Referensi)
        $sheet2 = $this->buatXmlPanduan();
        $zip->addFromString('xl/worksheets/sheet2.xml', $sheet2);

        $zip->close();

        $content = file_get_contents($tempFile);
        @unlink($tempFile);

        return $content;
    }

    /**
     * Membuat XML untuk lembar data utama.
     */
    protected function buatXmlLembarData(): string
    {
        $headers = [
            'A1' => 'NO',
            'B1' => 'NO ANGG',
            'C1' => 'NAMA',
            'D1' => 'ALAMAT',
            'E1' => 'NO HP',
            'F1' => 'WILAYAH',
        ];

        // Contoh data anggota.
        $sampleData = [
            [1, 'A-0101', 'Budi Santoso', 'Jalan Contoh No. 1, Jakarta', '0812-3456-7890', WilayahAnggota::OPTIONS[0]],
            [2, 'A-0102', 'Lina Marlina', 'Jalan Contoh No. 2, Bandung', '0813-9876-5432', WilayahAnggota::OPTIONS[1]],
            [3, 'A-0012', 'Hartono Wijaya', 'Jalan Contoh No. 3, Jakarta', '0812-4412-3421', WilayahAnggota::OPTIONS[0]],
            [4, 'A-0104', 'Teguh Pamungkas', 'Jalan Contoh No. 4, Semarang', '0857-3312-1156', WilayahAnggota::OPTIONS[2]],
            [5, 'A-0105', 'Siti Rahayu', 'Jalan Contoh No. 5, Bogor', '0813-8821-9087', WilayahAnggota::OPTIONS[1]],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <cols>
    <col min="1" max="1" width="8" customWidth="1"/>
    <col min="2" max="2" width="18" customWidth="1"/>
    <col min="3" max="3" width="30" customWidth="1"/>
    <col min="4" max="4" width="40" customWidth="1"/>
    <col min="5" max="5" width="20" customWidth="1"/>
    <col min="6" max="6" width="40" customWidth="1"/>
  </cols>
  <sheetData>
    <row r="1" ht="28" customHeight="1">';

        foreach ($headers as $cellRef => $title) {
            $xml .= '<c r="'.$cellRef.'" s="1" t="inlineStr"><is><t>'.$this->escapeXml($title).'</t></is></c>';
        }
        $xml .= '</row>';

        $cols = ['A', 'B', 'C', 'D', 'E', 'F'];
        $rowNum = 2;
        foreach ($sampleData as $row) {
            $styleId = ($rowNum % 2 === 0) ? '0' : '2';
            $xml .= '<row r="'.$rowNum.'" ht="22" customHeight="1">';
            foreach ($row as $colIdx => $val) {
                $cellRef = $cols[$colIdx].$rowNum;
                $xml .= '<c r="'.$cellRef.'" s="'.$styleId.'" t="inlineStr"><is><t>'.$this->escapeXml((string) $val).'</t></is></c>';
            }
            $xml .= '</row>';
            $rowNum++;
        }

        $xml .= '
  </sheetData>
</worksheet>';

        return $xml;
    }

    /**
     * Membuat XML untuk lembar petunjuk dan referensi.
     */
    protected function buatXmlPanduan(): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <cols>
    <col min="1" max="1" width="24" customWidth="1"/>
    <col min="2" max="2" width="60" customWidth="1"/>
  </cols>
  <sheetData>
    <row r="1" ht="26" customHeight="1">
      <c r="A1" s="3" t="inlineStr"><is><t>PETUNJUK PENGISIAN TEMPLAT IMPOR ANGGOTA</t></is></c>
    </row>
    <row r="2" ht="20" customHeight="1">
      <c r="A2" s="4" t="inlineStr"><is><t>Paguyuban Purna Nindya Karya — Pastikan judul kolom pada Sheet \'Data Anggota\' tidak diubah.</t></is></c>
    </row>
    <row r="3"/>
    <row r="4" ht="24" customHeight="1">
      <c r="A4" s="1" t="inlineStr"><is><t>KOLOM</t></is></c>
      <c r="B4" s="1" t="inlineStr"><is><t>ATURAN &amp; CONTOH PENGISIAN</t></is></c>
    </row>
    <row r="5" ht="22" customHeight="1">
      <c r="A5" s="0" t="inlineStr"><is><t>NO</t></is></c>
      <c r="B5" s="0" t="inlineStr"><is><t>Nomor urut pada tabel. Boleh diisi atau dibiarkan kosong.</t></is></c>
    </row>
    <row r="6" ht="22" customHeight="1">
      <c r="A6" s="2" t="inlineStr"><is><t>NO ANGG</t></is></c>
      <c r="B6" s="2" t="inlineStr"><is><t>Wajib diisi dan unik. Contoh: A-0101, A-0250. Jika nomor sudah ada di database, data lama akan diperbarui.</t></is></c>
    </row>
    <row r="7" ht="22" customHeight="1">
      <c r="A7" s="0" t="inlineStr"><is><t>NAMA LENGKAP</t></is></c>
      <c r="B7" s="0" t="inlineStr"><is><t>Wajib diisi. Tuliskan nama lengkap anggota secara jelas. Contoh: Hartono Wijaya.</t></is></c>
    </row>
    <row r="8" ht="38" customHeight="1">
      <c r="A8" s="2" t="inlineStr"><is><t>ALAMAT</t></is></c>
      <c r="B8" s="2" t="inlineStr"><is><t>Opsional. Isi alamat masing-masing anggota. Kolom domisili dari templat lama tetap diterima.</t></is></c>
    </row>
    <row r="9" ht="22" customHeight="1">
      <c r="A9" s="0" t="inlineStr"><is><t>NO HP</t></is></c>
      <c r="B9" s="0" t="inlineStr"><is><t>Opsional. Contoh: 0812-3456-7890 atau 081234567890. Disamarkan di tampilan publik.</t></is></c>
    </row>
    <row r="10" ht="38" customHeight="1">
      <c r="A10" s="2" t="inlineStr"><is><t>WILAYAH</t></is></c>
      <c r="B10" s="2" t="inlineStr"><is><t>Pilih nama Wilayah sesuai kelompok sebaran, dari Wilayah I sampai Wilayah VII. Kode wilayah terpisah tidak digunakan.</t></is></c>
    </row>
  </sheetData>
</worksheet>';

        return $xml;
    }

    /**
     * Membaca berkas impor berformat XLSX atau CSV.
     *
     * @return array<int, array<string, mixed>>
     */
    public function bacaBerkasUnggah(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'csv' || $extension === 'txt') {
            return $this->bacaCsv($file->getRealPath());
        }

        return $this->bacaXlsx($file->getRealPath());
    }

    /**
     * Membaca berkas CSV.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function bacaCsv(string $path): array
    {
        $rows = [];
        if (! file_exists($path) || ! ($handle = fopen($path, 'r'))) {
            return $rows;
        }

        // Lewati byte order mark bila berkas tidak memilikinya.
        $bom = fread($handle, 3);
        if ($bom !== "\xEF\xBB\xBF") {
            rewind($handle);
        }

        $barisHeader = fgets($handle);
        if ($barisHeader === false) {
            fclose($handle);

            return $rows;
        }

        $delimiter = substr_count($barisHeader, ';') > substr_count($barisHeader, ',') ? ';' : ',';
        $header = str_getcsv(trim($barisHeader), $delimiter, '"', '\\');
        if (! $header) {
            fclose($handle);

            return $rows;
        }

        $headerTernormalisasi = $this->normalisasiHeaderKolom($header);

        while (($data = fgetcsv($handle, 1000, $delimiter)) !== false) {
            if (empty(array_filter($data))) {
                continue;
            }

            $row = [];
            foreach ($headerTernormalisasi as $index => $key) {
                $row[$key] = isset($data[$index]) ? trim((string) $data[$index]) : '';
            }

            $rows[] = $this->normalisasiBaris($row);
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Membaca berkas XLSX tanpa dependensi tambahan.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function bacaXlsx(string $path): array
    {
        $rows = [];
        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            return $rows;
        }

        // Baca shared strings jika tersedia.
        $sharedStrings = [];
        $stringsXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($stringsXml) {
            $xml = simplexml_load_string($stringsXml);
            if ($xml) {
                foreach ($xml->si as $si) {
                    $sharedStrings[] = (string) ($si->t ?? $si->r->t ?? '');
                }
            }
        }

        // Baca lembar data pertama.
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if (! $sheetXml) {
            return $rows;
        }

        $xml = simplexml_load_string($sheetXml);
        if (! $xml || ! isset($xml->sheetData->row)) {
            return $rows;
        }

        $rawRows = [];
        foreach ($xml->sheetData->row as $r) {
            $rowValues = [];
            foreach ($r->c as $c) {
                $cellRef = (string) $c['r'];
                $colLetter = preg_replace('/[0-9]/', '', $cellRef);
                $colIndex = $this->indeksKolomDariHuruf($colLetter);

                $cellType = (string) $c['t'];
                $val = '';

                if ($cellType === 's') {
                    $stringIndex = (int) $c->v;
                    $val = $sharedStrings[$stringIndex] ?? '';
                } elseif ($cellType === 'inlineStr') {
                    $val = (string) ($c->is->t ?? '');
                } else {
                    $val = (string) ($c->v ?? '');
                }

                $rowValues[$colIndex] = trim($val);
            }

            ksort($rowValues);
            $rawRows[] = $rowValues;
        }

        if (empty($rawRows)) {
            return $rows;
        }

        // Baris pertama pada spreadsheet berisi judul kolom.
        $header = array_shift($rawRows);
        $headerTernormalisasi = $this->normalisasiHeaderKolom($header);

        foreach ($rawRows as $data) {
            if (empty(array_filter($data))) {
                continue;
            }

            $row = [];
            foreach ($headerTernormalisasi as $idx => $key) {
                $row[$key] = $data[$idx] ?? '';
            }

            $rows[] = $this->normalisasiBaris($row);
        }

        return $rows;
    }

    /**
     * @param  array<int, mixed>  $headers
     * @return array<int, string>
     */
    private function normalisasiHeaderKolom(array $headers): array
    {
        return array_map(
            static function (mixed $header): string {
                $headerWithUnderscores = preg_replace('/[^a-zA-Z0-9]/', '_', (string) $header) ?? '';
                $normalizedHeader = preg_replace('/_+/', '_', $headerWithUnderscores) ?? '';

                return strtolower(trim($normalizedHeader));
            },
            $headers,
        );
    }

    /**
     * Menyamakan variasi judul kolom dengan atribut anggota.
     *
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    protected function normalisasiBaris(array $row): array
    {
        $nomor = $row['no_anggota'] ?? $row['no_angg'] ?? $row['no__angg'] ?? $row['nomor_anggota'] ?? '';
        $nama = $row['nama_lengkap'] ?? $row['nama'] ?? $row['name'] ?? '';
        $alamat = $row['alamat'] ?? $row['domisili'] ?? $row['alamat_domisili'] ?? null;
        $wilayah = WilayahAnggota::normalize(
            $row['wilayah'] ?? $row['wilayah_korwil'] ?? $row['korwil'] ?? null,
            $alamat ? trim((string) $alamat) : null,
        );
        $telepon = $row['no_hp'] ?? $row['no__hp'] ?? $row['telepon'] ?? $row['no_telepon'] ?? $row['telp'] ?? $row['hp'] ?? null;
        $status = strtolower(trim((string) ($row['status'] ?? 'aktif')));
        if (! in_array($status, ['aktif', 'nonaktif', 'wafat'], true)) {
            $status = 'aktif';
        }

        $kolomDiSitusTersedia = array_key_exists('di_situs', $row) || array_key_exists('tampil_di_situs', $row);
        $diSitusRaw = strtolower(trim((string) ($row['di_situs'] ?? $row['tampil_di_situs'] ?? 'tidak')));
        $diSitus = $kolomDiSitusTersedia
            ? in_array($diSitusRaw, ['ya', 'yes', 'true', '1'], true)
            : null;

        return [
            'nomor_anggota' => trim((string) $nomor),
            'nama' => trim((string) $nama),
            'wilayah' => $wilayah,
            'alamat' => $alamat ? trim((string) $alamat) : null,
            'telepon' => $telepon ? trim((string) $telepon) : null,
            'status' => $status,
            'tampil_di_situs' => $diSitus,
        ];
    }

    /**
     * Memvalidasi baris dan menyiapkan hasil pratinjau impor.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @param  string|null  $batasWilayah  Wilayah yang boleh diubah pengguna, null untuk semua wilayah.
     * @return array<string, mixed>
     */
    public function analisisBarisImpor(array $rows, ?string $batasWilayah = null): array
    {
        $wilayahTersimpan = Anggota::query()->pluck('wilayah', 'nomor_anggota')->all();

        $preview = [];
        $dataValid = [];
        $siapDiimpor = 0;
        $diperbarui = 0;
        $perluDiperbaiki = 0;

        foreach ($rows as $row) {
            $nomor = $row['nomor_anggota'] ?? '';
            $nama = $row['nama'] ?? '';
            $wilayahBaris = WilayahAnggota::normalize($row['wilayah'] ?? null, $row['alamat'] ?? null);
            $sudahTerdaftar = array_key_exists($nomor, $wilayahTersimpan);

            if ($nomor === '' || $nama === '') {
                $statusImpor = 'error';
                $pesanHasil = 'Nama atau Nomor anggota kosong';
                $perluDiperbaiki++;
            } elseif ($batasWilayah !== null && $wilayahBaris !== null && $wilayahBaris !== $batasWilayah) {
                $statusImpor = 'error';
                $pesanHasil = 'Di luar wilayah Anda ('.$batasWilayah.')';
                $perluDiperbaiki++;
            } elseif ($batasWilayah !== null && $sudahTerdaftar
                && (WilayahAnggota::normalize($wilayahTersimpan[$nomor]) ?? $batasWilayah) !== $batasWilayah) {
                $statusImpor = 'error';
                $pesanHasil = 'Nomor anggota terdaftar di wilayah lain';
                $perluDiperbaiki++;
            } elseif ($sudahTerdaftar) {
                $statusImpor = 'diperbarui';
                $pesanHasil = 'Diperbarui (nomor sudah ada)';
                $diperbarui++;
                $dataValid[] = $row;
            } else {
                $statusImpor = 'baru';
                $pesanHasil = 'Baru';
                $siapDiimpor++;
                $dataValid[] = $row;
            }

            $preview[] = [
                'nama' => $nama ?: '(Kosong)',
                'nomor_anggota' => $nomor ?: '—',
                'alamat' => $row['alamat'] ?? '—',
                'telepon' => $row['telepon'] ?? '—',
                'wilayah' => $row['wilayah'] ?? '—',
                'status_impor' => $statusImpor,
                'pesan_hasil' => $pesanHasil,
            ];
        }

        return [
            'total_baris' => count($rows),
            'siap_diimpor' => $siapDiimpor,
            'diperbarui' => $diperbarui,
            'perlu_diperbaiki' => $perluDiperbaiki,
            'preview' => $preview,
            'data_valid' => $dataValid,
        ];
    }

    /**
     * Mengubah huruf kolom Excel menjadi indeks yang dimulai dari nol.
     */
    protected function indeksKolomDariHuruf(string $column): int
    {
        $column = strtoupper($column);
        $length = strlen($column);
        $index = 0;

        for ($i = 0; $i < $length; $i++) {
            $index *= 26;
            $index += ord($column[$i]) - 64;
        }

        return $index - 1;
    }

    /**
     * Meloloskan karakter khusus agar aman dimasukkan ke XML.
     */
    protected function escapeXml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
