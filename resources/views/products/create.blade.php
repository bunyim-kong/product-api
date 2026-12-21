<dialog id="createModal" class="create-modal">

    <div class="modal-header">
        <h2>Create Product</h2>

        <button type="button" class="close-btn"
                onclick="document.getElementById('createModal').close()">
            &times;
        </button>
    </div>

    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label>Category</label>
            <input type="text" name="category"
                   value="{{ old('category') }}" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="des" rows="3"
                      required>{{ old('des') }}</textarea>
        </div>

        <div class="form-row">

            <div class="form-group">
                <label>Price</label>
                <input type="number" name="price"
                       value="{{ old('price') }}"
                       min="0" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock"
                       value="{{ old('stock') }}"
                       min="0" required>
            </div>

        </div>

        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="image" accept="image/*" required>
        </div>

        @if ($errors->any() || session('error'))
            <script>
                document.getElementById('createModal').showModal();

                if (document.querySelector('.toast')) {
                    document.getElementById('createModal')
                        .appendChild(document.querySelector('.toast'));
                }
            </script>
        @endif

        <div class="modal-actions">

            <button type="button" class="cancel-btn"
                    onclick="document.getElementById('createModal').close()">
                Cancel
            </button>

            <button type="submit" class="create-btn">
                Create Product
            </button>

        </div>

    </form>

</dialog>

@if ($errors->any())
    <script>
        document.getElementById('createModal').showModal();
    </script>
@endif