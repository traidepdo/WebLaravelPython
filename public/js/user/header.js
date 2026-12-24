document.addEventListener('DOMContentLoaded', function () {
        const openBtn = document.getElementById('open-search');
        const closeBtn = document.getElementById('close-search');
        const dropdown = document.getElementById('search-dropdown');
        const backdrop = document.getElementById('search-backdrop');
        const searchInput = document.getElementById('search-input');
        const btnIcon = document.getElementById('search-btn-icon');
        const btnText = document.getElementById('search-btn-text');

        let isOpen = false;

        function toggleSearch(state) {
            isOpen = state;
            if (isOpen) {
                dropdown.classList.remove('scale-y-0', 'opacity-0', 'pointer-events-none');
                dropdown.classList.add('scale-y-100', 'opacity-100', 'pointer-events-auto');
                backdrop.classList.remove('opacity-0', 'pointer-events-none');
                backdrop.classList.add('opacity-100', 'pointer-events-auto');

                // Đổi nút Search trên header thành Close
                btnIcon.textContent = 'close';
                btnText.textContent = 'Close';

                setTimeout(() => searchInput.focus(), 200);
            } else {
                dropdown.classList.remove('scale-y-100', 'opacity-100', 'pointer-events-auto');
                dropdown.classList.add('scale-y-0', 'opacity-0', 'pointer-events-none');
                backdrop.classList.remove('opacity-100', 'pointer-events-auto');
                backdrop.classList.add('opacity-0', 'pointer-events-none');

                // Trả lại chữ Search
                btnIcon.textContent = 'search';
                btnText.textContent = 'Search';
            }
        }

        openBtn.addEventListener('click', () => toggleSearch(!isOpen));
        closeBtn.addEventListener('click', () => toggleSearch(false));
        backdrop.addEventListener('click', () => toggleSearch(false));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen) toggleSearch(false);
        });
    });
