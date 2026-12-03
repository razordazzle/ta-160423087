// Menampilkan waktu sesuai zona waktu perangkat pengguna. Server mengirim waktu UTC pada atribut datetime
// elemen <time data-waktu-lokal="singkat|panjang">, lalu teksnya diganti dengan format yang sama seperti di server.

/** @typedef {'singkat' | 'panjang'} JenisFormat */
/** @typedef {Partial<Record<Intl.DateTimeFormatPartTypes, string>>} BagianWaktu */

const opsiJam = { hour: '2-digit', minute: '2-digit', hourCycle: 'h23' };

/** @type {Record<JenisFormat, {formatter: Intl.DateTimeFormat, susun: (b: BagianWaktu) => string}>} */
const daftarFormat = {
    // contoh: 03/12/2026 08:26
    singkat: {
        formatter: new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric', ...opsiJam }),
        susun: (b) => `${b.day}/${b.month}/${b.year} ${b.hour}:${b.minute}`,
    },
    // contoh: 3 Desember 2026, 08.26
    panjang: {
        formatter: new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric', ...opsiJam }),
        susun: (b) => `${b.day} ${b.month} ${b.year}, ${b.hour}.${b.minute}`,
    },
};

document.querySelectorAll('time[data-waktu-lokal]').forEach((elemen) => {
    const format = daftarFormat[/** @type {JenisFormat} */ (elemen.dataset.waktuLokal)];
    const waktu = new Date(elemen.dateTime);
    if (!format || Number.isNaN(waktu.getTime())) return;

    /** @type {BagianWaktu} */
    const bagian = Object.fromEntries(format.formatter.formatToParts(waktu).map((p) => [p.type, p.value]));
    elemen.textContent = format.susun(bagian);
});
