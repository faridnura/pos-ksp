// Buka menu samping sesuai halaman aktif
document.querySelectorAll('aside a').forEach(a => {
    if (a.href !== location.href) return;
    a.style.fontWeight = 800;
    for (let p = a.parentElement; p; p = p.parentElement) if (p.tagName === 'DETAILS') p.open = true;
});

// Klik judul kolom untuk mengurutkan
document.querySelectorAll('th[data-sort]').forEach(th => th.onclick = () => {
    const body = th.closest('table').tBodies[0], i = th.cellIndex;
    const arah = th.dataset.arah = th.dataset.arah === '1' ? '-1' : '1';
    [...body.rows]
        .sort((a, b) => arah * (a.cells[i]?.textContent || '').replace(/,/g, '').localeCompare((b.cells[i]?.textContent || '').replace(/,/g, ''), 'id', { numeric: true }))
        .forEach(r => body.append(r));
});

// Export tabel pertama ke CSV (bisa dibuka di Excel)
document.querySelectorAll('[data-export]').forEach(btn => btn.onclick = () => {
    const rows = [...(btn.closest('section')?.querySelector('table') || document.querySelector('main table')).rows].filter(r => !r.hidden);
    const csv = rows.map(r => [...r.cells].filter(c => !c.querySelector('input') && c.textContent !== 'Pilih').map(c => '"' + c.textContent.replace(' ↕', '').replace(/"/g, '""') + '"').join(';')).join('\r\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv' }));
    a.download = document.title.replace(' - POS KSP', '') + '.csv';
    a.click();
});
