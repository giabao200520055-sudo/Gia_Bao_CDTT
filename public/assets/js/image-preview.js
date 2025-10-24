
    document.addEventListener('DOMContentLoaded', function () {
        const fileInputs = ['thumbnail', 'image']; // Danh sách ID của các input file
        fileInputs.forEach(function (id) {
            const input = document.getElementById(id);
            const preview = document.getElementById(`preview-${id}`);

            if (input && preview) {
                input.addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    if (file) {
                        preview.src = URL.createObjectURL(file);
                        preview.style.display = 'block';
                    }
                });
            }
        });
    });

