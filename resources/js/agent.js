const form = document.querySelector("#agent-form");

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

function formatChatMarkdown(value) {
    const raw = String(value ?? "").replace(/\r\n/g, "\n");
    const codeBlocks = [];

    const withPlaceholders = raw.replace(
        /```([a-zA-Z0-9_-]*)\n?([\s\S]*?)```/g,
        (_, lang, code) => {
            const idx = codeBlocks.length;
            codeBlocks.push(
                `<pre class="my-2.5 overflow-x-auto rounded-xl bg-[#1e2233] p-3.5 text-[12px] leading-relaxed text-[#e8ecf6]"><code>${escapeHtml(code.trimEnd())}</code></pre>`,
            );
            return `@@CODE_BLOCK_${idx}@@`;
        },
    );

    const lines = escapeHtml(withPlaceholders).split("\n");
    const html = [];
    let listType = null;

    const closeList = () => {
        if (listType) {
            html.push(`</${listType}>`);
            listType = null;
        }
    };

    const formatInline = (line) =>
        line
            .replace(
                /`([^`]+)`/g,
                '<code class="rounded bg-[#eef0f6] px-1.5 py-0.5 text-[12px] font-medium text-[#4a44b5]">$1</code>',
            )
            .replace(/\*\*([^*]+)\*\*/g, '<strong class="font-bold text-[#1d2433]">$1</strong>')
            .replace(/\*([^*]+)\*/g, "<em>$1</em>");

    for (const line of lines) {
        const trimmed = line.trim();
        const codeMatch = trimmed.match(/^@@CODE_BLOCK_(\d+)@@$/);
        if (codeMatch) {
            closeList();
            html.push(codeBlocks[Number(codeMatch[1])] ?? "");
            continue;
        }

        const headingMatch = trimmed.match(/^#{1,3}\s+(.+)$/);
        if (headingMatch) {
            closeList();
            html.push(
                `<h4 class="mt-3 mb-1 font-[Manrope] text-[14px] font-extrabold text-[#1d2433]">${formatInline(headingMatch[1])}</h4>`,
            );
            continue;
        }

        const ulMatch = trimmed.match(/^[-*•]\s+(.+)$/);
        if (ulMatch) {
            if (listType !== "ul") {
                closeList();
                listType = "ul";
                html.push('<ul class="my-1.5 list-disc space-y-1 pl-5">');
            }
            html.push(`<li>${formatInline(ulMatch[1])}</li>`);
            continue;
        }

        const olMatch = trimmed.match(/^\d+\.\s+(.+)$/);
        if (olMatch) {
            if (listType !== "ol") {
                closeList();
                listType = "ol";
                html.push('<ol class="my-1.5 list-decimal space-y-1 pl-5">');
            }
            html.push(`<li>${formatInline(olMatch[1])}</li>`);
            continue;
        }

        closeList();
        if (trimmed === "") {
            html.push('<div class="h-2"></div>');
        } else {
            html.push(`<p class="leading-6">${formatInline(line)}</p>`);
        }
    }

    closeList();
    return html.join("");
}

function renderProposalCard(
    content,
    proposal = {},
    conversationId = null,
    showConfirmActions = false,
) {
    const trends = Array.isArray(proposal?.trending_ideas)
        ? proposal.trending_ideas
        : [];
    const tasks = Array.isArray(proposal?.tasks) ? proposal.tasks : [];

    const trendsHtml = trends.length
        ? `<div class="border-t border-[#eceef3] bg-[#faf9ff] px-5 py-3.5">
            <p class="mb-2.5 text-[10px] font-bold uppercase tracking-[.12em] text-[#635bff]">🔥 Xu hướng & Ý tưởng nổi bật</p>
            <div class="grid gap-2.5">
                ${trends
                    .map((idea) => {
                        const tags = Array.isArray(idea.hashtags)
                            ? idea.hashtags
                                  .slice(0, 5)
                                  .map(
                                      (tag) =>
                                          `<span class="rounded-md bg-[#efefff] px-2 py-0.5 text-[10px] font-semibold text-[#635bff]">${escapeHtml(tag)}</span>`,
                                  )
                                  .join("")
                            : "";
                        return `<div class="rounded-xl border border-[#e7e6fb] bg-white p-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-[12px] font-bold text-[#2b3144]">${escapeHtml(idea.title)}</p>
                                ${idea.platform ? `<span class="rounded-full bg-[#635bff]/10 px-2.5 py-0.5 text-[10px] font-bold text-[#635bff]">${escapeHtml(idea.platform)}</span>` : ""}
                            </div>
                            ${idea.hook ? `<p class="mt-1.5 text-[11px] font-medium text-[#4f566b]"><span class="font-bold text-[#635bff]">Hook:</span> ${escapeHtml(idea.hook)}</p>` : ""}
                            ${idea.angle || idea.format ? `<p class="mt-1 text-[11px] text-[#7c8396]">${idea.format ? `[${escapeHtml(idea.format)}] ` : ""}${escapeHtml(idea.angle ?? "")}</p>` : ""}
                            ${tags ? `<div class="mt-2 flex flex-wrap gap-1.5">${tags}</div>` : ""}
                        </div>`;
                    })
                    .join("")}
            </div>
        </div>`
        : "";

    const taskHtml = tasks
        .map(
            (task) => `<div class="border-t border-[#ebeef3] py-3">
                <div class="flex items-start gap-2.5">
                    <span class="mt-1 h-4 w-4 shrink-0 rounded-full border border-[#c9cdd7]"></span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="text-[12px] font-bold text-[#41485a]">${escapeHtml(task.title)}</p>
                            ${task.estimated_minutes ? `<span class="rounded-md bg-[#f4f5f8] px-2 py-0.5 text-[10px] font-semibold text-[#7b8294]">≈ ${escapeHtml(task.estimated_minutes)}p</span>` : ""}
                        </div>
                        ${task.description ? `<p class="mt-1 text-[11px] leading-relaxed text-[#7c8396]">${escapeHtml(task.description)}</p>` : ""}
                    </div>
                </div>
            </div>`,
        )
        .join("");

    const actionsHtml =
        showConfirmActions && tasks.length > 0
            ? `<div data-confirm-actions class="flex gap-2 border-t border-[#eceef3] bg-[#fafafd] px-5 py-3"><button type="button" data-confirm-plan="yes" data-conversation-id="${escapeHtml(conversationId)}" class="h-9 rounded-lg bg-[#635bff] px-4 text-[12px] font-bold text-white transition hover:bg-[#554df0]">Chấp nhận kế hoạch</button><button type="button" data-confirm-plan="no" data-conversation-id="${escapeHtml(conversationId)}" class="h-9 rounded-lg border border-[#e2e4eb] px-4 text-[12px] font-bold text-[#697184] transition hover:bg-[#f1f2f6]">Huỷ</button></div>`
            : "";

    return `<div class="flex gap-3"><div class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#635bff] text-white">✦</div><div class="max-w-[680px] overflow-hidden rounded-2xl rounded-tl-md border border-[#eceef3] bg-white"><div class="px-5 py-4 text-[13px] text-[#3f4659]">${formatChatMarkdown(
        content,
    )}</div>${trendsHtml}${taskHtml ? `<div class="border-t border-[#eceef3] px-5 pb-2 pt-3"><p class="mb-2 text-[10px] font-bold uppercase tracking-[.12em] text-[#a1a6b2]">Công việc đề xuất</p>${taskHtml}</div>` : ""}${actionsHtml}</div></div>`;
}

function renderAssistantProposal(message) {
    return renderProposalCard(message.content, message.tool_calls ?? {}, null, false);
}

function renderWelcomeMessage() {
    return `<div class="flex gap-3"><div class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#635bff] text-white"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="m12 3 1.5 5.5L19 10l-5.5 1.5L12 17l-1.5-5.5L5 10l5.5-1.5L12 3Z" fill="currentColor"/></svg></div><div class="max-w-[620px] rounded-2xl rounded-tl-md bg-[#f5f5fa] px-5 py-4"><p class="text-[13px] leading-6 text-[#50576a]">Xin chào! Hãy cho tôi biết mục tiêu bạn muốn đạt được. Tôi có thể phân rã mục tiêu thành kế hoạch, công việc và thời hạn cụ thể.</p></div></div>`;
}

