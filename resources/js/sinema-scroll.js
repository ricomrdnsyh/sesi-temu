import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

/**
 * Mesin Sinema Scroll Per-Komponen (GSAP + ScrollTrigger + Lenis)
 * Mendukung animasi masuk & keluar dua arah (scroll turun maupun scroll naik kembali)
 * serta selaras dengan kunci sampul, auto-scroll sinema, dan modal galeri.
 */
export function buatPengendaliSinemaScroll() {
    let lenis = null;
    let tickerFn = null;
    let aktif = false;
    let siap = false;
    let sedangDijeda = false;
    let daftarTrigger = [];
    let daftarItemGsap = [];
    let daftarKartuTumpuk = [];
    let daftarAlurCerita = [];
    let pengamatUkuran = null;
    let timerResize = null;
    let timerRefresh = null;

    function sinkronkanElemenTerlihat() {
        if (!daftarItemGsap.length || typeof window === 'undefined') {
            return;
        }
        const vh = window.innerHeight || 800;
        daftarItemGsap.forEach(({ el, keadaanAktif }) => {
            if (el.offsetParent === null && window.getComputedStyle(el).position !== 'fixed') {
                gsap.killTweensOf(el);
                gsap.set(el, keadaanAktif);
                return;
            }
            const rect = el.getBoundingClientRect();
            const sedangDiLayar = rect.bottom > 4 && rect.top < vh - 4;
            if (sedangDiLayar && !gsap.isTweening(el)) {
                gsap.set(el, keadaanAktif);
            }
        });
    }

    function perbaruiOffsetKartuTumpuk() {
        if (!daftarKartuTumpuk.length || typeof window === 'undefined') {
            return;
        }
        const vh = window.innerHeight || 800;
        const scrollSekarang = window.scrollY || window.pageYOffset || 0;
        const barDemo = document.querySelector('[data-bar-pratinjau]');
        const tinggiBar = barDemo && barDemo.offsetParent !== null ? barDemo.offsetHeight || 56 : 0;

        // 1. Lepas sticky sementara dalam satu frame sinkron (tanpa repaint)
        //    agar koordinat Y statis alami setiap kartu diukur 100% akurat walau sedang menumpuk
        daftarKartuTumpuk.forEach((kartu) => {
            kartu.style.position = 'relative';
            kartu.style.top = 'auto';
        });

        daftarKartuTumpuk.forEach((kartu) => {
            const rectAlami = kartu.getBoundingClientRect();
            const yAlami = Math.round(rectAlami.top + scrollSekarang);
            const tinggiKartu = Math.round(kartu.offsetHeight || vh);
            kartu.dataset.yAlami = String(yAlami);
            kartu.dataset.tinggiAlami = String(tinggiKartu);
        });

        // 2. Pasang kembali sticky beserta offset top idealnya
        daftarKartuTumpuk.forEach((kartu) => {
            const tinggiKartu = Number(kartu.dataset.tinggiAlami) || kartu.offsetHeight || vh;
            const topIdeal = Math.min(tinggiBar, Math.round(vh - tinggiKartu));
            kartu.style.position = 'sticky';
            kartu.style.top = `${topIdeal}px`;
        });
    }

    function inisialisasiKartuTumpuk(panggung) {
        daftarKartuTumpuk = Array.from(panggung.querySelectorAll('[data-kartu-tumpuk]'));
        if (!daftarKartuTumpuk.length) {
            return;
        }

        if (kurangiGerak() || adalahEmbed()) {
            daftarKartuTumpuk.forEach((kartu) => {
                kartu.style.position = 'relative';
                kartu.style.top = 'auto';
            });
            daftarKartuTumpuk = [];
            return;
        }

        daftarKartuTumpuk.forEach((kartu, indeks) => {
            kartu.style.position = 'sticky';
            kartu.style.zIndex = String(10 + indeks);
            kartu.style.transformOrigin = 'center top';

            const kartuBerikutnya = daftarKartuTumpuk[indeks + 1];
            if (!kartuBerikutnya) {
                return;
            }

            const stTumpuk = ScrollTrigger.create({
                trigger: kartuBerikutnya,
                start: 'top 90%',
                end: 'top 14%',
                scrub: 0.35,
                invalidateOnRefresh: true,
                onUpdate: (self) => {
                    const p = self.progress;
                    const skala = 1 - p * 0.032;
                    gsap.set(kartu, {
                        scale: Number(skala.toFixed(4)),
                        overwrite: 'auto',
                    });
                },
                onLeaveBack: () => {
                    gsap.set(kartu, { scale: 1, overwrite: 'auto' });
                },
            });

            daftarTrigger.push(stTumpuk);
        });

        perbaruiOffsetKartuTumpuk();
    }

    function inisialisasiDragHorizontal(panggung) {
        const semuaJalur = Array.from(panggung.querySelectorAll('[data-horizontal-editorial]'));
        semuaJalur.forEach((jalur) => {
            if (jalur.dataset.dragBound === '1') {
                return;
            }
            jalur.dataset.dragBound = '1';

            let sedangTarik = false;
            let mulaiX = 0;
            let awalScrollLeft = 0;
            let sudahGeser = false;

            jalur.addEventListener('mousedown', (e) => {
                if (e.button !== 0) return;
                sedangTarik = true;
                sudahGeser = false;
                mulaiX = e.clientX - jalur.getBoundingClientRect().left;
                awalScrollLeft = jalur.scrollLeft;
                jalur.classList.add('cursor-grabbing');
            });

            window.addEventListener('mouseup', () => {
                if (!sedangTarik) return;
                sedangTarik = false;
                jalur.classList.remove('cursor-grabbing');
                if (sudahGeser) {
                    window.setTimeout(() => {
                        sudahGeser = false;
                    }, 0);
                }
            });

            jalur.addEventListener('mousemove', (e) => {
                if (!sedangTarik) return;
                const x = e.clientX - jalur.getBoundingClientRect().left;
                const selisih = (x - mulaiX) * 1.35;
                if (Math.abs(selisih) > 6) {
                    sudahGeser = true;
                }
                if (sudahGeser) {
                    e.preventDefault();
                    jalur.scrollLeft = awalScrollLeft - selisih;
                }
            });

            jalur.addEventListener(
                'click',
                (e) => {
                    if (sudahGeser) {
                        e.preventDefault();
                        e.stopPropagation();
                        sudahGeser = false;
                    }
                },
                true,
            );
        });
    }

    function perbaruiSemuaAlurCerita() {
        daftarAlurCerita.forEach((item) => item.perbarui());
    }

    function inisialisasiAlurCerita(panggung, statis = false) {
        const semuaAlur = Array.from(panggung.querySelectorAll('[data-alur-cerita]'));
        if (!semuaAlur.length) {
            return;
        }

        semuaAlur.forEach((wadah) => {
            if (wadah.dataset.alurBound === '1') {
                return;
            }
            wadah.dataset.alurBound = '1';

            const svg = wadah.querySelector('[data-alur-svg]');
            const jejak = wadah.querySelector('[data-alur-jejak]');
            const pendar = wadah.querySelector('[data-alur-pendar]');
            const garis = wadah.querySelector('[data-alur-garis]');
            const penanda = wadah.querySelector('[data-alur-penanda]');
            const mulai = wadah.querySelector('[data-alur-mulai]');
            const akhir = wadah.querySelector('[data-alur-akhir]');
            const daftarBab = Array.from(wadah.querySelectorAll('[data-alur-bab]'));

            if (!svg || !garis || !daftarBab.length) {
                return;
            }

            let lebar = 360;
            let tinggi = 600;
            let panjangTotal = 1;
            let ambangBab = daftarBab.map((_, idx) => (idx + 1) / (daftarBab.length + 1));
            const keadaan = { progres: statis ? 1 : 0 };

            const ukurUlang = () => {
                const cr = wadah.getBoundingClientRect();
                lebar = wadah.offsetWidth || cr.width || 360;
                tinggi = wadah.offsetHeight || cr.height || 600;
                if (!cr.width || !cr.height) {
                    return;
                }

                const sx = lebar / cr.width;
                const sy = tinggi / cr.height;
                const pusat = (el) => {
                    const r = el.getBoundingClientRect();
                    return {
                        x: (r.left + r.width / 2 - cr.left) * sx,
                        y: (r.top + r.height / 2 - cr.top) * sy,
                    };
                };

                const posisiBab = [];
                const infoBab = daftarBab.map((bab) => {
                    const titik = bab.querySelector('[data-alur-titik]') || bab;
                    const kartu = bab.querySelector('[data-alur-kartu]') || bab;
                    const pos = pusat(titik);
                    const kr = kartu.getBoundingClientRect();
                    posisiBab.push(pos);
                    return {
                        railX: pos.x,
                        nodeY: pos.y,
                        yTop: (kr.top - cr.top) * sy,
                        yBot: (kr.bottom - cr.top) * sy,
                    };
                });

                if (!infoBab.length) {
                    return;
                }

                svg.setAttribute('viewBox', `0 0 ${lebar.toFixed(1)} ${tinggi.toFixed(1)}`);

                const pMulai = mulai ? pusat(mulai) : { x: infoBab[0].railX, y: Math.max(0, infoBab[0].yTop - 24) };
                const pAkhir = akhir
                    ? pusat(akhir)
                    : { x: infoBab[infoBab.length - 1].railX, y: infoBab[infoBab.length - 1].yBot + 24 };

                const simpul = [{ x: pMulai.x, y: pMulai.y }];
                const yMasukAwal = Math.max(pMulai.y + 10, (pMulai.y + infoBab[0].yTop) / 2);

                if (Math.abs(infoBab[0].railX - pMulai.x) > 4) {
                    simpul.push({ x: pMulai.x, y: yMasukAwal });
                    simpul.push({ x: infoBab[0].railX, y: yMasukAwal });
                }

                for (let i = 0; i < infoBab.length; i++) {
                    if (i < infoBab.length - 1) {
                        const yCelah = (infoBab[i].yBot + infoBab[i + 1].yTop) / 2;
                        simpul.push({ x: infoBab[i].railX, y: yCelah });
                        if (Math.abs(infoBab[i + 1].railX - infoBab[i].railX) > 4) {
                            simpul.push({ x: infoBab[i + 1].railX, y: yCelah });
                        }
                    } else {
                        const yKeluar = Math.min(pAkhir.y - 10, (infoBab[i].yBot + pAkhir.y) / 2);
                        if (Math.abs(pAkhir.x - infoBab[i].railX) > 4) {
                            simpul.push({ x: infoBab[i].railX, y: yKeluar });
                            simpul.push({ x: pAkhir.x, y: yKeluar });
                        }
                        simpul.push({ x: pAkhir.x, y: pAkhir.y });
                    }
                }

                let d = `M ${simpul[0].x.toFixed(1)} ${simpul[0].y.toFixed(1)}`;
                for (let k = 1; k < simpul.length - 1; k++) {
                    const a = simpul[k - 1];
                    const b = simpul[k];
                    const c = simpul[k + 1];
                    const dx1 = b.x - a.x;
                    const dy1 = b.y - a.y;
                    const dx2 = c.x - b.x;
                    const dy2 = c.y - b.y;
                    const len1 = Math.hypot(dx1, dy1);
                    const len2 = Math.hypot(dx2, dy2);
                    if (len1 < 0.5 || len2 < 0.5) {
                        continue;
                    }
                    const rad = Math.min(24, len1 * 0.45, len2 * 0.45);
                    const p1x = b.x - (dx1 / len1) * rad;
                    const p1y = b.y - (dy1 / len1) * rad;
                    const p2x = b.x + (dx2 / len2) * rad;
                    const p2y = b.y + (dy2 / len2) * rad;
                    d += ` L ${p1x.toFixed(1)} ${p1y.toFixed(1)} Q ${b.x.toFixed(1)} ${b.y.toFixed(1)}, ${p2x.toFixed(1)} ${p2y.toFixed(1)}`;
                }
                const akhirTitik = simpul[simpul.length - 1];
                d += ` L ${akhirTitik.x.toFixed(1)} ${akhirTitik.y.toFixed(1)}`;

                if (jejak) {
                    jejak.setAttribute('d', d);
                }
                if (pendar) {
                    pendar.setAttribute('d', d);
                }
                garis.setAttribute('d', d);

                panjangTotal = Math.max(1, garis.getTotalLength());
                garis.style.strokeDasharray = `${panjangTotal}`;
                if (pendar) {
                    pendar.style.strokeDasharray = `${panjangTotal}`;
                }

                const sampel = 240;
                const titikSampel = [];
                for (let s = 0; s <= sampel; s++) {
                    const rasio = s / sampel;
                    const pt = garis.getPointAtLength(panjangTotal * rasio);
                    titikSampel.push({ rasio, x: pt.x, y: pt.y });
                }

                ambangBab = posisiBab.map((target) => {
                    let terdekat = 0;
                    let jarakMin = Infinity;
                    for (let s = 0; s < titikSampel.length; s++) {
                        const dx = titikSampel[s].x - target.x;
                        const dy = titikSampel[s].y - target.y;
                        const jarak = dx * dx + dy * dy;
                        if (jarak < jarakMin) {
                            jarakMin = jarak;
                            terdekat = titikSampel[s].rasio;
                        }
                    }
                    return terdekat;
                });
            };

            const terapkanProgres = (nilai) => {
                const p = Math.max(0, Math.min(1, Number(nilai) || 0));
                const sisa = panjangTotal * (1 - p);
                garis.style.strokeDashoffset = `${sisa}`;
                if (pendar) {
                    pendar.style.strokeDashoffset = `${sisa}`;
                }

                if (penanda) {
                    const pt = garis.getPointAtLength(panjangTotal * p);
                    penanda.style.left = `${(pt.x / lebar) * 100}%`;
                    penanda.style.top = `${(pt.y / tinggi) * 100}%`;
                    penanda.style.opacity = !statis && p > 0.008 && p < 0.992 ? '1' : '0';
                }

                let indeksAktif = -1;
                for (let i = 0; i < ambangBab.length; i++) {
                    if (p >= ambangBab[i] - 0.03) {
                        indeksAktif = i;
                    }
                }

                daftarBab.forEach((bab, idx) => {
                    const titik = bab.querySelector('[data-alur-titik]');
                    const kartu = bab.querySelector('[data-alur-kartu]');
                    const terlewati = p >= ambangBab[idx] - 0.03;
                    if (titik) {
                        titik.classList.toggle('is-terlewati', terlewati);
                    }
                    if (kartu) {
                        kartu.classList.toggle('is-aktif-alur', idx === indeksAktif);
                    }
                });

                if (akhir) {
                    akhir.classList.toggle('is-terlewati', p >= 0.95);
                }
            };

            ukurUlang();
            terapkanProgres(keadaan.progres);

            const itemAlur = {
                perbarui: () => {
                    ukurUlang();
                    terapkanProgres(keadaan.progres);
                },
            };
            daftarAlurCerita.push(itemAlur);

            if (statis) {
                return;
            }

            const tweenAlur = gsap.to(keadaan, {
                progres: 1,
                ease: 'none',
                onUpdate: () => terapkanProgres(keadaan.progres),
                scrollTrigger: {
                    trigger: wadah,
                    start: 'top 72%',
                    end: 'bottom 68%',
                    scrub: 0.55,
                    invalidateOnRefresh: true,
                    onRefresh: () => {
                        ukurUlang();
                        terapkanProgres(keadaan.progres);
                    },
                },
            });

            if (tweenAlur.scrollTrigger) {
                daftarTrigger.push(tweenAlur.scrollTrigger);
            }
        });
    }

    function inisialisasiPilarMihrab(panggung, statis = false) {
        const daftarPilar = Array.from(panggung.querySelectorAll('[data-pilar-mihrab]'));
        if (!daftarPilar.length) {
            return;
        }

        daftarPilar.forEach((wadah) => {
            const rel = wadah.querySelector('[data-pilar-rel]');
            const isi = wadah.querySelector('[data-pilar-isi]');
            const cahaya = wadah.querySelector('[data-pilar-cahaya]');
            const akhir = wadah.querySelector('[data-pilar-akhir]');
            const daftarBab = Array.from(wadah.querySelectorAll('[data-pilar-bab]'));

            if (!rel || !isi || !daftarBab.length) {
                return;
            }

            let ambangBab = daftarBab.map((_, i) => (i + 0.5) / (daftarBab.length + 0.5));
            const keadaan = { progres: statis ? 1 : 0 };

            const ukurUlang = () => {
                const rr = rel.getBoundingClientRect();
                if (!rr.height) {
                    return;
                }
                ambangBab = daftarBab.map((bab) => {
                    const mahkota = bab.querySelector('[data-pilar-mahkota]') || bab;
                    const mr = mahkota.getBoundingClientRect();
                    const y = mr.top + mr.height / 2 - rr.top;
                    return Math.max(0.03, Math.min(0.96, y / rr.height));
                });
            };

            const terapkanProgres = (nilai) => {
                const p = Math.max(0, Math.min(1, Number(nilai) || 0));
                isi.style.transform = `scaleY(${p})`;

                if (cahaya) {
                    cahaya.style.top = `${(p * 100).toFixed(2)}%`;
                    cahaya.style.opacity = !statis && p > 0.01 && p < 0.99 ? '1' : '0';
                }

                let indeksAktif = -1;
                for (let i = 0; i < ambangBab.length; i++) {
                    if (p >= ambangBab[i] - 0.025) {
                        indeksAktif = i;
                    }
                }

                daftarBab.forEach((bab, idx) => {
                    const mahkota = bab.querySelector('[data-pilar-mahkota]');
                    const kartu = bab.querySelector('[data-pilar-kartu]');
                    const menyala = p >= ambangBab[idx] - 0.025;
                    if (mahkota) {
                        mahkota.classList.toggle('is-menyala', menyala);
                    }
                    if (kartu) {
                        kartu.classList.toggle('is-menyala', menyala);
                        kartu.classList.toggle('is-aktif-pilar', idx === indeksAktif);
                    }
                });

                if (akhir) {
                    akhir.classList.toggle('is-menyala', p >= 0.94);
                }
            };

            ukurUlang();
            terapkanProgres(keadaan.progres);

            daftarAlurCerita.push({
                perbarui: () => {
                    ukurUlang();
                    terapkanProgres(keadaan.progres);
                },
            });

            if (statis) {
                return;
            }

            const dalamTumpuk = Boolean(wadah.closest('[data-kartu-tumpuk]'));
            const tweenPilar = gsap.to(keadaan, {
                progres: 1,
                ease: 'none',
                onUpdate: () => terapkanProgres(keadaan.progres),
                scrollTrigger: {
                    trigger: wadah,
                    start: dalamTumpuk ? 'top 78%' : 'top 72%',
                    end: dalamTumpuk ? 'bottom 92%' : 'bottom 68%',
                    scrub: 0.5,
                    invalidateOnRefresh: true,
                    onRefresh: () => {
                        ukurUlang();
                        terapkanProgres(keadaan.progres);
                    },
                },
            });

            if (tweenPilar.scrollTrigger) {
                daftarTrigger.push(tweenPilar.scrollTrigger);
            }
        });
    }

    function inisialisasiCeritaTumpuk(panggung, statis = false) {
        const daftarWadah = Array.from(panggung.querySelectorAll('[data-cerita-tumpuk]'));
        if (!daftarWadah.length) {
            return;
        }

        daftarWadah.forEach((wadah) => {
            if (wadah.dataset.tumpukBound === '1') {
                return;
            }
            wadah.dataset.tumpukBound = '1';

            const lembarList = Array.from(wadah.querySelectorAll('[data-cerita-lembar]'));
            const indikatorList = Array.from(wadah.querySelectorAll('[data-cerita-indikator]'));
            const barProgres = wadah.querySelector('[data-cerita-progres]');
            if (!lembarList.length) {
                return;
            }

            const setAktif = (indeksAktif) => {
                indikatorList.forEach((dot, i) => {
                    dot.classList.toggle('is-aktif', i === indeksAktif);
                    dot.classList.toggle('is-terlewati', i < indeksAktif);
                });
                if (barProgres) {
                    const rasio = lembarList.length > 1 ? indeksAktif / (lembarList.length - 1) : 1;
                    barProgres.style.transform = `scaleX(${Math.max(0.08, Math.min(1, rasio))})`;
                }
            };

            if (statis) {
                lembarList.forEach((lembar) => {
                    lembar.style.position = 'relative';
                    lembar.style.top = 'auto';
                });
                setAktif(lembarList.length - 1);
                return;
            }

            const barDemo = document.querySelector('[data-bar-pratinjau]');
            const tinggiBar = barDemo && barDemo.offsetParent !== null ? barDemo.offsetHeight || 56 : 0;
            const batasAtasDasar = tinggiBar + 76;

            lembarList.forEach((lembar, idx) => {
                const kartu = lembar.querySelector('[data-cerita-kartu]') || lembar;
                const tirai = lembar.querySelector('[data-cerita-tirai]');
                lembar.style.position = 'sticky';
                lembar.style.top = `${batasAtasDasar + idx * 14}px`;
                lembar.style.zIndex = String(10 + idx);
                kartu.style.transformOrigin = 'center top';
                kartu.style.willChange = 'transform';

                const stAktif = ScrollTrigger.create({
                    trigger: lembar,
                    start: 'top 56%',
                    end: 'bottom 44%',
                    onEnter: () => setAktif(idx),
                    onEnterBack: () => setAktif(idx),
                });
                daftarTrigger.push(stAktif);

                const lembarBerikut = lembarList[idx + 1];
                if (!lembarBerikut) {
                    return;
                }

                const stKedalaman = ScrollTrigger.create({
                    trigger: lembarBerikut,
                    start: 'top 86%',
                    end: `top ${batasAtasDasar + (idx + 1) * 14}px`,
                    scrub: 0.4,
                    invalidateOnRefresh: true,
                    onUpdate: (self) => {
                        const p = self.progress;
                        const skala = 1 - p * 0.065;
                        const geserY = -p * 8;
                        gsap.set(kartu, {
                            scale: Number(skala.toFixed(4)),
                            y: Number(geserY.toFixed(2)),
                            overwrite: 'auto',
                        });
                        if (tirai) {
                            tirai.style.opacity = (p * 0.28).toFixed(3);
                        }
                    },
                    onLeaveBack: () => {
                        gsap.set(kartu, { scale: 1, y: 0, overwrite: 'auto' });
                        if (tirai) {
                            tirai.style.opacity = '0';
                        }
                    },
                });
                daftarTrigger.push(stKedalaman);
            });

            setAktif(0);
        });
    }

    const kurangiGerak = () =>
        typeof window !== 'undefined' &&
        window.matchMedia &&
        window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const adalahEmbed = () =>
        typeof window !== 'undefined' &&
        (new URLSearchParams(window.location.search).get('embed') === '1' ||
            Boolean(window.__SESITEMU_LIVE_PREVIEW__));

    function konfigurasiGerak(jenis) {
        switch (jenis) {
            case 'turun':
                return {
                    durasiMasuk: 0.76,
                    easeMasuk: 'power3.out',
                    masukBawah: { opacity: 0, y: -28, x: 0, scale: 0.93, rotate: 0 },
                    masukAtas: { opacity: 0, y: -28, x: 0, scale: 0.93, rotate: 0 },
                };
            case 'kiri':
                return {
                    durasiMasuk: 0.8,
                    easeMasuk: 'power3.out',
                    masukBawah: { opacity: 0, x: -44, y: 12, scale: 0.95, rotate: 0 },
                    masukAtas: { opacity: 0, x: -44, y: -12, scale: 0.95, rotate: 0 },
                };
            case 'kanan':
                return {
                    durasiMasuk: 0.8,
                    easeMasuk: 'power3.out',
                    masukBawah: { opacity: 0, x: 44, y: 12, scale: 0.95, rotate: 0 },
                    masukAtas: { opacity: 0, x: 44, y: -12, scale: 0.95, rotate: 0 },
                };
            case 'mekar':
                return {
                    durasiMasuk: 0.78,
                    easeMasuk: 'back.out(1.42)',
                    masukBawah: { opacity: 0, y: 22, x: 0, scale: 0.8, rotate: 0 },
                    masukAtas: { opacity: 0, y: -20, x: 0, scale: 0.82, rotate: 0 },
                };
            case 'potret':
                return {
                    durasiMasuk: 0.92,
                    easeMasuk: 'power3.out',
                    masukBawah: { opacity: 0, y: 34, x: 0, scale: 0.88, rotate: 0 },
                    masukAtas: { opacity: 0, y: -30, x: 0, scale: 0.9, rotate: 0 },
                };
            case 'kartu':
                return {
                    durasiMasuk: 0.84,
                    easeMasuk: 'power3.out',
                    start: 'top bottom-=16',
                    masukBawah: { opacity: 0, y: 36, x: 0, scale: 0.94, rotate: 0 },
                    masukAtas: { opacity: 0, y: -30, x: 0, scale: 0.95, rotate: 0 },
                };
            case 'jendela-kiri':
                return {
                    durasiMasuk: 1.05,
                    easeMasuk: 'power3.out',
                    start: 'top 90%',
                    masukBawah: { opacity: 0, x: 8, y: 0, scale: 0.96, rotateY: 4, transformOrigin: 'right center' },
                    masukAtas: { opacity: 0, x: 8, y: 0, scale: 0.96, rotateY: 4, transformOrigin: 'right center' },
                    aktif: { opacity: 1, x: 0, y: 0, scale: 1, rotateY: 38, transformOrigin: 'right center' },
                };
            case 'jendela-kanan':
                return {
                    durasiMasuk: 1.05,
                    easeMasuk: 'power3.out',
                    start: 'top 90%',
                    masukBawah: { opacity: 0, x: -8, y: 0, scale: 0.96, rotateY: -4, transformOrigin: 'left center' },
                    masukAtas: { opacity: 0, x: -8, y: 0, scale: 0.96, rotateY: -4, transformOrigin: 'left center' },
                    aktif: { opacity: 1, x: 0, y: 0, scale: 1, rotateY: -38, transformOrigin: 'left center' },
                };
            case 'garis':
                return {
                    durasiMasuk: 0.88,
                    easeMasuk: 'power3.out',
                    masukBawah: { opacity: 0, scaleX: 0, transformOrigin: 'center center' },
                    masukAtas: { opacity: 0, scaleX: 0, transformOrigin: 'center center' },
                    aktif: { opacity: 1, scaleX: 1, transformOrigin: 'center center' },
                };
            case 'teks':
                return {
                    durasiMasuk: 0.7,
                    easeMasuk: 'power3.out',
                    masukBawah: { opacity: 0, y: 22, x: 0, scale: 0.985, rotate: 0 },
                    masukAtas: { opacity: 0, y: -22, x: 0, scale: 0.985, rotate: 0 },
                };
            case 'bunga-mekar':
                return {
                    durasiMasuk: 1.15,
                    easeMasuk: 'power3.out',
                    start: 'top bottom-=4',
                    masukBawah: { opacity: 0, x: 0, y: 48, scale: 0.84, rotate: 0, transformOrigin: 'bottom center' },
                    masukAtas: { opacity: 0, x: 0, y: 24, scale: 0.9, rotate: 0, transformOrigin: 'bottom center' },
                    aktif: { opacity: 1, x: 0, y: 0, scale: 1, rotate: 0, transformOrigin: 'bottom center' },
                };
            case 'bunga-kiri':
                return {
                    durasiMasuk: 1.05,
                    easeMasuk: 'power3.out',
                    start: 'top bottom-=4',
                    masukBawah: { opacity: 0, x: -36, y: 24, scale: 0.84, rotate: -7, transformOrigin: 'bottom left' },
                    masukAtas: { opacity: 0, x: -24, y: 12, scale: 0.9, rotate: -4, transformOrigin: 'bottom left' },
                    aktif: { opacity: 1, x: 0, y: 0, scale: 1, rotate: 0, transformOrigin: 'bottom left' },
                };
            case 'bunga-kanan':
                return {
                    durasiMasuk: 1.05,
                    easeMasuk: 'power3.out',
                    start: 'top bottom-=4',
                    masukBawah: { opacity: 0, x: 36, y: 24, scale: 0.84, rotate: 7, transformOrigin: 'bottom right' },
                    masukAtas: { opacity: 0, x: 24, y: 12, scale: 0.9, rotate: 4, transformOrigin: 'bottom right' },
                    aktif: { opacity: 1, x: 0, y: 0, scale: 1, rotate: 0, transformOrigin: 'bottom right' },
                };
            case 'bunga-sudut-kiri':
                return {
                    durasiMasuk: 0.95,
                    easeMasuk: 'power3.out',
                    start: 'top bottom-=4',
                    masukBawah: { opacity: 0, x: -16, y: -12, scale: 0.86, rotate: 5, transformOrigin: 'top left' },
                    masukAtas: { opacity: 0, x: -12, y: -10, scale: 0.9, rotate: 3, transformOrigin: 'top left' },
                    aktif: { opacity: 1, x: 0, y: 0, scale: 1, rotate: 0, transformOrigin: 'top left' },
                };
            case 'bunga-sudut-kanan':
                return {
                    durasiMasuk: 0.95,
                    easeMasuk: 'power3.out',
                    start: 'top bottom-=4',
                    masukBawah: { opacity: 0, x: 16, y: -12, scale: 0.86, rotate: -5, transformOrigin: 'top right' },
                    masukAtas: { opacity: 0, x: 12, y: -10, scale: 0.9, rotate: -3, transformOrigin: 'top right' },
                    aktif: { opacity: 1, x: 0, y: 0, scale: 1, rotate: 0, transformOrigin: 'top right' },
                };
            case 'naik':
            default:
                return {
                    durasiMasuk: 0.78,
                    easeMasuk: 'power3.out',
                    masukBawah: { opacity: 0, y: 32, x: 0, scale: 0.96, rotate: 0 },
                    masukAtas: { opacity: 0, y: -28, x: 0, scale: 0.96, rotate: 0 },
                };
        }
    }

    function inisialisasiScrubAdat(panggung, statis = false) {
        const semuaScrub = Array.from(panggung.querySelectorAll('[data-gsap-scrub]'));
        if (!semuaScrub.length) {
            return;
        }

        semuaScrub.forEach((el) => {
            if (statis) {
                gsap.set(el, { clearProps: 'transform' });
                return;
            }
            if (el.dataset.scrubBound === '1') {
                return;
            }
            el.dataset.scrubBound = '1';

            const tipe = (el.dataset.gsapScrub || '').trim();
            const pemicu = el.closest('[data-gsap="potret"], article, section') || el.parentElement || el;

            let dari = { y: -10 };
            let ke = { y: 10 };
            if (tipe === 'foto') {
                dari = { yPercent: -4.5, scale: 1.07 };
                ke = { yPercent: 4.5, scale: 1.07 };
            } else if (tipe === 'kartu-miring') {
                dari = { rotate: -2.4, y: 10 };
                ke = { rotate: 0.6, y: -6 };
            }

            const tweenScrub = gsap.fromTo(el, dari, {
                ...ke,
                ease: 'none',
                scrollTrigger: {
                    trigger: pemicu,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 0.55,
                    invalidateOnRefresh: true,
                },
            });

            if (tweenScrub.scrollTrigger) {
                daftarTrigger.push(tweenScrub.scrollTrigger);
            }
        });
    }

    function inisialisasi() {
        if (siap) {
            return;
        }
        const panggung = document.querySelector('main[data-sinema-gsap]');
        if (!panggung) {
            return;
        }
        siap = true;

        const semuaTarget = Array.from(panggung.querySelectorAll('[data-gsap]'));
        if (!semuaTarget.length) {
            return;
        }

        if (kurangiGerak() || adalahEmbed()) {
            semuaTarget.forEach((el) => {
                // Bersihkan properti gerak saja agar inline style (mis. warna dress code, font Amiri & daun jendela 3D) tetap utuh
                if (el.dataset.gsap === 'jendela-kiri' || el.dataset.gsap === 'jendela-kanan') {
                    gsap.set(el, { opacity: 1 });
                    return;
                }
                gsap.set(el, { clearProps: 'transform,transformOrigin', opacity: 1 });
            });
            inisialisasiAlurCerita(panggung, true);
            inisialisasiPilarMihrab(panggung, true);
            inisialisasiCeritaTumpuk(panggung, true);
            inisialisasiScrubAdat(panggung, true);
            return;
        }

        aktif = true;
        document.body.classList.add('sinema-gsap-aktif');
        document.documentElement.style.scrollBehavior = 'auto';

        // 1. Inisialisasi Lenis (smooth inertia scrolling), dimulai dalam keadaan berhenti hingga sampul dibuka
        lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: 'vertical',
            gestureOrientation: 'vertical',
            smoothWheel: true,
            wheelMultiplier: 0.92,
            touchMultiplier: 1.3,
        });
        lenis.stop();
        sedangDijeda = true;

        lenis.on('scroll', ScrollTrigger.update);

        tickerFn = (waktu) => {
            if (lenis) {
                lenis.raf(waktu * 1000);
            }
        };
        gsap.ticker.add(tickerFn);
        gsap.ticker.lagSmoothing(0);

        // 2. Pasang ScrollTrigger per komponen (masuk & keluar halus dua arah: scroll turun & scroll naik)
        const vh = window.innerHeight || 800;

        semuaTarget.forEach((el) => {
            const jenis = (el.dataset.gsap || 'naik').trim();
            const jeda = Math.max(0, Number.parseFloat(el.dataset.gsapDelay || '0') || 0);
            const profil = konfigurasiGerak(jenis);
            const keadaanAktif = profil.aktif || { opacity: 1, x: 0, y: 0, scale: 1, rotate: 0 };

            daftarItemGsap.push({ el, profil, keadaanAktif });

            const tersembunyi =
                el.offsetParent === null && window.getComputedStyle(el).position !== 'fixed';
            const rect = el.getBoundingClientRect();
            const sudahTerlihat = !tersembunyi && rect.top < vh && rect.bottom > 0;
            if (tersembunyi || sudahTerlihat) {
                gsap.set(el, keadaanAktif);
            } else if (rect.bottom <= 0) {
                gsap.set(el, profil.masukAtas);
            } else {
                gsap.set(el, profil.masukBawah);
            }

            const sedangFokus = () =>
                Boolean(document.activeElement && el.contains(document.activeElement));
            const sedangMenutupTengah = () => {
                const r = el.getBoundingClientRect();
                const tinggiLayar = window.innerHeight || 800;
                return r.top < tinggiLayar * 0.45 && r.bottom > tinggiLayar * 0.55;
            };

            const st = ScrollTrigger.create({
                trigger: el,
                start: profil.start || 'top bottom-=14',
                end: profil.end || 'bottom top+=20',
                invalidateOnRefresh: true,
                onEnter: () => {
                    if (el.offsetParent === null) {
                        return;
                    }
                    gsap.killTweensOf(el);
                    gsap.fromTo(el, profil.masukBawah, {
                        ...keadaanAktif,
                        duration: profil.durasiMasuk,
                        delay: jeda,
                        ease: profil.easeMasuk,
                        overwrite: 'auto',
                    });
                },
                onLeave: () => {
                    if (sedangFokus() || el.offsetParent === null || sedangMenutupTengah()) {
                        return;
                    }
                    const r = el.getBoundingClientRect();
                    if (r.bottom > 42) {
                        gsap.set(el, keadaanAktif);
                        return;
                    }
                    gsap.killTweensOf(el);
                    gsap.to(el, {
                        ...profil.masukAtas,
                        duration: 0.34,
                        ease: 'power2.in',
                        overwrite: 'auto',
                    });
                },
                onEnterBack: () => {
                    if (el.offsetParent === null) {
                        return;
                    }
                    gsap.killTweensOf(el);
                    gsap.fromTo(el, profil.masukAtas, {
                        ...keadaanAktif,
                        duration: Math.max(0.56, profil.durasiMasuk * 0.92),
                        delay: jeda * 0.55,
                        ease: profil.easeMasuk,
                        overwrite: 'auto',
                    });
                },
                onLeaveBack: () => {
                    if (sedangFokus() || el.offsetParent === null || sedangMenutupTengah()) {
                        return;
                    }
                    const r = el.getBoundingClientRect();
                    const tinggiLayar = window.innerHeight || 800;
                    const ambangKembali = profil.start ? tinggiLayar * 0.88 : tinggiLayar - 24;
                    if (r.top < ambangKembali) {
                        gsap.set(el, keadaanAktif);
                        return;
                    }
                    gsap.killTweensOf(el);
                    gsap.to(el, {
                        ...profil.masukBawah,
                        duration: 0.32,
                        ease: 'power2.in',
                        overwrite: 'auto',
                    });
                },
            });

            daftarTrigger.push(st);
        });

        inisialisasiKartuTumpuk(panggung);
        inisialisasiDragHorizontal(panggung);
        inisialisasiAlurCerita(panggung, false);
        inisialisasiPilarMihrab(panggung, false);
        inisialisasiCeritaTumpuk(panggung, false);
        inisialisasiScrubAdat(panggung, false);

        if ('ResizeObserver' in window) {
            let tinggiTerakhir = panggung.offsetHeight || 0;
            pengamatUkuran = new ResizeObserver(() => {
                const tinggiBaru = panggung.offsetHeight || 0;
                if (Math.abs(tinggiBaru - tinggiTerakhir) > 4) {
                    tinggiTerakhir = tinggiBaru;
                    refresh(100);
                }
            });
            pengamatUkuran.observe(panggung);
        }

        window.addEventListener(
            'resize',
            () => {
                if (timerResize) {
                    window.clearTimeout(timerResize);
                }
                timerResize = window.setTimeout(() => {
                    perbaruiOffsetKartuTumpuk();
                    perbaruiSemuaAlurCerita();
                    ScrollTrigger.refresh();
                    sinkronkanElemenTerlihat();
                }, 180);
            },
            { passive: true },
        );
    }

    function gulirKeSeksi(selector) {
        if (typeof window === 'undefined' || !selector) {
            return false;
        }
        const target = typeof selector === 'string' ? document.querySelector(selector) : selector;
        if (!target) {
            return false;
        }

        window.dispatchEvent(new CustomEvent('sesitemu:lompat-seksi'));

        const barDemo = document.querySelector('[data-bar-pratinjau]');
        const tinggiBar = barDemo && barDemo.offsetParent !== null ? barDemo.offsetHeight || 56 : 0;

        let yTujuan = 0;
        const kartuInduk = target.closest('[data-kartu-tumpuk]');

        if (kartuInduk && daftarKartuTumpuk.length) {
            // Segarkan koordinat alami seluruh kartu tumpuk agar lompatan ke atas (misal RSVP -> Mempelai)
            // tidak tertipu oleh offsetTop/getBoundingClientRect kartu yang sedang tertahan sticky
            perbaruiOffsetKartuTumpuk();

            if (target === kartuInduk) {
                yTujuan = Math.max(0, (Number(kartuInduk.dataset.yAlami) || 0) - tinggiBar);
            } else {
                const scrollSekarang = window.scrollY || window.pageYOffset || 0;
                daftarKartuTumpuk.forEach((k) => {
                    k.style.position = 'relative';
                    k.style.top = 'auto';
                });
                yTujuan = Math.max(
                    0,
                    Math.round(target.getBoundingClientRect().top + scrollSekarang - tinggiBar),
                );
                const vh = window.innerHeight || 800;
                daftarKartuTumpuk.forEach((k) => {
                    const tk = Number(k.dataset.tinggiAlami) || k.offsetHeight || vh;
                    k.style.position = 'sticky';
                    k.style.top = `${Math.min(tinggiBar, Math.round(vh - tk))}px`;
                });
            }

            // Pulihkan skala kartu tujuan dan kartu setelahnya agar tampil utuh 100% saat dituju ke atas
            const idxKartu = daftarKartuTumpuk.indexOf(kartuInduk);
            if (idxKartu !== -1) {
                for (let i = idxKartu; i < daftarKartuTumpuk.length; i++) {
                    gsap.set(daftarKartuTumpuk[i], { scale: 1, overwrite: 'auto' });
                }
            }
        } else {
            const scrollSekarang = window.scrollY || window.pageYOffset || 0;
            yTujuan = Math.max(
                0,
                Math.round(target.getBoundingClientRect().top + scrollSekarang - tinggiBar),
            );
        }

        if (lenis && aktif) {
            document.documentElement.style.scrollBehavior = 'auto';
            if (sedangDijeda) {
                lenis.start();
                sedangDijeda = false;
            }
            lenis.scrollTo(Math.max(0, yTujuan), {
                duration: 0.9,
                force: true,
                onComplete: () => {
                    ScrollTrigger.update();
                    sinkronkanElemenTerlihat();
                },
            });
            return true;
        }

        window.scrollTo({ top: Math.max(0, yTujuan), behavior: 'smooth' });
        return true;
    }

    function aktifkanLenis() {
        if (!siap) {
            inisialisasi();
        }
        if (!aktif) {
            return;
        }
        if (lenis) {
            lenis.start();
            lenis.scrollTo(window.scrollY || 0, { immediate: true });
            sedangDijeda = false;
        }
        refresh(120);
    }

    function jedaLenis() {
        if (lenis && !sedangDijeda) {
            lenis.stop();
            sedangDijeda = true;
        }
    }

    function lanjutLenis() {
        if (lenis && sedangDijeda && aktif) {
            lenis.start();
            lenis.scrollTo(window.scrollY || 0, { immediate: true });
            sedangDijeda = false;
        }
    }

    function gulirKeAtas() {
        if (lenis && aktif) {
            document.documentElement.style.scrollBehavior = 'auto';
            if (sedangDijeda) {
                lenis.start();
                sedangDijeda = false;
            }
            daftarKartuTumpuk.forEach((k) => {
                gsap.set(k, { scale: 1, overwrite: 'auto' });
            });
            lenis.scrollTo(0, {
                duration: 1.15,
                force: true,
                onComplete: () => {
                    ScrollTrigger.update();
                    sinkronkanElemenTerlihat();
                },
            });
            return true;
        }
        return false;
    }

    function refresh(jedaMs = 260) {
        if (!aktif) {
            return;
        }
        if (timerRefresh) {
            window.clearTimeout(timerRefresh);
        }
        timerRefresh = window.setTimeout(() => {
            perbaruiOffsetKartuTumpuk();
            perbaruiSemuaAlurCerita();
            ScrollTrigger.refresh();
            sinkronkanElemenTerlihat();
            timerRefresh = null;
        }, jedaMs);
    }

    function nonaktifkan() {
        aktif = false;
        sedangDijeda = true;
        if (timerRefresh) {
            window.clearTimeout(timerRefresh);
            timerRefresh = null;
        }
        if (timerResize) {
            window.clearTimeout(timerResize);
            timerResize = null;
        }
        if (lenis) {
            lenis.stop();
            lenis.destroy?.();
            lenis = null;
        }
        if (tickerFn) {
            gsap.ticker.remove(tickerFn);
            tickerFn = null;
        }
        daftarTrigger.forEach((st) => st.kill?.());
        daftarTrigger = [];
        daftarItemGsap.forEach(({ el }) => {
            gsap.killTweensOf(el);
            if (el.dataset.gsap === 'jendela-kiri' || el.dataset.gsap === 'jendela-kanan') {
                gsap.set(el, { opacity: 1 });
            } else {
                gsap.set(el, { clearProps: 'transform,transformOrigin', opacity: 1 });
            }
        });
        daftarItemGsap = [];
        daftarKartuTumpuk.forEach((k) => {
            k.style.position = 'relative';
            k.style.top = 'auto';
            gsap.set(k, { clearProps: 'scale' });
        });
        daftarKartuTumpuk = [];
        if (pengamatUkuran) {
            pengamatUkuran.disconnect();
            pengamatUkuran = null;
        }
        document.body.classList.remove('sinema-gsap-aktif');
    }

    function segarkanStatis() {
        const panggung = document.querySelector('main[data-sinema-gsap]');
        if (!panggung) {
            return;
        }
        daftarAlurCerita = [];
        panggung.querySelectorAll('[data-alur-cerita]').forEach((el) => {
            delete el.dataset.alurBound;
        });
        panggung.querySelectorAll('[data-cerita-tumpuk]').forEach((el) => {
            delete el.dataset.tumpukBound;
        });
        panggung.querySelectorAll('[data-gsap]').forEach((el) => {
            if (el.dataset.gsap === 'jendela-kiri' || el.dataset.gsap === 'jendela-kanan') {
                gsap.set(el, { opacity: 1 });
            } else {
                gsap.set(el, { clearProps: 'transform,transformOrigin', opacity: 1 });
            }
        });
        inisialisasiAlurCerita(panggung, true);
        inisialisasiPilarMihrab(panggung, true);
        inisialisasiCeritaTumpuk(panggung, true);
        inisialisasiScrubAdat(panggung, true);
    }

    return {
        inisialisasi,
        aktifkanLenis,
        jedaLenis,
        lanjutLenis,
        gulirKeAtas,
        gulirKeSeksi,
        refresh,
        nonaktifkan,
        segarkanStatis,
        sedangAktif: () => aktif,
    };
}
