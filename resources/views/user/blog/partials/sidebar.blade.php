<aside class="blog-sidebar">
    {{-- WIDGET PENCARIAN --}}
    <div class="widget">
        <h3 class="widget-title">Cari Hal Menarik</h3>
        <form class="search-form" action="{{ route('blog.index') }}" method="GET">
            <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}">
            <button type="submit"><i class="ti ti-search"></i></button>
        </form>
    </div>

    {{-- WIDGET KATEGORI --}}
    <div class="widget">
        <h3 class="widget-title">Kategori</h3>
        <ul class="category-list">
            {{-- Link untuk menampilkan semua kategori --}}
            <li><a href="{{ route('blog.index') }}">Semua Kategori</a></li>
            
            {{-- Loop untuk setiap kategori --}}
            @foreach($kategoris as $kategori)
                <li>
                    <a href="{{ route('blog.index', ['kategori' => $kategori->slug]) }}">
                        {{ $kategori->nama_kategori }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</aside>