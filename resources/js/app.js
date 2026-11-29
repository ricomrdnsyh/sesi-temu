import Alpine from "alpinejs";
import Swal from "sweetalert2";
import { validasiBerkasKetat } from "./validasi-berkas";

window.Alpine = Alpine;
window.Swal = Swal;
window.SesiTemuValidasiBerkas = {
    validasi: validasiBerkasKetat,
};

window.SesiTemuSalinTeks = async (teks) => {
    const nilai = String(teks ?? "");
    if (!nilai) {
        return false;
    }
    try {
        if (navigator.clipboard?.writeText) {
            await navigator.clipboard.writeText(nilai);
            return true;
        }
    } catch {
        // Fallback ke execCommand di bawah
    }
    try {
        const area = document.createElement("textarea");
        area.value = nilai;
        area.setAttribute("readonly", "");
        area.style.position = "fixed";
        area.style.opacity = "0";
        area.style.pointerEvents = "none";
        document.body.appendChild(area);
        area.select();
        const berhasil = document.execCommand("copy");
        document.body.removeChild(area);
        return Boolean(berhasil);
    } catch {
        return false;
    }
};

const escapeHtml = (teks) =>
    String(teks)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");

const tampilkanFlashSwal = () => {
    const flashErrors = document.querySelector("[data-swal-errors]");
    let daftarGalat = [];
    if (flashErrors?.dataset.swalErrors) {
        try {
            const hasil = JSON.parse(flashErrors.dataset.swalErrors);
            if (Array.isArray(hasil)) {
                daftarGalat = hasil
                    .map((item) => String(item ?? "").trim())
                    .filter((item) => item.length > 0);
            }
        } catch {
            const mentah = flashErrors.dataset.swalErrors.trim();
            if (mentah) {
                daftarGalat = [mentah];
            }
        }
    }

    const flashWarning = document.querySelector("[data-swal-warning]");
    const pesanPeringatan = flashWarning?.dataset.swalWarning?.trim();

    const flashSuccess = document.querySelector("[data-swal-success]");
    const pesanSukses = flashSuccess?.dataset.swalSuccess?.trim();

    if (daftarGalat.length === 1) {
        Swal.fire({
            icon: "error",
            titleText: "Terjadi Kesalahan",
            text: daftarGalat[0],
            confirmButtonText: "Mengerti",
            confirmButtonColor: "#4B6358",
        });
    } else if (daftarGalat.length > 1) {
        const daftarHtml = `<ul class="text-left list-disc list-inside space-y-1">${daftarGalat.map((pesan) => `<li>${escapeHtml(pesan)}</li>`).join("")}</ul>`;

        Swal.fire({
            icon: "error",
            titleText: "Periksa Kembali Data Anda",
            html: daftarHtml,
            confirmButtonText: "Mengerti",
            confirmButtonColor: "#4B6358",
        });
    } else if (pesanPeringatan) {
        let detailPeringatan = [];
        if (flashWarning?.dataset.swalWarningItems) {
            try {
                const parsed = JSON.parse(
                    flashWarning.dataset.swalWarningItems,
                );
                if (Array.isArray(parsed)) {
                    detailPeringatan = parsed
                        .map((item) => String(item ?? "").trim())
                        .filter((item) => item.length > 0);
                }
            } catch {
                detailPeringatan = [];
            }
        }

        const opsiWarning = {
            icon: "warning",
            titleText:
                flashWarning?.dataset.swalWarningTitle?.trim() || "Perhatian",
            confirmButtonText: "Mengerti",
            confirmButtonColor: "#4B6358",
        };

        if (detailPeringatan.length > 0) {
            opsiWarning.html = `<p class="font-medium text-charcoal">${escapeHtml(pesanPeringatan)}</p><ul class="mt-2.5 text-left list-disc list-inside space-y-1 text-xs max-h-44 overflow-y-auto">${detailPeringatan.map((item) => `<li>${escapeHtml(item)}</li>`).join("")}</ul>`;
        } else {
            opsiWarning.text = pesanPeringatan;
        }

        Swal.fire(opsiWarning);
    } else if (pesanSukses) {
        Swal.fire({
            icon: "success",
            titleText: "Berhasil!",
            text: pesanSukses,
            confirmButtonText: "OK",
            confirmButtonColor: "#4B6358",
            timer: 3500,
            timerProgressBar: true,
        });
    }
};

