document.addEventListener('DOMContentLoaded', () => {

    const searchInput = document.getElementById('filter-items');
    const categorySelect = document.getElementById('filter-category');
    const difficultySelect = document.getElementById('filter-difficulty');
    const cards = document.querySelectorAll('.filterable-card');
    const emptyMsg = document.getElementById('empty-filter-msg');

    const applyFilters = () => {
        const term = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const cat = categorySelect ? categorySelect.value : '';
        const diff = difficultySelect ? difficultySelect.value : '';
        let visibleCount = 0;

        cards.forEach((card) => {
            const text = (card.getAttribute('data-search') || '').toLowerCase();
            const cardCat = card.getAttribute('data-category') || '';
            const cardDiff = card.getAttribute('data-difficulty') || '';

            const matchTerm = term === '' || text.includes(term);
            const matchCat = cat === '' || cardCat === cat;
            const matchDiff = diff === '' || cardDiff === diff;

            if (matchTerm && matchCat && matchDiff) {
                card.style.display = '';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        if (emptyMsg) {
            emptyMsg.classList.toggle('d-none', visibleCount > 0 || cards.length === 0);
        }
    };

    if (searchInput) searchInput.addEventListener('input', applyFilters);
    if (categorySelect) categorySelect.addEventListener('change', applyFilters);
    if (difficultySelect) difficultySelect.addEventListener('change', applyFilters);

    const deleteForms = document.querySelectorAll('.confirm-delete-form');
    deleteForms.forEach((form) => {
        form.addEventListener('submit', (e) => {
            const name = form.getAttribute('data-item-name') || 'este registro';
            const confirmed = window.confirm(`¿Estás seguro de eliminar "${name}"? Esta acción no se puede deshacer.`);
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });

    const toggleButtons = document.querySelectorAll('.toggle-password');
    toggleButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-target');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            }
        });
    });

    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            const pass = document.getElementById('password');
            const confirm = document.getElementById('confirm_password');
            if (pass && confirm && pass.value !== confirm.value) {
                e.preventDefault();
                alert('Las contraseñas no coinciden. Verifica ambos campos.');
                confirm.focus();
            }
        });
    }
});
