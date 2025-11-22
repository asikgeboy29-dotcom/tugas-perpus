const apiBase = 'api';

/* ======================================
   UTILITY
====================================== */
async function fetchJSON(url, options = {}) {
    const res = await fetch(url, options);
    return res.json();
}

/* ======================================
   LOAD BOOKS
====================================== */
async function loadBooks() {
    const res = await fetchJSON(`${apiBase}/books/read.php`);
    const tbody = document.querySelector('#books-table tbody');
    tbody.innerHTML = '';

    const select = document.querySelector('#loan-book');
    select.innerHTML = '';

    if (res.data) {
        res.data.forEach(b => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${b.id}</td>
                <td>${b.title}</td>
                <td>${b.author}</td>
                <td>${b.year}</td>
                <td>
                    <button data-id="${b.id}" class="edit">Edit</button>
                    <button data-id="${b.id}" class="delete">Hapus</button>
                </td>
            `;
            tbody.appendChild(tr);

            // untuk form peminjaman
            const opt = document.createElement('option');
            opt.value = b.id;
            opt.textContent = `${b.title} — ${b.author}`;
            select.appendChild(opt);
        });
    }

    bindBookButtons();
}

/* ======================================
   SUBMIT BOOK
====================================== */
async function submitBook(e) {
    e.preventDefault();

    const id = document.getElementById('book-id').value;
    const title = document.getElementById('title').value.trim();
    const author = document.getElementById('author').value.trim();
    const year = document.getElementById('year').value.trim();

    if (!title || !author || !year) {
        return alert('Lengkapi data buku!');
    }

    if (id) {
        const body = new URLSearchParams({ id, title, author, year });

        await fetch(`${apiBase}/books/update.php`, {
            method: 'PUT',
            body
        });

        resetBookForm();
    } else {
        await fetch(`${apiBase}/books/create.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ title, author, year })
        });
    }

    loadBooks();
}

/* ======================================
   FORM RESET
====================================== */
function resetBookForm() {
    document.getElementById('book-id').value = '';
    document.getElementById('title').value = '';
    document.getElementById('author').value = '';
    document.getElementById('year').value = '';
}

/* ======================================
   BOOK BUTTONS
====================================== */
function bindBookButtons() {
    document.querySelectorAll('.edit').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            const res = await fetchJSON(`${apiBase}/books/read.php?id=${id}`);

            if (res.data) {
                const b = res.data;
                document.getElementById('book-id').value = b.id;
                document.getElementById('title').value = b.title;
                document.getElementById('author').value = b.author;
                document.getElementById('year').value = b.year;
            }
        });
    });

    document.querySelectorAll('.delete').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;
            if (!confirm("Hapus buku ini?")) return;

            await fetch(`${apiBase}/books/delete.php?id=${id}`, {
                method: 'DELETE'
            });

            loadBooks();
        });
    });
}

/* ======================================
   LOAD LOANS
====================================== */
async function loadLoans() {
    const res = await fetchJSON(`${apiBase}/loans/read.php`);
    const tbody = document.querySelector('#loans-table tbody');
    tbody.innerHTML = '';

    if (res.data) {
        res.data.forEach(l => {
            const status = l.return_date ? "Dikembalikan" : "Dipinjam";

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>${l.id}</td>
                <td>${l.book_title}</td>
                <td>${l.borrower}</td>
                <td>${l.loan_date}</td>
                <td>${status}</td>
                <td>
                    ${!l.return_date ? `<button class="return" data-id="${l.id}">Kembalikan</button>` : ""}
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    bindLoanButtons();
}

/* ======================================
   SUBMIT LOAN
====================================== */
async function submitLoan(e) {
    e.preventDefault();

    const book_id = document.getElementById('loan-book').value;
    const borrower = document.getElementById('borrower').value.trim();

    if (!book_id || !borrower) {
        return alert("Lengkapi data peminjaman!");
    }

    await fetch(`${apiBase}/loans/create.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ book_id, borrower })
    });

    document.getElementById('borrower').value = "";

    loadLoans();
}

/* ======================================
   LOAN BUTTONS
====================================== */
function bindLoanButtons() {
    document.querySelectorAll('.return').forEach(btn => {
        btn.addEventListener('click', async () => {
            const id = btn.dataset.id;

            await fetch(`${apiBase}/loans/return.php`, {
                method: 'PUT',
                body: new URLSearchParams({ id })
            });

            loadLoans();
        });
    });
}

/* ======================================
   INIT
====================================== */
document.getElementById('book-form').addEventListener('submit', submitBook);
document.getElementById('loan-form').addEventListener('submit', submitLoan);

loadBooks();
loadLoans();
