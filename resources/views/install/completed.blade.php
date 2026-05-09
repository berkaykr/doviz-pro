<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kurulum Tamamlandı</title>
        <style>
            body {
                margin: 0;
                font-family: "Open Sans", Arial, sans-serif;
                background: linear-gradient(180deg, #f8fafc, #ecfeff);
                color: #0f172a;
            }

            .wrap {
                max-width: 760px;
                margin: 36px auto;
                padding: 0 16px;
            }

            .card {
                background: #fff;
                border: 1px solid #dbeafe;
                border-radius: 18px;
                padding: 22px;
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            }

            h1 {
                margin: 0 0 8px;
                font-size: 28px;
                font-weight: 800;
            }

            .ok {
                border: 1px solid #86efac;
                background: #f0fdf4;
                color: #166534;
                border-radius: 12px;
                padding: 10px 12px;
                margin: 14px 0;
                font-size: 14px;
            }

            .users {
                margin-top: 14px;
                display: grid;
                gap: 10px;
            }

            .user {
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 10px 12px;
                background: #f8fafc;
            }

            .user b {
                display: inline-block;
                min-width: 72px;
            }

            .actions {
                margin-top: 16px;
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .btn {
                display: inline-block;
                border-radius: 10px;
                text-decoration: none;
                font-weight: 700;
                padding: 10px 14px;
            }

            .btn-primary {
                background: #0f766e;
                color: #fff;
            }

            .btn-secondary {
                border: 1px solid #cbd5e1;
                color: #0f172a;
                background: #fff;
            }
        </style>
    </head>
    <body>
        <div class="wrap">
            <div class="card">
                <h1>Kurulum Tamamlandı</h1>
                <p>
                    Site kurulumu başarıyla tamamlandı. Kurulum ekranı otomatik olarak kilitlendi;
                    artık `/install` adresi aktif değildir.
                </p>

                <div class="ok">
                    Artık giriş yapabilir ve siteyi kullanmaya başlayabilirsiniz.
                </div>

                <h2>Demo Kullanıcı Bilgileri</h2>
                <div class="users">
                    @foreach ($accounts as $account)
                        <div class="user">
                            <div><b>Rol:</b> {{ $account['role'] }}</div>
                            <div><b>E-posta:</b> {{ $account['email'] }}</div>
                            <div><b>Şifre:</b> {{ $account['password'] }}</div>
                        </div>
                    @endforeach
                </div>

                <div class="actions">
                    <a href="{{ route('login') }}" class="btn btn-primary">Giriş Sayfasına Git</a>
                    <a href="{{ route('home') }}" class="btn btn-secondary">Siteye Git</a>
                </div>
            </div>
        </div>
    </body>
</html>

