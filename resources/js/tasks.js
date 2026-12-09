const statusLabels = {
    todo: "Chưa bắt đầu",
    in_progress: "Đang thực hiện",
    done: "Hoàn thành",
};
const priorityLabels = { low: "Thấp", medium: "Trung bình", high: "Cao" };

function escapeHtml(value) {
    return String(value ?? "").replace(
        /[&<>'"]/g,
        (char) =>
            ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                "'": "&#39;",
                '"': "&quot;",
            })[char],
    );
}

async function loadDashboard() {
    const list = document.querySelector("#recent-task-list");
    if (!list) return;
    try {
        const [summary, tasksResponse] = await Promise.all([
            window.axios.get("/api/dashboard"),
            window.axios.get("/api/tasks"),
        ]);
        const map = {
            task: "total",
            progress: "in_progress",
            done: "done",
            overdue: "overdue",
        };
        document.querySelectorAll("[data-stat]").forEach((node) => {
            node.textContent = summary.data[map[node.dataset.stat]] ?? 0;
        });
        const tasks = tasksResponse.data.data ?? [];
        list.innerHTML =
            tasks
                .slice(0, 5)
                .map(
                    (task) => `
            <div class="flex items-center gap-3 px-5 py-4">
                <button data-complete-task="${task.id}" class="grid h-5 w-5 shrink-0 place-items-center rounded-full border ${task.status === "done" ? "border-[#635bff] bg-[#635bff] text-white" : "border-[#ccd1dc]"}">${task.status === "done" ? "✓" : ""}</button>
                <div class="min-w-0 flex-1"><p class="truncate text-[13px] font-bold ${task.status === "done" ? "text-[#a1a6b2] line-through" : "text-[#303646]"}">${escapeHtml(task.title)}</p><p class="mt-1 text-[11px] text-[#a1a6b2]">${task.due_at ? new Date(task.due_at).toLocaleDateString("vi-VN", { day: "2-digit", month: "2-digit" }) : "Không có hạn"} · ${priorityLabels[task.priority] ?? task.priority}</p></div>
                <span class="hidden rounded-md px-2 py-1 text-[10px] font-bold sm:block ${task.status === "done" ? "bg-[#eaf8f1] text-[#43aa7a]" : task.status === "in_progress" ? "bg-[#fff4df] text-[#d78a31]" : "bg-[#f1f2f5] text-[#7c8393]"}">${statusLabels[task.status] ?? task.status}</span>
            </div>`,
                )
                .join("") ||
            '<div class="p-8 text-center text-[13px] text-[#9aa0ae]">Chưa có công việc nào.</div>';
    } catch (error) {
        console.error(error);
    }
}

