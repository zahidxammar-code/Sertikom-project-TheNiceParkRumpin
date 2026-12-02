<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Kontak - The Nice Park Rumpin</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: #2d7a3a; color: #fff; padding: 24px 32px; }
        .header h2 { margin: 0; font-size: 20px; }
        .header p { margin: 4px 0 0; opacity: 0.85; font-size: 13px; }
        .body { padding: 28px 32px; }
        .field { margin-bottom: 20px; }
        .label { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #888; letter-spacing: 0.5px; margin-bottom: 4px; }
        .value { font-size: 15px; color: #222; }
        .message-box { background: #f8f9fa; border-left: 4px solid #2d7a3a; padding: 16px; border-radius: 0 6px 6px 0; white-space: pre-wrap; font-size: 15px; color: #333; }
        .footer { background: #f0f0f0; padding: 16px 32px; font-size: 12px; color: #888; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Pesan Baru dari Website</h2>
        <p>The Nice Park Rumpin — Formulir Kontak</p>
    </div>
    <div class="body">
        <div class="field">
            <div class="label">Nama Pengirim</div>
            <div class="value">{{ $senderName }}</div>
        </div>
        <div class="field">
            <div class="label">Email Pengirim</div>
            <div class="value"><a href="mailto:{{ $senderEmail }}" style="color:#2d7a3a;">{{ $senderEmail }}</a></div>
        </div>
        <div class="field">
            <div class="label">Subjek</div>
            <div class="value">{{ $subject }}</div>
        </div>
        <div class="field">
            <div class="label">Pesan</div>
            <div class="message-box">{{ $messageBody }}</div>
        </div>
    </div>
    <div class="footer">
        Email ini dikirim otomatis dari formulir kontak website thenicepark.example.<br>
        Balas email ini untuk membalas langsung ke pengirim.
    </div>
</div>
</body>
</html>
