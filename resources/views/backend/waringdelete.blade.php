<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Link dạng <a href="...">
        document.querySelectorAll('a.btn-delete').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
    
                const href = this.getAttribute('href');
                const title = this.dataset.title ;
    
                Swal.fire({
                    title: title,
                    text: '',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Xóa!',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            });
        });
    
        // 2. Form dạng <form method="POST">
        document.querySelectorAll('form.btn-delete').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
    
                const title = this.dataset.title || 'Bạn có chắc chắn?';
    
                Swal.fire({
                    title: title,
                    text: 'Hành động này không thể khôi phục.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Xóa!',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit(); // submit lại form
                    }
                });
            });
        });
    });
    </script>
    