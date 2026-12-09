import Swal from "sweetalert2";
import "sweetalert2/dist/sweetalert2.min.css";

const toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3200,
    timerProgressBar: true,
    customClass: {
        popup: "!rounded-xl !font-[DM_Sans] !text-sm !shadow-lg",
    },
});

window.appToast = {
    success(title) {
        return toast.fire({ icon: "success", title });
    },
    error(title) {
        return toast.fire({ icon: "error", title });
    },
    info(title) {
        return toast.fire({ icon: "info", title });
    },
};

window.appConfirm = (title, text = "") =>
    Swal.fire({
        title,
        text,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Có, tiếp tục",
        cancelButtonText: "Huỷ",
        reverseButtons: true,
        confirmButtonColor: "#635bff",
        cancelButtonColor: "#a1a6b2",
        customClass: {
            popup: "!rounded-2xl !font-[DM_Sans]",
            confirmButton: "!rounded-lg !text-sm",
            cancelButton: "!rounded-lg !text-sm",
        },
    });
