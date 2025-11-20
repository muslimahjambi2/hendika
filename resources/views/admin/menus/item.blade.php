<li class="list-group-item">

    <div class="d-flex justify-content-between">
        <span>
            {{ $menu->name }}
            @if($menu->post)
                <small class="text-muted">(Page: {{ $menu->post->post_title }})</small>
            @endif
        </span>

        <span>
            <a href="{{ route('menu.edit', $menu->id) }}" class="btn btn-sm btn-warning">Edit</a>

            <form action="{{ route('menu.destroy', $menu->id) }}" 
                  method="POST" 
                  style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button onclick="return confirm('Hapus menu?')" 
                        class="btn btn-sm btn-danger">
                    Hapus
                </button>
            </form>
        </span>
    </div>

    @if ($menu->childrenRecursive->count())
        <ul class="mt-2 ms-4 border-start ps-3">
            @foreach ($menu->childrenRecursive as $child)
                @include('admin.menus.item', ['menu' => $menu])
            @endforeach
        </ul>
    @endif

</li>
