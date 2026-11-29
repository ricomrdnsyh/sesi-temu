/**
 * Toolbar DataTables Admin SesiTemu:
 * - Column Visibility (modal Pengaturan Kolom)
 * - Ekspor CSV (UTF-8 BOM, seluruh baris hasil pencarian/filter lintas halaman)
 * - Ekspor Excel (.xlsx OOXML valid tanpa dependensi eksternal, seluruh baris lintas halaman)
 */

const TABEL_CRC32 = (() => {
    const tabel = new Uint32Array(256);
    for (let i = 0; i < 256; i++) {
        let c = i;
        for (let k = 0; k < 8; k++) {
            c = (c & 1) ? (0xedb88320 ^ (c >>> 1)) : (c >>> 1);
        }
        tabel[i] = c >>> 0;
    }
    return tabel;
})();

const hitungCrc32 = (bytes) => {
    let crc = 0xffffffff;
    for (let i = 0; i < bytes.length; i++) {
        crc = TABEL_CRC32[(crc ^ bytes[i]) & 0xff] ^ (crc >>> 8);
    }
    return (crc ^ 0xffffffff) >>> 0;
};

const encoderUtf8 = new TextEncoder();

const escapeXml = (teks) => String(teks ?? '')
    .replace(/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/g, '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;');

const hurufKolomExcel = (indeks) => {
    let n = indeks + 1;
    let hasil = '';
    while (n > 0) {
        const sisa = (n - 1) % 26;
        hasil = String.fromCharCode(65 + sisa) + hasil;
        n = Math.floor((n - 1) / 26);
    }
    return hasil;
};

const buatArsipZip = (daftarFile) => {
    const kini = new Date();
    const dosTime = ((kini.getHours() & 0x1f) << 11)
        | ((kini.getMinutes() & 0x3f) << 5)
        | ((Math.floor(kini.getSeconds() / 2)) & 0x1f);
    const dosDate = (((Math.max(1980, kini.getFullYear()) - 1980) & 0x7f) << 9)
        | (((kini.getMonth() + 1) & 0x0f) << 5)
        | (kini.getDate() & 0x1f);

    const bagianLokal = [];
    const bagianPusat = [];
    let offset = 0;

    for (const file of daftarFile) {
        const namaBytes = encoderUtf8.encode(file.nama);
        const isiBytes = file.isi instanceof Uint8Array ? file.isi : encoderUtf8.encode(file.isi);
        const crc = hitungCrc32(isiBytes);

        const headerLokal = new Uint8Array(30 + namaBytes.length);
        const viewLokal = new DataView(headerLokal.buffer);
        viewLokal.setUint32(0, 0x04034b50, true);
        viewLokal.setUint16(4, 20, true);
        viewLokal.setUint16(6, 0x0800, true); // UTF-8 filename flag
        viewLokal.setUint16(8, 0, true); // STORE (tanpa kompresi)
        viewLokal.setUint16(10, dosTime, true);
        viewLokal.setUint16(12, dosDate, true);
        viewLokal.setUint32(14, crc, true);
        viewLokal.setUint32(18, isiBytes.length, true);
        viewLokal.setUint32(22, isiBytes.length, true);
        viewLokal.setUint16(26, namaBytes.length, true);
        viewLokal.setUint16(28, 0, true);
        headerLokal.set(namaBytes, 30);

        bagianLokal.push(headerLokal, isiBytes);

        const headerPusat = new Uint8Array(46 + namaBytes.length);
        const viewPusat = new DataView(headerPusat.buffer);
        viewPusat.setUint32(0, 0x02014b50, true);
        viewPusat.setUint16(4, 20, true);
        viewPusat.setUint16(6, 20, true);
        viewPusat.setUint16(8, 0x0800, true);
        viewPusat.setUint16(10, 0, true);
        viewPusat.setUint16(12, dosTime, true);
        viewPusat.setUint16(14, dosDate, true);
        viewPusat.setUint32(16, crc, true);
        viewPusat.setUint32(20, isiBytes.length, true);
        viewPusat.setUint32(24, isiBytes.length, true);
        viewPusat.setUint16(28, namaBytes.length, true);
        viewPusat.setUint16(30, 0, true);
        viewPusat.setUint16(32, 0, true);
        viewPusat.setUint16(34, 0, true);
        viewPusat.setUint16(36, 0, true);
        viewPusat.setUint32(38, 0, true);
        viewPusat.setUint32(42, offset, true);
        headerPusat.set(namaBytes, 46);

        bagianPusat.push(headerPusat);
        offset += headerLokal.length + isiBytes.length;
    }

    const ukuranPusat = bagianPusat.reduce((acc, buf) => acc + buf.length, 0);
    const eocd = new Uint8Array(22);
    const viewEocd = new DataView(eocd.buffer);
    viewEocd.setUint32(0, 0x06054b50, true);
    viewEocd.setUint16(4, 0, true);
    viewEocd.setUint16(6, 0, true);
    viewEocd.setUint16(8, daftarFile.length, true);
    viewEocd.setUint16(10, daftarFile.length, true);
    viewEocd.setUint32(12, ukuranPusat, true);
    viewEocd.setUint32(16, offset, true);
    viewEocd.setUint16(20, 0, true);

    const total = offset + ukuranPusat + eocd.length;
    const hasil = new Uint8Array(total);
    let posisi = 0;
    for (const buf of [...bagianLokal, ...bagianPusat, eocd]) {
        hasil.set(buf, posisi);
        posisi += buf.length;
    }

    return hasil;
};

