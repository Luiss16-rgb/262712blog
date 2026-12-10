<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

new #[Title('Posts')] class extends Component {
    use WithPagination;
};
?>

<div>
    <flux:heading size="2xl">Posts Para Si</flux:heading>
    <flux:text class="mt-2">Encontre aqui os posts que você criou.</flux:text>

    <flux:modal.trigger name="create-post">
        <flux:button>Criar Post</flux:button>
    </flux:modal.trigger>

    <livewire:post.create />

    @persist('toast')
        <flux:toast />
    @endpersist

</div>
