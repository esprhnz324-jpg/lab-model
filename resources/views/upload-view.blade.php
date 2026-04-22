<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Upload — Zoren Espiritu</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #0c0c0f;
            color: #f0eff5;
            font-family: 'DM Sans', sans-serif;
            font-weight: 300;
            padding-bottom: 80px;
        }

        .wrap {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Header */
        header {
            padding: 48px 0 40px;
            border-bottom: 1px solid #2a2a38;
            margin-bottom: 48px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
        }

        .brand-name {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 40px;
            letter-spacing: -0.02em;
        }

        .brand-name span { color: #e8ff47; }

        .brand-sub {
            font-size: 13px;
            color: #6b6a7d;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-top: 4px;
        }

        .badge {
            background: rgba(232,255,71,0.12);
            border: 1px solid rgba(232,255,71,0.25);
            color: #e8ff47;
            font-size: 12px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 100px;
        }

        /* Toast */
        .toast {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(100,220,140,0.1);
            border: 1px solid rgba(100,220,140,0.3);
            color: #64dc8c;
            padding: 14px 20px;
            border-radius: 14px;
            font-size: 14px;
            margin-bottom: 32px;
        }

        /* Upload cards */
        .upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 48px;
        }

        .card {
            background: #131318;
            border: 1px solid #2a2a38;
            border-radius: 14px;
            padding: 28px;
        }

        .card-title {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 4px;
        }

        .card-desc {
            font-size: 12px;
            color: #6b6a7d;
            margin-bottom: 20px;
        }

        .file-input-wrap {
            border: 1.5px dashed #2a2a38;
            border-radius: 10px;
            padding: 28px 20px;
            text-align: center;
            cursor: pointer;
            position: relative;
        }

        .file-input-wrap input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .file-input-wrap p {
            font-size: 13px;
            color: #6b6a7d;
        }

        .file-input-wrap strong { color: #e8ff47; font-weight: 500; }

        .btn-upload {
            width: 100%;
            margin-top: 16px;
            padding: 13px;
            background: #e8ff47;
            color: #0c0c0f;
            border: none;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-upload:hover { opacity: 0.88; }

        /* Gallery */
        .section-header {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 20px;
        }

        .section-count { font-size: 13px; color: #6b6a7d; }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }

        .gallery-item {
            background: #131318;
            border: 1px solid #2a2a38;
            border-radius: 14px;
            overflow: hidden;
        }

        .gallery-item img {
            width: 100%;
            aspect-ratio: 1;
            object-fit: cover;
            display: block;
        }

        .gallery-item-footer {
            padding: 10px 12px;
            border-top: 1px solid #2a2a38;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .img-name {
            font-size: 11px;
            color: #6b6a7d;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-delete {
            background: rgba(255,79,106,0.1);
            border: 1px solid rgba(255,79,106,0.3);
            color: #ff4f6a;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .btn-delete:hover { background: rgba(255,79,106,0.2); }

        /* Empty state */
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: #6b6a7d;
            font-size: 14px;
        }

        /* Pagination */
        .pagination-wrap {
            margin-top: 36px;
            display: flex;
            justify-content: center;
        }

        @media (max-width: 640px) {
            .upload-grid { grid-template-columns: 1fr; }
            header { flex-direction: column; align-items: flex-start; gap: 16px; }
        }
    </style>
</head>
<body>
<div class="wrap">

    <header>
        <div>
            <div class="brand-name">Zoren<span>.</span></div>
            <div class="brand-sub">Image Upload Manager</div>
        </div>
        <div class="badge">Laravel + Blade</div>
    </header>

    @if (session('success'))
        <div class="toast">✓ {{ session('success') }}</div>
    @endif

    <div class="upload-grid">

        <div class="card">
            <div class="card-title">Single Upload</div>
            <div class="card-desc">Upload one image at a time</div>
            <form action="{{ route('photos.store.single') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="file-input-wrap">
                    <input type="file" name="image" required accept="image/*">
                    <p><strong>Click to browse</strong><br>or drag & drop here</p>
                </div>
                <button type="submit" class="btn-upload">Upload Image</button>
            </form>
        </div>

        <div class="card">
            <div class="card-title">Multiple Upload</div>
            <div class="card-desc">Upload several images at once</div>
            <form action="{{ route('photos.store.multiple') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="file-input-wrap">
                    <input type="file" name="images[]" multiple required accept="image/*">
                    <p><strong>Click to browse</strong><br>or drag & drop multiple files</p>
                </div>
                <button type="submit" class="btn-upload">Upload Images</button>
            </form>
        </div>

    </div>

    <div class="section-header">
        <div class="section-title">Uploaded Images</div>
        <div class="section-count">{{ $photos->total() }} files</div>
    </div>

    <div class="gallery">
        @forelse($photos as $photo)
            <div class="gallery-item">
                <img src="{{ asset('images/' . $photo->image) }}" alt="{{ $photo->image }}">
                <div class="gallery-item-footer">
                    <span class="img-name">{{ $photo->image }}</span>
                    <form action="{{ route('photos.destroy', $photo->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this image?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty">No images uploaded yet.</div>
        @endforelse
    </div>

    <div class="pagination-wrap">
        {{ $photos->links() }}
    </div>

</div>
</body>
</html>