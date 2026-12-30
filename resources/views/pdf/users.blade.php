<page backtop="22mm" backbottom="14mm">
    <page_header>
        <table style="width: 100%; border-bottom: 0.5mm solid #0f766e;">
            <tr><td style="width: 70%; font-size: 14pt; font-weight: bold; color: #0f766e;">Ruang Kelas</td><td style="width: 30%; text-align: right; font-size: 8pt; color: #555;">Daftar Pengguna</td></tr>
        </table>
    </page_header>
    <page_footer>
        <table style="width: 100%; font-size: 8pt; color: #666;">
            <tr><td style="width: 70%;">Dicetak {{ $generated->format('d/m/Y H:i') }}</td><td style="width: 30%; text-align: right;">Halaman [[page_cu]] dari [[page_nb]]</td></tr>
        </table>
    </page_footer>

    <h2 style="font-size: 14pt;">Daftar pengguna ({{ $users->count() }})</h2>
    <table cellspacing="0" style="width: 100%; border: 0.3mm solid #999; font-size: 9pt;">
        <tr style="background: #e6f2f0;">
            <th style="border: 0.2mm solid #999; padding: 1.5mm; width: 8mm;">No</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm; text-align: left;">Nama</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm; text-align: left;">Email</th>
            <th style="border: 0.2mm solid #999; padding: 1.5mm;">Peran</th>
        </tr>
        @foreach ($users as $user)
            <tr>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $loop->iteration }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm;">{{ $user->name }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm;">{{ $user->email }}</td>
                <td style="border: 0.2mm solid #999; padding: 1.5mm; text-align: center;">{{ $user->roleLabel() }}</td>
            </tr>
        @endforeach
    </table>
</page>
