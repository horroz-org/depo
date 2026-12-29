function setQueryParam(parameter, value){
    const url = new URL(window.location.href);
    url.searchParams.set(parameter, value);
    window.history.pushState(null, '', url.toString());
}

function getQueryParam(parameter){
    const paramsString = window.location.search;
    const searchParams = new URLSearchParams(paramsString);
    if(searchParams.has(parameter)){
        return searchParams.get(parameter);
    }

    return null;
}

// ödünç alındı: https://www.media-division.com/easy-human-readable-date-difference/
function zamanFarki(date1, date2) {
    if (!(date1 instanceof Date && date2 instanceof Date))
        throw new RangeError('Invalid date arguments');

    const timeIntervals = [31536000, 2628000, 604800, 86400, 3600, 60, 1];
    const intervalNames = ['yıl', 'ay', 'hafta', 'gün', 'saat', 'dakika', 'saniye'];
    const diff = Math.abs(date2.getTime() - date1.getTime()) / 1000;
    const index = timeIntervals.findIndex(i => (diff / i) >= 1);
    if(index === -1){
        return "şimdi";
    }

    const n = Math.floor(diff / timeIntervals[index]);
    const interval = intervalNames[index];
    return n.toString() + " " + interval + " önce";
}

function htmlEscape(str){
    return str
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#39;");
}

// klasik dediğim Y-m-d H:i:s
// anasını siktiğimin javascriptinde tarih formatlamak için düzgün bişey yok
function klasikTarihSaatFormat(date){
    const pad = n => n.toString().padStart(2, '0');

    const Y = date.getFullYear();
    const m = pad(date.getMonth() + 1);
    const d = pad(date.getDate());

    const H = pad(date.getHours());
    const i = pad(date.getMinutes());
    const s = pad(date.getSeconds());

    return `${Y}-${m}-${d} ${H}:${i}:${s}`;
}

function havaliByte(bytes, decimals = 2) {
    const units = ['B', 'KiB', 'MiB', 'GiB', 'TiB'];
    let value = bytes;
    let i = 0;

    while (value >= 1024 && i < units.length - 1) {
        value /= 1024;
        i++;
    }

    if (i > 0 && i < units.length - 1 && Number(value.toFixed(decimals)) >= 1024) {
        value /= 1024;
        i++;
    }

    const formatted = (i === 0) ? String(value) : value.toFixed(decimals);
    return `${formatted} ${units[i]}`;
}

function resolvePath(path) {
    const isAbsolute = path.startsWith('/');
    const stack = [];

    for (const segment of path.split('/')) {
        if (segment === '' || segment === '.') continue;
        if (segment === '..') {
            stack.pop(); // Move up one directory
        } else {
            stack.push(segment);
        }
    }

    return (isAbsolute ? '/' : '') + stack.join('/');
}

async function kopyala(text) {
    try {
        await navigator.clipboard.writeText(text);
    } catch (err) {
        console.error("Kopyalıyamadık.", err);
    }
}