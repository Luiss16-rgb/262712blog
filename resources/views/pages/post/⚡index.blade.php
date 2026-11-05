<?php

use Livewire\Component;

new class extends Component {
    //
};
?>

<div>
    <flux:heading size="2xl">Posts Para Si</flux:heading>
    <flux:text class="mt-2">Encontre aqui os posts que você criou.</flux:text>

    <flux:modal.trigger name="edit-profile">
        <flux:button>Click me!</flux:button>
    </flux:modal.trigger>
    <flux:modal name="edit-profile" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">O que é um Modal?</flux:heading>
                <flux:text class="mt-2">O que vê na tela é um Modal</flux:text>
            </div>
        </div>
    </flux:modal>
</div>
