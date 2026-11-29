import QRCode from 'qrcode';

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('qr-code-svg');
    if (!container) return;

    const url = container.getAttribute('data-qr-url');
    if (!url) return;

    QRCode.toString(url, {
        type: 'svg',
        width: 84,
        margin: 0,
        color: {
            dark: '#111827',
            light: '#ffffff',
        },
    })
        .then((svg) => {
            container.innerHTML = svg;
            const svgEl = container.querySelector('svg');
            if (svgEl) {
                svgEl.setAttribute('width', '84');
                svgEl.setAttribute('height', '84');
                svgEl.setAttribute('role', 'img');
                svgEl.setAttribute('aria-label', 'QR Code Tanda Tangan Elektronik');
                svgEl.style.display = 'block';
                svgEl.style.margin = '0 auto';
            }
        })
        .catch(() => {
            container.textContent = 'QR tidak dapat dirender.';
        });
});
