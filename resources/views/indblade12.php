<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Countdown Tugas Mahasiswa</title>

    {{-- Vite Assets --}}
    @vite(['resources/css/style.css', 'resources/js/script.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
</head>

<body>

    {{-- 1. HEADER (Hanya muncul jika USER SUDAH LOGIN) --}}
    @auth
    <header style="display: flex;">
        <h1><i class="fas fa-tasks"></i> Countdown Tugas</h1>
        <nav>
            <a href="#" id="homeLink" class="active"><i class="fas fa-home"></i> Beranda</a>
            <a href="#tentang" id="aboutLink"><i class="fas fa-info-circle"></i> Tentang</a>
            
            {{-- Form Logout (Metode Laravel) --}}
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
            </form>
        </nav>
    </header>
    @endauth

    {{-- 2. PESAN SUKSES / ERROR (Dari Controller) --}}
    @if(session('success'))
    <div class="notification show notification-success" style="top: 20px; bottom: auto;">
        <div class="notification-icon"><i class="fas fa-check-circle"></i></div>
        <div class="notification-message">{{ session('success') }}</div>
    </div>
    @endif

    @if($errors->any())
    <div class="notification show notification-error" style="top: 80px; bottom: auto;">
        <div class="notification-icon"><i class="fas fa-exclamation-circle"></i></div>
        <div class="notification-message">
            <ul style="margin: 0; padding-left: 15px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif


    {{-- 3. TAMPILAN UNTUK PENGGUNA BELUM LOGIN (GUEST) --}}
    @guest
    <div class="login-section" id="loginSection" style="display: flex;">
        <div class="login-container">
            <div class="login-header">
                <i class="fas fa-tasks"></i>
                <h1>Countdown Tugas</h1>
                <p>Silakan Login untuk Mengelola Tugas</p>
            </div>
            
            {{-- Form Login Laravel Breeze --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" required placeholder="Email Anda">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required placeholder="Password">
                </div>
                <button type="submit" class="btn btn-login"><i class="fas fa-sign-in-alt"></i> Masuk</button>
            </form>
            
            <div class="login-footer">
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
            </div>
        </div>
    </div>
    @endguest


    {{-- 4. TAMPILAN UTAMA (HANYA UNTUK USER LOGIN) --}}
    @auth
    <div class="container" id="mainContent" style="display: block;">
        <div class="toolbar">
            <div class="left-tools">
                <button class="btn" onclick="openAddTaskModal()">
                    <i class="fas fa-plus"></i> Tambah Tugas
                </button>
            </div>
            <div class="right-tools">
                <div class="sort-selector">
                    <select id="sortBy">
                        <option value="deadline">Urutkan: Deadline</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- DAFTAR TUGAS DARI DATABASE (BLADE LOOP) --}}
        <div class="task-list" id="taskList">
            
            @forelse($tasks as $task)
                <div class="task-card" style="border-left: 4px solid var(--accent-color);">
                    {{-- Hitung mundur sederhana --}}
                    <div class="countdown" style="background: var(--accent-color)">
                        {{ \Carbon\Carbon::parse($task->deadline)->diffForHumans() }}
                    </div>

                    <div class="course-name">{{ $task->course }}</div>
                    <h3>{{ $task->title }}</h3>
                    
                    <div class="task-details">
                        @if($task->description)
                            <p>{{ $task->description }}</p>
                        @endif
                        <div class="task-meta">
                            <i class="fas fa-calendar-alt"></i> 
                            {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y, H:i') }}
                        </div>
                        <div class="task-meta">
                            <i class="fas fa-tag"></i> {{ $task->category }}
                        </div>
                    </div>

                    <div class="task-actions">
                        <button class="task-btn task-btn-complete">
                            <i class="fas fa-check"></i> Selesai
                        </button>
                        {{-- Form Delete (Untuk nanti) --}}
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>Tidak ada tugas</h3>
                    <p>Selamat! Anda tidak memiliki tugas tertunda.</p>
                </div>
            @endforelse

        </div>
    </div>
    @endauth


    {{-- 5. MODAL TAMBAH TUGAS (Form mengarah ke Laravel Store) --}}
    <div class="modal" id="taskModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
            <h2 id="modalTitle">Tambah Tugas Baru</h2>
            
            {{-- ACTION FORM MENGARAH KE ROUTE LARAVEL --}}
            <form id="taskForm" action="{{ route('tasks.store') }}" method="POST">
                @csrf {{-- Token Keamanan Wajib --}}
                
                <div class="form-group">
                    <label>Mata Kuliah</label>
                    <input type="text" name="course" required placeholder="Contoh: Pemrograman Web">
                </div>
                <div class="form-group">
                    <label>Judul Tugas</label>
                    <input type="text" name="title" required placeholder="Contoh: Membuat Laporan">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Deadline</label>
                    <input type="datetime-local" name="deadline" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category">
                        <option value="academic">Akademik</option>
                        <option value="project">Proyek</option>
                        <option value="exam">Ujian</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-danger" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn">Simpan ke Database</button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <div><strong>Proyek Akhir Semester</strong><br />Pengembangan Aplikasi Web 2025</div>
    </footer>

</body>
</html>