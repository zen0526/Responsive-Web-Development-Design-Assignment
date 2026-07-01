const infoButton = document.getElementById('info-button');
const securityButton = document.getElementById('security-button');

const infoContent = document.getElementById('info-content');
const securityContent = document.getElementById('security-content');

securityButton.addEventListener('click', function() {
    infoContent.classList.add('hidden');
    securityContent.classList.remove('hidden');

    infoButton.classList.remove('active-button');
    securityButton.classList.add('active-button');
});

infoButton.addEventListener('click', function() {
    securityContent.classList.add('hidden');
    infoContent.classList.remove('hidden');

    securityButton.classList.remove('active-button');
    infoButton.classList.add('active-button');
});