async function loadTaskPage() {
    const list = document.querySelector("#task-page-list");
    if (!list) return;
    const status = document.querySelector("#task-status-filter")?.value;
    const search = document.querySelector("#task-search")?.value?.trim();
    try {
        const { data } = await window.axios.get("/api/tasks", {
            params: { status: status || undefined },
        });
        let tasks = data.data ?? [];
        if (search)
            tasks = tasks.filter((task) =>
                task.title.toLowerCase().includes(search.toLowerCase()),
            );
        list.innerHTML =
            tasks
                .map(
                    (task) => `
            <div data-task-row="${task.id}" class="grid cursor-pointer items-center gap-3 rounded-xl border border-[#eceef3] bg-white px-4 py-4 transition hover:border-[#d5d3ff] hover:bg-[#fdfcff] md:grid-cols-[minmax(0,1fr)_130px_120px_44px]">
                <div class="flex items-center gap-3"><button data-complete-task="${task.id}" class="grid h-5 w-5 shrink-0 place-items-center rounded-full border ${task.status === "done" ? "border-[#635bff] bg-[#635bff] text-white" : "border-[#ccd1dc]"}">${task.status === "done" ? "✓" : ""}</button><div><p class="text-[13px] font-bold ${task.status === "done" ? "text-[#9da3af] line-through" : ""}">${escapeHtml(task.title)}</p><p class="mt-1 text-[11px] text-[#a1a6b2]">${task.description ? escapeHtml(task.description) : "Không có mô tả"}</p></div></div>
                <span class="text-[12px] text-[#7d8494]">${task.due_at ? new Date(task.due_at).toLocaleDateString("vi-VN") : "Không có hạn"}</span>
                <span class="w-fit rounded-md px-2 py-1 text-[10px] font-bold ${task.priority === "high" ? "bg-[#fff0ef] text-[#df6a62]" : task.priority === "low" ? "bg-[#eef5ff] text-[#5b80b7]" : "bg-[#fff4df] text-[#d78a31]"}">${priorityLabels[task.priority] ?? task.priority}</span>
                <div class="flex items-center justify-end"><button data-delete-task="${task.id}" class="grid h-9 w-9 place-items-center rounded-lg text-[#a1a6b2] hover:bg-[#fff0ef] hover:text-[#df6a62]" aria-label="Xoá">×</button></div>
            </div>`,
                )
                .join("") ||
            '<div class="rounded-xl border border-dashed border-[#dfe2e8] p-10 text-center text-[13px] text-[#9aa0ae]">Không tìm thấy công việc phù hợp.</div>';
    } catch (error) {
        console.error(error);
    }
}

async function loadPlans() {
    const grid = document.querySelector("#plans-grid");
    if (!grid) return;

    try {
        const { data } = await window.axios.get("/api/plans");
        const plans = data.data ?? [];
        grid.innerHTML =
            plans
                .map((plan) => {
                    const start = plan.start_date
                        ? new Date(plan.start_date).toLocaleDateString("vi-VN")
                        : "";
                    const end = plan.end_date
                        ? new Date(plan.end_date).toLocaleDateString("vi-VN")
                        : "";
                    return `<article class="overflow-hidden rounded-xl border border-[#eceef3] bg-white"><div class="h-1.5 bg-gradient-to-r from-[#635bff] to-[#a59fff]"></div><div class="p-5"><div class="flex items-start justify-between gap-3"><span class="rounded-md bg-[#f0efff] px-2 py-1 text-[10px] font-bold uppercase text-[#635bff]">${
                        plan.status === "active"
                            ? "Đang thực hiện"
                            : escapeHtml(plan.status)
                    }</span><button data-delete-plan="${plan.id}" class="grid h-8 w-8 place-items-center rounded-lg text-[#a1a6b2] hover:bg-[#fff0ef] hover:text-[#df6a62]" aria-label="Xoá kế hoạch" title="Xoá kế hoạch">×</button></div><h2 class="mt-5 font-[Manrope] text-[16px] font-extrabold leading-snug">${escapeHtml(
                        plan.title,
                    )}</h2><p class="mt-2 min-h-10 text-[12px] leading-5 text-[#8b91a0]">${escapeHtml(
                        plan.description ?? "Chưa có mô tả cho kế hoạch này.",
                    )}</p><div class="mt-5 flex items-center justify-between border-t border-[#eff1f4] pt-4"><div><p class="text-[10px] text-[#a1a6b2]">Thời gian</p><p class="mt-1 text-[11px] font-bold text-[#697184]">${start} – ${end}</p></div><span class="grid h-9 w-9 place-items-center rounded-full bg-[#f3f3ff] text-[12px] font-bold text-[#635bff]">${plan.tasks_count}</span></div></div></article>`;
                })
                .join("") ||
            '<div class="col-span-full rounded-xl border border-dashed border-[#dfe2e8] p-10 text-center text-[13px] text-[#9aa0ae]">Chưa có kế hoạch nào.</div>';
    } catch (error) {
        console.error(error);
        grid.innerHTML =
            '<div class="col-span-full p-10 text-center text-[13px] text-[#e66c63]">Không thể tải kế hoạch.</div>';
    }
}

