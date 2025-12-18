<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Checklist Dokumen</title>
    <style>
        @page {
            size: A4;
            margin: 0.8cm 1.5cm; /* Reduced top/bottom margin */
        }
        body {
            font-family: sans-serif;
            font-size: 8pt; /* Reduced font size */
            line-height: 1.1;
        }
        .item-table {
            border-collapse: collapse;
            width: 100%;
        }
        .item-table td {
            vertical-align: top;
            padding: 1px 0; /* Minimal padding */
        }
        .checkbox-container {
            float: left;
            margin-left: 8px;
            width: auto;
        }
        .box {
            display: inline-block;
            width: 9px;
            height: 9px;
            border: 1px solid black;
            text-align: center;
            line-height: 9px;
            margin-right: 3px;
        }
    </style>
</head>
<body>
    <table style="width: 100%; border-bottom: 2px solid black; padding-bottom: 5px; margin-bottom: 5px;"> {{-- Reduced margin --}}
        <tr>
            <td width="25%" style="vertical-align: middle;">
                @if(isset($logoPath) && file_exists($logoPath))
                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents($logoPath)) }}" style="width: 180px; height: auto;"> {{-- Slightly reduced logo to save vertical space --}}
                @else
                    {{-- Placeholder if no logo --}}
                    <div style="width: 180px; height: 60px; border: 1px dashed #ccc; text-align: center; line-height: 60px; font-size: 10px;">Logo</div>
                @endif
            </td>
            <td align="center" style="vertical-align: middle;">
                <h2 style="margin: 0; font-size: 14pt; text-decoration: none;">CEKLIST DOKUMEN</h2>
            </td>
             <td width="25%"></td>
        </tr>
    </table>

    <div style="border: 1px solid black; padding: 5px; margin-bottom: 5px;"> {{-- Compact box --}}
        <table width="100%" style="font-weight: bold;">
            <tr>
                <td width="130">NOMOR REGISTER</td>
                <td width="10">:</td>
                <td>{{ $slikRequest->register_number }}</td>
                <td align="right">TGL. REGISTER : {{ $slikRequest->created_at->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td>NAMA</td>
                <td>:</td>
                <td colspan="2">{{ strtoupper($slikRequest->applicant_name) }}</td>
            </tr>
            <tr>
                <td style="vertical-align: top;">ALAMAT</td>
                <td style="vertical-align: top;">:</td>
                <td colspan="2" style="height: 25px; vertical-align: top;">{{ strtoupper($slikRequest->alamat ?? '-') }}</td>
            </tr>
            <tr>
                <td>PLAFOND</td>
                <td>:</td>
                <td colspan="2">Rp. {{ number_format($slikRequest->plafond ?? 0, 2, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    {{-- Main Content Table Wrapper --}}
    <table width="100%" style="border: 1px solid black; border-collapse: collapse;">
        <tr>
            <td style="padding: 10px; vertical-align: top;"> {{-- Reduced padding --}}
                
                {{-- SECTION I --}}
                <div style="margin-bottom: 5px;">
                    <strong>I. &nbsp;&nbsp;&nbsp; DOKUMEN PENCAIRAN</strong>
                    <table width="100%" class="item-table">
                        @php
                            $itemsI = [
                                'Perjanjian Kredit', 'Surat Pemberitahuan Persetujuan Kredit', 'Surat Kuasa Mendebet',
                                'Surat Kuasa Menjaminkan', 'Fidusia Notariil', 'Surat Pernyataan Kepemilikan Kendaraan',
                                'Surat Pernyataan Foto Jaminan', 'Kartu Angsuran', 'Bukti Pencairan Kredit',
                                'Foto Pencairan', 'Nota Tanda Terima Barang Jaminan (di Jaminan)', 
                                'Surat Kuasa Pencairan Deposito (jika Back To Back)',
                                'Faktur/Kuitansi Kosong Bermaterai (jaminan barang bergerak)',
                                'Surat Pernyataan Karyawan (Kredit Karyawan BPR NBP 27)',
                                'Surat Kuasa Potong Gaji (Kredit Karyawan BPR NBP 27)'
                            ];
                        @endphp
                        @foreach($itemsI as $idx => $item)
                        <tr>
                            <td width="20" align="right">{{ $idx + 1 }}.</td>
                            <td style="padding-left: 5px;">{{ $item }}</td>
                            <td width="120" align="right">
                                <div class="checkbox-container"><div class="box"></div> Ada</div>
                                <div class="checkbox-container"><div class="box"></div> Tidak Ada</div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>

                {{-- SECTION II --}}
                <div style="margin-bottom: 5px;">
                    <strong>II. &nbsp;&nbsp; DOKUMEN KREDIT</strong>
                    <table width="100%" class="item-table">
                        @php
                            $itemsII = [
                                'Formulir Permohonan Kredit', 
                                'Surat Pernyataan SLIK', 
                                'SLIK', 
                                'Peta Lokasi', 'Nota Analisa Kredit', 'Form Hasil Survey',
                                'Cash Flow Plafond >= Rp. 50 Juta', 'Hasil Pemeriksaan Jaminan Barang Bergerak',
                                'Hasil Pemeriksaan Jaminan Tanah & Bangunan', 'Lembar Rekomendasi Komite Kredit',
                                'Lembar Keputusan Komite Kredit', 'Legal Opini'
                            ];
                        @endphp
                        @foreach($itemsII as $idx => $item)
                        <tr>
                            <td width="20" align="right">{{ $idx + 1 }}.</td>
                            <td style="padding-left: 5px;">{{ $item }}</td>
                            <td width="120" align="right">
                                <div class="checkbox-container"><div class="box"></div> Ada</div>
                                <div class="checkbox-container"><div class="box"></div> Tidak Ada</div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>

                {{-- SECTION III --}}
                <div style="margin-bottom: 5px;">
                    <strong>III. &nbsp; DOKUMEN JAMINAN</strong>
                    <table width="100%" class="item-table">
                        @php
                            $itemsIII = [
                                'FC Data Jaminan (BPKB/SHM/LC/Kios/Lapak/Bilyet Deposito)',
                                'FC SPPT/PBB Maksimal 1 Tahun Terakhir & Warkah-Warkah',
                                'Pengecekan AJB/LC/BPKB/SHM'
                            ];
                        @endphp
                        @foreach($itemsIII as $idx => $item)
                        <tr>
                            <td width="20" align="right">{{ $idx + 1 }}.</td>
                            <td style="padding-left: 5px;">{{ $item }}</td>
                            <td width="120" align="right">
                                <div class="checkbox-container"><div class="box"></div> Ada</div>
                                <div class="checkbox-container"><div class="box"></div> Tidak Ada</div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>

                {{-- SECTION IV --}}
                <div style="margin-bottom: 0px;">
                    <strong>IV. &nbsp; DOKUMEN DEBITUR</strong>
                    <table width="100%" class="item-table">
                        @php
                            $itemsIV = [
                                'FC E-KTP Pemohon dan Istri/Suami/Penjamin/Pemilik Agunan',
                                'FC Kartu Keluarga',
                                'FC Surat Nikah/Surat Kematian/Surat Cerai',
                                'FC NPWP untuk Plafond >= Rp. 50 Juta',
                                'Slip Gaji 3 Bulan Terakhir (jika Karyawan)',
                                'Rekening Koran Tabungan/Giro Plafond > Rp. 25 Juta',
                                'Rekening Listrik Terbaru atau 1 Bulan Terakhir',
                                'Pas Foto Pemohon & Penjamin'
                            ];
                        @endphp
                        @php $i = 1; @endphp
                        @foreach($itemsIV as $item)
                        <tr>
                            <td width="20" align="right">{{ $i++ }}.</td>
                            <td style="padding-left: 5px;">{{ $item }}</td>
                            <td width="120" align="right">
                                <div class="checkbox-container"><div class="box"></div> Ada</div>
                                <div class="checkbox-container"><div class="box"></div> Tidak Ada</div>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>

            </td>
        </tr>
    </table>

    <table style="width: 100%; margin-top: 10px;">
        <tr>
            <td width="50%" align="center" style="vertical-align: top;">
                <strong>Customer Service</strong>
                <div style="height: 100px;"></div>
                ( ____________________________ )
            </td>
            <td width="50%" align="center" style="vertical-align: top;">
                <strong>Admin Kredit</strong>
                <div style="height: 100px;"></div>
                ( ____________________________ )
            </td>
        </tr>
    </table>
</body>
</html>