async function loadConversations() {
    const list = document.querySelector("#conversation-list");
    if (!list) return;

    try {
        const { data } = await window.axios.get("/api/agent/conversations");
        const conversations = data.data ?? [];
        list.innerHTML = conversations.length
            ? conversations
                  .map(
                      (conversation) => `
            <div class="group flex items-center rounded-lg transition hover:bg-[#f1f2f6]">
                <button data-conversation-id="${conversation.id}" class="min-w-0 flex-1 px-3 py-2.5 text-left">
                    <span class="block truncate font-bold text-[#697184]">${escapeHtml(
                        conversation.title,
                    )}</span>
                    <span class="mt-1 block text-[10px] text-[#aaaebe]">${conversation.messages_count ?? 0} tin nhắn · ${new Date(
                        conversation.updated_at,
                    ).toLocaleDateString("vi-VN")}</span>
                </button>
                <button data-delete-conversation="${conversation.id}" class="mr-2 hidden h-7 w-7 shrink-0 place-items-center rounded-lg text-[#b1a5a8] hover:bg-[#fff0ef] hover:text-[#df6a62] group-hover:grid" aria-label="Xoá cuộc trò chuyện" title="Xoá cuộc trò chuyện">×</button>
            </div>`,
                  )
                  .join("")
            : '<div class="px-3 py-2.5 text-[11px] text-[#a1a6b2]">Chưa có cuộc trò chuyện nào.</div>';
    } catch {
        list.innerHTML =
            '<div class="px-3 py-2.5 text-[11px] text-[#df6a62]">Không thể tải lịch sử.</div>';
    }
}

