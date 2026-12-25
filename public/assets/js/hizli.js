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

const yukleButon = document.getElementById("yukle");
yukleButon.addEventListener("click", function() {
    dosyaYukle();
});

// https://stackoverflow.com/questions/47638314/a-javascript-upload-progress-display-in-html5
function dosyaYukle() {
    yukleButon.disabled = true;

    var formdata = new FormData();

    formdata.append("dosya", document.getElementById("dosya_input").files[0]);
    formdata.append("not", document.getElementById("not_input").value);
    formdata.append("sifreleme", document.getElementById("sifreleme_select").value);
    var key = "";
    if(document.getElementById("sifreleme_select").value === "pgp"){
        key = document.getElementById("custom_pubkey").value;
    }
    else if(document.getElementById("sifreleme_select").value === "aes"){
        key = document.getElementById("aes_input").value;
    }
    formdata.append("anahtar", key);

    var request = new XMLHttpRequest();
    request.upload.addEventListener("progress", (e) => {
        var fileSize = document.getElementById("dosya_input").files[0].size;

        if (e.loaded <= fileSize) {
            // noktadan sonraki 2 basamak da olsun
            var percent = Math.round(e.loaded / fileSize * 10000) / 100;

            document.getElementById("yukleme_durum").textContent = "Yükleme: " + percent + "%";
        }

        if(e.loaded == e.total){
            document.getElementById("yukleme_durum").textContent = "Yükleme bitti. Dosya işleniyor...";
        }
    });

    request.addEventListener("load", (e) => {
        yuklemeBitti(request.responseText);
    });

    request.open("POST", "hizli.php");
    request.send(formdata);
}

function yuklemeBitti(responseJson){
    yukleButon.disabled = false;
    var response = JSON.parse(responseJson);

    // TODO: eror handling

    document.getElementById("yukleme_durum").textContent = "Yükleme taam: " + response.fid;
    window.location.href = "dosya.php?d=" + response.fid;
}