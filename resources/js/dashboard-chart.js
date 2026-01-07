import Chart from "@toast-ui/chart";
import "@toast-ui/chart/dist/toastui-chart.css";

document.addEventListener("DOMContentLoaded", () => {
    const el = document.getElementById("knowledge-chart");
    if (!el) return;

    const published = Number(el.dataset.published || 0);
    const draft = Number(el.dataset.draft || 0);
    const total = published + draft;

    if (total <= 0) {
        el.innerHTML =
            '<div class="flex h-60 items-center justify-center text-sm text-slate-300/70 border border-slate-800/70 rounded-xl bg-gray-900/70">Belum ada data chart.</div>';
        return;
    }

    const width = el.clientWidth || 420;
    const height = 300;

    const data = {
        categories: ["Status"],
        series: [
            { name: "Published", data: [published] },
            { name: "Draft", data: [draft] },
        ],
    };

    const options = {
        chart: { width, height },
        legend: { align: "bottom" },
        exportMenu: { visible: false },
        tooltip: { formatter: (value) => `${value} data` },
        series: {
            stack: true,
            dataLabels: { visible: true },
        },
        theme: {
            series: {
                colors: ["#34d399", "#6366f1"],
            },
            chart: {
                backgroundColor: "#000000",
            },
        },
        xAxis: { label: { color: "#cbd5e1" }, tick: { color: "#475569" } },
        yAxis: { label: { color: "#cbd5e1" }, tick: { color: "#475569" } },
    };

    const chart = Chart.barChart({ el, data, options });

    const resizeObserver = new ResizeObserver(() => {
        chart?.setOptions({ chart: { width: el.clientWidth || width, height } });
    });
    resizeObserver.observe(el);
});

// area chart handler removed in favor of bar
