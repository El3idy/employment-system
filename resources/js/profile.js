document.addEventListener('DOMContentLoaded', function () {
    const flash = document.getElementById('flash-message');
    if (flash) {
        setTimeout(function () {
            flash.style.transition = 'opacity .5s';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 500);
        }, 5000);
    }

    const bioInput = document.getElementById('bio-input');
    const bioCount = document.getElementById('bio-count');
    if (bioInput && bioCount) {
        bioInput.addEventListener('input', function () {
            bioCount.textContent = `${bioInput.value.length} / 500`;
        });
    }

    const photoInput = document.getElementById('photo-input');
    const avatarPreview = document.getElementById('avatar-preview');
    if (photoInput && avatarPreview) {
        photoInput.addEventListener('change', function () {
            const file = photoInput.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (e) {
                avatarPreview.innerHTML = `<img src="${e.target.result}" alt="Profile photo">`;
            };
            reader.readAsDataURL(file);
        });
    }

    const cvInput = document.getElementById('cv-input');
    const cvFilename = document.getElementById('cv-filename');
    if (cvInput && cvFilename) {
        cvInput.addEventListener('change', function () {
            cvFilename.textContent = cvInput.files[0]?.name || 'No file chosen';
        });
    }
});