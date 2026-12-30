<page backtop="0" backbottom="0" backleft="0" backright="0">
    <table cellspacing="0" cellpadding="0" style="width: 100%; border: 2.5mm solid #0f766e;">
        <tr>
            <td style="width: 100%; height: 178mm; text-align: center; padding: 14mm; vertical-align: middle;">
                <div style="font-size: 16pt; font-weight: bold; color: #0f766e;">Ruang Kelas</div>
                <div style="font-size: 32pt; font-weight: bold; margin-top: 8mm;">SERTIFIKAT</div>
                <div style="font-size: 11pt; color: #555; margin-top: 6mm;">Diberikan kepada</div>
                <div style="font-size: 26pt; font-weight: bold; color: #0f766e; margin-top: 4mm;">{{ $certificate->enrollment->user->name }}</div>
                <div style="font-size: 11pt; color: #555; margin-top: 6mm;">atas keberhasilan menyelesaikan kursus</div>
                <div style="font-size: 18pt; font-weight: bold; margin-top: 3mm;">{{ $certificate->enrollment->classroom->course->title }}</div>
                <div style="font-size: 11pt; color: #555;">Kelas {{ $certificate->enrollment->classroom->name }}</div>
                <div style="font-size: 9pt; color: #555; margin-top: 8mm;">
                    Diterbitkan {{ $certificate->issued_at->format('d/m/Y') }} &nbsp;|&nbsp; Pengajar: {{ $certificate->enrollment->classroom->teacher->name ?? '-' }}<br>
                    Kode: <b>{{ $certificate->certificate_code }}</b>
                </div>
                <div style="margin-top: 6mm;">
                    <qrcode value="{{ route('certificates.verify', $certificate->certificate_code) }}" ec="M" style="width: 24mm; border: none;"></qrcode>
                    <div style="font-size: 7pt; color: #777;">Pindai untuk memverifikasi</div>
                </div>
            </td>
        </tr>
    </table>
</page>
