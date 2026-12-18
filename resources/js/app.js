document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    toggle.addEventListener('click', () => {
        const passwordInput = document.getElementById(toggle.dataset.passwordToggle);

        if (!(passwordInput instanceof HTMLInputElement)) {
            return;
        }

        const isPasswordHidden = passwordInput.type === 'password';

        passwordInput.type = isPasswordHidden ? 'text' : 'password';
        toggle.setAttribute('aria-label', isPasswordHidden ? 'Sembunyikan password' : 'Tampilkan password');
    });
});

const orderSearch = document.querySelector('[data-order-search]');
const orderCards = [...document.querySelectorAll('[data-order-card]')];
const orderFilters = [...document.querySelectorAll('[data-order-filter]')];
const emptyOrdersMessage = document.querySelector('[data-orders-empty]');
let activeOrderFilter = 'all';

const filterOrders = () => {
    if (!orderSearch || !emptyOrdersMessage) {
        return;
    }

    const searchTerm = orderSearch.value.trim().toLocaleLowerCase();
    let visibleOrders = 0;

    orderCards.forEach((card) => {
        const matchesStatus = activeOrderFilter === 'all' || card.dataset.orderStatus === activeOrderFilter;
        const matchesSearch = card.dataset.orderSearchable.includes(searchTerm);

        card.hidden = !matchesStatus || !matchesSearch;

        if (!card.hidden) {
            visibleOrders += 1;
        }
    });

    emptyOrdersMessage.hidden = visibleOrders > 0;
};

orderSearch?.addEventListener('input', filterOrders);

orderFilters.forEach((filter) => {
    filter.addEventListener('click', () => {
        activeOrderFilter = filter.dataset.orderFilter;

        orderFilters.forEach((button) => {
            const isActive = button === filter;

            button.classList.toggle('is-active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        filterOrders();
    });
});

document.querySelectorAll('input[name="vehicle"][data-vehicle-max]').forEach((vehicleOption) => {
    vehicleOption.addEventListener('change', () => {
        const weightInput = document.querySelector('#item_weight');

        if (weightInput instanceof HTMLInputElement) {
            weightInput.max = vehicleOption.dataset.vehicleMax;
        }
    });
});
