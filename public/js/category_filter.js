class CategoryFilter {
    constructor() {
        this.filterContainer = document.querySelector('#product-container');
        this.categorySelector = document.querySelector('#category-selector');
        this.countElements = document.querySelectorAll('.products-count');
        this.emptyMessage = document.createElement('p');
        this.errorMessage = document.querySelector('#product-filter-error');
        this.requestController = null;
        this.requestNumber = 0;

        if (!this.filterContainer || !this.categorySelector) {
            return;
        }

        this.emptyMessage.textContent = 'V tejto kategórii neboli nájdené žiadne produkty.';
        this.emptyMessage.className = 'hidden text-center text-gray-500 font-bold my-6';
        this.filterContainer.after(this.emptyMessage);
        this.categorySelector.addEventListener('change', () => this.filterProducts());
        this.updateStatus(this.filterContainer.querySelectorAll('.product').length);
    }

    async filterProducts() {
        const requestNumber = ++this.requestNumber;
        if (this.requestController) {
            this.requestController.abort();
        }
        this.requestController = new AbortController();
        this.filterContainer.setAttribute('aria-busy', 'true');
        this.errorMessage.classList.add('hidden');

        const url = new URL(this.filterContainer.dataset.productsUrl, window.location.href);
        url.searchParams.set('category', this.categorySelector.value);

        try {
            const response = await fetch(url, {
                credentials: 'same-origin',
                signal: this.requestController.signal,
                headers: {
                    Accept: 'application/json',
                },
            });
            const result = await response.json();

            if (!response.ok) {
                throw new Error(typeof result.error === 'string'
                    ? result.error
                    : 'Produkty sa nepodarilo načítať.');
            }
            if (!Array.isArray(result.products)) {
                throw new Error('Server vrátil neplatný zoznam produktov.');
            }
            if (requestNumber !== this.requestNumber) {
                return;
            }

            this.renderProducts(result.products);
            this.updateStatus(result.products.length);
        } catch (error) {
            if (error.name !== 'AbortError' && requestNumber === this.requestNumber) {
                this.errorMessage.textContent = error instanceof Error
                    ? error.message
                    : 'Produkty sa nepodarilo načítať.';
                this.errorMessage.classList.remove('hidden');
            }
        } finally {
            if (requestNumber === this.requestNumber) {
                this.filterContainer.removeAttribute('aria-busy');
            }
        }
    }

    renderProducts(products) {
        const fragment = document.createDocumentFragment();
        products.forEach((product) => fragment.append(this.createProductCard(product)));
        this.filterContainer.replaceChildren(fragment);
    }

    createProductCard(product) {
        const card = document.createElement('div');
        card.dataset.categoryId = String(product.categoryId);
        card.className = 'product flex flex-row justify-around';

        const frame = document.createElement('div');
        frame.className = 'w-96 h-max border border-3 border-gray-400 rounded-xl';
        const imageArea = document.createElement('div');
        imageArea.className = 'h-1/2 bg-white rounded-t-xl border-b-3 border-gray-400';
        const image = document.createElement('img');
        image.className = 'w-full h-32 object-contain';
        image.src = product.image;
        image.alt = product.name;
        imageArea.append(image);

        const details = document.createElement('div');
        details.className = 'flex flex-col h-1/2 p-3 bg-gray-200 rounded-b-xl';
        const category = document.createElement('div');
        category.className = 'w-fit px-2 bg-lightgreen/25 border-2 border-lightgreen rounded-xl';
        const categoryName = document.createElement('p');
        categoryName.className = 'text-sm text-lightgreen font-bold';
        categoryName.textContent = product.categoryName;
        category.append(categoryName);

        const name = document.createElement('p');
        name.className = 'mt-2';
        name.textContent = product.name;
        const parameters = document.createElement('p');
        parameters.className = 'h-8 text-sm';
        parameters.textContent = product.parameters;

        const footer = document.createElement('div');
        footer.className = 'flex-1 flex items-center justify-between mt-2';
        const price = document.createElement('p');
        price.className = 'text-xl font-bold';
        price.textContent = `${product.price}€`;

        let orderAction;
        if (this.filterContainer.dataset.loggedIn === 'true') {
            orderAction = document.createElement('button');
            orderAction.type = 'button';
            orderAction.className = 'quick-order-button px-2 py-1 bg-lightgreen text-sm text-white font-bold rounded-xl';
            orderAction.dataset.quickOrder = '';
            orderAction.dataset.orderUrl = this.filterContainer.dataset.orderUrl;
            orderAction.dataset.productId = String(product.id);
            orderAction.dataset.csrfToken = this.filterContainer.dataset.csrfToken;
        } else {
            orderAction = document.createElement('a');
            orderAction.href = this.filterContainer.dataset.loginUrl;
            orderAction.className = 'px-2 py-1 bg-lightgreen text-sm text-white font-bold rounded-xl';
        }
        orderAction.textContent = 'Vytvoriť objednávku';

        footer.append(price, orderAction);
        details.append(category, name, parameters, footer);
        frame.append(imageArea, details);
        card.append(frame);
        return card;
    }

    updateStatus(productCount) {
        this.countElements.forEach((element) => {
            element.textContent = `Počet produktov: ${productCount}`;
        });
        this.emptyMessage.classList.toggle('hidden', productCount !== 0);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new CategoryFilter();
});