const modal = document.querySelector("#task-modal");
if (modal) {
    const open = () => {
        modal.classList.remove("hidden");
        modal.classList.add("flex");
        modal.querySelector('[name="title"]')?.focus();
    };
    const close = () => {
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    };
    document.querySelector("#open-task-modal")?.addEventListener("click", open);
    document
        .querySelector("#close-task-modal")
        ?.addEventListener("click", close);
    document
        .querySelector("#cancel-task-modal")
        ?.addEventListener("click", close);
    modal.addEventListener("click", (event) => {
        if (event.target === modal) close();
    });
    document
        .querySelector("#task-form")
        ?.addEventListener("submit", async (event) => {
            event.preventDefault();
            const form = event.currentTarget;
            const submit =
                form.querySelector('[type="submit"]') ??
                form.querySelector("button");
            submit.disabled = true;
            const formData = new FormData(form);
            try {
                await window.axios.post("/api/tasks", {
                    title: formData.get("title"),
                    priority: formData.get("priority"),
                    due_at: formData.get("due_at") || null,
                    instructions: formData.get("instructions") || null,
                    example: formData.get("example") || null,
                    image_url: formData.get("image_url") || null,
                    video_url: formData.get("video_url") || null,
                    status: "todo",
                });
                close();
                form.reset();
                submit.disabled = false;
                window.appToast?.success("Đã thêm công việc thành công");
                await Promise.all([loadTaskPage(), loadDashboard()]);
            } catch (error) {
                window.appToast?.error(
                    error.response?.data?.message ?? "Không thể tạo công việc",
                );
                submit.disabled = false;
            }
        });
}

