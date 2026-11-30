<aside class="news">
    @foreach($asideNews as $item)
        <a href="{{ route('news.show', $item) }}" class="newsBlock" style="background-image: url('{{ asset($item->image_path ?? 'img/jpg/news.jpg') }}');">
            <h4>{{ $item->title }}</h4>
            <p>{{ \Illuminate\Support\Str::limit($item->content, 90) }}</p>
        </a>
    @endforeach
</aside>
