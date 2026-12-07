document.addEventListener('click', async (event) => {
    const button = event.target.closest('[data-complete-task]');
    if (!button) return;

    button.disabled = true;
    try {
        await window.axios.patch(`/api/tasks/${button.dataset.completeTask}/complete`);
        window.location.reload();
    } catch {
        button.disabled = false;
        alert('Không thể cập nhật công việc.');
    }
});
