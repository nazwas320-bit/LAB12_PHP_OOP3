document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('api-app');
    if (!app) return;
    const apiUrl = app.dataset.apiUrl;
    const csrfToken = app.dataset.csrfToken;
    const container = document.getElementById('daftar-artikel');
    const form = document.getElementById('form-artikel');
    const pesan = document.getElementById('pesan-api');

    async function requestApi(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                ...(options.headers || {}),
                ...(options.method && options.method !== 'GET' ? {'X-CSRF-Token': csrfToken} : {})
            }
        });
        const result = await response.json();
        if (!response.ok || !result.success) {
            throw new Error(result.message || `HTTP ${response.status}`);
        }
        return result;
    }

    async function loadArtikel() {
        container.textContent = 'Memuat data...';
        try {
            const result = await requestApi(apiUrl);
            container.replaceChildren();
            if (!Array.isArray(result.data) || result.data.length === 0) {
                container.textContent = 'Belum ada artikel.';
                return;
            }
            result.data.forEach((artikel) => {
                const item = document.createElement('article');
                item.style.border = '1px solid #ccc';
                item.style.padding = '12px';
                item.style.marginBottom = '12px';
                const title = document.createElement('h4');
                const body = document.createElement('p');
                const edit = document.createElement('button');
                const del = document.createElement('button');
                title.textContent = artikel.judul ?? '(Tanpa judul)';
                body.textContent = artikel.isi ?? '';
                edit.type = del.type = 'button';
                edit.textContent = 'Ubah';
                del.textContent = 'Hapus';
                edit.dataset.action = 'edit';
                del.dataset.action = 'delete';
                edit.dataset.id = del.dataset.id = artikel.id;
                edit.style.marginRight = '8px';
                item.append(title, body, edit, del);
                container.appendChild(item);
            });
        } catch (error) {
            container.textContent = 'Gagal memuat data: ' + error.message;
            console.error(error);
        }
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim()
        };
        pesan.textContent = 'Mengirim data...';
        try {
            const result = await requestApi(apiUrl, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(payload)
            });
            pesan.textContent = result.message;
            form.reset();
            await loadArtikel();
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });

    container.addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;
        const id = Number(button.dataset.id);
        if (!Number.isInteger(id) || id < 1) return;
        try {
            if (button.dataset.action === 'delete') {
                if (!confirm('Yakin ingin menghapus artikel ini?')) return;
                const result = await requestApi(`${apiUrl}?id=${id}`, {method: 'DELETE'});
                pesan.textContent = result.message;
                await loadArtikel();
            } else if (button.dataset.action === 'edit') {
                const judul = prompt('Masukkan judul baru:');
                if (judul === null) return;
                const isi = prompt('Masukkan isi artikel yang baru:');
                if (isi === null) return;
                const result = await requestApi(`${apiUrl}?id=${id}`, {
                    method: 'PUT',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({judul: judul.trim(), isi: isi.trim()})
                });
                pesan.textContent = result.message;
                await loadArtikel();
            }
        } catch (error) {
            pesan.textContent = 'Gagal: ' + error.message;
        }
    });

    loadArtikel();
});
