<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;
use App\Models\Post;

new #[Title('Posts')] class extends Component 
{
    use WithPagination;

    public $search = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    #[Computed]
    public function posts()
    {
        $term = trim($this->search);

        return Post::query()
            ->when($term !== '', function ($query) use ($term) {
                $like = '%' . addcslashes($term, '%_\\') . '%';

                $query->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)->orWhere('content', 'like', $like);
                });
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);
    }
};
?>

<div>
    <flux:heading size="2xl">Posts Para Si</flux:heading>
    <flux:text class="mt-2">Encontre aqui os posts que você criou.</flux:text>

    <flux:modal.trigger name="create-post">
        <flux:button>Criar Post</flux:button>
    </flux:modal.trigger>

    <livewire:post.create />

    <div class="mb-4 flex items-center justify-between gap-4">
        <flux:input
            wire:model.live.debounce.300ms="search"
            icon="magnifying-glass"
            placeholder="Pesquisar posts..."
            clearable
            class="max-w-sm"
        />
    </div>

    <flux:table :paginate="$this->posts">
        <flux:table.columns>
            <flux:table.column>Title</flux:table.column>
            <flux:table.column sortable :sorted="$sortBy === 'content'" :direction="$sortDirection"
                wire:click="sort('content')">Content</flux:table.column>
            <flux:table.column sortable :sorted="$sortBy === 'created_at'" :direction="$sortDirection"
                wire:click="sort('created_at')">Data</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->posts as $post)
                <flux:table.row wire:key="order-{{ $post->id }}">
                    <flux:table.cell class="flex items-center gap-3">
                        <flux:avatar size="xs" src="{{ $post->customer_avatar }}" />

                        {{ $post->title }}
                    </flux:table.cell>

                    <flux:table.cell variant="strong">
                        {{ Str::limit($post->content, 20, '…') }}
                    </flux:table.cell>

                    <flux:table.cell class="whitespace-nowrap">{{ $post->created_at->diffForHumans() }}
                    </flux:table.cell>

                    <flux:table.cell class="py-0">
                        <flux:button variant="ghost" size="sm" icon="ellipsis-horizontal"></flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <!-- Livewire component example code...
    use \Livewire\WithPagination;
 
    public $sortBy = 'date';
    public $sortDirection = 'desc';
 
    public function sort($column) {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }
 
    #[\Livewire\Attributes\Computed]
    public function orders()
    {
        return \App\Models\Order::query()
            ->tap(fn ($query) => $this->sortBy ? $query->orderBy($this->sortBy, $this->sortDirection) : $query)
            ->paginate(5);
    } -->

    @persist('toast')
        <flux:toast />
    @endpersist

</div>