async function openTaskDetail(taskId) {
    const modal = document.querySelector("#task-detail-modal");
    const panel = document.querySelector("#task-detail-panel");
    if (!modal || !panel) return;

    try {
        const { data } = await window.axios.get(`/api/tasks/${taskId}`);
        const task = data.data ?? data;
        document.querySelector("#detail-title").textContent =
            task.title ?? "Chi tiết công việc";
        document.querySelector("#detail-description").textContent =
            task.description || "Chưa có mô tả cho công việc này.";

        const instructions =
            task.instructions ||
            "AI chưa cung cấp hướng dẫn chi tiết. Hãy bắt đầu bằng cách xác định mục tiêu và chia nhỏ các bước cần làm.";
        const steps = instructions
            .split(/\n+/)
            .map((step) => step.replace(/^\s*(?:[-•]|\d+[.)])\s*/, "").trim())
            .filter(Boolean);
        document.querySelector("#detail-step-count").textContent =
            `${steps.length} bước`;
        document.querySelector("#detail-instructions").innerHTML = steps
            .map(
                (step, index) => `
                <div class="flex gap-3 px-5 py-4">
                    <div class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#efefff] text-[11px] font-extrabold text-[#635bff]">${index + 1}</div>
                    <p class="pt-0.5 text-[13px] leading-6 text-[#697184]">${escapeHtml(step)}</p>
                </div>`,
            )
            .join("");
        document.querySelector("#detail-example").textContent =
            task.example || "Chưa có ví dụ minh hoạ cho công việc này.";

        const dueLabel = task.due_at
            ? new Date(task.due_at).toLocaleString("vi-VN", {
                  day: "2-digit",
                  month: "2-digit",
                  year: "numeric",
                  hour: "2-digit",
                  minute: "2-digit",
              })
            : "Không có hạn";
        const priorityLabel =
            priorityLabels[task.priority] ?? task.priority ?? "Trung bình";
        const statusLabel =
            statusLabels[task.status] ?? task.status ?? "Chưa bắt đầu";
        document.querySelector("#detail-meta").innerHTML = `
            <span class="rounded-lg border border-[#eceef3] bg-white px-3 py-1.5 text-[11px] font-bold text-[#697184]">◷ ${dueLabel}</span>
            <span class="rounded-lg border border-[#eceef3] bg-white px-3 py-1.5 text-[11px] font-bold text-[#697184]">${priorityLabel}</span>
            <span class="rounded-lg border border-[#eceef3] bg-white px-3 py-1.5 text-[11px] font-bold text-[#697184]">${statusLabel}</span>
            ${task.estimated_minutes ? `<span class="rounded-lg border border-[#eceef3] bg-white px-3 py-1.5 text-[11px] font-bold text-[#697184]">≈ ${task.estimated_minutes} phút</span>` : ""}`;

        document.querySelector(
            "#detail-complete-task",
        ).dataset.detailCompleteTask = task.id;

        const allResources = Array.isArray(task.resources) ? task.resources : [];
        const imageUrls = [
            ...(task.image_url ? [task.image_url] : []),
            ...allResources
                .filter((res) => res?.type === "image" && res?.url)
                .map((res) => res.url),
        ];
        const uniqueImages = [...new Set(imageUrls)];

        const media = document.querySelector("#detail-media");
        media.innerHTML = "";
        if (uniqueImages.length === 1) {
            media.insertAdjacentHTML(
                "beforeend",
                `<div class="overflow-hidden rounded-xl border border-[#eceef3]"><img src="${escapeHtml(uniqueImages[0])}" alt="Minh hoạ công việc" class="h-52 w-full object-cover"></div>`,
            );
        } else if (uniqueImages.length > 1) {
            media.insertAdjacentHTML(
                "beforeend",
                `<div class="grid grid-cols-2 gap-2">${uniqueImages
                    .map(
                        (imgUrl, idx) =>
                            `<a href="${escapeHtml(imgUrl)}" target="_blank" rel="noopener noreferrer" class="overflow-hidden rounded-xl border border-[#eceef3]"><img src="${escapeHtml(imgUrl)}" alt="Minh hoạ ${idx + 1}" class="h-36 w-full object-cover transition duration-300 hover:scale-105"></a>`,
                    )
                    .join("")}</div>`,
            );
        }
        if (task.video_url) {
            const videoUrl = escapeHtml(task.video_url);
            media.insertAdjacentHTML(
                "beforeend",
                `<div class="overflow-hidden rounded-xl border border-[#eceef3]"><iframe src="${videoUrl}" class="h-52 w-full" allowfullscreen loading="lazy"></iframe></div>`,
            );
        }
        if (uniqueImages.length === 0 && !task.video_url)
            media.innerHTML =
                '<div class="rounded-xl border border-dashed border-[#e2e4eb] p-5 text-[12px] text-[#9aa0ae]">Chưa có hình ảnh hoặc video minh hoạ.</div>';

        const resources = allResources.filter((res) => res?.type !== "image");
        const resourcesSection = document.querySelector(
            "#detail-resources-section",
        );
        const resourcesList = document.querySelector("#detail-resources");
        resourcesSection.classList.toggle("hidden", resources.length === 0);
        resourcesList.innerHTML = resources
            .map(
                (resource) =>
                    `<a href="${escapeHtml(resource.url)}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between rounded-lg border border-[#eceef3] px-3 py-2.5 text-[12px] font-bold text-[#635bff] hover:bg-[#fafaff]"><span>${escapeHtml(resource.title || "Tài nguyên tham khảo")}</span><span>↗</span></a>`,
            )
            .join("");

        openDetailModal();
    } catch (error) {
        window.appToast?.error("Không thể tải chi tiết công việc");
    }
}

document
    .querySelector("#close-detail-modal")
    ?.addEventListener("click", closeDetailModal);

