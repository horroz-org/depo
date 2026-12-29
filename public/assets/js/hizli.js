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

function durumYaz(durum){
    document.getElementById("yukleme_durum").textContent = durum;
}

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

            durumYaz("Yükleme: " + percent + "%");
        }

        if(e.loaded == e.total){
            durumYaz("Yükleme bitti. Dosya işleniyor...");
        }
    });

    request.addEventListener("load", (e) => {
        if(request.status != 200){
            durumYaz("HATA: " + JSON.parse(request.responseText).error);
        }

        yuklemeBitti(request.responseText);
    });

    request.open("POST", "hizli.php");
    request.send(formdata);
}

var fid = "";
var sil_sifre = "";
var dosya_url = "";
function yuklemeBitti(responseJson){
    yukleButon.disabled = false;
    var response = JSON.parse(responseJson);
    
    fid = response.fid;
    sil_sifre = response.sil_sifre;
    
    durumYaz("Yükleme taam: " + fid);
    
    dosya_url = (new URL('.', window.location.href)).href + "dosya.php?d=" + fid;

    document.getElementById("tamam_panel").style.display = "block";
    document.getElementById("sil_sifre").value = sil_sifre;
    document.getElementById("dosya_url").value = dosya_url;
}

const ssGosterButon = document.getElementById("sil_sifre_goster");
ssGosterButon.addEventListener("click", () => {
    var el = document.getElementById("sil_sifre");
    if(el.type == "password"){
        el.type = "text";
        ssGosterButon.textContent = "(x_x)";
    }
    else{
        el.type = "password";
        ssGosterButon.textContent = "(o_o)";
    }
});

document.getElementById("sil_sifre_kopyala").addEventListener("click", () => {
    kopyala(sil_sifre);
});

document.getElementById("dosya_url_kopyala").addEventListener("click", () => {
    kopyala(dosya_url);
});