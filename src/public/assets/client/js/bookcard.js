const escapeHTML = value => String(value ?? '').replace(
    /[&<>"']/g,
    char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
    }[char])
);

const profileLink = (profile, kind) => {
    const label = escapeHTML(profile.Name);
    const id = Number(profile.ID);

    if (
        Number(profile.Status) !== 1
        || !Number.isInteger(id)
        || id <= 0
    ) {
        return label;
    }

    return `<a href="/${kind}/detail?id=${id}">${label}</a>`;
};

export const createBookCard = book => {
    const metadata = globalThis.rakiDirectory?.[
        String(book.BookID)
    ] ?? {};

    const authors = Array.isArray(book.Authors)
        ? book.Authors
        : metadata.Authors;

    const publisher = book.PublisherProfile
        ?? metadata.PublisherProfile;

    const authorHTML = Array.isArray(authors) && authors.length
        ? authors.map(
            author => profileLink(author, 'authors')
        ).join(', ')
        : escapeHTML(book.Author);

    const publisherHTML = publisher
        ? profileLink(publisher, 'publishers')
        : escapeHTML(book.Publisher);

    const id = escapeHTML(book.BookID);

    const detailURL = '/product-detail?id='
        + encodeURIComponent(book.BookID);

    const imageURL = String(
        book.ImageURL || '/img/img-not-available.png'
    );

    const safeImageURL = /^(https?:\/\/|\/(?!\/))/i.test(imageURL)
        ? imageURL
        : '/img/img-not-available.png';

    const isOutOfStock = Number(book.Stock) === 0;
    const price = Number.parseFloat(book.Price);

    return `
        <div class="col-md-3 col-sm-6" style="margin-bottom:20px">
            <div class="book-card ${isOutOfStock ? 'out-of-stock' : ''}">
                ${
                    isOutOfStock
                        ? '<div class="out-of-stock-label">Tạm hết hàng</div>'
                        : ''
                }

                <div class="book-img-container">
                    <a
                        href="${detailURL}"
                        title="${escapeHTML(book.Name)}"
                    >
                        <img
                            src="${escapeHTML(safeImageURL)}"
                            class="book-img"
                            alt="${escapeHTML(book.Name)}"
                            loading="lazy"
                        >
                    </a>

                    ${
                        isOutOfStock
                            ? '<div class="book-img-overlay"></div>'
                            : ''
                    }
                </div>

                <div class="book-info">
                    <h3 class="book-title">
                        <a
                            href="${detailURL}"
                            title="${escapeHTML(book.Name)}"
                        >${escapeHTML(book.Name)}</a>
                    </h3>

                    <p class="book-category">
                        <a
                            href="/shop?category=${encodeURIComponent(book.Category ?? '')}"
                            class="category-link"
                        >${escapeHTML(book.Category)}</a>
                    </p>

                    <p class="book-author">${authorHTML}</p>

                    <p class="book-publisher">${publisherHTML}</p>

                    <p class="book-price">
                        ${
                            (Number.isFinite(price) ? price : 0)
                                .toLocaleString('vi-VN')
                        } ₫
                    </p>

                    <div class="book-hover-actions">
                        <button
                            class="action-btn buy-now-btn"
                            data-book-id="${id}"
                            title="Xem chi tiết"
                        >
                            <span class="btn-icon">
                                <i class="fas fa-eye"></i>
                            </span>

                            <span class="btn-text">Xem chi tiết</span>
                        </button>

                        <button
                            class="action-btn add-cart-btn"
                            data-book-id="${id}"
                            ${isOutOfStock ? 'disabled' : ''}
                            title="Thêm vào giỏ hàng"
                        >
                            <span class="btn-icon">
                                <i class="fas fa-cart-plus"></i>
                            </span>

                            <span class="btn-text">Thêm vào giỏ</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
};