const inisialisasiDataTables = async () => {
    const tables = document.querySelectorAll("table[data-datatable]");
    if (tables.length === 0) {
        return;
    }

    const [{ default: DataTable }, { buatToolbarDataTable }] =
        await Promise.all([
            import("datatables.net-dt"),
            import("./datatable-toolbar"),
        ]);
    window.DataTable = DataTable;

    tables.forEach((table) => {
        if (DataTable.isDataTable(table)) {
            return;
        }

        const parsedLength = Number.parseInt(
            table.dataset.pageLength ?? "10",
            10,
        );
        const pageLength =
            Number.isFinite(parsedLength) && parsedLength > 0
                ? parsedLength
                : 10;
        const lengthMenu = Array.from(
            new Set([5, 10, 25, 50, pageLength]),
        ).sort((a, b) => a - b);
        const emptyMessage =
            table.dataset.emptyMessage ?? "Belum ada data tersedia.";
        const headerCells = Array.from(
            table.querySelectorAll("thead tr:first-child th"),
        );
        const noSortTargets = headerCells.reduce((acc, th, index) => {
            if (th.hasAttribute("data-no-sort")) {
                acc.push(index);
            }
            return acc;
        }, []);

        const columnDefs = [];
        if (noSortTargets.length > 0) {
            columnDefs.push({
                targets: noSortTargets,
                orderable: false,
                searchable: false,
            });
        } else if (table.dataset.disableLastSort !== "false") {
            columnDefs.push({
                targets: -1,
                orderable: false,
                searchable: false,
            });
        }

        const adalahServerPaginated = table.dataset.serverPaginated === 'true';
        const tampilkanToolbar = Boolean(table.closest('[data-admin-panel]')) && table.dataset.noExportToolbar !== 'true';

        const layout = adalahServerPaginated
            ? {
                topStart: tampilkanToolbar ? () => buatToolbarDataTable(table, () => table._sesiTemuDt) : null,
                topEnd: 'search',
                bottomStart: null,
                bottomEnd: null,
            }
            : {
                  bottomEnd: {
                      paging: {
                          firstLast: false,
                      },
                  },
              };

        if (!adalahServerPaginated && tampilkanToolbar) {
            layout.top2Start = "pageLength";
            layout.top2End = null;
            layout.topStart = () =>
                buatToolbarDataTable(table, () => table._sesiTemuDt);
            layout.topEnd = "search";
        }

        table._sesiTemuDt = new DataTable(table, {
            paging: !adalahServerPaginated,
            info: !adalahServerPaginated,
            searching: true,
            pageLength,
            lengthMenu,
            order: [],
            autoWidth: false,
            columnDefs,
            layout,
            language: {
                search: adalahServerPaginated ? 'Saring halaman ini:' : 'Cari:',
                searchPlaceholder: adalahServerPaginated ? 'Saring cepat baris di halaman ini...' : 'Ketik kata kunci...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data untuk ditampilkan',
                infoFiltered: '(disaring dari _MAX_ total data)',
                zeroRecords: 'Tidak ada data yang cocok dengan pencarian.',
                emptyTable: emptyMessage,
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya",
                },
            },
        });
    });
};

const inisialisasiSelect2JikaPerlu = async () => {
    if (!document.querySelector("select")) {
        return;
    }

    const {
        amatiSelect2Baru,
        inisialisasiSemuaSelect2,
        segarkanSelect2Element,
        tutupSemuaSelect2,
    } = await import("./select2-init");

    window.SesiTemuSelect2 = {
        init: inisialisasiSemuaSelect2,
        refresh: segarkanSelect2Element,
        close: tutupSemuaSelect2,
    };

    inisialisasiSemuaSelect2();
    amatiSelect2Baru();
};

