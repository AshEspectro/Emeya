document.addEventListener('change', (event) => {
    const input = event.target;
    if (!(input instanceof HTMLInputElement) || input.type !== 'file') {
        return;
    }

    const file = input.files[0];
    if (file && file.size > 2 * 1024 * 1024) {
        alert('La taille maximale autorisée est de 2 Mo.');
        input.value = '';
    }
});

const adminMain = document.querySelector('.admin-main');
const adminLinks = document.querySelectorAll('[data-admin-tab]');
const stableAdminUrl = '/admin/dashboard';
let currentAdminUrl = window.location.pathname + window.location.search;

const drawVisitorsChart = () => {
    const canvas = document.getElementById('visitorsChart');
    if (!(canvas instanceof HTMLCanvasElement)) {
        return;
    }

    const labels = JSON.parse(canvas.dataset.labels || '[]');
    const values = JSON.parse(canvas.dataset.values || '[]');
    const context = canvas.getContext('2d');
    if (!context || labels.length === 0) {
        return;
    }

    const ratio = window.devicePixelRatio || 1;
    const displayWidth = canvas.clientWidth;
    const displayHeight = Math.max(260, canvas.clientHeight);
    canvas.width = displayWidth * ratio;
    canvas.height = displayHeight * ratio;
    context.setTransform(ratio, 0, 0, ratio, 0, 0);
    context.clearRect(0, 0, displayWidth, displayHeight);

    const padding = { top: 28, right: 18, bottom: 48, left: 46 };
    const chartWidth = displayWidth - padding.left - padding.right;
    const chartHeight = displayHeight - padding.top - padding.bottom;
    const maxValue = Math.max(1, ...values);
    const barGap = 10;
    const barWidth = Math.max(18, (chartWidth / values.length) - barGap);

    context.strokeStyle = '#DAE4D7';
    context.lineWidth = 1;
    context.fillStyle = '#667467';
    context.font = '12px Arial';

    for (let i = 0; i <= 4; i++) {
        const y = padding.top + chartHeight - (chartHeight * i / 4);
        context.beginPath();
        context.moveTo(padding.left, y);
        context.lineTo(displayWidth - padding.right, y);
        context.stroke();
        context.fillText(String(Math.round(maxValue * i / 4)), 8, y + 4);
    }

    values.forEach((value, index) => {
        const x = padding.left + index * (barWidth + barGap);
        const height = (value / maxValue) * chartHeight;
        const y = padding.top + chartHeight - height;
        const radius = Math.min(6, barWidth / 2);

        context.fillStyle = '#1E7D32';
        context.beginPath();
        if (typeof context.roundRect === 'function') {
            context.roundRect(x, y, barWidth, height || 2, radius);
        } else {
            context.rect(x, y, barWidth, height || 2);
        }
        context.fill();

        context.fillStyle = '#212121';
        context.font = '700 12px Arial';
        context.textAlign = 'center';
        context.fillText(String(value), x + barWidth / 2, y - 7);

        context.save();
        context.translate(x + barWidth / 2, padding.top + chartHeight + 24);
        context.rotate(-Math.PI / 6);
        context.fillStyle = '#667467';
        context.font = '11px Arial';
        context.textAlign = 'center';
        context.fillText(labels[index], 0, 0);
        context.restore();
    });
};

const prepareAdminForms = (sourceUrl) => {
    if (!adminMain) {
        return;
    }

    adminMain.querySelectorAll('form').forEach((form) => {
        if (!form.getAttribute('action')) {
            form.setAttribute('action', sourceUrl);
        }
    });
};

const swapAdminContent = async (url) => {
    if (!adminMain) {
        return;
    }

    const response = await fetch(url, { credentials: 'same-origin' });
    const html = await response.text();
    const doc = new DOMParser().parseFromString(html, 'text/html');
    const nextMain = doc.querySelector('.admin-main');

    if (!nextMain) {
        window.location.href = url;
        return;
    }

    adminMain.innerHTML = nextMain.innerHTML;
    currentAdminUrl = url;
    prepareAdminForms(url);
    drawVisitorsChart();

    document.querySelectorAll('[data-admin-tab]').forEach((link) => {
        link.classList.toggle('active', link.href === new URL(url, window.location.origin).href);
    });

    history.replaceState(null, '', stableAdminUrl);
};

adminLinks.forEach((link) => {
    link.addEventListener('click', (event) => {
        event.preventDefault();
        swapAdminContent(link.href).catch(() => {
            window.location.href = link.href;
        });
    });
});

if (adminMain) {
    prepareAdminForms(currentAdminUrl);
    history.replaceState(null, '', stableAdminUrl);

    adminMain.addEventListener('click', (event) => {
        const link = event.target.closest('a');
        if (!link || !link.href || link.target === '_blank') {
            return;
        }

        const url = new URL(link.href);
        if (url.origin !== window.location.origin || !url.pathname.startsWith('/admin/')) {
            return;
        }

        event.preventDefault();
        swapAdminContent(url.pathname + url.search).catch(() => {
            window.location.href = link.href;
        });
    });
}

drawVisitorsChart();
window.addEventListener('resize', drawVisitorsChart);
