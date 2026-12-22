
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Bebas Laboratorium</title>

    <style>
        @page {
            margin: 2.5cm;
        }

        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            color: #000;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            font-size: 16pt;
            margin: 0;
            text-transform: uppercase;
        }

        .header p {
            margin: 3px 0;
            font-size: 11pt;
        }

        .line {
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            height: 3px;
            margin-top: 12px;
        }

        .title {
            text-align: center;
            margin: 30px 0;
        }

        .title h3 {
            text-decoration: underline;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .content {
            text-align: justify;
        }

        .identity {
            margin: 20px 0 20px 35px;
        }

        .identity table {
            border-collapse: collapse;
        }

        .identity td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .closing {
            margin-top: 20px;
        }

        .signature {
            width: 250px;
            margin-left: auto;
            margin-top: 50px;
            text-align: center;
        }

        .signature-space {
            height: 75px;
        }

        .footer {
            margin-top: 40px;
            font-size: 9pt;
            text-align: center;
            color: #555;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Laboratorium</h2>
        <p>Nama Institusi / Fakultas / Program Studi</p>
        <p>Alamat Institusi</p>

        <div class="line"></div>
    </div>

    <div class="title">
        <h3>Surat Keterangan Bebas Laboratorium</h3>
        <p>Nomor: {{ $certificate->certificate_number }}</p>
    </div>

    <div class="content">
        <p>
            Yang bertanda tangan di bawah ini menerangkan bahwa:
        </p>

        <div class="identity">
            <table>
                <tr>
                    <td width="120">Nama</td>
                    <td width="15">:</td>
                    <td>{{ $certificate->student_name }}</td>
                </tr>

                <tr>
                    <td>NIM</td>
                    <td>:</td>
                    <td>{{ $certificate->student_nim }}</td>
                </tr>
            </table>
        </div>

        <p>
            Berdasarkan pemeriksaan administrasi peminjaman inventaris
            laboratorium, mahasiswa tersebut telah menyelesaikan kewajiban
            pengembalian seluruh barang inventaris yang dipinjam.
        </p>

        <p>
            Dengan demikian, mahasiswa yang bersangkutan dinyatakan
            <strong>BEBAS TANGGUNGAN LABORATORIUM</strong>.
        </p>

        <p class="closing">
            Surat keterangan ini dibuat untuk dipergunakan sebagaimana
            mestinya.
        </p>
    </div>

    <div class="signature">
        <p>
            Tanggal terbit:
            {{ $certificate->issued_at?->translatedFormat('d F Y') }}
        </p>

        <p>Petugas Laboratorium,</p>

        <div class="signature-space"></div>

        <p>________________________</p>
        <p>Nama dan Jabatan</p>
    </div>

    <div class="footer">
        Dokumen ini diterbitkan melalui Sistem Informasi Inventaris Laboratorium.
    </div>

</body>
</html>
