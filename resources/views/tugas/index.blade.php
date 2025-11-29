<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Countdown Tugas Mahasiswa</title>
    @vite(['resources/css/style.css', 'resources/js/script.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
</head>

<body>

    {{-- NOTIFIKASI SERVER --}}
    @if(session('success'))
    <div class="notification show notification-success" style="display: flex; top: 20px; bottom: auto; z-index: 999999;">
        <div class="notification-icon"><i class="fas fa-check-circle"></i></div>
        <div class="notification-message">{{ session('success') }}</div>
        <button class="notification-close" onclick="this.parentElement.style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    @endif

    @if($errors->any())
    <div class="notification show notification-error" style="display: flex; top: 20px; bottom: auto; z-index: 999999;">
        <div class="notification-icon"><i class="fas fa-exclamation-circle"></i></div>
        <div class="notification-message">
            <ul style="margin: 0; padding-left: 15px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button class="notification-close" onclick="this.parentElement.style.display='none'"><i class="fas fa-times"></i></button>
    </div>
    @endif

    {{-- HEADER (HANYA JIKA LOGIN) --}}
    @auth
    <header style="display: flex;">
        <h1><i class="fas fa-tasks"></i> Countdown Tugas</h1>
        <nav>
            <a href="#" onclick="event.preventDefault(); showHomeSection()" class="active" id="homeLink"><i class="fas fa-home"></i> Beranda</a>
            <a href="#" onclick="event.preventDefault(); showAboutSection()" id="aboutLink"><i class="fas fa-info-circle"></i> Tentang</a>
            <a href="#" onclick="event.preventDefault(); showContactSection()" id="contactLink"><i class="fas fa-envelope"></i> Kontak</a>
            <a href="#" onclick="event.preventDefault(); showProfileSection()" id="profileLink"><i class="fas fa-user"></i> Profil</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();"><i class="fas fa-sign-out-alt"></i> Keluar</a>
            </form>
        </nav>
    </header>
    @endauth

    {{-- LOGIN & REGISTER (GUEST) --}}
    @guest
    <div class="login-section" id="loginSection" style="display: flex; width: 100%; min-height: 100vh;">
        <div class="login-container" style="margin: auto;">
            <div class="login-header"><i class="fas fa-tasks"></i><h1>Countdown Tugas</h1><p>Silakan Login untuk Mengelola Tugas</p></div>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group"><label><i class="fas fa-envelope"></i> Email</label><input type="email" name="email" required value="{{ old('email') }}"></div>
                <div class="form-group"><label><i class="fas fa-lock"></i> Password</label><input type="password" name="password" required></div>
                <button type="submit" class="btn btn-login"><i class="fas fa-sign-in-alt"></i> Masuk</button>
            </form>
            <div class="login-footer"><p>Belum punya akun? <a href="#" onclick="showRegisterPage(event)">Daftar di sini</a></p></div>
        </div>
    </div>

    <!-- REGISTER SECTION (ditambahkan) -->
    <div class="login-section" id="registerSection" style="display: none; width: 100%; min-height: 100vh;">
        <div class="login-container" style="margin: auto;">
            <div class="login-header"><i class="fas fa-user-plus"></i><h1>Daftar Akun</h1><p>Buat akun baru untuk mulai menggunakan aplikasi</p></div>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group"><label>Nama</label><input type="text" name="name" required value="{{ old('name') }}"></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" required value="{{ old('email') }}"></div>
                <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
                <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" required></div>
                <div class="modal-actions" style="margin-top:10px;">
                    <button type="button" class="btn btn-danger" onclick="showLoginPage(event)">Batal</button>
                    <button type="submit" class="btn btn-login">Daftar</button>
                </div>
            </form>
            <div class="login-footer"><p>Sudah punya akun? <a href="#" onclick="showLoginPage(event)">Login di sini</a></p></div>
        </div>
    </div>
    @endguest

    {{-- KONTEN UTAMA --}}
    @auth
    
    <section class="homepage" id="homepage" style="display: flex;">
        <div class="welcome-content" style="width: 100%;">
            <h1>Halo, {{ Auth::user()->name }}!</h1>
            <p>Semangat mengerjakan tugasnya!</p>
            <div class="welcome-buttons">
                {{-- KEMBALI MENGGUNAKAN TAG <a> AGAR CSS .welcome-btn BEKERJA --}}
                <a href="#" onclick="event.preventDefault(); showMainContent()" class="welcome-btn tasks"><i class="fas fa-tasks"></i> List Tugas</a>
                <a href="#" onclick="event.preventDefault(); showTaskHistory()" class="welcome-btn history"><i class="fas fa-history"></i> Riwayat</a>
            </div>
        </div>
    </section>

    <div class="container" id="mainContent" style="display: none;">
        <div class="toolbar">
            <div class="left-tools">
                <button class="btn" onclick="openAddTaskModal()"><i class="fas fa-plus"></i> Tambah Tugas</button>
                <div class="search-box"><i class="fas fa-search"></i><input type="text" id="searchInput" placeholder="Cari tugas..."></div>
            </div>
            <div class="right-tools">
                <div class="sort-selector">
                    <select id="sortBy">
                        <option value="deadline">Urutkan: Deadline</option>
                        <option value="name">Urutkan: Nama</option>
                        <option value="course">Urutkan: Mata Kuliah</option>
                    </select>
                </div>
                <button class="btn btn-view btn-round" id="viewToggleBtn" onclick="toggleView()"><i class="fas fa-th-large"></i></button>
                <button class="btn theme-toggle btn-round" onclick="toggleDarkMode()"><i class="fas fa-moon" id="themeIcon"></i></button>
            </div>
        </div>

        <div class="task-list" id="taskList">
            @php $pendingTasks = $tasks->where('completed', false); @endphp
            @forelse($pendingTasks as $task)
                @php $border = match($task->category) { 'exam' => 'var(--danger-color)', 'project' => 'var(--warning-color)', default => 'var(--accent-color)' }; @endphp
                <div class="task-card" style="border-left: 4px solid {{ $border }};"
                     data-title="{{ strtolower($task->title) }}"
                     data-course="{{ strtolower($task->course) }}"
                     data-deadline="{{ $task->deadline->format('Y-m-d H:i:s') }}"
                     data-created="{{ $task->created_at->format('Y-m-d H:i:s') }}">
                    <div class="countdown" style="background: var(--info-color)">{{ \Carbon\Carbon::parse($task->deadline)->diffForHumans() }}</div>
                    <div class="course-name">{{ $task->course }}</div>
                    <h3>{{ $task->title }}</h3>
                    <div class="task-details">
                        <p>{{ $task->description }}</p>
                        <div class="progress-container"><div class="progress-bar" style="width: 0%"></div></div>
                        <div class="task-meta"><i class="fas fa-clock"></i> {{ $task->deadline->format('d M Y, H:i') }}</div>
                        <div class="task-meta"><i class="fas fa-tag"></i> {{ ucfirst($task->category) }}</div>
                    </div>
                    <div class="task-actions">
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display:inline;">
                            @csrf @method('PUT') <input type="hidden" name="toggle_status" value="1">
                            <button type="submit" class="task-btn task-btn-complete"><i class="fas fa-check"></i> Selesai</button>
                        </form>
                        <button class="task-btn task-btn-edit" onclick='openEditTaskModal(@json($task))'><i class="fas fa-edit"></i> Edit</button>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus?');">
                            @csrf @method('DELETE') <button type="submit" class="task-btn task-btn-delete"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-clipboard-list" style="font-size: 4rem; color: #ccc;"></i>
                    <h3>Tidak ada tugas aktif</h3>
                </div>
            @endforelse
        </div>
    </div>

    <div class="history-section" id="historyContent" style="display: none;">
        <div class="history-header">
            <h1 class="history-title"><i class="fas fa-history"></i> Riwayat Tugas</h1>
            <div class="history-controls">
                <button class="btn" onclick="if(confirm('Hapus semua riwayat?')) document.getElementById('clearHistoryForm').submit()">
                    <i class="fas fa-trash"></i> Hapus Riwayat
                </button>
                <form id="clearHistoryForm" action="#" method="POST" style="display:none;">@csrf @method('DELETE')</form>
                <button class="btn" onclick="showMainContent()"><i class="fas fa-arrow-left"></i> Kembali</button>
            </div>
        </div>
        <div class="task-list">
            @php $completedTasks = $tasks->where('completed', true); @endphp
            <div class="history-stats" style="margin-bottom: 20px;">
                <div class="stat-card"><div class="stat-value">{{ $completedTasks->count() }}</div><div class="stat-label">Tugas Selesai</div></div>
            </div>
            @forelse($completedTasks as $task)
                <div class="task-card" style="opacity: 0.8; border-left: 4px solid var(--success-color);">
                    <div class="countdown" style="background: var(--success-color)">Selesai</div>
                    <h3 style="text-decoration: line-through;">{{ $task->title }}</h3>
                    <div class="task-details"><div class="completed-date"><i class="fas fa-check-circle"></i> Selesai: {{ $task->updated_at->format('d M Y') }}</div></div>
                    <div class="task-actions">
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display:inline;">
                            @csrf @method('PUT') <input type="hidden" name="toggle_status" value="1">
                            <button type="submit" class="task-btn" style="background: var(--info-color); color:white;"><i class="fas fa-undo"></i> Batal</button>
                        </form>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus permanen?');">
                            @csrf @method('DELETE') <button type="submit" class="task-btn task-btn-delete"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty-state"><h3>Belum ada riwayat</h3></div>
            @endforelse
        </div>
    </div>

    <div class="profile-section" id="profileSection" style="display: none;">
        <div class="profile-container">
            <div class="profile-header">
                <div class="profile-avatar"><i class="fas fa-user-circle"></i></div>
                <h2>{{ Auth::user()->name }}</h2>
                <p>{{ Auth::user()->email }}</p>
            </div>
            <div class="profile-info">
                <h3><i class="fas fa-info-circle"></i> Informasi Akun</h3>
                <div class="info-item"><span class="info-label">Nama:</span><span>{{ Auth::user()->name }}</span></div>
                <div class="info-item"><span class="info-label">Email:</span><span>{{ Auth::user()->email }}</span></div>
                <div class="info-item"><span class="info-label">Bergabung:</span><span>{{ Auth::user()->created_at->format('d M Y') }}</span></div>
            </div>
            <div class="profile-actions">
                <button class="btn" onclick="showEditProfileModal()"><i class="fas fa-edit"></i> Edit Profil</button>
                <button class="btn btn-danger" onclick="showChangePasswordModal()"><i class="fas fa-key"></i> Ubah Password</button>
                <a href="#" class="btn" onclick="event.preventDefault(); showHomeSection()"><i class="fas fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </div>
    
    <div class="about-section" id="aboutSection" style="display: none;">
        <h2><i class="fas fa-info-circle"></i> Tentang Aplikasi Countdown Tugas</h2>
        <p>Aplikasi ini dikembangkan sebagai proyek akhir semester untuk mata kuliah Pemrograman Web. Tujuan utama aplikasi ini adalah membantu mahasiswa dalam mengelola dan memantau deadline tugas-tugas kuliah mereka secara lebih efektif.</p>
        <h3>Fitur Utama:</h3>
        <ul>
            <li><strong>Manajemen Tugas:</strong> Tambah, edit, dan hapus tugas dengan informasi lengkap.</li>
            <li><strong>Countdown Otomatis:</strong> Menampilkan waktu tersisa hingga deadline.</li>
            <li><strong>Penyimpanan Database:</strong> Data tugas disimpan aman di server database (MySQL).</li>
        </ul>
        <h3>Tujuan Pembuatan:</h3>
        <ol>
            <li>Menerapkan konsep-konsep pemrograman web (Laravel MVC).</li>
            <li>Menciptakan solusi nyata untuk masalah manajemen waktu.</li>
        </ol>
        <div class="team-members">
             <div class="team-member">
                <h4><i class="fas fa-users"></i> Kelompok</h4>
                <ul>
                    <li>Raffi Putra Nugraha (245150700111004)</li>
                    <li>Constanta Brian Krisna (245150707111017)</li>
                    <li>Steven Satria Rumahorbo (245150700111010)</li>
                    <li>Hasan Huzaifi (245150700111003)</li>
                </ul>
            </div>
            <div class="team-member">
                <h4><i class="fas fa-book"></i> Informasi Kuliah</h4>
                <p><strong>Mata Kuliah:</strong> Pengembangan Aplikasi Web</p>
                <p><strong>Dosen Pengampu:</strong> Buce Trias Hanggara</p>
                <p><strong>Semester:</strong> Ganjil 2025/2026</p>
            </div>
        </div>
        {{-- KEMBALI MENGGUNAKAN CLASS back-btn DAN TAG <a> (SESUAI ASLI) --}}
        <a href="#" class="back-btn" id="backBtn" onclick="event.preventDefault(); showHomeSection()"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
    </div>

    <div class="contact-section" id="contactSection" style="display: none;">
        <h2><i class="fas fa-envelope"></i> Kontak Kami</h2>
        
        <p>Berikut adalah informasi kontak anggota tim pengembang aplikasi ini:</p>
        
        <ul class="contact-list">
            <li>
                <div class="contact-name">Raffi Putra Nugraha</div>
                <div class="contact-email">
                    <a href="mailto:raffipn26@student.ub.ac.id">raffipn26@student.ub.ac.id</a>
                </div>
            </li>
            <li>
                <div class="contact-name">Constanta Brian Krisna</div>
                <div class="contact-email">
                    <a href="mailto:anggota2@example.com">briankrisna@student.ub.ac.id</a>
                </div>
            </li>
            <li>
                <div class="contact-name">Steven Satria Rumahorbo</div>
                <div class="contact-email">
                    <a href="mailto:stevensatriar@student.ub.ac.id">stevensatriar@student.ub.ac.id</a>
                </div>
            </li>
            <li>
                <div class="contact-name">Hasan Huzaifi</div>
                <div class="contact-email">
                    <a href="mailto:hasanhuzaifi@student.ub.ac.id">hasanhuzaifi@student.ub.ac.id</a>
                </div>
            </li>
        </ul>
        
        <p>Untuk pertanyaan lebih lanjut tentang aplikasi ini, silakan hubungi salah satu anggota tim di atas.</p>
        <a href="#" class="back-btn" id="backBtnContact" onclick="event.preventDefault(); showHomeSection()"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>
    </div>
    @endauth

    {{-- MODAL FORM (TETAP SAMA, KARENA INI SUDAH BENAR UNTUK LARAVEL) --}}
    @auth
    <div class="modal" id="taskModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
            <h2 id="modalTitle">Tambah Tugas</h2>
            <form id="taskForm" action="{{ route('tasks.store') }}" method="POST">
                @csrf <div id="methodField"></div>
                <div class="form-group"><label>Mata Kuliah</label><input type="text" name="course" id="taskCourse" required></div>
                <div class="form-group"><label>Judul Tugas</label><input type="text" name="title" id="taskTitle" required></div>
                <div class="form-group"><label>Deskripsi</label><textarea name="description" id="taskDesc" rows="3"></textarea></div>
                <div class="form-group"><label>Deadline</label><input type="datetime-local" name="deadline" id="taskDeadline" required></div>
                <div class="form-group"><label>Kategori</label>
                    <select name="category" id="taskCategory">
                        <option value="academic">Akademik</option><option value="project">Proyek</option><option value="exam">Ujian</option><option value="other">Lainnya</option>
                    </select>
                </div>
                <div class="modal-actions"><button type="button" class="btn btn-danger" onclick="closeModal()">Batal</button><button type="submit" class="btn">Simpan</button></div>
            </form>
        </div>
    </div>

    <div class="modal" id="editProfileModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeEditProfileModal()"><i class="fas fa-times"></i></button>
            <h2>Edit Profil</h2>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PATCH')
                <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" id="editName" value="{{ Auth::user()->name }}" required></div>
                <div class="form-group"><label>Email</label><input type="email" name="email" id="editEmail" value="{{ Auth::user()->email }}" required></div>
                <div class="modal-actions"><button type="button" class="btn btn-danger" onclick="closeEditProfileModal()">Batal</button><button type="submit" class="btn">Simpan</button></div>
            </form>
        </div>
    </div>

    <div class="modal" id="changePasswordModal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeChangePasswordModal()"><i class="fas fa-times"></i></button>
            <h2>Ubah Password</h2>
            <form method="POST" action="{{ route('password.update') }}">
                @csrf @method('PUT')
                <div class="form-group"><label>Password Saat Ini</label><input type="password" name="current_password" required></div>
                <div class="form-group"><label>Password Baru</label><input type="password" name="password" required></div>
                <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" required></div>
                <div class="modal-actions"><button type="button" class="btn btn-danger" onclick="closeChangePasswordModal()">Batal</button><button type="submit" class="btn">Ubah Password</button></div>
            </form>
        </div>
    </div>
    @endauth

    <footer>
        <div><strong><i class="fas fa-users"></i> Kelompok</strong><br />Proyek Akhir Semester</div>
        <div><strong><i class="fas fa-envelope"></i> Prodi:</strong><br />Pengembangan Aplikasi Web</div>
        <div><strong><i class="fas fa-calendar-alt"></i> Tahun:</strong><br />2025</div>
    </footer>

</body>
</html>