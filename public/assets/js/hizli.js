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

const sifrelemeSelect = document.getElementById("sifreleme_select");
sifrelemeSelect.addEventListener("change", function() {
    const secilen = sifrelemeSelect.value;
    if(secilen === "pgp") {
        document.querySelectorAll(".pubkey-field")[0].style.display = "block";
        document.querySelectorAll(".aes-field")[0].style.display = "none";

        triggerPubkeyChange();
    }
    else if(secilen === "aes") {
        document.querySelectorAll(".pubkey-field")[0].style.display = "none";
        document.querySelectorAll(".aes-field")[0].style.display = "block";
    }
    else {
        document.querySelectorAll(".pubkey-field")[0].style.display = "none";
        document.querySelectorAll(".aes-field")[0].style.display = "none";
    }
});

const pubkeySelect = document.getElementById("pubkey_select");
pubkeySelect.addEventListener("change", function() {
    triggerPubkeyChange();
});

async function triggerPubkeyChange(){
    const secilen = pubkeySelect.value;
    const custom = document.getElementById("custom_pubkey");
    if(secilen === "ozel"){
        custom.disabled = false;
        document.getElementById("custom_pubkey").value = "";
    }
    else{
        custom.disabled = true;
        document.getElementById("custom_pubkey").value = await fetchPubkey(secilen);
    }
}

async function fetchPubkey(name) {
    try {
        const response = await fetch("../pgp/al.php?keyname=" + name);

        if (!response.ok) {
            throw new Error("HTTP hatası.");
        }

        const res = await response.text();
        return res;
    } catch (error) {
        alert("Key alamadık. Niye?");
        throw error;
    }
}