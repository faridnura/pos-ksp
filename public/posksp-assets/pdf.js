// Export PDF tanpa library: A4, kop perusahaan, tabel rapi, nomor halaman
(() => {
    // Lebar huruf Helvetica (ASCII 32-126), per 1000 unit
    const W = '278 278 355 556 556 889 667 191 333 333 389 584 278 333 278 278 556 556 556 556 556 556 556 556 556 556 278 278 584 584 584 556 1015 667 667 722 722 667 611 778 722 278 500 667 556 833 722 778 667 778 722 667 611 722 667 944 667 667 611 278 278 278 469 556 333 556 556 500 556 556 278 556 556 222 222 500 222 833 556 556 556 556 333 500 278 556 500 722 500 500 500 334 260 334 584'.split(' ').map(Number);
    const bersih = s => String(s ?? '').replace(/[“”]/g, '"').replace(/[‘’]/g, "'").replace(/[–—]/g, '-')
        .replace(/[^\x20-\x7e\xa0-\xff]/g, '').replace(/\s+/g, ' ').trim();
    const lebar = (s, u, tebal) => [...s].reduce((n, c) => n + (W[c.charCodeAt(0) - 32] || 556), 0) * u / 1000 * (tebal ? 1.07 : 1);

    // Potong teks jadi beberapa baris agar muat di kolom
    function bungkus(teks, maks, u, tebal) {
        const hasil = [];
        let baris = '';
        for (let kata of bersih(teks).split(' ')) {
            const coba = baris ? baris + ' ' + kata : kata;
            if (lebar(coba, u, tebal) <= maks) { baris = coba; continue; }
            if (baris) hasil.push(baris);
            while (lebar(kata, u, tebal) > maks && kata.length > 1) {
                let n = kata.length - 1;
                while (n > 1 && lebar(kata.slice(0, n), u, tebal) > maks) n--;
                hasil.push(kata.slice(0, n));
                kata = kata.slice(n);
            }
            baris = kata;
        }
        hasil.push(baris);
        return hasil;
    }

    function buat({ judul, info = [], tabel = [], ringkas = [] }) {
        const mendatar = tabel.some(t => t.kolom.length > 5);
        const [PW, PH] = mendatar ? [842, 595] : [595, 842];
        const M = 40, isi = PW - M * 2, halaman = [];
        let ops, y;
        const warna = h => h.match(/\w\w/g).map(x => (parseInt(x, 16) / 255).toFixed(3)).join(' ');
        const kotak = (x, atas, w, h, c) => ops.push(`${warna(c)} rg ${x.toFixed(1)} ${(PH - atas - h).toFixed(1)} ${w.toFixed(1)} ${h.toFixed(1)} re f`);
        const tulis = (s, x, atas, u = 9, tebal = false, c = '17122b') => ops.push(
            `BT /F${tebal ? 2 : 1} ${u} Tf ${warna(c)} rg ${x.toFixed(1)} ${(PH - atas).toFixed(1)} Td (${bersih(s).replace(/[\\()]/g, '\\$&')}) Tj ET`);
        const baru = () => { ops = []; halaman.push(ops); y = M; };
        const cukup = h => { if (y + h > PH - M - 20) { baru(); return true; } return false; };

        baru();
        tulis('PT KIRANA SEMESTA PANGAN', M, y + 12, 15, true);
        const tgl = 'Dicetak ' + new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        tulis(tgl, PW - M - lebar(tgl, 9), y + 12, 9, false, '6b6880');
        kotak(M, y + 20, isi, 3, '17122b');
        y += 46;
        for (const s of bungkus(judul, isi, 16, true)) { tulis(s, M, y, 16, true); y += 20; }
        for (const s of info.flatMap(i => bungkus(i, isi, 10))) { tulis(s, M, y, 10); y += 14; }

        for (const t of tabel) {
            // Lebar kolom mengikuti panjang isi; kolom angka rata kanan
            const butuh = t.kolom.map((k, i) => Math.min(220, Math.max(lebar(bersih(k), 9, true), ...t.baris.map(b => lebar(bersih(b[i]), 9))) + 12));
            const skala = isi / butuh.reduce((a, b) => a + b, 0);
            const lk = butuh.map(w => w * skala);
            const angka = t.kolom.map((k, i) => t.baris.length > 0 && t.baris.every(b => /^(Rp ?)?-?[\d.,]*\d%?$|^-?$/.test(bersih(b[i]))));
            const gambar = (sel, tebal, latar, teks) => {
                const pecah = sel.map((s, i) => bungkus(s, lk[i] - 10, 9, tebal));
                const h = Math.max(...pecah.map(p => p.length)) * 12 + 8;
                if (latar) kotak(M, y, isi, h, latar);
                let x = M;
                pecah.forEach((p, i) => {
                    p.forEach((s, n) => tulis(s, angka[i] ? x + lk[i] - 5 - lebar(s, 9, tebal) : x + 5, y + 13 + n * 12, 9, tebal, teks));
                    x += lk[i];
                });
                kotak(M, y + h, isi, 0.5, 'd5d2e0');
                y += h;
            };
            const kepala = () => gambar(t.kolom, true, '17122b', 'ffffff');
            y += 10;
            cukup(60);
            if (t.judul) { tulis(t.judul, M, y + 10, 11, true); y += 18; }
            kepala();
            if (!t.baris.length) { tulis('Belum ada data.', M + 5, y + 14, 9, false, '6b6880'); y += 22; }
            t.baris.forEach((b, n) => {
                const h = Math.max(...b.map((s, i) => bungkus(s, lk[i] - 10, 9).length)) * 12 + 8;
                if (cukup(h)) kepala();
                gambar(b, false, n % 2 ? 'f3f1f9' : null);
            });
        }

        y += 14;
        for (const [label, nilai, tebal] of ringkas) {
            cukup(18);
            tulis(label, PW - M - 250, y + 10, tebal ? 12 : 10, tebal);
            tulis(nilai, PW - M - lebar(bersih(nilai), tebal ? 12 : 10, tebal), y + 10, tebal ? 12 : 10, tebal);
            y += tebal ? 20 : 16;
        }

        halaman.forEach((h, i) => { ops = h; const s = `Halaman ${i + 1} dari ${halaman.length}`; tulis(s, PW - M - lebar(s, 8), PH - 24, 8, false, '6b6880'); });

        const font = n => `<< /Type /Font /Subtype /Type1 /BaseFont /${n} /Encoding /WinAnsiEncoding >>`;
        const obj = ['<< /Type /Catalog /Pages 2 0 R >>',
            `<< /Type /Pages /Count ${halaman.length} /Kids [${halaman.map((h, i) => `${5 + i * 2} 0 R`).join(' ')}] >>`,
            font('Helvetica'), font('Helvetica-Bold')];
        halaman.forEach((h, i) => {
            const s = h.join('\n');
            obj.push(`<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${PW} ${PH}] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ${6 + i * 2} 0 R >>`,
                `<< /Length ${s.length} >>\nstream\n${s}\nendstream`);
        });
        let pdf = '%PDF-1.4\n';
        const posisi = obj.map((o, i) => { const p = pdf.length; pdf += `${i + 1} 0 obj\n${o}\nendobj\n`; return p; });
        const xref = pdf.length;
        pdf += `xref\n0 ${obj.length + 1}\n0000000000 65535 f \n${posisi.map(p => String(p).padStart(10, '0') + ' 00000 n \n').join('')}`;
        pdf += `trailer\n<< /Size ${obj.length + 1} /Root 1 0 R >>\nstartxref\n${xref}\n%%EOF`;
        return Uint8Array.from(pdf, c => c.charCodeAt(0));
    }

    function unduh(data, nama) {
        const a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([buat(data)], { type: 'application/pdf' }));
        a.download = nama.replace(/[^\w-]+/g, '-') + '.pdf';
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    }

    // Ambil isi tabel HTML: baris tersembunyi dan kolom "Pilih" dilewati
    function dariTabel(el, judul) {
        const teks = c => c.textContent.replace('↕', '').trim();
        const kepala = [...el.tHead.rows[0].cells];
        const pakai = kepala.map((c, i) => teks(c) === 'Pilih' ? -1 : i).filter(i => i >= 0);
        const baris = [...el.tBodies[0].rows].filter(r => !r.hidden && r.cells.length === kepala.length);
        return { judul, kolom: pakai.map(i => teks(kepala[i])), baris: baris.map(r => pakai.map(i => teks(r.cells[i]))) };
    }

    window.eksporPdf = unduh;
    window.tabelPdf = dariTabel;
    if (typeof module !== 'undefined') module.exports = buat;

    // Tombol data-pdf: "section" = tabel di bagian itu saja, "halaman" = semua kartu dan tabel
    globalThis.document?.addEventListener('click', e => {
        const tombol = e.target.closest('[data-pdf]');
        if (!tombol) return;
        const satu = tombol.dataset.pdf === 'section' ? tombol.closest('section') : null;
        const judul = document.title.replace(' - POS KSP', '');
        const bagian = satu ? [satu] : [...document.querySelectorAll('main section')];
        unduh({
            judul,
            info: satu ? [] : [...document.querySelectorAll('main section .n')].map(n => {
                const kartu = n.closest('section');
                return `${kartu.querySelector('h2').textContent}: ${n.textContent}`;
            }),
            tabel: bagian.flatMap(s => [...s.querySelectorAll('table')].map(t => dariTabel(t, s.querySelector('h2')?.textContent))),
        }, judul);
    });
})();
