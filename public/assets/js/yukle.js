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

const dosyaInput = document.getElementById("dosya_input");
dosyaInput.addEventListener("change", function() {
    const dosya = dosyaInput.files[0];
    if (dosya) {
        document.getElementById("dosya_adi").textContent = dosya.name;
        document.getElementById("dosya_boyutu").textContent = havaliByte(dosya.size);
        document.getElementById("yukle").disabled = false;
    } else {
        document.getElementById("dosya_adi").textContent = "-";
        document.getElementById("dosya_boyutu").textContent = "-";
        document.getElementById("yukle").disabled = true;
    }
});