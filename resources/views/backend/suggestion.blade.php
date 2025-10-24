<script>
    const keywordInput = document.getElementById('keyword');
    const suggestionsBox = document.getElementById('suggestions');

    // 🟡 GỢI Ý KHI GÕ
    keywordInput.addEventListener('input', function() {
        const keyword = this.value;

        if (keyword.length < 2) {
            suggestionsBox.classList.add('hidden');
            suggestionsBox.innerHTML = '';
            return;
        }

        fetch(`{{ route('user.suggest') }}?keyword=${encodeURIComponent(keyword)}`)
            .then(res => res.json())
            .then(data => {
                suggestionsBox.innerHTML = '';
                if (data.length > 0) {
                    data.forEach(item => {
                        const li = document.createElement('li');
                        li.textContent = item.name;
                        li.className = 'p-2 hover:bg-gray-100 cursor-pointer';
                        li.onclick = () => {
                            keywordInput.value = item.name;
                            suggestionsBox.classList.add('hidden');
                        };
                        suggestionsBox.appendChild(li);
                    });
                    suggestionsBox.classList.remove('hidden');
                } else {
                    suggestionsBox.classList.add('hidden');
                }
            });
    });

    // 🔴 XỬ LÝ ENTER ĐỂ SUBMIT FORM
    keywordInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            suggestionsBox.classList.add('hidden'); // Ẩn gợi ý
            // ✅ Tìm thẻ form gần nhất và submit
            const form = keywordInput.closest('form');
            if (form) form.submit();
        }
    });

    // Ẩn gợi ý khi click ra ngoài
    document.addEventListener('click', function(e) {
        if (!keywordInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
            suggestionsBox.classList.add('hidden');
        }
    });
</script>