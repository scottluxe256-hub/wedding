const reveals = document.querySelectorAll(".reveal");
const audio = document.getElementById("myAudio");
const musicIcon = document.getElementById("musicIcon");
const cover = document.getElementById("cover-undangan");
const nav = document.querySelector('.ig-nav');
let isPlaying = false;

// 1. FUNGSI MEMBUKA COVER UNDANGAN
function bukaUndangan() {
    audio.play().then(() => {
        isPlaying = true;
        musicIcon.innerHTML = "❚❚"; // Pause icon
    }).catch(err => console.log("Audio autoplay terblokir browser: ", err));

    cover.classList.add("cover-sembunyi");
    document.body.classList.remove("no-scroll");
    
    // Tampilkan navigasi setelah cover dibuka
    nav.style.display = 'flex';
    setTimeout(() => { revealElements(); }, 500); 
}

// Antisipasi navigasi agar tidak nyangkut saat load awal
if (!cover.classList.contains('cover-sembunyi') && !document.body.classList.contains('no-scroll')) {
     nav.style.display = 'none';
}

// 2. FUNGSI ANIMASI REVEAL PAS DI-SCROLL
function revealElements() {
    const windowHeight = window.innerHeight;
    reveals.forEach(el => {
        const elementTop = el.getBoundingClientRect().top;
        const elementVisible = 50; 

        if (elementTop < windowHeight - elementVisible) {
            el.classList.add("active"); 
        } else {
            el.classList.remove("active"); 
        }
    });
}

window.addEventListener("scroll", revealElements, { passive: true });
revealElements();

// 3. FUNGSI UTK HIDUP-MATIKAN AUDIO MUSIK
function toggleMusic() {
    if (isPlaying) {
        audio.pause();
        musicIcon.innerHTML = "▶"; // Play icon
        isPlaying = false;
    } else {
        audio.play();
        musicIcon.innerHTML = "❚❚"; // Pause icon
        isPlaying = true;
    }
}

// 4. FUNGSI UNTUK MEMBUKA & MENUTUP CERITA (READ OUR STORY)
function toggleStory(event) {
    if(event) event.preventDefault(); 
    const storyDiv = document.getElementById('story-expandable');
    const btnStory = document.getElementById('btn-story');
    
    if (storyDiv.classList.contains('expanded')) {
        storyDiv.style.maxHeight = '0px';
        storyDiv.style.opacity = '0';
        storyDiv.classList.remove('expanded');
        btnStory.innerHTML = "Read Our Story";
    } else {
        storyDiv.classList.add('expanded');
        storyDiv.style.maxHeight = storyDiv.scrollHeight + 'px'; 
        storyDiv.style.opacity = '1';
        btnStory.innerHTML = "Close The Story";
    }
}

// 5. AJAX FETCH + SWEETALERT2 EMAS + KEMBALI KE COVER
document.getElementById('rsvpForm').addEventListener('submit', function(e) {
    e.preventDefault(); 

    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    // Ubah teks loading jadi Bahasa Inggris
    submitBtn.innerHTML = "Sending..."; 
    submitBtn.disabled = true;

    const formData = new FormData(this);

    // Kirim data ke simpan_tamu.php
    fetch('simpan_tamu.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        this.reset(); 

        Swal.fire({
            html: `
                <div style="text-align: center; padding: 10px;">
                    <h2 style="font-family: 'island moment', cursive; font-size: 55px; color: #c9a650; margin-bottom: 5px; text-shadow: 1px 1px 1px rgba(0,0,0,0.05);">Success!</h2>
                    <p style="font-family: 'Lora', serif; font-size: 15px; color: #333; line-height: 1.6;">Your radiant wishes have been successfully sent and beautifully saved in our database.</p>
                </div>
            `,
            icon: 'success',
            iconColor: '#c9a650', 
            background: '#ffffff',
            showConfirmButton: true,
            confirmButtonText: 'OK',
            buttonsStyling: false, 
            customClass: {
                popup: 'swal-premium-popup',
                confirmButton: 'swal-premium-btn'
            },
            didOpen: () => {
                const btn = Swal.getConfirmButton();
                btn.style.backgroundColor = '#1a1a1a';
                btn.style.color = '#c9a650';
                btn.style.border = '1.5px solid #c9a650';
                btn.style.padding = '10px 40px';
                btn.style.borderRadius = '25px';
                btn.style.fontFamily = 'Poppins, sans-serif';
                btn.style.fontWeight = 'bold';
                btn.style.fontSize = '14px';
                btn.style.cursor = 'pointer';
                btn.style.boxShadow = '0 4px 15px rgba(201, 166, 80, 0.2)';
            }
        }).then((result) => {
            // KETIKA TOMBOL OKE DIKLIK -> KEMBALI KE COVER
            if (result.isConfirmed) {
                cover.classList.remove("cover-sembunyi"); 
                document.body.classList.add("no-scroll");  
                nav.style.display = 'none';                
                window.scrollTo(0, 0); 
            }
        });
    })
    .catch(error => {
        console.error('Error:', error);
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        Swal.fire({
            title: 'Oops, Failed!',
            text: 'A network error occurred. Your message failed to send.',
            icon: 'error',
            confirmButtonColor: '#1a1a1a'
        });
    });
});
