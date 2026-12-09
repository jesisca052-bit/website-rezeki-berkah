<div id="chat-widget-container">
    <div id="chat-bubble-btn" onclick="toggleChatbox()">
        💬
    </div>

    <div id="chat-box" class="chat-box-hidden">
        <div class="chat-header">
            <h4>🤖 Asisten Rezeki Berkah</h4>
            <span onclick="toggleChatbox()" style="cursor: pointer; font-size: 1.2rem; font-weight: bold;">&times;</span>
        </div>
        
        <div class="chat-body" id="chat-body">
            <div class="bot-message">
                Halo! Selamat datang di Rezeki Berkah Utama. Ada yang bisa saya bantu seputar layanan konstruksi kami? Pilih topik di bawah atau ketik pertanyaan Anda:
            </div>
            </div>
        <div class="chat-suggestions">
            <button onclick="kirimPesanOtomatis('Cara Pesan')">📝 Cara Pesan Jasa</button>
            <button onclick="kirimPesanOtomatis('Estimasi Harga')">💰 Estimasi Harga</button>
            <button onclick="kirimPesanOtomatis('Kontak WhatsApp')">📞 Hubungi Admin</button>
        </div>

        <div class="chat-input-area">
            <input type="text" id="user-input" placeholder="Ketik pesan atau pertanyaan..." onkeypress="cekEnter(event)">
            <button onclick="kirimPesanManual()">Kirim</button>
        </div>
    </div>
</div>

<style>
#chat-widget-container {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 99999;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

#chat-bubble-btn {
    width: 60px;
    height: 60px;
    background-color: #d97706;
    color: white;
     border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    transition: transform 0.3s ease, background-color 0.3s;
}
#chat-bubble-btn:hover {
    background-color: #b45309;
    transform: scale(1.05);
}

.chat-box-hidden {
    display: none !important;
}

#chat-box {
    width: 350px;
    height: 480px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    position: absolute;
    bottom: 75px;
    right: 0;
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.chat-header {
    background: #0f172a;
    color: white;
    padding: 14px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.chat-header h4 {
    margin: 0;
    font-size: 1rem;
}

.chat-body  {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #f8fafc;
    font-size: 0.9rem;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.bot-message {
    background: #e2e8f0;
    padding: 10px 14px;
    border-radius: 10px 10px 10px 2px;
    max-width: 85%;
    align-self: flex-start;
    color: #1e293b;
    line-height: 1.4;
}

.user-message {
    background: #25D366;
    color: white;
    padding: 10px 14px;
    border-radius: 10px 10px 2px 10px;
    max-width: 85%;
    align-self: flex-end;
    line-height: 1.4;
}

.chat-suggestions {
    padding: 8px 12px;
     background: #fff;
    border-top: 1px solid #e2e8f0;
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}
.chat-suggestions button {
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    padding: 6px 10px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 0.78rem;
    color: #334155;
    transition: 0.2s;
}
.chat-suggestions button:hover {
    background: #e2e8f0;
    color: #0f172a;
}

.chat-input-area {
    display: flex;
    padding: 10px;
    background: #fff;
    border-top: 1px solid #e2e8f0;
}
.chat-input-area input {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
    font-size: 0.9rem;
}
.chat-input-area button {
     background: #0f172a;
    color: white;
    border: none;
    padding: 8px 14px;
    margin-left: 6px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    font-size: 0.85rem;
}
.chat-input-area button:hover {
    background: #1e293b;
}
</style>

<script>
function toggleChatbox() {
    const chatBox = document.getElementById('chat-box');
    const bubbleBtn = document.getElementById('chat-bubble-btn');
    if (chatBox.classList.contains('chat-box-hidden')) {
        chatBox.classList.remove('chat-box-hidden');
        bubbleBtn.style.display = 'none'; 
    } else {
        chatBox.classList.add('chat-box-hidden');
        bubbleBtn.style.display = 'flex';
    }
}

function tambahPesan(teks, pengirim) {
    const chatBody = document.getElementById('chat-body');
    let msgDiv = document.createElement('div');
    msgDiv.className = pengirim === 'user' ? 'user-message' : 'bot-message';
    msgDiv.innerText = teks;
    chatBody.appendChild(msgDiv);
    chatBody.scrollTop = chatBody.scrollHeight;
}

function prosesBotBalas(teksUser) {
    let keyword = teksUser.toLowerCase();
    let jawaban = "Maaf, saya kurang paham. Silakan pilih topik di bawah atau hubungi WhatsApp admin kami langsung ya!";

   
    if (keyword.includes('pembangunan') || keyword.includes('layanan') || keyword.includes('jasa') || keyword.includes('tersedia')) {
        jawaban = "Ya, layanan pembangunan dan konstruksi tersedia di Rezeki Berkah Utama! Kami menyediakan berbagai pilihan jasa seperti Baja Ringan dan lainnya. Silakan cek menu Layanan di atas untuk melihat detail lengkapnya.";
    } 
    else if (keyword.includes('cara pesan') || keyword.includes('pesan') || keyword.includes('pemesanan')) {
        jawaban = "Untuk memesan jasa, silakan masuk ke menu Layanan, pilih jenis jasa yang diinginkan, lalu klik tombol ajukan dan isi form data diri Anda atau klik tombol ajukan jasa disamping kanan atas.";
    } 
    else if (keyword.includes('harga') || keyword.includes('biaya') || keyword.includes('estimasi')) {
        jawaban = "Estimasi harga tergantung pada jenis material dan ukuran lokasi pengerjaan. Anda bisa menuliskan detail ukuran pada kolom keterangan saat mengisi formulir.";
    } 
    else if (keyword.includes('kontak') || keyword.includes('admin') || keyword.includes('whatsapp') || keyword.includes('wa')) {
        jawaban = "Anda bisa langsung terhubung dengan admin melalui tombol WhatsApp di halaman konfirmasi atau hubungi nomor admin: 0822-8044-1022.";
    } 
    else if (keyword.includes('halo') || keyword.includes('hai') || keyword.includes('pagi') || keyword.includes('siang')) {
        jawaban = "Halo juga! Ada yang bisa dibantu terkait layanan konstruksi di Rezeki Berkah Utama?";
    }

    setTimeout(() => {
        tambahPesan(jawaban, 'bot');
    }, 500);
}

function kirimPesanOtomatis(topik) {
    tambahPesan(topik, 'user');
    prosesBotBalas(topik);
}

function kirimPesanManual() {
    const inputElem = document.getElementById('user-input');
    let teks = inputElem.value.trim();
    if (teks === "") return;

    tambahPesan(teks, 'user');
    inputElem.value = "";
    prosesBotBalas(teks);
}

function cekEnter(event) {
    if (event.key === 'Enter') {
        kirimPesanManual();
    }
}
</script>