<?php

use Livewire\Component;
use App\Livewire\Forms\PostForm;
new class extends Component
{
    public PostForm $form;

    public function save(){
        $this->form->store();
        Flux::modal('create-post')->close();

        $this->redirectRoute('posts.index', navigate: true);

        Flux::toast('O Post foi criado com sucesso.');
    }
};
?>

<div>
    <flux:modal name="create-post" class="md:w-96">
        <form class="space-y-8" wire:submit.prevent="save">
            <!-- Header -->
            <div>
                <flux:heading size="lg">Criar Post</flux:heading>
                <flux:text>Preencha os campos abaixo para criar um novo post.</flux:text>
            </div>

            <!-- Form Fields -->
            <div class="space-y-6">
                <div>
                    <flux:input 
                    label="Título"
                    placeholder="Digite o título do post" 
                    wire:model="form.title"/>
                </div>

                <div>
                    <flux:textarea label="Conteúdo" 
                    placeholder="Digite o conteúdo do post" 
                    wire:model="form.content"/>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-zinc-200 dark:border-zinc-800">
                <flux:modal.close>
                    <flux:button type="button">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button 
                type="submit"
                variant="primary"
                color="lime">
                    Criar
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>