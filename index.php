<?php
// --- BACKEND LOGIC: Handle saving data if this is an AJAX POST request ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'save') {
    header('Content-Type: application/json');
    $jsonData = file_get_contents('php://input');

    $decodedData = json_decode($jsonData);
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid JSON payload received."]);
        exit;
    }

    $targetFile = 'menu.json';
    $bytesWritten = file_put_contents($targetFile, $jsonData);

    if ($bytesWritten !== false) {
        http_response_code(200);
        echo json_encode(["success" => true, "message" => "Menu successfully updated on the server."]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Failed to write to menu.json. Please check your folder's write permissions."]);
    }
    // Exit immediately so we don't send the HTML structure back in the JSON response
    exit;
}
// --- END BACKEND LOGIC ---
?>
<!DOCTYPE html>
<!-- Added dark class as default -->
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Event Menu</title>
    
    <!-- Tailwind CSS with custom config for dark mode -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        body { 
            transition: background-color 0.3s ease, color 0.3s ease; 
        }
        .fade-in { animation: fadeIn 0.5s ease-out forwards; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Custom scrollbar adaptable for light/dark */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        .dark ::-webkit-scrollbar-thumb { background: #262626; border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb:hover { background: #facc15; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #eab308; }
        
        /* Custom input autofill override */
        .dark input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px #000 inset !important;
            -webkit-text-fill-color: #facc15 !important;
        }
        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px #f9fafb inset !important;
            -webkit-text-fill-color: #111827 !important;
        }
    </style>
