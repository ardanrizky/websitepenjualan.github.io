function formatRupiah(angka) {
    return "Rp " + angka.toLocaleString("id-ID");
}

function drawBarChart(canvasId, labels, values) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const ctx = canvas.getContext("2d");
    const width = canvas.width;
    const height = canvas.height;

    ctx.clearRect(0, 0, width, height);

    if (labels.length === 0) {
        ctx.font = "20px Arial";
        ctx.fillStyle = "#64748b";
        ctx.fillText("Belum ada data untuk grafik.", 40, 60);
        return;
    }

    const padding = 50;
    const chartWidth = width - padding * 2;
    const chartHeight = height - padding * 2;
    const maxValue = Math.max(...values, 1);
    const barWidth = chartWidth / labels.length * 0.6;
    const gap = chartWidth / labels.length * 0.4;

    ctx.strokeStyle = "#cbd5e1";
    ctx.beginPath();
    ctx.moveTo(padding, padding);
    ctx.lineTo(padding, height - padding);
    ctx.lineTo(width - padding, height - padding);
    ctx.stroke();

    labels.forEach((label, i) => {
        const x = padding + i * (barWidth + gap) + gap / 2;
        const barHeight = (values[i] / maxValue) * (chartHeight - 20);
        const y = height - padding - barHeight;

        ctx.fillStyle = "#3b82f6";
        ctx.fillRect(x, y, barWidth, barHeight);

        ctx.fillStyle = "#111827";
        ctx.font = "13px Arial";
        ctx.textAlign = "center";
        ctx.fillText(label, x + barWidth / 2, height - padding + 20);
        ctx.fillText(values[i], x + barWidth / 2, y - 8);
    });
}

function drawPieChart(canvasId, labels, values) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const ctx = canvas.getContext("2d");
    const width = canvas.width;
    const height = canvas.height;

    ctx.clearRect(0, 0, width, height);

    const total = values.reduce((a, b) => a + b, 0);

    if (total === 0) {
        ctx.font = "20px Arial";
        ctx.fillStyle = "#64748b";
        ctx.fillText("Belum ada data untuk grafik.", 40, 60);
        return;
    }

    const colors = [
        "#2563eb",
        "#10b981",
        "#f59e0b",
        "#ef4444",
        "#8b5cf6",
        "#06b6d4",
        "#84cc16",
        "#f97316"
    ];

    let startAngle = 0;
    const centerX = 260;
    const centerY = 220;
    const radius = 140;

    labels.forEach((label, i) => {
        const sliceAngle = (values[i] / total) * 2 * Math.PI;

        ctx.beginPath();
        ctx.moveTo(centerX, centerY);
        ctx.arc(centerX, centerY, radius, startAngle, startAngle + sliceAngle);
        ctx.closePath();

        ctx.fillStyle = colors[i % colors.length];
        ctx.fill();

        startAngle += sliceAngle;
    });

    labels.forEach((label, i) => {
        const x = 520;
        const y = 60 + i * 30;

        ctx.fillStyle = colors[i % colors.length];
        ctx.fillRect(x, y, 18, 18);

        ctx.fillStyle = "#111827";
        ctx.font = "14px Arial";
        const persen = ((values[i] / total) * 100).toFixed(1);
        ctx.fillText(`${label} (${persen}%)`, x + 28, y + 14);
    });
}

function buildSummary(data) {
    let totalTransaksi = data.length;
    let totalItem = 0;
    let totalOmzet = 0;

    data.forEach(item => {
        totalItem += Number(item.jumlah);
        totalOmzet += Number(item.total);
    });

    document.getElementById("totalTransaksi").textContent = totalTransaksi;
    document.getElementById("totalItem").textContent = totalItem;
    document.getElementById("totalOmzet").textContent = formatRupiah(totalOmzet);
}

function groupJumlahByKategori(data) {
    const hasil = {};

    data.forEach(item => {
        const kategori = item.kategori;
        const jumlah = Number(item.jumlah);

        if (!hasil[kategori]) {
            hasil[kategori] = 0;
        }

        hasil[kategori] += jumlah;
    });

    return hasil;
}

function groupOmzetByProduk(data) {
    const hasil = {};

    data.forEach(item => {
        const produk = item.produk;
        const total = Number(item.total);

        if (!hasil[produk]) {
            hasil[produk] = 0;
        }

        hasil[produk] += total;
    });

    return hasil;
}

fetch("get_data.php")
    .then(response => response.json())
    .then(data => {
        buildSummary(data);

        const kategoriMap = groupJumlahByKategori(data);
        const kategoriLabels = Object.keys(kategoriMap);
        const kategoriValues = Object.values(kategoriMap);

        drawBarChart("barChart", kategoriLabels, kategoriValues);

        const produkMap = groupOmzetByProduk(data);
        const produkLabels = Object.keys(produkMap);
        const produkValues = Object.values(produkMap);

        drawPieChart("pieChart", produkLabels, produkValues);
    })
    .catch(error => {
        console.error("Gagal mengambil data:", error);
    });