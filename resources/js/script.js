// ===============================================
// 1. UTILITIES & CONFIG
// ===============================================
const getEl = (id) => document.getElementById(id);

// Debounce untuk Search
function debounce(func, wait) {
    let timeout;
    return (...args) => {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}

// ===============================================
// 2. INITIALIZATION & LISTENERS
// ===============================================
document.addEventListener("DOMContentLoaded", () => {
    // Init Notifikasi Auto-Close
    const notif = document.querySelector('.notification');
    if (notif) setTimeout(() => notif.classList.remove('show'), 3000);

    // Keyboard ESC
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            closeModal();
            closeConfirmModal();
        }
    });
    
    // Init Dark Mode
    if (localStorage.getItem("darkMode") === "true") {
        document.body.classList.add("dark-mode");
        if(getEl("themeIcon")) getEl("themeIcon").className = "fas fa-sun";
    }
    
    // Init View Mode (Grid/List)
    if (localStorage.getItem("gridView") === "true") {
        if(getEl("taskList")) getEl("taskList").classList.add("grid-view");
        if(getEl("viewToggleBtn")) getEl("viewToggleBtn").innerHTML = "<i class='fas fa-list'></i>";
    }

    // Bind Search & Sort
    const searchInput = getEl("searchInput");
    if (searchInput) {
        searchInput.addEventListener("input", debounce(() => filterTasksClientSide(), 300));
    }
    const sortBy = getEl("sortBy");
    if (sortBy) {
        sortBy.addEventListener("change", () => filterTasksClientSide());
    }
});


// ===============================================
// 3. UI LOGIC (Dark Mode, View, Search, Sort)
// ===============================================

function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
    const isDark = document.body.classList.contains("dark-mode");
    localStorage.setItem("darkMode", isDark);
    
    const icon = getEl("themeIcon");
    if(icon) icon.className = isDark ? "fas fa-sun" : "fas fa-moon";
}

function toggleView() {
    const list = getEl("taskList");
    const btn = getEl("viewToggleBtn");
    if(list) {
        list.classList.toggle("grid-view");
        const isGrid = list.classList.contains("grid-view");
        localStorage.setItem("gridView", isGrid);
        if(btn) btn.innerHTML = isGrid ? "<i class='fas fa-list'></i>" : "<i class='fas fa-th-large'></i>";
    }
}

function filterTasksClientSide() {
    const searchInput = getEl("searchInput").value.toLowerCase();
    const sortType = getEl("sortBy").value;
    const taskCards = document.querySelectorAll("#taskList .task-card");
    const taskContainer = getEl("taskList");
    
    // 1. Filtering
    let tasksArray = Array.from(taskCards);
    tasksArray.forEach(card => {
        const title = card.querySelector("h3").innerText.toLowerCase();
        const course = card.querySelector(".course-name").innerText.toLowerCase();
        const desc = card.querySelector(".task-details p") ? card.querySelector(".task-details p").innerText.toLowerCase() : "";
        
        if (title.includes(searchInput) || course.includes(searchInput) || desc.includes(searchInput)) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });

    // 2. Sorting (Simple DOM Sort)
    tasksArray.sort((a, b) => {
        if (sortType === "deadline") {
            // Asumsi deadline ada di atribut data (kita perlu tambahkan di Blade)
            const dateA = new Date(a.dataset.deadline);
            const dateB = new Date(b.dataset.deadline);
            return dateA - dateB;
        } else if (sortType === "name") {
            const titleA = a.querySelector("h3").innerText.toLowerCase();
            const titleB = b.querySelector("h3").innerText.toLowerCase();
            return titleA.localeCompare(titleB);
        } else if (sortType === "course") {
            const courseA = a.querySelector(".course-name").innerText.toLowerCase();
            const courseB = b.querySelector(".course-name").innerText.toLowerCase();
            return courseA.localeCompare(courseB);
        }
        return 0;
    });

    // Re-append sorted elements
    tasksArray.forEach(card => taskContainer.appendChild(card));
}

// ===============================================
// 4. NAVIGASI & MODALS (CRUD)
// ===============================================

function showSection(id) {
    // Hapus active class dari semua nav link
    document.querySelectorAll('nav a').forEach(link => {
        link.classList.remove('active');
    });
    
    // Tambahkan active class ke link yang sesuai
    const navMap = {
        'homepage': 'homeLink',
        'mainContent': 'tasksLink',
        'historyContent': 'historyLink',
        'profileSection': 'profileLink',
        'aboutSection': 'aboutLink',
        'contactSection': 'contactLink'
    };
    
    if(navMap[id]) {
        const link = getEl(navMap[id]);
        if(link) link.classList.add('active');
    }
    
    // Sembunyikan semua section
    ['homepage', 'mainContent', 'historyContent', 'aboutSection', 'contactSection', 'profileSection'].forEach(sec => {
        if(getEl(sec)) getEl(sec).style.display = 'none';
    });
    
    // Tampilkan section yang dipilih
    if(getEl(id)) getEl(id).style.display = (id === 'homepage') ? 'flex' : 'block';
    window.scrollTo(0,0);
}