document
    .querySelector("#detail-complete-task")
    ?.addEventListener("click", async (event) => {
        const taskId = event.currentTarget.dataset.detailCompleteTask;
        if (!taskId) return;

        try {
            await window.axios.patch(`/api/tasks/${taskId}/complete`);
            window.appToast?.success("Đã hoàn thành công việc");
            closeDetailModal();
            await Promise.all([loadTaskPage(), loadDashboard()]);
        } catch {
            window.appToast?.error("Không thể cập nhật công việc");
        }
    });

document
    .querySelector("#task-detail-modal")
    ?.addEventListener("click", (event) => {
        if (event.target === event.currentTarget) closeDetailModal();
    });

function openDetailModal() {
    const modal = document.querySelector("#task-detail-modal");
    const panel = document.querySelector("#task-detail-panel");
    if (!modal || !panel) return;

    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.classList.add("overflow-hidden");

    requestAnimationFrame(() => {
        modal.classList.remove(
            "bg-[#171828]/0",
            "opacity-0",
            "backdrop-blur-0",
        );
        modal.classList.add(
            "bg-[#171828]/25",
            "opacity-100",
            "backdrop-blur-sm",
        );
        panel.classList.remove("translate-x-full");
    });
}

function closeDetailModal() {
    const modal = document.querySelector("#task-detail-modal");
    const panel = document.querySelector("#task-detail-panel");
    if (!modal || !panel) return;

    panel.classList.add("translate-x-full");
    modal.classList.remove(
        "bg-[#171828]/25",
        "opacity-100",
        "backdrop-blur-sm",
    );
    modal.classList.add("bg-[#171828]/0", "opacity-0", "backdrop-blur-0");
    document.body.classList.remove("overflow-hidden");

    window.setTimeout(() => {
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    }, 300);
}

loadDashboard();
loadTaskPage();
loadPlans();

document.addEventListener("click", async (event) => {
    const detailRow = event.target.closest("[data-task-row]");
    const isActionButton = event.target.closest(
        "[data-complete-task], [data-delete-task]",
    );

    if (detailRow && !isActionButton) {
        openTaskDetail(detailRow.dataset.taskRow);
    }

    const complete = event.target.closest("[data-complete-task]");
    if (complete) {
        complete.disabled = true;
        try {
            await window.axios.patch(
                `/api/tasks/${complete.dataset.completeTask}/complete`,
            );
            window.appToast?.success("Đã hoàn thành công việc");
            await Promise.all([loadTaskPage(), loadDashboard()]);
        } catch {
            complete.disabled = false;
            window.appToast?.error("Không thể cập nhật công việc");
        }
    }
    const remove = event.target.closest("[data-delete-task]");
    if (remove) {
        const confirmed = await window.appConfirm?.(
            "Xoá công việc?",
            "Công việc này sẽ bị xoá vĩnh viễn và không thể khôi phục.",
        );
        if (!confirmed?.isConfirmed) return;

        try {
            await window.axios.delete(
                `/api/tasks/${remove.dataset.deleteTask}`,
            );
            window.appToast?.success("Đã xoá công việc");
            await Promise.all([loadTaskPage(), loadDashboard()]);
        } catch {
            window.appToast?.error("Không thể xoá công việc");
        }
    }

    const deletePlan = event.target.closest("[data-delete-plan]");
    if (!deletePlan) return;

    const confirmed = await window.appConfirm?.(
        "Xoá kế hoạch?",
        "Kế hoạch và toàn bộ công việc thuộc kế hoạch sẽ bị xoá.",
    );
    if (!confirmed?.isConfirmed) return;

    try {
        await window.axios.delete(
            `/api/plans/${deletePlan.dataset.deletePlan}`,
        );
        window.appToast?.success("Đã xoá kế hoạch");
        await loadPlans();
        await Promise.all([loadTaskPage(), loadDashboard()]);
    } catch {
        window.appToast?.error("Không thể xoá kế hoạch");
    }
});

document
    .querySelector("#task-status-filter")
    ?.addEventListener("change", loadTaskPage);
document.querySelector("#task-search")?.addEventListener("input", loadTaskPage);
