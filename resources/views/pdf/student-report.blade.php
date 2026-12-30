<page backtop="22mm" backbottom="14mm">
    <page_header>
        <table style="width: 100%; border-bottom: 0.5mm solid #0f766e;">
            <tr>
                <td style="width: 70%; font-size: 14pt; font-weight: bold; color: #0f766e;">Ruang Kelas</td>
                <td style="width: 30%; text-align: right; font-size: 8pt; color: #555;">Rapor Belajar</td>
            </tr>
        </table>
    </page_header>
    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #666;">
            <tr><td style="width: 70%;">Dicetak {{ $generated->format('d/m/Y H:i') }}</td><td style="width: 30%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td></tr>
        </table>
    </page_footer>

    <h2 style="font-size: 14pt; margin: 0 0 2mm 0;">Rapor: {{ $row['student']->name }}</h2>
    <p style="font-size: 9pt; color: #555; margin: 0 0 4mm 0;">
        Kelas: {{ $classroom->name }} &nbsp;|&nbsp; Kursus: {{ $classroom->course->title }} &nbsp;|&nbsp; Progress: {{ $row['progress'] }}%
        &nbsp;|&nbsp; Rata-rata tugas: {{ $row['average'] !== null ? $row['average'] . '%' : '-' }}
    </p>

    <h3 style="font-size: 11pt;">Tugas</h3>
    <table cellspacing="0" style="width: 100%; border: 0.3mm solid #999; font-size: 9pt;">
        <tr style="background: #e6f2f0;">
            <th style="border: 0.2mm solid #999; padding: 1.5mm; text-align: left;">Tugas</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Status</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Nilai</th>
        </tr>
        @forelse ($row['cells'] as $cell)
            <tr>
                <td style="border: 0.2mm solid #999; padding: 1.5mm;">{{ $cell['assignment']->title }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ \App\Services\GradebookService::statusLabel($cell['status']) }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $cell['score'] !== null ? $cell['score'] . '/' . $cell['assignment']->max_points : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="3" style="padding: 2mm;">Belum ada tugas.</td></tr>
        @endforelse
    </table>

    <h3 style="font-size: 11pt; margin-top: 6mm;">Kuis</h3>
    <table cellspacing="0" style="width: 100%; border: 0.3mm solid #999; font-size: 9pt;">
        <tr style="background: #e6f2f0;">
            <th style="border: 0.2mm solid #999; padding: 1.5mm; text-align: left;">Kuis</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Skor terbaik</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Hasil</th>
        </tr>
        @forelse ($row['quizzes'] as $cell)
            <tr>
                <td style="border: 0.2mm solid #999; padding: 1.5mm;">{{ $cell['quiz']->title }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $cell['best'] ?? '-' }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $cell['best'] === null ? 'Belum dikerjakan' : ($cell['passed'] ? 'Lulus' : 'Belum lulus') }}</td>
            </tr>
        @empty
            <tr><td colspan="3" style="padding: 2mm;">Belum ada kuis.</td></tr>
        @endforelse
    </table>

    <table style="width: 100%; margin-top: 10mm; font-size: 9pt;">
        <tr>
            <td style="width: 60%;"><qrcode value="RAPOR|{{ $classroom->code }}|{{ $row['student']->id }}|{{ $generated->format('Y-m-d') }}" ec="M" style="width: 22mm; border: none;"></qrcode></td>
            <td style="width: 40%; text-align: center;">{{ $generated->format('d/m/Y') }}<br>Pengajar,<br><br><br><br><b>{{ $classroom->teacher->name }}</b></td>
        </tr>
    </table>
</page>
