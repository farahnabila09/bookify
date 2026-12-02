@extends('layouts.app')

@php($editing = $facility->exists)

@section('title', $editing ? 'Edit Facility' : 'Add Facility')

@section('styles')
    .form-grid { display: grid; grid-template-columns: 1fr 340px; gap: 24px; align-items: start; }
    .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

    .field textarea, .field select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d7deea;
        border-radius: 10px;
        font: inherit;
        font-size: 15px;
        color: var(--ink);
        background: #fff;
    }

    .field textarea { min-height: 120px; resize: vertical; line-height: 1.5; }
    .field textarea:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(23, 63, 120, .12); }

    .preview {
        width: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 12px;
        border: 2px dashed #d7deea;
        background: var(--bg) center / cover no-repeat;
        display: grid;
        place-items: center;
        color: var(--muted);
        font-size: 14px;
        text-align: center;
        margin-bottom: 14px;
        overflow: hidden;
    }

    .preview.has-image { border-style: solid; color: transparent; }

    .file-input { width: 100%; font: inherit; font-size: 14px; }

    .toggle { display: flex; align-items: center; gap: 10px; font-weight: 600; cursor: pointer; }
    .toggle input { width: 18px; height: 18px; accent-color: var(--primary); }

    .form-actions { display: flex; gap: 12px; margin-top: 8px; }

    @media (max-width: 900px) {
        .form-grid, .two-col { grid-template-columns: 1fr; }
    }
@endsection

@section('content')
    <header class="page-hero">
        <span class="label">Admin · Facility Management</span>
        <h1>{{ $editing ? 'Edit '.$facility->name : 'Add a new facility' }}</h1>
        <p>{{ $editing ? 'Update the details or photo of this facility.' : 'Fill in the details below. Students will see this facility on the Explore page.' }}</p>
    </header>

    <main class="page">
        @if ($errors->any())
            <div class="alert error">
                @foreach ($errors->all() as $error)
                    <p>⚠ {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ $editing ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="form-grid">
                <section class="card">
                    <h2>Facility details</h2>
                    <p class="hint">Fields marked * are required.</p>

                    <div class="field">
                        <label for="name">Facility name *</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $facility->name) }}"
                               maxlength="255" required placeholder="e.g. Bilik Seminar C"
                               @class(['invalid' => $errors->has('name')])>
                    </div>

                    <div class="two-col">
                        <div class="field">
                            <label for="category">Category *</label>
                            <input id="category" type="text" name="category" list="category-options"
                                   value="{{ old('category', $facility->category) }}" maxlength="100" required
                                   placeholder="Choose or type a category"
                                   @class(['invalid' => $errors->has('category')])>
                            <datalist id="category-options">
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}">
                                @endforeach
                            </datalist>
                        </div>

                        <div class="field">
                            <label for="capacity">Capacity (people)</label>
                            <input id="capacity" type="number" name="capacity" min="1" max="10000"
                                   value="{{ old('capacity', $facility->capacity) }}" placeholder="e.g. 40"
                                   @class(['invalid' => $errors->has('capacity')])>
                        </div>
                    </div>

                    <div class="field">
                        <label for="location">Location *</label>
                        <input id="location" type="text" name="location" value="{{ old('location', $facility->location) }}"
                               maxlength="255" required placeholder="e.g. Kampus Sultan Azlan Shah, Blok A"
                               @class(['invalid' => $errors->has('location')])>
                    </div>

                    <div class="field">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" maxlength="2000"
                                  placeholder="What is this facility suitable for? Any equipment?">{{ old('description', $facility->description) }}</textarea>
                    </div>

                    <div class="field">
                        <input type="hidden" name="is_available" value="0">
                        <label class="toggle">
                            <input type="checkbox" name="is_available" value="1"
                                   @checked(old('is_available', $facility->is_available))>
                            Available for booking
                        </label>
                        <p class="note">Untick to stop new bookings (for example during maintenance).</p>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn">{{ $editing ? 'Save changes' : 'Add facility' }}</button>
                        <a href="{{ route('admin.facilities.index') }}" class="btn secondary">Cancel</a>
                    </div>
                </section>

                <aside class="card">
                    <h2>Photo</h2>
                    <p class="hint">JPG, PNG or WEBP, up to 2 MB.</p>

                    <div id="preview" @class(['preview', 'has-image' => $facility->image_url])
                         @if ($facility->image_url) style="background-image: url('{{ $facility->image_url }}')" @endif>
                        No photo yet
                    </div>

                    <div class="field">
                        <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" class="file-input">
                    </div>

                    @if ($facility->image_url)
                        <label class="toggle" style="font-weight: 500; font-size: 14px;">
                            <input type="checkbox" name="remove_image" value="1"> Remove current photo
                        </label>
                    @endif
                </aside>
            </div>
        </form>
    </main>

    <script>
        // Show the chosen photo before uploading
        document.getElementById('image').addEventListener('change', function (event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview');
            if (!file) { return; }
            preview.style.backgroundImage = 'url(' + URL.createObjectURL(file) + ')';
            preview.classList.add('has-image');
        });
    </script>
@endsection
