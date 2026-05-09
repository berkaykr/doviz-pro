<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Döviz Pro Kurulum</title>
        <style>
            :root {
                --bg: #f8fafc;
                --card: #ffffff;
                --line: #dbeafe;
                --text: #0f172a;
                --muted: #475569;
                --accent: #0f766e;
            }

            * { box-sizing: border-box; }

            body {
                margin: 0;
                font-family: "Open Sans", Arial, sans-serif;
                background: linear-gradient(180deg, #f8fafc, #ecfeff);
                color: var(--text);
            }

            .wrap {
                max-width: 960px;
                margin: 32px auto;
                padding: 0 16px;
            }

            .card {
                background: var(--card);
                border: 1px solid var(--line);
                border-radius: 18px;
                padding: 20px;
                box-shadow: 0 10px 30px rgba(15, 23, 42, 0.07);
            }

            h1 {
                margin: 0;
                font-size: 28px;
                font-weight: 800;
            }

            p { color: var(--muted); }

            .grid {
                display: grid;
                gap: 14px;
            }

            @media (min-width: 768px) {
                .grid-2 {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            label {
                display: block;
                font-size: 12px;
                font-weight: 700;
                margin-bottom: 6px;
                color: #334155;
                text-transform: uppercase;
                letter-spacing: 0.04em;
            }

            input, select, textarea {
                width: 100%;
                border: 1px solid #cbd5e1;
                border-radius: 12px;
                padding: 10px 12px;
                font-size: 14px;
                color: var(--text);
                background: #fff;
            }

            textarea {
                min-height: 180px;
                resize: vertical;
                font-family: Consolas, monospace;
                font-size: 12px;
            }

            .check {
                display: flex;
                align-items: center;
                gap: 8px;
                font-size: 13px;
                color: var(--text);
                margin-top: 4px;
            }

            .check input { width: auto; }

            .btn {
                border: 0;
                border-radius: 12px;
                padding: 12px 18px;
                background: var(--accent);
                color: #fff;
                font-weight: 700;
                cursor: pointer;
            }

            .error {
                margin-bottom: 14px;
                border: 1px solid #fecaca;
                background: #fef2f2;
                color: #b91c1c;
                border-radius: 12px;
                padding: 10px 12px;
                font-size: 14px;
            }

            .muted-box {
                margin-top: 12px;
                border: 1px dashed #cbd5e1;
                background: #f8fafc;
                border-radius: 12px;
                padding: 12px;
                font-size: 13px;
                color: #334155;
            }

            .stack { margin-top: 14px; }
        </style>
    </head>
    <body>
        <div class="wrap">
            <div class="card">
                <h1>Döviz Pro Kurulum Sihirbazı</h1>
                <p>
                    Kurulumu tamamlamak için uygulama ve veritabanı ayarlarını girin.
                    Kurulum sonunda `.env`, veritabanı tabloları ve demo kullanıcılar hazır olacaktır.
                </p>

                @if ($errors->any())
                    <div class="error">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('install.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-2">
                        <div>
                            <label for="app_name">Site Adı</label>
                            <input id="app_name" name="app_name" value="{{ old('app_name', $defaults['app_name']) }}" required>
                        </div>
                        <div>
                            <label for="app_url">Site URL</label>
                            <input id="app_url" name="app_url" type="url" value="{{ old('app_url', $defaults['app_url']) }}" required>
                        </div>
                    </div>

                    <div class="stack grid grid-2">
                        <div>
                            <label for="db_host">DB Host</label>
                            <input id="db_host" name="db_host" value="{{ old('db_host', $defaults['db_host']) }}" required>
                        </div>
                        <div>
                            <label for="db_port">DB Port</label>
                            <input id="db_port" name="db_port" type="number" value="{{ old('db_port', $defaults['db_port']) }}" required>
                        </div>
                        <div>
                            <label for="db_database">DB Name</label>
                            <input id="db_database" name="db_database" value="{{ old('db_database', $defaults['db_database']) }}" required>
                        </div>
                        <div>
                            <label for="db_username">DB User</label>
                            <input id="db_username" name="db_username" value="{{ old('db_username', $defaults['db_username']) }}" required>
                        </div>
                        <div class="grid-2-col">
                            <label for="db_password">DB Password</label>
                            <input id="db_password" name="db_password" type="password" value="{{ old('db_password', $defaults['db_password']) }}">
                        </div>
                    </div>

                    <div class="stack">
                        <label class="check">
                            <input type="checkbox" name="create_database_if_missing" value="1" @checked(old('create_database_if_missing', $defaults['create_database_if_missing']))>
                            Veritabanı yoksa otomatik oluşturmayı dene
                        </label>
                    </div>

                    <div class="stack">
                        <label for="database_mode">Kurulum Tipi</label>
                        <select id="database_mode" name="database_mode">
                            <option value="migrate_seed" @selected(old('database_mode', $defaults['database_mode']) === 'migrate_seed')>Boş kurulum (migrate + seed)</option>
                            <option value="sql_import" @selected(old('database_mode') === 'sql_import')>SQL yedeği içe aktar</option>
                        </select>
                    </div>

                    <div class="stack" id="sqlImportBox" style="display: none;">
                        <label for="sql_file">SQL Dosyası (.sql)</label>
                        <input id="sql_file" type="file" name="sql_file" accept=".sql,.txt">

                        <div class="muted-box">
                            SQL dosyası yükleyebilir veya aşağıya SQL içeriğini yapıştırabilirsiniz.
                        </div>

                        <div class="stack">
                            <label for="sql_content">SQL İçeriği</label>
                            <textarea id="sql_content" name="sql_content" placeholder="CREATE TABLE ...">{{ old('sql_content') }}</textarea>
                        </div>
                    </div>

                    <div class="stack">
                        <button type="submit" class="btn">Kurulumu Başlat</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            (() => {
                const mode = document.getElementById('database_mode');
                const sqlBox = document.getElementById('sqlImportBox');
                if (!mode || !sqlBox) return;

                const sync = () => {
                    sqlBox.style.display = mode.value === 'sql_import' ? 'block' : 'none';
                };

                mode.addEventListener('change', sync);
                sync();
            })();
        </script>
    </body>
</html>

