@if (session()->has('success') || session()->has('error') || session()->has('warning') || session()->has('info'))
<script>
    document.addEventListener("DOMContentLoaded", function () {
       
        if (!sessionStorage.getItem('alert_shown')) {
            @if(session('success'))
                Swal.fire({
                    title: "Thành công!",
                    text: "{{ session('success') }}",
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false
                });
            @elseif(session('error'))
                Swal.fire({
                    title: "Lỗi!",
                    text: "{{ session('error') }}",
                    icon: "error",
                    confirmButtonText: "OK"
                });
            @elseif(session('warning'))
                Swal.fire({
                    title: "Cảnh báo!",
                    text: "{{ session('warning') }}",
                    icon: "warning",
                    confirmButtonText: "OK"
                });
            @elseif(session('info'))
                Swal.fire({
                    title: "Thông báo!",
                    text: "{{ session('info') }}",
                    icon: "info",
                    confirmButtonText: "OK"
                });
            @endif

            // Đánh dấu đã hiển thị
            sessionStorage.setItem('alert_shown', 'true');
        }

        // Xóa khi rời/truy cập trang mới để reset flag
        window.addEventListener('beforeunload', function () {
            sessionStorage.removeItem('alert_shown');
        });
    });
</script>
@endif
