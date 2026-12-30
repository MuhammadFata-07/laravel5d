<page backtop="22mm" backbottom="14mm">
    <page_header>
        <table style="width: 100%; border-bottom: 0.5mm solid #0f766e;">
            <tr>
                <td style="width: 70%; font-size: 14pt; font-weight: bold; color: #0f766e;">Ruang Kelas</td>
                <td style="width: 30%; text-align: right; font-size: 8pt; color: #555;">Laporan Nilai Kelas</td>
            </tr>
        </table>
    </page_header>
    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #666;">
            <tr><td style="width: 70%;">Dicetak {{ $generated->format('d/m/Y H:i') }}</td><td style="width: 30%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td></tr>
        </table>
    </page_footer>

    <h2 style="font-size: 14pt; margin: 0 0 2mm 0;">{{ $classroom->name }}</h2>
    <p style="font-size: 9pt; color: #555; margin: 0 0 4mm 0;">
        Kursus: {{ $classroom->course->title }} &nbsp;|&nbsp; Pengajar: {{ $classroom->teacher->name }} &nbsp;|&nbsp; Kode kelas: {{ $classroom->code }}
    </p>

    <table cellspacing="0" cellpadding="0" style="width: 100%; border: 0.3mm solid #999; font-size: 8pt;">
        <tr style="background: #e6f2f0;">
            <th style="border: 0.2mm solid #999; padding: 1.5mm; width: 6mm;">No</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm; text-align: left;">Nama</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Progress</th>
            @foreach ($assignments as $assignment)
                <th style="border: 0.2mm solid #999; padding: 1.5mm;">{{ \Illuminate\Support\Str::limit($assignment->title, 14) }}</th>
            @endforeach
            @foreach ($quizzes as $quiz)
                <th style="border: 0.2mm solid #999; padding: 1.5mm;">{{ \Illuminate\Support\Str::limit($quiz->title, 12) }}</th>
            @endforeach
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Rata-rata</th>
        </tr>
        @foreach ($rows as $row)
            <tr>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm;">{{ $row['student']->name }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $row['progress'] }}%</td>
                @foreach ($row['cells'] as $cell)
                    <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $cell['score'] ?? \App\Services\GradebookService::statusLabel($cell['status']) }}</td>
                @endforeach
                @foreach ($row['quizzes'] as $cell)
                    <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $cell['best'] ?? '-' }}</td>
                @endforeach
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $row['average'] !== null ? $row['average'] . '%' : '-' }}</td>
            </tr>
        @endforeach
    </table>

    <table style="width: 100%; margin-top: 10mm; font-size: 9pt;">
        <tr>
            <td style="width: 60%;">
                <qrcode value="RUANGKELAS|{{ $classroom->code }}|{{ $generated->format('Y-m-d') }}" ec="M" style="width: 22mm; border: none;"></qrcode>
            </td>
            <td style="width: 40%; text-align: center;">
                {{ $generated->format('d/m/Y') }}<br>Pengajar,<br><br><br><br>
                <b>{{ $classroom->teacher->name }}</b>
            </td>
        </tr>
    </table>
</page>
