<page backtop="22mm" backbottom="14mm">
    <page_header>
        <table style="width: 100%; border-bottom: 0.5mm solid #0f766e;">
            <tr><td style="width: 70%; font-size: 14pt; font-weight: bold; color: #0f766e;">Ruang Kelas</td><td style="width: 30%; text-align: right; font-size: 8pt; color: #555;">Ringkasan Platform</td></tr>
        </table>
    </page_header>
    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #666;">
            <tr><td style="width: 70%;">Dicetak {{ $generated->format('d/m/Y H:i') }}</td><td style="width: 30%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td></tr>
        </table>
    </page_footer>

    <h2 style="font-size: 14pt;">Ringkasan</h2>
    <table cellspacing="0" style="border: 0.3mm solid #999; font-size: 10pt;">
        @foreach ($stats as $label => $value)
            <tr>
                <td style="border: 0.2mm solid #999; padding: 1.5mm 4mm; width: 50mm;">{{ $label }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm 4mm; width: 25mm; text-align: right;"><b>{{ $value }}</b></td>
            </tr>
        @endforeach
    </table>

    <h3 style="font-size: 11pt; margin-top: 6mm;">Daftar kursus</h3>
    <table cellspacing="0" style="width: 100%; border: 0.3mm solid #999; font-size: 9pt;">
        <tr style="background: #e6f2f0;">
            <th style="border: 0.2mm solid #999; padding: 1.5mm; text-align: left;">Kursus</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Kategori</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Pengajar</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Modul</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Kelas</th>
        </tr>
        @foreach ($courses as $course)
            <tr>
                <td style="border: 0.2mm solid #999; padding: 1.5mm;">{{ $course->title }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm;">{{ $course->category->name ?? '-' }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm;">{{ $course->instructor->name ?? '-' }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $course->modules_count }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $course->classrooms_count }}</td>
            </tr>
        @endforeach
    </table>
</page>
