@if (session('success'))

    <div class="toast success" role="status">
        <span>{{ session('success') }}</span>

        <button onclick="this.parentElement.remove()">
            &times;
        </button>
    </div>

@elseif (session('error') || $errors->any())

    <div class="toast error" role="alert">
        <span>Failed to save product.</span>

        <button onclick="this.parentElement.remove()">
            &times;
        </button>
    </div>

@endif

<script>
    setTimeout(function () {
        const toast = document.querySelector('.toast');

        if (toast) {
            toast.remove();
        }
    }, 4000);
</script>