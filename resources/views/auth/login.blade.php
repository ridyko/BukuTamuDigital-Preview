<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — {{ $appName }} {{ $appOrg }}</title>
    @if($appFav)
        <link rel="icon" type="image/png" href="{{ $appFav }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0b1120;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            position: relative;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 40px 16px;
        }

        /* Animated background */
        .bg-grid {
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(59,130,246,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59,130,246,0.04) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        .bg-glow {
            position: fixed;
            width: 600px; height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59,130,246,0.08) 0%, transparent 70%);
            top: -200px; left: -200px;
            animation: float 8s ease-in-out infinite;
        }
        .bg-glow2 {
            position: fixed;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(139,92,246,0.06) 0%, transparent 70%);
            bottom: -100px; right: -100px;
            animation: float 10s ease-in-out infinite reverse;
        }
        @keyframes float {
            0%, 100% { transform: translate(0,0); }
            50% { transform: translate(30px, 20px); }
        }

        /* Card */
        .login-wrap {
            position: relative; z-index: 1;
            width: 100%; max-width: 520px;
        }
        .login-card {
            background: rgba(17,24,39,0.95);
            border: 1px solid rgba(31,45,74,0.8);
            border-radius: 20px;
            padding: 40px 36px;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            animation: slideUp .4s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-logo {
            text-align: center; margin-bottom: 32px;
        }
        .login-logo .icon-wrap {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; margin: 0 auto 16px;
            box-shadow: 0 8px 24px rgba(59,130,246,0.3);
        }
        .login-logo h1 { font-size: 20px; font-weight: 700; color: #f1f5f9; }
        .login-logo p  { font-size: 13px; color: #64748b; margin-top: 4px; }

        /* Form */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block; font-size: 12.5px; font-weight: 600;
            color: #94a3b8; margin-bottom: 7px;
        }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #4b6074; font-size: 14px;
        }
        .form-input {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid #1f2d4a;
            border-radius: 10px;
            padding: 11px 14px 11px 40px;
            color: #f1f5f9;
            font-size: 14px; font-family: 'Inter', sans-serif;
            outline: none; transition: border-color .2s, box-shadow .2s;
        }
        .form-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.12);
        }
        .form-input::placeholder { color: #374151; }
        .error-msg {
            font-size: 12px; color: #fb7185;
            margin-top: 5px; display: flex; align-items: center; gap: 4px;
        }

        .remember-row {
            display: flex; align-items: center; gap: 8px;
            margin-bottom: 22px;
        }
        .remember-row input { accent-color: #3b82f6; width: 15px; height: 15px; }
        .remember-row label { font-size: 12.5px; color: #64748b; cursor: pointer; }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #3b82f6, #6366f1);
            border: none; border-radius: 10px;
            color: white; font-size: 14px; font-weight: 600;
            padding: 13px; cursor: pointer;
            transition: opacity .2s, transform .15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            font-family: 'Inter', sans-serif;
        }
        .btn-login:hover { opacity: .9; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .login-footer {
            text-align: center; margin-top: 24px;
            font-size: 12px; color: #374151;
        }
        .login-footer span { color: #4b6074; }

        /* Demo Credentials Panel */
        .demo-panel {
            margin-top: 16px;
            background: rgba(245, 158, 11, 0.05);
            border: 1px solid rgba(245, 158, 11, 0.25);
            border-radius: 16px;
            padding: 18px 20px 16px;
            backdrop-filter: blur(10px);
        }
        .demo-header {
            font-size: 12px; font-weight: 700; color: #f59e0b;
            text-transform: uppercase; letter-spacing: .6px;
            display: flex; align-items: center;
            margin-bottom: 8px;
        }
        .demo-badge {
            background: rgba(245,158,11,0.12);
            border: 1px solid rgba(245,158,11,0.3);
            border-radius: 6px; padding: 5px 10px;
            font-size: 11px; color: #fbbf24;
            margin-bottom: 14px;
            display: flex; align-items: center; gap: 6px;
        }
        .demo-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
        }
        .demo-role-block { }
        .demo-role-label {
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: .5px; padding: 3px 8px; border-radius: 4px;
            margin-bottom: 5px; display: flex; align-items: center; gap: 5px;
            width: fit-content;
        }
        .role-super        { background: rgba(139,92,246,0.15); color: #a78bfa; }
        .role-receptionist { background: rgba(59,130,246,0.15);  color: #60a5fa; }
        .role-staff        { background: rgba(16,185,129,0.15);   color: #34d399; }

        .demo-cred {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 8px; padding: 8px 10px;
            cursor: pointer; transition: all .2s;
            position: relative;
        }
        .demo-cred:hover {
            background: rgba(255,255,255,0.08);
            border-color: rgba(245,158,11,0.4);
            transform: translateY(-1px);
        }
        .demo-cred-email {
            font-size: 11px; color: #94a3b8;
            word-break: break-all; margin-bottom: 3px;
            display: flex; align-items: center; gap: 5px;
        }
        .demo-cred-pass {
            font-size: 11px; color: #64748b;
            display: flex; align-items: center; gap: 5px;
        }
        .demo-click-hint {
            font-size: 10px; color: #f59e0b; margin-top: 5px;
            text-align: right; opacity: 0; transition: opacity .2s;
        }
        .demo-cred:hover .demo-click-hint { opacity: 1; }
    </style>

</head>
<body>
    <div class="bg-grid"></div>
    <div class="bg-glow"></div>
    <div class="bg-glow2"></div>

    <div class="login-wrap">
        <div class="login-card">
            <div class="login-logo">
                @if($appLogo)
                    <img src="{{ $appLogo }}" style="height: 60px; margin-bottom: 20px; object-fit: contain">
                @else
                    <div class="icon-wrap">🏫</div>
                @endif
                <h1>{{ $appName }}</h1>
                <p>{{ $appOrg }}</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope input-icon"></i>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            value="{{ old('email') }}"
                            placeholder="{{ 'nama@'.$appEmailDomain }}"
                            autofocus
                            autocomplete="email"
                        >
                    </div>
                    @error('email')
                        <div class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                        >
                    </div>
                    @error('password')
                        <div class="error-msg"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>
                    @enderror
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Masuk ke Dashboard
                </button>
            </form>

            <div class="login-footer">
                <span>{{ $gSettings['app_footer'] ?? '© '.date('Y').' '.$appOrg.' — '.$appName }}</span>
            </div>
        </div>

        {{-- Demo Credentials Panel --}}
        @php
            $d = $appEmailDomain;
            $demoAccounts = [
                ['role'=>'superadmin', 'email'=>'admin@'.$d,         'pass'=>'admin123',  'label'=>'Super Admin',          'jabatan'=>'Administrator Sistem'],
                ['role'=>'receptionist','email'=>'resepsionis@'.$d,   'pass'=>'resep123',  'label'=>'Resepsionis',          'jabatan'=>'Front Desk / Satpam'],
                ['role'=>'staff',      'email'=>'budi@'.$d,          'pass'=>'staff123',  'label'=>'Staf',                 'jabatan'=>'Manager IT Infrastructure'],
                ['role'=>'staff',      'email'=>'dewi@'.$d,          'pass'=>'staff123',  'label'=>'Staf',                 'jabatan'=>'HR & GA Manager'],
                ['role'=>'staff',      'email'=>'ahmad@'.$d,         'pass'=>'staff123',  'label'=>'Staf',                 'jabatan'=>'Software Engineer'],
                ['role'=>'staff',      'email'=>'sri@'.$d,           'pass'=>'staff123',  'label'=>'Staf',                 'jabatan'=>'Finance & Accounting'],
                ['role'=>'staff',      'email'=>'hendra@'.$d,        'pass'=>'staff123',  'label'=>'Staf',                 'jabatan'=>'Network & Security'],
                ['role'=>'staff',      'email'=>'rina@'.$d,          'pass'=>'staff123',  'label'=>'Staf',                 'jabatan'=>'HR Specialist'],
                ['role'=>'staff',      'email'=>'direktur@'.$d,      'pass'=>'staff123',  'label'=>'Staf',                 'jabatan'=>'Direktur Utama'],
                ['role'=>'staff',      'email'=>'operasional@'.$d,   'pass'=>'staff123',  'label'=>'Staf',                 'jabatan'=>'Manajer Operasional'],
            ];
            $roleColors = [
                'superadmin'   => ['bg'=>'rgba(139,92,246,0.15)',  'color'=>'#a78bfa', 'icon'=>'fa-shield-halved'],
                'receptionist' => ['bg'=>'rgba(59,130,246,0.15)',  'color'=>'#60a5fa', 'icon'=>'fa-headset'],
                'staff'        => ['bg'=>'rgba(16,185,129,0.15)',  'color'=>'#34d399', 'icon'=>'fa-user-tie'],
            ];
        @endphp
        <div class="demo-panel" style="margin-top:16px">
            <div class="demo-header">
                <i class="fas fa-flask" style="color:#f59e0b;margin-right:6px"></i>
                <span>Akun Demo — Uji Coba Sistem</span>
            </div>
            <div class="demo-badge">
                <i class="fas fa-triangle-exclamation"></i>&nbsp; Data direset otomatis setiap pukul <strong>23:00 WIB</strong>
            </div>

            {{-- Table-style credentials list --}}
            <table style="width:100%;border-collapse:collapse;font-size:11px">
                <thead>
                    <tr style="border-bottom:1px solid rgba(255,255,255,0.08)">
                        <th style="padding:5px 6px;text-align:left;color:#64748b;font-weight:600;font-size:10px;text-transform:uppercase;letter-spacing:.5px">Role</th>
                        <th style="padding:5px 6px;text-align:left;color:#64748b;font-weight:600;font-size:10px;text-transform:uppercase;letter-spacing:.5px">Email / Password</th>
                        <th style="padding:5px 6px;text-align:left;color:#64748b;font-weight:600;font-size:10px;text-transform:uppercase;letter-spacing:.5px">Jabatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($demoAccounts as $acc)
                    @php $rc = $roleColors[$acc['role']]; @endphp
                    <tr class="demo-cred-row" data-email="{{ $acc['email'] }}" data-pass="{{ $acc['pass'] }}"
                        style="border-bottom:1px solid rgba(255,255,255,0.04);cursor:pointer;transition:background .15s"
                        title="Klik untuk isi otomatis">
                        <td style="padding:7px 6px">
                            <span style="background:{{ $rc['bg'] }};color:{{ $rc['color'] }};padding:2px 6px;border-radius:4px;font-size:10px;font-weight:700;white-space:nowrap">
                                <i class="fas {{ $rc['icon'] }}"></i> {{ $acc['label'] }}
                            </span>
                        </td>
                        <td style="padding:7px 6px">
                            <div style="color:#94a3b8;margin-bottom:2px"><i class="fas fa-envelope" style="width:12px;opacity:.6"></i> {{ $acc['email'] }}</div>
                            <div style="color:#475569"><i class="fas fa-key" style="width:12px;opacity:.6"></i> {{ $acc['pass'] }}</div>
                        </td>
                        <td style="padding:7px 6px;color:#64748b;font-size:10px">{{ $acc['jabatan'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="text-align:center;margin-top:10px;font-size:10px;color:#374151">
                <i class="fas fa-hand-pointer" style="color:#f59e0b"></i> Klik baris akun untuk isi form login otomatis
            </div>
        </div>
    </div>

    <script>
        // Auto-fill login dari demo credentials panel
        document.querySelectorAll('.demo-cred-row').forEach(function(el) {
            el.addEventListener('mouseenter', function() {
                this.style.background = 'rgba(245,158,11,0.08)';
            });
            el.addEventListener('mouseleave', function() {
                this.style.background = '';
            });
            el.addEventListener('click', function() {
                var email    = this.dataset.email;
                var password = this.dataset.pass;
                document.getElementById('email').value    = email;
                document.getElementById('password').value = password;
                // Scroll up ke form
                document.getElementById('email').scrollIntoView({ behavior: 'smooth', block: 'center' });
                // Highlight fields briefly
                ['email','password'].forEach(function(id) {
                    var input = document.getElementById(id);
                    input.style.borderColor = '#f59e0b';
                    input.style.boxShadow   = '0 0 0 3px rgba(245,158,11,0.2)';
                    setTimeout(function() {
                        input.style.borderColor = '';
                        input.style.boxShadow   = '';
                    }, 1500);
                });
            });
        });
    </script>
</body>
</html>