async function openConversation(conversationId) {
    const messages = document.querySelector("#chat-messages");
    if (!messages) return;

    try {
        const { data } = await window.axios.get(
            `/api/agent/conversations/${conversationId}`,
        );
        form.dataset.conversationId = String(data.id);
        messages.innerHTML =
            (data.messages ?? [])
                .map((message) => {
                    if (message.role === "user") {
                        return `<div class="flex justify-end"><div class="max-w-[620px] rounded-2xl rounded-tr-md bg-[#635bff] px-5 py-4 text-[13px] leading-6 text-white">${escapeHtml(
                            message.content,
                        )}</div></div>`;
                    }
                    return renderAssistantProposal(message);
                })
                .join("") || renderWelcomeMessage();
        messages.scrollTop = messages.scrollHeight;

        document
            .querySelectorAll("[data-conversation-id]")
            .forEach((button) => {
                button.classList.toggle(
                    "bg-[#efefff]",
                    button.dataset.conversationId === String(conversationId),
                );
                button.classList.toggle(
                    "text-[#635bff]",
                    button.dataset.conversationId === String(conversationId),
                );
            });
    } catch {
        window.appToast?.error("Không thể mở cuộc trò chuyện");
    }
}

if (form) {
    const messageInput = form.querySelector('[name="message"]');
    messageInput?.addEventListener("keydown", (event) => {
        if (event.key === "Enter" && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    form.addEventListener("submit", async (event) => {
        event.preventDefault();
        const input = form.querySelector('[name="message"]');
        const messages = document.querySelector("#chat-messages");
        const text = input.value.trim();
        if (!text) return;

        messages.insertAdjacentHTML(
            "beforeend",
            `<div class="flex justify-end"><div class="max-w-[620px] rounded-2xl rounded-tr-md bg-[#635bff] px-5 py-4 text-[13px] leading-6 text-white">${escapeHtml(text)}</div></div>`,
        );
        input.value = "";

        const loadingId = `loading-${Date.now()}`;
        messages.insertAdjacentHTML(
            "beforeend",
            `<div id="${loadingId}" class="flex gap-3"><div class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#635bff] text-white">✦</div><div class="rounded-2xl rounded-tl-md bg-[#f5f5fa] px-5 py-4 text-[13px] text-[#777f91]">AI đang phân tích mục tiêu...</div></div>`,
        );
        messages.scrollTop = messages.scrollHeight;

        try {
            const { data } = await window.axios.post("/api/agent/chat", {
                message: text,
                conversation_id: form.dataset.conversationId || null,
                model: form.querySelector("#ai-model")?.value || null,
            });
            form.dataset.conversationId = data.conversation_id;
            await loadConversations();
            document.querySelector(`#${loadingId}`)?.remove();

            messages.insertAdjacentHTML(
                "beforeend",
                renderProposalCard(
                    data.message ??
                        "Tôi đã tạo một đề xuất kế hoạch cho mục tiêu này.",
                    data.proposal ?? {},
                    data.conversation_id,
                    true,
                ),
            );
        } catch (error) {
            document.querySelector(`#${loadingId}`)?.remove();
            messages.insertAdjacentHTML(
                "beforeend",
                `<div class="flex gap-3"><div class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#635bff] text-white">✦</div><div class="rounded-2xl rounded-tl-md bg-[#fff0ef] px-5 py-4 text-[13px] text-[#b85d55]">${escapeHtml(error.response?.data?.message ?? "Không thể kết nối trợ lý AI.")}</div></div>`,
            );
        }
        messages.scrollTop = messages.scrollHeight;
    });

    document.addEventListener("click", async (event) => {
        const confirmButton = event.target.closest("[data-confirm-plan]");
        if (confirmButton) {
            const actionBar = confirmButton.closest("[data-confirm-actions]");
            const conversationId = Number(
                confirmButton.dataset.conversationId ||
                    form.dataset.conversationId,
            );
            const approved = confirmButton.dataset.confirmPlan === "yes";

            if (!conversationId) {
                window.appToast?.error("Không tìm thấy cuộc trò chuyện để xác nhận");
                return;
            }

            const buttons = actionBar
                ? Array.from(actionBar.querySelectorAll("button"))
                : [confirmButton];
            buttons.forEach((btn) => {
                btn.disabled = true;
                btn.classList.add("opacity-60", "cursor-not-allowed");
            });
            const originalText = confirmButton.textContent;
            confirmButton.textContent = approved ? "Đang lưu..." : "Đang huỷ...";

            try {
                const { data } = await window.axios.post("/api/agent/confirm", {
                    conversation_id: conversationId,
                    approved,
                });

                if (actionBar) {
                    actionBar.innerHTML = approved
                        ? `<div class="flex w-full items-center justify-between gap-3 text-[12px] font-bold text-[#397d62]"><span>✓ Đã tạo kế hoạch (${data.result?.created_count ?? 0} công việc)</span><a href="/plans" class="text-[#635bff] hover:underline">Xem kế hoạch →</a></div>`
                        : `<span class="text-[12px] font-semibold text-[#858c9d]">Đã huỷ đề xuất kế hoạch này.</span>`;
                }

                if (approved) {
                    window.appToast?.success("Đã lưu kế hoạch và công việc mới");
                } else {
                    window.appToast?.info("Đã huỷ đề xuất kế hoạch");
                }
            } catch (error) {
                buttons.forEach((btn) => {
                    btn.disabled = false;
                    btn.classList.remove("opacity-60", "cursor-not-allowed");
                });
                confirmButton.textContent = originalText;
                window.appToast?.error(
                    error.response?.data?.message ??
                        "Không thể xác nhận kế hoạch",
                );
            }
            return;
        }

        const deleteButton = event.target.closest("[data-delete-conversation]");
        if (deleteButton) {
            const confirmed = await window.appConfirm?.(
                "Xoá cuộc trò chuyện?",
                "Tin nhắn và đề xuất trong cuộc trò chuyện này sẽ bị xoá.",
            );
            if (!confirmed?.isConfirmed) return;

            try {
                await window.axios.delete(
                    `/api/agent/conversations/${deleteButton.dataset.deleteConversation}`,
                );
                if (
                    form.dataset.conversationId ===
                    deleteButton.dataset.deleteConversation
                ) {
                    delete form.dataset.conversationId;
                    document.querySelector("#chat-messages").innerHTML =
                        renderWelcomeMessage();
                }
                await loadConversations();
                window.appToast?.success("Đã xoá cuộc trò chuyện");
            } catch {
                window.appToast?.error("Không thể xoá cuộc trò chuyện");
            }
            return;
        }

        const button = event.target.closest("[data-conversation-id]");
        if (button) openConversation(button.dataset.conversationId);
    });

    document.querySelector("#new-chat")?.addEventListener("click", () => {
        delete form.dataset.conversationId;
        form.reset();
        document.querySelector("#chat-messages").innerHTML =
            renderWelcomeMessage();
        document
            .querySelectorAll("[data-conversation-id]")
            .forEach((button) => {
                button.classList.remove("bg-[#efefff]", "text-[#635bff]");
            });
        loadConversations();
    });

    document
        .querySelector("#clear-conversations")
        ?.addEventListener("click", async () => {
            const confirmed = await window.appConfirm?.(
                "Xoá toàn bộ lịch sử?",
                "Tất cả cuộc trò chuyện AI gần đây sẽ bị xoá.",
            );
            if (!confirmed?.isConfirmed) return;

            try {
                await window.axios.delete("/api/agent/conversations");
                delete form.dataset.conversationId;
                document.querySelector("#chat-messages").innerHTML =
                    renderWelcomeMessage();
                await loadConversations();
                window.appToast?.success("Đã xoá toàn bộ lịch sử trò chuyện");
            } catch {
                window.appToast?.error("Không thể xoá lịch sử trò chuyện");
            }
        });

    loadConversations();
}