</head>
<body class="font-sans antialiased selection:bg-yellow-500/30 bg-gray-50 text-gray-800 dark:bg-[#0a0a0a] dark:text-gray-300">

    <!-- THEME TOGGLE BUTTON -->
    <button id="theme-toggle" class="fixed top-6 right-6 p-3 rounded-full bg-white dark:bg-neutral-900 text-gray-800 dark:text-yellow-400 border border-gray-200 dark:border-neutral-800 shadow-xl z-50 hover:scale-105 transition-transform" title="Toggle Theme">
        <i data-lucide="sun" class="w-5 h-5 hidden dark:block"></i>
        <i data-lucide="moon" class="w-5 h-5 block dark:hidden"></i>
    </button>

    <div id="app">
        <!-- PUBLIC MENU VIEW -->
        <div id="menu-container" class="max-w-4xl mx-auto px-6 py-16 md:py-24 hidden fade-in">
            <header class="text-center mb-16">
                <h1 class="text-4xl md:text-5xl font-light tracking-[0.2em] text-yellow-600 dark:text-yellow-400 uppercase">Event Menu</h1>
                <div class="w-12 h-px bg-yellow-500/50 mx-auto mt-8 mb-12"></div>
            </header>
            
            <!-- EVENT DETAILS CARD (Injected dynamically) -->
            <div id="public-details-container"></div>
            
            <!-- CATEGORIES -->
            <div id="menu-content" class="space-y-20 max-w-2xl mx-auto">
                <!-- Menu categories dynamically injected here -->
            </div>

            <footer class="mt-32 text-center">
                <a href="#admin" class="text-xs text-gray-400 dark:text-neutral-600 hover:text-yellow-600 dark:hover:text-yellow-400 transition-colors uppercase tracking-widest cursor-pointer">Admin Access</a>
            </footer>
        </div>

        <!-- ADMIN LOGIN VIEW -->
        <div id="admin-login" class="min-h-screen flex items-center justify-center p-6 hidden fade-in">
            <div class="bg-white dark:bg-neutral-900 p-10 rounded-3xl shadow-2xl border border-gray-200 dark:border-neutral-800 w-full max-w-sm text-center">
                <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-400/10 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="lock" class="w-5 h-5 text-yellow-600 dark:text-yellow-400"></i>
                </div>
                <h2 class="text-2xl font-medium mb-8 text-gray-900 dark:text-yellow-400">Admin Login</h2>
                <form id="login-form" class="space-y-5">
                    <input type="password" id="admin-pwd" class="w-full px-5 py-3.5 bg-gray-50 dark:bg-black border border-gray-200 dark:border-neutral-800 rounded-xl focus:outline-none focus:border-yellow-500 dark:focus:border-yellow-400 focus:ring-1 focus:ring-yellow-500 transition-all text-center text-gray-900 dark:text-yellow-400 placeholder-gray-400 dark:placeholder-neutral-600" placeholder="Password (admin123)" required>
                    <button type="submit" class="w-full bg-yellow-400 text-black py-3.5 rounded-xl font-medium hover:bg-yellow-300 transition-colors shadow-lg shadow-yellow-500/10">Unlock Panel</button>
                    <a href="#" onclick="window.location.hash=''; return false;" class="block text-sm text-gray-500 dark:text-neutral-500 hover:text-yellow-600 dark:hover:text-yellow-400 pt-4 transition-colors">Return to Menu</a>
                </form>
            </div>
        </div>

        <!-- ADMIN DASHBOARD VIEW -->
        <div id="admin-dashboard" class="max-w-4xl mx-auto px-6 py-12 hidden fade-in pb-40">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-10 gap-6 sticky top-0 bg-gray-50/90 dark:bg-[#0a0a0a]/90 backdrop-blur-md py-4 z-10 border-b border-gray-200 dark:border-neutral-800/80">
                <div>
                    <h2 class="text-3xl font-medium text-gray-900 dark:text-yellow-400">Menu Editor</h2>
                    <p class="text-gray-500 dark:text-neutral-500 text-sm mt-1">Changes are saved to menu.json</p>
                </div>
                <div class="flex gap-4 w-full md:w-auto">
                    <a href="#" class="flex-1 md:flex-none px-5 py-2.5 text-center text-gray-700 dark:text-yellow-500 bg-white dark:bg-neutral-900 border border-gray-300 dark:border-neutral-800 rounded-xl hover:bg-gray-50 dark:hover:bg-neutral-800 transition-colors font-medium">View Live</a>
                    <button id="save-menu-btn" class="flex-1 md:flex-none px-6 py-2.5 bg-yellow-400 text-black rounded-xl font-medium hover:bg-yellow-300 transition-colors shadow-lg shadow-yellow-500/20 flex items-center justify-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i> Save Data
                    </button>
                </div>
            </div>
            
            <!-- Admin Details Editor -->
            <div class="mb-12 max-w-2xl mx-auto bg-white dark:bg-neutral-900 p-6 md:p-8 rounded-3xl shadow-sm border border-gray-200 dark:border-neutral-800">
                <h3 class="text-xl font-medium text-gray-900 dark:text-yellow-400 mb-6 flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-5 h-5"></i> Event Details
                </h3>
                <p class="text-sm text-gray-500 dark:text-neutral-500 mb-6">Display important information at the top of the menu.</p>
                
                <div id="admin-details" class="space-y-4">
                    <!-- Admin detail items dynamically injected here -->
                </div>
                
                <button id="add-detail-btn" class="mt-6 flex items-center gap-2 text-sm text-yellow-600 dark:text-yellow-500/80 hover:text-yellow-700 dark:hover:text-yellow-400 font-medium transition-colors px-1">
                    <i data-lucide="plus" class="w-4 h-4 pointer-events-none"></i> Add Custom Detail
                </button>
            </div>

            <!-- Admin Categories Editor -->
            <div id="admin-categories" class="space-y-8 max-w-2xl mx-auto">
                <!-- Admin form categories dynamically injected here -->
            </div>
            
            <button id="add-category-btn" class="w-full max-w-2xl mx-auto py-6 mt-8 border-2 border-dashed border-gray-300 dark:border-neutral-800 rounded-2xl text-gray-400 dark:text-yellow-600/60 hover:border-yellow-500 hover:text-yellow-600 dark:hover:border-yellow-400 dark:hover:text-yellow-400 hover:bg-yellow-50 dark:hover:bg-yellow-400/5 transition-all flex items-center justify-center gap-2 font-medium">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> Add New Menu Category
            </button>
        </div>
    </div>

    <script>
        // --- THEME INITIALIZATION ---
        const htmlEl = document.documentElement;
        const themeBtn = document.getElementById('theme-toggle');
        
        // Load preference from local storage or default to dark
        if (localStorage.getItem('theme') === 'light') {
            htmlEl.classList.remove('dark');
        }

        themeBtn.addEventListener('click', () => {
            htmlEl.classList.toggle('dark');
            localStorage.setItem('theme', htmlEl.classList.contains('dark') ? 'dark' : 'light');
        });

        // --- DATA STATE ---
        const DUMMY_DATA = {
            details: [
                { id: "d1", label: "Hosts", value: "Aarav & Maya" },
                { id: "d2", label: "Date", value: "14th November 2026" },
                { id: "d3", label: "Location", value: "The Grand Palace, Kolkata" }
            ],
            categories: [
                {
                    "id": "c1",
                    "name": "Welcome Drinks",
                    "items": [
                        { "id": "i1", "name": "Fresh Lime Soda", "isVeg": true },
                        { "id": "i2", "name": "Mango Lassi", "isVeg": true }
                    ]
                },
                {
                    "id": "c2",
                    "name": "Starters",
                    "items": [
                        { "id": "i3", "name": "Paneer Tikka", "isVeg": true },
                        { "id": "i4", "name": "Chicken Reshmi Kebab", "isVeg": false },
                        { "id": "i5", "name": "Fish Amritsari", "isVeg": false }
                    ]
                }
            ]
        };

        let menuData = { details: [], categories: [] };
        let fileHandle = null;

        // --- UTILS ---
        const generateId = () => Math.random().toString(36).substr(2, 9);
        const escapeHTML = (str) => str.replace(/[&<>'"]/g, tag => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
        }[tag] || tag));

        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-6 right-6 bg-yellow-400 text-black px-6 py-4 rounded-xl shadow-2xl shadow-yellow-500/20 flex items-center gap-3 z-50 fade-in text-sm font-medium';
            toast.innerHTML = `<i data-lucide="check-circle" class="w-4 h-4 text-black"></i> <span>${message}</span>`;
            document.body.appendChild(toast);
            lucide.createIcons();
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(10px)';
                toast.style.transition = 'all 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        // --- CORE LOGIC ---
        async function loadMenu() {
            let loadedData = null;
            try {
                const res = await fetch('menu.json?t=' + Date.now());
                if (res.ok) loadedData = await res.json();
            } catch (e) {
                console.log('No menu.json found via fetch, checking localStorage...');
            }

            if (!loadedData) {
                const stored = localStorage.getItem('menuData');
                if (stored) loadedData = JSON.parse(stored);
            }

            if (!loadedData) {
                loadedData = JSON.parse(JSON.stringify(DUMMY_DATA));
            }

            // Migration / Backward compatibility check
            // If the old JSON was just an array of categories, wrap it in the new structure
            if (Array.isArray(loadedData)) {
                menuData = { details: [], categories: loadedData };
            } else {
                menuData = {
                    details: loadedData.details || [],
                    categories: loadedData.categories || []
                };
            }
        }

        async function saveMenu() {
            localStorage.setItem('menuData', JSON.stringify(menuData));
            const jsonString = JSON.stringify(menuData, null, 2);

            try {
                const serverRes = await fetch('?action=save', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: jsonString
                });

                if (serverRes.ok) {
                    showToast('Successfully updated and saved to server!');
                    renderAdminForm(); // re-render to ensure sync
                    return; 
                } else {
                    console.log('Server saving failed. Check permissions.');
                }
            } catch (err) {
                console.log('No backend detected. Falling back to local file save.', err);
            }

            // LOCAL FALLBACK LOGIC
            try {
                if ('showSaveFilePicker' in window) {
                    if (!fileHandle) {
                        fileHandle = await window.showSaveFilePicker({
                            suggestedName: 'menu.json',
                            types: [{ description: 'JSON File', accept: {'application/json': ['.json']} }],
                        });
                    }
                    const writable = await fileHandle.createWritable();
                    await writable.write(jsonString);
                    await writable.close();
                    showToast('Successfully updated local menu.json!');
                } else {
                    triggerDownload(jsonString);
                    showToast('Menu saved and downloaded. Replace your existing menu.json');
                }
            } catch (err) {
                if(err.name !== 'AbortError') {
                    console.error('File saving error:', err);
                    triggerDownload(jsonString);
                    showToast('Saved via download (direct file system write restricted).');
                }
            }
        }

        function triggerDownload(content) {
            const blob = new Blob([content], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'menu.json';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }

        // --- RENDERERS ---
        function renderMenu() {
            const detailsContainer = document.getElementById('public-details-container');
            const catContainer = document.getElementById('menu-content');
            
            // Render Details Block
            if (menuData.details && menuData.details.length > 0) {
                detailsContainer.innerHTML = `
                    <div class="max-w-2xl mx-auto mb-20 bg-white/60 dark:bg-neutral-900/40 backdrop-blur-md rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100 dark:border-neutral-800/80">
                        <div class="grid grid-cols-1 gap-y-6">
                            ${menuData.details.map(detail => `
                                <div class="flex items-center justify-between group">
                                    <span class="text-xs md:text-sm uppercase tracking-[0.15em] text-gray-500 dark:text-neutral-500">${escapeHTML(detail.label || 'Detail')}</span>
                                    <span class="text-base md:text-lg font-medium text-gray-900 dark:text-yellow-400 text-right">${escapeHTML(detail.value || 'Value')}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            } else {
                detailsContainer.innerHTML = '';
            }

            // Render Categories
            if (!menuData.categories || menuData.categories.length === 0) {
                catContainer.innerHTML = `<p class="text-center text-gray-500 dark:text-neutral-600">Menu items will appear here soon.</p>`;
                return;
            }

            catContainer.innerHTML = menuData.categories.map(cat => `
                <section>
                    <h2 class="text-xl font-medium text-gray-900 dark:text-yellow-400 mb-8 pb-3 border-b border-gray-200 dark:border-neutral-800 tracking-wide">${escapeHTML(cat.name || 'Unnamed Category')}</h2>
                    <div class="grid grid-cols-1 gap-y-6">
                        ${cat.items.map(item => `
                            <div class="flex items-center justify-between group">
                                <span class="text-gray-700 dark:text-gray-300 font-light group-hover:text-yellow-600 dark:group-hover:text-yellow-400 transition-colors text-lg">${escapeHTML(item.name || 'Unnamed Item')}</span>
                                
                                <div class="flex-shrink-0 flex items-center justify-center w-5 h-5 border-[1.5px] rounded-sm ${item.isVeg ? 'border-green-500 bg-gray-50 dark:bg-[#0a0a0a]' : 'border-red-500 bg-gray-50 dark:bg-[#0a0a0a]'} ml-4">
                                    <div class="w-2.5 h-2.5 rounded-full ${item.isVeg ? 'bg-green-500' : 'bg-red-500'}"></div>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </section>
            `).join('');
        }

        function renderAdminForm() {
            // 1. Render Details Admin
            const detailsContainer = document.getElementById('admin-details');
            detailsContainer.innerHTML = menuData.details.map(detail => `
                <div class="flex items-center gap-3 bg-gray-50 dark:bg-black px-4 py-3 rounded-xl border border-gray-200 dark:border-neutral-800 focus-within:border-yellow-400/50 transition-colors">
                    <input type="text" class="w-1/3 bg-transparent border-b border-transparent focus:border-yellow-500 dark:focus:border-yellow-400 outline-none px-1 detail-label text-sm text-gray-600 dark:text-gray-400 placeholder-gray-400 dark:placeholder-neutral-600 font-medium uppercase tracking-wider" placeholder="Label (e.g. Venue)" value="${escapeHTML(detail.label)}" data-detail-id="${detail.id}">
                    <span class="text-gray-300 dark:text-neutral-700 font-light text-xl">:</span>
                    <input type="text" class="flex-1 bg-transparent border-b border-transparent focus:border-yellow-500 dark:focus:border-yellow-400 outline-none px-1 detail-value text-gray-900 dark:text-gray-300 placeholder-gray-400 dark:placeholder-neutral-600" placeholder="Value (e.g. Grand Palace)" value="${escapeHTML(detail.value)}" data-detail-id="${detail.id}">
                    <button type="button" class="text-gray-400 dark:text-neutral-600 hover:text-red-500 p-2 rounded-lg transition-colors remove-detail" data-detail-id="${detail.id}">
                        <i data-lucide="x" class="w-4 h-4 pointer-events-none"></i>
                    </button>
                </div>
            `).join('');
            if(menuData.details.length === 0) {
                 detailsContainer.innerHTML = `<p class="text-sm text-gray-400 dark:text-neutral-600 italic">No custom details added yet.</p>`;
            }

            // 2. Render Categories Admin
            const catContainer = document.getElementById('admin-categories');
            catContainer.innerHTML = menuData.categories.map((cat) => `
                <div class="bg-white dark:bg-neutral-900 p-6 md:p-8 rounded-3xl shadow-sm border border-gray-200 dark:border-neutral-800 relative">
                    <div class="flex justify-between items-center mb-6">
                        <input type="text" class="text-2xl font-medium bg-transparent border-b border-transparent hover:border-gray-300 dark:hover:border-neutral-700 focus:border-yellow-500 dark:focus:border-yellow-400 outline-none w-full transition-colors pb-1 cat-name text-gray-900 dark:text-yellow-400 placeholder-gray-400 dark:placeholder-neutral-600" placeholder="Category Name" value="${escapeHTML(cat.name)}" data-cat-id="${cat.id}">
                        <button type="button" class="text-gray-400 dark:text-neutral-500 hover:text-red-500 p-2 ml-4 rounded-xl hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors remove-cat flex-shrink-0" data-cat-id="${cat.id}" title="Remove Category">
                            <i data-lucide="trash-2" class="w-5 h-5 pointer-events-none"></i>
                        </button>
                    </div>
                    <div class="space-y-3" id="cat-items-${cat.id}">
                        ${cat.items.map(item => `
                            <div class="flex items-center gap-3 bg-gray-50 dark:bg-black px-4 py-3 rounded-xl group/item border border-gray-200 dark:border-neutral-800 focus-within:border-yellow-500/50 dark:focus-within:border-yellow-400/50 transition-colors">
                                <i data-lucide="grip-vertical" class="w-4 h-4 text-gray-400 dark:text-neutral-600 hidden md:block"></i>
                                <input type="text" class="flex-1 bg-transparent border-b border-transparent focus:border-yellow-500 dark:focus:border-yellow-400 outline-none px-1 item-name text-gray-900 dark:text-gray-300 placeholder-gray-400 dark:placeholder-neutral-600" placeholder="Food Item Name" value="${escapeHTML(item.name)}" data-item-id="${item.id}">
                                
                                <div class="relative flex items-center bg-white dark:bg-neutral-900 border border-gray-200 dark:border-neutral-800 rounded-lg px-2 overflow-hidden focus-within:border-yellow-500 dark:focus-within:border-yellow-400 transition-colors shadow-sm">
                                   <div class="w-2 h-2 rounded-full mr-2 ${item.isVeg ? 'bg-green-500' : 'bg-red-500'} type-indicator-${item.id}"></div>
                                   <select class="text-sm bg-transparent py-2 outline-none appearance-none pr-4 item-type text-gray-700 dark:text-gray-300 cursor-pointer" data-item-id="${item.id}">
                                       <option value="veg" ${item.isVeg ? 'selected' : ''} class="bg-white dark:bg-neutral-900 text-gray-900 dark:text-gray-300">Veg</option>
                                       <option value="non-veg" ${!item.isVeg ? 'selected' : ''} class="bg-white dark:bg-neutral-900 text-gray-900 dark:text-gray-300">Non-Veg</option>
                                   </select>
                                </div>

                                <button type="button" class="text-gray-400 dark:text-neutral-600 hover:text-red-500 p-2 rounded-lg transition-colors remove-item opacity-100 md:opacity-0 md:group-hover/item:opacity-100" data-item-id="${item.id}">
                                    <i data-lucide="x" class="w-4 h-4 pointer-events-none"></i>
                                </button>
                            </div>
                        `).join('')}
                    </div>
                    <button type="button" class="mt-6 flex items-center gap-2 text-sm text-yellow-600 dark:text-yellow-500/80 hover:text-yellow-700 dark:hover:text-yellow-400 font-medium transition-colors add-item px-2" data-cat-id="${cat.id}">
                        <i data-lucide="plus" class="w-4 h-4 pointer-events-none"></i> Add Food Item
                    </button>
                </div>
            `).join('');
            
            lucide.createIcons();
        }

        // --- ROUTING & INIT ---
        function checkRoute() {
            const path = window.location.pathname;
            const hash = window.location.hash;
            const search = window.location.search;
            
            document.getElementById('menu-container').classList.add('hidden');
            document.getElementById('admin-login').classList.add('hidden');
            document.getElementById('admin-dashboard').classList.add('hidden');

            if (path.endsWith('/admin') || hash === '#admin' || search.includes('admin')) {
                if (sessionStorage.getItem('isAdminAuth')) {
                    document.getElementById('admin-dashboard').classList.remove('hidden');
                    renderAdminForm();
                } else {
                    document.getElementById('admin-login').classList.remove('hidden');
                }
            } else {
                document.getElementById('menu-container').classList.remove('hidden');
                renderMenu();
            }
        }

        // --- EVENT LISTENERS ---
        document.getElementById('login-form').addEventListener('submit', (e) => {
            e.preventDefault();
            if (document.getElementById('admin-pwd').value === 'admin123') {
                sessionStorage.setItem('isAdminAuth', 'true');
                checkRoute();
            } else {
                alert('Incorrect password. Hint: admin123');
            }
        });

        document.getElementById('save-menu-btn').addEventListener('click', saveMenu);

        // Add Category
        document.getElementById('add-category-btn').addEventListener('click', () => {
            menuData.categories.push({ id: generateId(), name: '', items: [] });
            renderAdminForm();
        });

        // Add Detail
        document.getElementById('add-detail-btn').addEventListener('click', () => {
            menuData.details.push({ id: generateId(), label: '', value: '' });
            renderAdminForm();
        });

        // Click Delegation (Buttons)
        document.getElementById('admin-dashboard').addEventListener('click', (e) => {
            const target = e.target.closest('button');
            if (!target) return;

            // Categories
            if (target.classList.contains('remove-cat')) {
                if(confirm("Delete this entire category?")) {
                    menuData.categories = menuData.categories.filter(c => c.id !== target.dataset.catId);
                    renderAdminForm();
                }
            }
            if (target.classList.contains('add-item')) {
                const cat = menuData.categories.find(c => c.id === target.dataset.catId);
                if (cat) {
                    cat.items.push({ id: generateId(), name: '', isVeg: true });
                    renderAdminForm();
                }
            }
            if (target.classList.contains('remove-item')) {
                const id = target.dataset.itemId;
                menuData.categories.forEach(cat => {
                    cat.items = cat.items.filter(i => i.id !== id);
                });
                renderAdminForm();
            }
            // Details
            if (target.classList.contains('remove-detail')) {
                menuData.details = menuData.details.filter(d => d.id !== target.dataset.detailId);
                renderAdminForm();
            }
        });

        // Input Delegation (Text editing)
        document.getElementById('admin-dashboard').addEventListener('input', (e) => {
            // Categories
            if (e.target.classList.contains('cat-name')) {
                const cat = menuData.categories.find(c => c.id === e.target.dataset.catId);
                if (cat) cat.name = e.target.value;
            }
            if (e.target.classList.contains('item-name')) {
                for (let cat of menuData.categories) {
                    const item = cat.items.find(i => i.id === e.target.dataset.itemId);
                    if (item) { item.name = e.target.value; break; }
                }
            }
            // Details
            if (e.target.classList.contains('detail-label')) {
                const detail = menuData.details.find(d => d.id === e.target.dataset.detailId);
                if (detail) detail.label = e.target.value;
            }
            if (e.target.classList.contains('detail-value')) {
                const detail = menuData.details.find(d => d.id === e.target.dataset.detailId);
                if (detail) detail.value = e.target.value;
            }
        });

        // Change Delegation (Dropdowns)
        document.getElementById('admin-dashboard').addEventListener('change', (e) => {
            if (e.target.classList.contains('item-type')) {
                const isVeg = e.target.value === 'veg';
                const id = e.target.dataset.itemId;
                
                for (let cat of menuData.categories) {
                    const item = cat.items.find(i => i.id === id);
                    if (item) { item.isVeg = isVeg; break; }
                }

                const indicator = document.querySelector(`.type-indicator-${id}`);
                if (indicator) {
                    indicator.className = `w-2 h-2 rounded-full mr-2 type-indicator-${id} ${isVeg ? 'bg-green-500' : 'bg-red-500'}`;
                }
            }
        });

        window.addEventListener('hashchange', checkRoute);
        window.addEventListener('popstate', checkRoute);

        document.addEventListener('DOMContentLoaded', async () => {
            lucide.createIcons();
            await loadMenu();
            checkRoute();
        });
    </script>
</body>
</html>