const rakitXlsxBytes = (headers, rows, namaSheet = 'Data') => {
    const namaAman = String(namaSheet || 'Data')
        .replace(/[\\/*?:[\]]/g, '')
        .trim()
        .slice(0, 31) || 'Data';

    const semuaBaris = [headers, ...rows];
    const lebarKolom = headers.map((h, idx) => {
        let maks = String(h ?? '').length + 4;
        for (const baris of rows) {
            const panjang = String(baris[idx] ?? '').length + 2;
            if (panjang > maks) maks = panjang;
        }
        return Math.min(48, Math.max(12, maks));
    });

    const xmlCols = lebarKolom
        .map((lebar, idx) => `<col min="${idx + 1}" max="${idx + 1}" width="${lebar}" customWidth="1"/>`)
        .join('');

    const xmlRows = semuaBaris.map((baris, rIdx) => {
        const nomorBaris = rIdx + 1;
        const gaya = rIdx === 0 ? ' s="1"' : ' s="0"';
        const selXml = baris.map((nilai, cIdx) => {
            const ref = `${hurufKolomExcel(cIdx)}${nomorBaris}`;
            const teks = escapeXml(nilai);
            return `<c r="${ref}" t="inlineStr"${gaya}><is><t xml:space="preserve">${teks}</t></is></c>`;
        }).join('');
        return `<row r="${nomorBaris}">${selXml}</row>`;
    }).join('');

    const sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        + '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        + `<cols>${xmlCols}</cols>`
        + `<sheetData>${xmlRows}</sheetData>`
        + '</worksheet>';

    const stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        + '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
        + '<fonts count="2">'
        + '<font><sz val="10"/><name val="Calibri"/><color rgb="FF1F2937"/></font>'
        + '<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
        + '</fonts>'
        + '<fills count="3">'
        + '<fill><patternFill patternType="none"/></fill>'
        + '<fill><patternFill patternType="gray125"/></fill>'
        + '<fill><patternFill patternType="solid"><fgColor rgb="FF4B6358"/><bgColor indexed="64"/></patternFill></fill>'
        + '</fills>'
        + '<borders count="2">'
        + '<border><left/><right/><top/><bottom/><diagonal/></border>'
        + '<border>'
        + '<left style="thin"><color rgb="FFD8D2C5"/></left>'
        + '<right style="thin"><color rgb="FFD8D2C5"/></right>'
        + '<top style="thin"><color rgb="FFD8D2C5"/></top>'
        + '<bottom style="thin"><color rgb="FFD8D2C5"/></bottom>'
        + '<diagonal/>'
        + '</border>'
        + '</borders>'
        + '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
        + '<cellXfs count="2">'
        + '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
        + '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"/></xf>'
        + '</cellXfs>'
        + '</styleSheet>';

    const workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        + '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
        + 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
        + `<sheets><sheet name="${escapeXml(namaAman)}" sheetId="1" r:id="rId1"/></sheets>`
        + '</workbook>';

    const workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        + '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        + '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
        + '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
        + '</Relationships>';

    const rootRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        + '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
        + '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
        + '</Relationships>';

    const contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
        + '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
        + '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
        + '<Default Extension="xml" ContentType="application/xml"/>'
        + '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
        + '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
        + '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
        + '</Types>';

    return buatArsipZip([
        { nama: '[Content_Types].xml', isi: contentTypesXml },
        { nama: '_rels/.rels', isi: rootRelsXml },
        { nama: 'xl/workbook.xml', isi: workbookXml },
        { nama: 'xl/_rels/workbook.xml.rels', isi: workbookRelsXml },
        { nama: 'xl/styles.xml', isi: stylesXml },
        { nama: 'xl/worksheets/sheet1.xml', isi: sheetXml },
    ]);
};

const TAG_DIABAIKAN = new Set(['SVG', 'SCRIPT', 'STYLE', 'AUDIO', 'VIDEO', 'INPUT', 'SELECT', 'TEXTAREA', 'TEMPLATE']);
const TAG_BLOK = new Set(['P', 'DIV', 'LI', 'H1', 'H2', 'H3', 'H4', 'H5', 'H6', 'TR', 'DT', 'DD']);

const ekstrakTeksSel = (sel) => {
    if (!sel) return '';

    const segmen = [];
    let buffer = '';

    const simpanBuffer = () => {
        const rapi = buffer.replace(/\s+/g, ' ').trim();
        if (rapi !== '') {
            segmen.push(rapi);
        }
        buffer = '';
    };

    const telusuri = (node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            buffer += node.nodeValue ?? '';
            return;
        }
        if (node.nodeType !== Node.ELEMENT_NODE) {
            return;
        }
        const tag = node.tagName;
        if (TAG_DIABAIKAN.has(tag)) {
            return;
        }
        if (
            node.hasAttribute('hidden')
            || node.getAttribute('aria-hidden') === 'true'
            || node.classList.contains('sr-only')
        ) {
            return;
        }
        if (tag === 'BR') {
            simpanBuffer();
            return;
        }
        const adalahBlok = TAG_BLOK.has(tag);
        if (adalahBlok) {
            simpanBuffer();
        }
        for (const anak of node.childNodes) {
            telusuri(anak);
        }
        if (adalahBlok) {
            simpanBuffer();
        }
    };

    telusuri(sel);
    simpanBuffer();

    return segmen.join(' | ');
};

const labelHeaderKolom = (th) => {
    const teks = (th?.textContent ?? '').replace(/\s+/g, ' ').trim();
    return teks || 'Kolom';
};

const apakahKolomAksi = (th) => {
    if (!th) return false;
    const teks = labelHeaderKolom(th).toLowerCase();
    return teks === 'aksi' || teks === 'actions' || th.hasAttribute('data-no-export');
};

const namaFileEkspor = (table, ekstensi) => {
    const eksplisit = table.dataset.exportTitle?.trim();
    const kartu = table.closest('.rounded-2xl, section, main');
    const heading = kartu?.querySelector('h1, h2')?.textContent?.trim();
    const dasar = eksplisit || heading || document.title.split('—')[0]?.trim() || 'data-admin';

    const slug = dasar
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '')
        .slice(0, 60) || 'data-admin';

    const kini = new Date();
    const tgl = `${kini.getFullYear()}-${String(kini.getMonth() + 1).padStart(2, '0')}-${String(kini.getDate()).padStart(2, '0')}`;

    return `${slug}-${tgl}.${ekstensi}`;
};

const ekstrakDataTabel = (dt, table) => {
    const headerAsli = dt.columns().header().toArray();
    const indeksKolom = [];
    const headers = [];

    headerAsli.forEach((th, idx) => {
        if (!dt.column(idx).visible()) {
            return;
        }
        if (apakahKolomAksi(th)) {
            return;
        }
        indeksKolom.push(idx);
        headers.push(labelHeaderKolom(th));
    });

    // Ambil SELURUH baris sesuai pencarian/urutan aktif (lintas semua halaman, bukan hanya 10 baris di halaman aktif)
    const semuaIndeksBaris = dt.rows({ search: 'applied', order: 'applied' }).indexes().toArray();
    const rows = semuaIndeksBaris.map((rowIdx) => indeksKolom.map((colIdx) => {
        const selDom = dt.cell(rowIdx, colIdx).node();
        if (selDom) {
            return ekstrakTeksSel(selDom);
        }
        const mentah = dt.cell(rowIdx, colIdx).data();
        return String(mentah ?? '').replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
    }));

    return { headers, rows };
};

const picuUnduhan = (blob, namaFile) => {
    const url = URL.createObjectURL(blob);
    const tautan = document.createElement('a');
    tautan.href = url;
    tautan.download = namaFile;
    document.body.appendChild(tautan);
    tautan.click();
    document.body.removeChild(tautan);
    setTimeout(() => URL.revokeObjectURL(url), 1000);
};

const escapeSelCsv = (nilai) => {
    let teks = String(nilai ?? '');
    if (/^[\s\t\r]*[=+\-@]/.test(teks) || /^[\t\r]/.test(teks)) {
        teks = `'${teks}`;
    }
    if (/[",\r\n]/.test(teks)) {
        return `"${teks.replace(/"/g, '""')}"`;
    }
    return teks;
};

const eksporCsv = (dt, table) => {
    const { headers, rows } = ekstrakDataTabel(dt, table);
    if (headers.length === 0) return;

    const barisCsv = [
        headers.map(escapeSelCsv).join(','),
        ...rows.map((baris) => baris.map(escapeSelCsv).join(',')),
    ].join('\r\n');

    const blob = new Blob([`\uFEFF${barisCsv}\r\n`], { type: 'text/csv;charset=utf-8;' });
    picuUnduhan(blob, namaFileEkspor(table, 'csv'));
};

const eksporExcel = (dt, table) => {
    const { headers, rows } = ekstrakDataTabel(dt, table);
    if (headers.length === 0) return;

    const kartu = table.closest('.rounded-2xl, section, main');
    const judulSheet = table.dataset.exportTitle?.trim()
        || kartu?.querySelector('h1, h2')?.textContent?.trim()
        || 'Data';

    const bytes = rakitXlsxBytes(headers, rows, judulSheet);
    const blob = new Blob([bytes], {
        type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    });
    picuUnduhan(blob, namaFileEkspor(table, 'xlsx'));
};

const bukaModalVisibilitasKolom = (dt) => {
    const lama = document.getElementById('sesitemu-colvis-modal');
    if (lama) {
        if (typeof lama._tutupColvis === 'function') {
            lama._tutupColvis();
        } else {
            lama.remove();
        }
    }

    const headerAsli = dt.columns().header().toArray();
    const overlay = document.createElement('div');
    overlay.id = 'sesitemu-colvis-modal';
    overlay.className = 'dt-colvis-overlay';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');
    overlay.setAttribute('aria-label', 'Pengaturan Kolom');

    const tutup = () => {
        document.removeEventListener('keydown', onEsc);
        overlay.remove();
    };
    overlay._tutupColvis = tutup;
    const onEsc = (e) => {
        if (e.key === 'Escape') tutup();
    };

    const panel = document.createElement('div');
    panel.className = 'dt-colvis-panel';

    const kepala = document.createElement('div');
    kepala.className = 'dt-colvis-header';
    kepala.innerHTML = `
        <div>
            <h3 class="dt-colvis-title">Pengaturan Kolom</h3>
            <p class="dt-colvis-subtitle">Pilih kolom yang ingin ditampilkan di tabel dan ikut diekspor.</p>
        </div>
        <button type="button" class="dt-colvis-close" aria-label="Tutup pengaturan kolom">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6 6 18"/><path d="m6 6 12 12"/>
            </svg>
        </button>
    `;
    kepala.querySelector('.dt-colvis-close')?.addEventListener('click', tutup);

    const grid = document.createElement('div');
    grid.className = 'dt-colvis-grid';

    const daftarTombol = [];

    const segarkanTombol = () => {
        const jumlahAktif = headerAsli.reduce((acc, _, idx) => acc + (dt.column(idx).visible() ? 1 : 0), 0);
        daftarTombol.forEach(({ btn, idx }) => {
            const aktif = dt.column(idx).visible();
            btn.classList.toggle('is-active', aktif);
            btn.setAttribute('aria-pressed', aktif ? 'true' : 'false');
            btn.disabled = aktif && jumlahAktif <= 1;
        });
    };

    headerAsli.forEach((th, idx) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'dt-colvis-item';
        btn.innerHTML = `
            <span class="dt-colvis-check" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 6 9 17l-5-5"/>
                </svg>
            </span>
            <span class="dt-colvis-label"></span>
        `;
        btn.querySelector('.dt-colvis-label').textContent = labelHeaderKolom(th);

        btn.addEventListener('click', () => {
            const aktifSekarang = dt.column(idx).visible();
            const jumlahAktif = headerAsli.reduce((acc, _, i) => acc + (dt.column(i).visible() ? 1 : 0), 0);
            if (aktifSekarang && jumlahAktif <= 1) {
                return;
            }
            dt.column(idx).visible(!aktifSekarang, false);
            dt.columns.adjust().draw(false);
            segarkanTombol();
        });

        daftarTombol.push({ btn, idx });
        grid.appendChild(btn);
    });

    const kaki = document.createElement('div');
    kaki.className = 'dt-colvis-footer';
    kaki.innerHTML = `
        <button type="button" class="dt-colvis-btn-reset">Tampilkan Semua</button>
        <button type="button" class="dt-colvis-btn-done">Selesai</button>
    `;
    kaki.querySelector('.dt-colvis-btn-reset')?.addEventListener('click', () => {
        headerAsli.forEach((_, idx) => dt.column(idx).visible(true, false));
        dt.columns.adjust().draw(false);
        segarkanTombol();
    });
    kaki.querySelector('.dt-colvis-btn-done')?.addEventListener('click', tutup);

    panel.appendChild(kepala);
    panel.appendChild(grid);
    panel.appendChild(kaki);
    overlay.appendChild(panel);

    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) tutup();
    });
    document.addEventListener('keydown', onEsc);

    segarkanTombol();
    document.body.appendChild(overlay);
};

export const buatToolbarDataTable = (table, ambilInstanceDt) => {
    const wrapper = document.createElement('div');
    wrapper.className = 'dt-sesitemu-toolbar';
    wrapper.setAttribute('data-datatable-toolbar', '');

    const btnColvis = document.createElement('button');
    btnColvis.type = 'button';
    btnColvis.className = 'dt-tool-btn';
    btnColvis.setAttribute('data-dt-colvis', '');
    btnColvis.innerHTML = `
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="18" height="18" x="3" y="3" rx="2"/>
            <path d="M9 3v18"/>
            <path d="M15 3v18"/>
        </svg>
        <span>Column visibility</span>
    `;
    btnColvis.addEventListener('click', () => {
        const dt = ambilInstanceDt();
        if (dt) bukaModalVisibilitasKolom(dt);
    });

    const btnCsv = document.createElement('button');
    btnCsv.type = 'button';
    btnCsv.className = 'dt-tool-btn';
    btnCsv.setAttribute('data-dt-export', 'csv');
    btnCsv.innerHTML = `
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <path d="M8 13h2"/>
            <path d="M8 17h2"/>
            <path d="M14 13h2"/>
            <path d="M14 17h2"/>
        </svg>
        <span>CSV</span>
    `;
    btnCsv.addEventListener('click', () => {
        const dt = ambilInstanceDt();
        if (dt) eksporCsv(dt, table);
    });

    const btnExcel = document.createElement('button');
    btnExcel.type = 'button';
    btnExcel.className = 'dt-tool-btn';
    btnExcel.setAttribute('data-dt-export', 'excel');
    btnExcel.innerHTML = `
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <path d="m9 15 6-6"/>
            <path d="m9 9 6 6"/>
        </svg>
        <span>Excel</span>
    `;
    btnExcel.addEventListener('click', () => {
        const dt = ambilInstanceDt();
        if (dt) eksporExcel(dt, table);
    });

    wrapper.appendChild(btnColvis);
    wrapper.appendChild(btnCsv);
    wrapper.appendChild(btnExcel);

    return wrapper;
};