const mulaiAplikasi = async () => {
    const tugasPrastart = [];

    if (
        document.getElementById("editor-kelola-config") ||
        document.querySelector('[x-data*="editorKelolaUndangan"]')
    ) {
        tugasPrastart.push(
            import("./editor-kelola").then(({ editorKelolaUndangan }) => {
                window.editorKelolaUndangan = editorKelolaUndangan;
                Alpine.data("editorKelolaUndangan", editorKelolaUndangan);
            }),
        );
    }

    if (
        document.getElementById("tamu-template-pesan-config") ||
        document.querySelector('[x-data*="halamanTamuUndangan"]')
    ) {
        tugasPrastart.push(
            import("./tamu-dashboard").then(({ halamanTamuUndangan }) => {
                window.halamanTamuUndangan = halamanTamuUndangan;
                Alpine.data("halamanTamuUndangan", halamanTamuUndangan);
            }),
        );
    }

    if (document.querySelector("main[data-sinema-gsap]")) {
        tugasPrastart.push(
            import("./sinema-scroll").then(({ buatPengendaliSinemaScroll }) => {
                window.SesiTemuSinema = buatPengendaliSinemaScroll();
            }),
        );
    }

    if (tugasPrastart.length > 0) {
        const hasilMuat = await Promise.allSettled(tugasPrastart);
        for (const hasil of hasilMuat) {
            if (hasil.status === "rejected") {
                console.error(
                    "[SesiTemu] Gagal memuat modul skrip:",
                    hasil.reason,
                );
            }
        }
    }

    Alpine.start();
    tampilkanFlashSwal();

    try {
        await inisialisasiDataTables();
    } catch (err) {
        console.error("[SesiTemu] Gagal menginisialisasi DataTables:", err);
    }

    try {
        await inisialisasiSelect2JikaPerlu();
    } catch (err) {
        console.error("[SesiTemu] Gagal menginisialisasi Select2:", err);
    }
};

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        () => {
            mulaiAplikasi();
        },
        { once: true },
    );
} else {
    mulaiAplikasi();
}

const tampilkanSwalProses = (form) => {
    Swal.fire({
        titleText: form.dataset.swalLoadingTitle ?? "Sedang Memproses...",
        text:
            form.dataset.swalLoadingText ??
            "Mohon tunggu sebentar, permintaan Anda sedang diproses.",
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        },
    });
};

window.addEventListener("pageshow", (event) => {
    if (event.persisted) {
        if (Swal.isVisible() && Swal.isLoading()) {
            Swal.close();
        }
        document
            .querySelectorAll(
                "form[data-auto-submitting], form[data-swal-confirmed]",
            )
            .forEach((form) => {
                delete form.dataset.autoSubmitting;
                delete form.dataset.swalConfirmed;
            });
    }
});

document.addEventListener("change", (event) => {
    const select = event.target?.closest?.("select[data-auto-submit]");
    if (!select?.form || select.form.dataset.autoSubmitting === "1") {
        return;
    }

    select.form.dataset.autoSubmitting = "1";
    if (typeof select.form.requestSubmit === "function") {
        select.form.requestSubmit();
    } else {
        select.form.submit();
    }
});

document.addEventListener("submit", (event) => {
    if (event.defaultPrevented) {
        return;
    }

    const form = event.target.closest(
        "form[data-swal-confirm], form[data-swal-loading]",
    );
    if (!form || form.dataset.swalConfirmed === "true") {
        return;
    }

    if (form.hasAttribute("data-swal-confirm")) {
        event.preventDefault();

        Swal.fire({
            titleText: form.dataset.swalTitle ?? "Konfirmasi Tindakan",
            text:
                form.dataset.swalConfirm ??
                "Apakah Anda yakin ingin melanjutkan?",
            icon: form.dataset.swalIcon ?? "question",
            showCancelButton: true,
            confirmButtonText:
                form.dataset.swalConfirmButton ?? "Ya, Lanjutkan",
            cancelButtonText: form.dataset.swalCancelButton ?? "Batal",
            confirmButtonColor: form.dataset.swalConfirmColor ?? "#4B6358",
            cancelButtonColor: "#6B7280",
            reverseButtons: true,
            focusCancel: true,
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.swalConfirmed = "true";
                tampilkanSwalProses(form);
                HTMLFormElement.prototype.submit.call(form);
            }
        });

        return;
    }

    if (form.hasAttribute("data-swal-loading")) {
        form.dataset.swalConfirmed = "true";
        tampilkanSwalProses(form);
    }
});
