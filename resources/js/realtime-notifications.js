const bell = document.querySelector("#notification-bell");
if (!bell) {
    // Layout unavailable on this page.
} else {
    const panel = document.querySelector("#notification-panel");
    const list = document.querySelector("#notification-list");
    const badge = document.querySelector("#notification-badge");
    const status = document.querySelector("#notification-status");
    const enableButton = document.querySelector("#notification-enable");
    const markReadButton = document.querySelector("#notification-mark-read");

    const readKey = "taskflow.readNotifications";
    const sentKey = "taskflow.sentBrowserNotifications";

    const getIds = (key) => {
        try {
            return JSON.parse(localStorage.getItem(key) || "[]");
        } catch {
            return [];
        }
    };
    const saveIds = (key, ids) =>
        localStorage.setItem(key, JSON.stringify(ids.slice(-200)));

    const escapeHtml = (value) =>
        String(value ?? "").replace(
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

    const updatePermissionUi = () => {
        if (!("Notification" in window)) {
            enableButton.textContent = "Không hỗ trợ";
            enableButton.disabled = true;
            status.textContent = "Trình duyệt không hỗ trợ thông báo";
            return;
        }

        if (Notification.permission === "granted") {
            enableButton.textContent = "Đã bật";
            enableButton.classList.add("text-[#43aa7a]");
            status.textContent = "Thông báo thiết bị đang bật";
        } else if (Notification.permission === "denied") {
            enableButton.textContent = "Bị chặn";
            enableButton.disabled = true;
            status.textContent = "Cho phép thông báo trong cài đặt trình duyệt";
        } else {
            enableButton.textContent = "Bật nhắc nhở";
            status.textContent = "Tự động cập nhật mỗi 15 giây";
        }
    };

    const sendBrowserNotification = async (item) => {
        if (
            !("Notification" in window) ||
            Notification.permission !== "granted"
        )
            return;
        const sent = getIds(sentKey);
        if (sent.includes(item.id)) return;

        const options = {
            body: item.message,
            icon: "/favicon.ico",
            badge: "/favicon.ico",
            tag: item.id,
            data: { url: "/tasks" },
            requireInteraction: item.type === "overdue",
        };

        try {
            if ("serviceWorker" in navigator) {
                const registration = await navigator.serviceWorker.ready;
                await registration.showNotification(item.title, options);
            } else {
                new Notification(item.title, options);
            }
            saveIds(sentKey, [...sent, item.id]);
        } catch (error) {
            console.warn("Không thể hiển thị thông báo thiết bị", error);
        }
    };

    const loadNotifications = async (notify = true) => {
        try {
            const { data } = await window.axios.get("/api/notifications");
            const notifications = (data.notifications ?? [])
                .slice()
                .sort(
                    (a, b) =>
                        new Date(b.sort_at || b.created_at) -
                        new Date(a.sort_at || a.created_at),
                );
            const readIds = getIds(readKey);
            const unread = notifications.filter(
                (item) => !readIds.includes(item.id),
            );

            if (unread.length) {
                badge.textContent = unread.length > 99 ? "99+" : unread.length;
                badge.classList.remove("hidden");
            } else {
                badge.classList.add("hidden");
            }

            if (!notifications.length) {
                list.innerHTML =
                    '<div class="p-8 text-center"><div class="mx-auto grid h-10 w-10 place-items-center rounded-full bg-[#eaf8f1] text-[#43aa7a]">✓</div><p class="mt-3 text-[12px] font-bold text-[#697184]">Không có thông báo mới</p><p class="mt-1 text-[11px] text-[#a1a6b2]">Hệ thống sẽ tự kiểm tra công việc</p></div>';
            } else {
                list.innerHTML = notifications
                    .map((item) => {
                        const isRead = readIds.includes(item.id);
                        const icon =
                            item.type === "overdue"
                                ? '<span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#fff0ef] text-[#e66c63]">!</span>'
                                : item.type === "due_soon"
                                  ? '<span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#fff4df] text-[#d78a31]">◷</span>'
                                  : '<span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#efefff] text-[#635bff]">+</span>';
                        return `<button data-notification-task="${item.task_id}" class="flex w-full gap-3 px-4 py-3 text-left transition hover:bg-[#fafaff] ${isRead ? "opacity-60" : ""}">${icon}<span class="min-w-0 flex-1"><span class="block text-[12px] font-bold text-[#41485a]">${escapeHtml(item.title)}</span><span class="mt-1 block truncate text-[11px] text-[#858c9d]">${escapeHtml(item.message)}</span><span class="mt-1 block text-[10px] text-[#aaaebe]">${escapeHtml(item.time)}</span></span>${isRead ? "" : '<span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-[#635bff]"></span>'}</button>`;
                    })
                    .join("");
            }

            status.textContent = `${notifications.length} thông báo · Cập nhật realtime`;
            if (notify) {
                for (const item of notifications) {
                    await sendBrowserNotification(item);
                }
            }
        } catch (error) {
            status.textContent = "Không thể tải thông báo";
        }
    };

    bell.addEventListener("click", (event) => {
        event.stopPropagation();
        const open = panel.classList.toggle("hidden") === false;
        bell.setAttribute("aria-expanded", open ? "true" : "false");
        if (open) loadNotifications(false);
    });

    document.addEventListener("click", (event) => {
        if (!panel.contains(event.target) && event.target !== bell) {
            panel.classList.add("hidden");
            bell.setAttribute("aria-expanded", "false");
        }
    });

    enableButton.addEventListener("click", async () => {
        if (!("Notification" in window)) {
            window.appToast?.error("Trình duyệt không hỗ trợ thông báo");
            return;
        }
        if (Notification.permission === "default") {
            const permission = await Notification.requestPermission();
            if (permission === "granted") {
                window.appToast?.success("Đã bật thông báo trên thiết bị");
                await loadNotifications(true);
            } else {
                window.appToast?.error("Bạn chưa cho phép thông báo thiết bị");
            }
        }
        updatePermissionUi();
    });

    markReadButton.addEventListener("click", async () => {
        const { data } = await window.axios.get("/api/notifications");
        saveIds(
            readKey,
            (data.notifications ?? []).map((item) => item.id),
        );
        badge.classList.add("hidden");
        await loadNotifications(false);
        window.appToast?.success("Đã đánh dấu tất cả là đã đọc");
    });

    list.addEventListener("click", (event) => {
        const item = event.target.closest("[data-notification-task]");
        if (!item) return;
        window.location.href = "/tasks";
    });

    if ("serviceWorker" in navigator) {
        navigator.serviceWorker.register("/sw.js").catch(() => {});
    }

    updatePermissionUi();
    loadNotifications(true);
    window.setInterval(() => loadNotifications(true), 15000);
}