// Modals
window.openAddTaskModal = function() {
    const modal = getEl("taskModal");
    const form = getEl("taskForm");
    if(form) {
        form.reset();
        form.action = "/tasks"; 
        if(getEl("methodField")) getEl("methodField").innerHTML = ""; 
    }
    if(getEl("modalTitle")) getEl("modalTitle").textContent = "Tambah Tugas Baru";
    
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    if(getEl("taskDeadline")) getEl("taskDeadline").value = now.toISOString().slice(0,16);
    
    if(modal) modal.classList.add("active");
}

window.openEditTaskModal = function(task) {
    const modal = getEl("taskModal");
    const form = getEl("taskForm");
    if(getEl("taskCourse")) getEl("taskCourse").value = task.course;
    if(getEl("taskTitle")) getEl("taskTitle").value = task.title;
    if(getEl("taskDesc")) getEl("taskDesc").value = task.description;
    if(getEl("taskDeadline")) getEl("taskDeadline").value = task.deadline.replace(' ', 'T').slice(0, 16);
    if(getEl("taskCategory")) getEl("taskCategory").value = task.category;
    if(form) form.action = `/tasks/${task.id}`;
    if(getEl("methodField")) getEl("methodField").innerHTML = '<input type="hidden" name="_method" value="PUT">';
    if(getEl("modalTitle")) getEl("modalTitle").textContent = "Edit Tugas";
    if(modal) modal.classList.add("active");
}

window.openConfirmModal = function(taskId) {
    const modal = getEl("confirmModal");
    const form = getEl("deleteForm");
    if(form) form.action = `/tasks/${taskId}`;
    if(modal) modal.classList.add("active");
}

// TAMBAHKAN FUNGSI PROFIL & PASSWORD DI SINI
window.showEditProfileModal = function() {
    const modal = getEl("editProfileModal");
    if(modal) modal.classList.add("active");
}

window.closeEditProfileModal = function() {
    const modal = getEl("editProfileModal");
    if(modal) modal.classList.remove("active");
}

window.showChangePasswordModal = function() {
    const modal = getEl("changePasswordModal");
    if(modal) modal.classList.add("active");
}

window.closeChangePasswordModal = function() {
    const modal = getEl("changePasswordModal");
    if(modal) modal.classList.remove("active");
}

window.closeModal = function() { if(getEl("taskModal")) getEl("taskModal").classList.remove("active"); }
window.closeConfirmModal = function() { if(getEl("confirmModal")) getEl("confirmModal").classList.remove("active"); }

// Exports
window.showMainContent = () => showSection('mainContent');
window.showTaskHistory = () => showSection('historyContent');
window.showAboutSection = () => showSection('aboutSection');
window.showContactSection = () => showSection('contactSection');
window.showProfileSection = () => showSection('profileSection');
window.showHomeSection = () => showSection('homepage');

window.toggleDarkMode = toggleDarkMode;
window.toggleView = toggleView;
window.filterTasksClientSide = filterTasksClientSide;

// Auth Switching (UI Only)
window.showRegisterPage = (e) => {
    if (e) e.preventDefault();
    const login = getEl('loginSection');
    const reg = getEl('registerSection');
    if (login) login.style.display = 'none';
    if (reg) reg.style.display = 'flex';
}
window.showLoginPage = (e) => {
    if (e) e.preventDefault();
    const login = getEl('loginSection');
    const reg = getEl('registerSection');
    if (reg) reg.style.display = 'none';
    if (login) login.style.display = 'flex';
}

// ===============================================
// 5. DEADLINE PROGRESS BAR
// ===============================================

function updateDeadlineProgress() {
    const taskCards = document.querySelectorAll(".task-card");
    
    taskCards.forEach(card => {
        const deadlineStr = card.getAttribute("data-deadline");
        if (!deadlineStr) return;

        // pastikan format ISO untuk Date parsing
        const deadline = new Date(deadlineStr.replace(' ', 'T'));
        const now = new Date();
        
        const createdStr = card.getAttribute("data-created");
        const created = createdStr ? new Date(createdStr.replace(' ', 'T')) : new Date(deadline.getTime() - 7 * 24 * 60 * 60 * 1000);
        
        const totalTime = deadline - created;
        const remainingTime = deadline - now;
        const elapsedTime = now - created;
        
        const progressPercent = totalTime > 0 
            ? Math.max(0, Math.min(100, (elapsedTime / totalTime) * 100))
            : 100;
        
        // ADAPT: gunakan .progress-bar (sesuai HTML)
        const progressBar = card.querySelector(".progress-bar");
        if (progressBar) {
            progressBar.style.width = progressPercent + "%";
            
            if (remainingTime <= 0) {
                progressBar.style.backgroundColor = "#ef476f";
            } else if (remainingTime <= 24 * 60 * 60 * 1000) {
                progressBar.style.backgroundColor = "#ffa500";
            } else if (remainingTime <= 3 * 24 * 60 * 60 * 1000) {
                progressBar.style.backgroundColor = "#ffd60a";
            } else {
                progressBar.style.backgroundColor = "#06d6a0";
            }
        }
    });
}

// Update progress bar setiap 10 detik
setInterval(updateDeadlineProgress, 10000);

// Update saat halaman dimuat
document.addEventListener("DOMContentLoaded", () => {
    updateDeadlineProgress();
});