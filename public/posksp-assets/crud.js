document.querySelectorAll('[data-crud]').forEach(box => {
    const form = box.querySelector('form');
    const token = form.elements._token;

    box.querySelectorAll('[data-aksi]').forEach(btn => btn.onclick = () => {
        const aksi = btn.dataset.aksi;
        const radio = box.querySelector('tbody input[type=radio]:checked');
        const row = radio && JSON.parse(radio.closest('tr').dataset.row);

        if (aksi !== 'tambah' && !row) return alert('Pilih satu baris dulu.');

        if (aksi === 'hapus') {
            if (!confirm('Hapus data ini?')) return;
            form.elements._method.value = 'DELETE';
            form.action = box.dataset.url + '/' + row.id;
            return form.submit(); // submit() melewati validasi isian
        }

        form.reset();
        form.elements._method.value = aksi === 'ubah' ? 'PUT' : 'POST';
        form.action = box.dataset.url + (aksi === 'ubah' ? '/' + row.id : '');
        if (aksi === 'ubah') {
            [...form.elements].forEach(el => {
                if (el.name && el !== token && el.name !== '_method') el.value = row[el.name] ?? '';
            });
        }
        form.hidden = false;
        form.querySelector('input:not([type=hidden])').focus();
    });
});
