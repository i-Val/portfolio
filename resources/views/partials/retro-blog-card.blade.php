@php
    $date = $post->published_at ?: $post->created_at;
    $coverImage = $post->cover_image ? Storage::url($post->cover_image) : asset('assets/images/blog/blog-post-1.jpg');
    $logNumber = str_pad((string) ($startNumber + $index), 2, '0', STR_PAD_LEFT);
@endphp
<div class="col-12 col-md-6 col-lg-4">
    <div class="retro-blog-card h-100">
        <div class="retro-blog-card-head">
            <span class="retro-blog-id">LOG_{{ $logNumber }} // ARTICLE</span>
            <span class="retro-blog-date-tag">{{ strtoupper($date?->format('d M Y') ?? 'DRAFT') }}</span>
        </div>

        <a href="{{ route('single-blog', $post->id) }}" class="retro-blog-thumb-link">
            <img src="{{ $coverImage }}" class="retro-blog-img" alt="{{ $post->title }}">
        </a>

        <div class="retro-blog-card-body">
            <a href="{{ route('single-blog', $post->id) }}" class="retro-blog-title">{{ $post->title }}</a>
            <p class="retro-blog-excerpt-text">{{ Str::limit(strip_tags($post->excerpt ?: $post->body), 110) }}</p>
        </div>

        <div class="retro-blog-card-footer">
            <a href="{{ route('single-blog', $post->id) }}" class="btn-retro-outline retro-btn-sm">[ READ_LOG.md ↗ ]</a>
        </div>
    </div>
</div>
