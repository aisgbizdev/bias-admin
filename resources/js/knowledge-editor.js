import Editor from "@toast-ui/editor";
import "@toast-ui/editor/dist/toastui-editor.css";
import "@toast-ui/editor/dist/theme/toastui-editor-dark.css";

document.addEventListener("DOMContentLoaded", () => {
    const containers = document.querySelectorAll("[data-tui-editor]");
    if (!containers.length) {
        return;
    }

    containers.forEach((container, idx) => {
        const targetName = container.getAttribute("data-editor-target") || "answer";
        const form = container.closest("form");
        const textarea =
            (form && form.querySelector(`textarea[name='${targetName}']`)) ||
            document.querySelector(`textarea[name='${targetName}']`);

        if (!textarea) {
            return;
        }

        const showFallback = () => {
            if (container.dataset.tuiFallback === "1") return;
            container.dataset.tuiFallback = "1";
            container.classList.add("hidden");
            textarea.classList.remove("hidden");
            textarea.classList.add("block");

            const alert = document.createElement("div");
            alert.className =
                "mt-3 rounded-lg border border-amber-500/50 bg-amber-500/10 px-4 py-3 text-sm text-amber-100";
            alert.textContent =
                "Toast UI Editor gagal dimuat, beralih ke textarea biasa. Data tetap akan tersimpan sebagai markdown.";
            container?.parentElement?.insertBefore(alert, container.nextSibling);
        };

        let editor;
        try {
            const isSmallScreen = window.matchMedia("(max-width: 639px)").matches;
            editor = new Editor({
                el: container,
                height: isSmallScreen ? "300px" : "420px",
                initialValue: textarea.value || "",
                initialEditType: "wysiwyg",
                previewStyle: "vertical",
                usageStatistics: false,
                placeholder: "Tulis jawaban di sini...",
                theme: "dark",
                toolbarItems: [
                    ["heading", "bold", "italic", "strike"],
                    ["quote", "ul", "ol", "task"],
                    ["table", "link"],
                    ["code", "codeblock"],
                ],
            });
        } catch (error) {
            console.error("Toast UI Editor init failed:", error);
            showFallback();
            return;
        }

        // Hide the textarea once the editor is ready, but keep it available as a fallback target.
        textarea.classList.add("hidden");

        const syncMarkdown = () => {
            textarea.value = editor.getMarkdown();
        };

        editor.on("change", syncMarkdown);
        syncMarkdown();

        if (form) {
            form.addEventListener("submit", syncMarkdown);
        }

        // simpan referensi & allow reset
        container.__tuiEditor = editor;
        container.dataset.tuiEditorId = `${idx}`;
        container.addEventListener("tui-editor:set", (event) => {
            const value = event.detail ?? "";
            editor.setMarkdown(value);
            textarea.value = value;
        });
    });
});
