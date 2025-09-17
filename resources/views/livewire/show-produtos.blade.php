<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Produtos') }}
    </h2>
</x-slot>

<div class="min-h-screen bg-teal-50">
    <div class="container mx-auto py-8 px-4">
        <div class=" bg-white rounded-lg shadow-lg border border-gray-700 p-6 mb-6">

            <h1 class="text-2xl font-bold text-green-500 mb-6">
                @if($produtoId)
                    Editar Produto
                @else
                    Cadastrar Produto
                @endif
                {{$count}}
            </h1>

            <form wire:submit.prevent="{{ $produtoId ? 'update' : 'create' }}" class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nome Produto --}}
                    <div>
                        <label for="name" class="block text-sm font-bold text-green-500 mb-2">Nome do Produto</label>
                        <input
                            type="text"
                            id="name"
                            wire:model.defer="name"
                            placeholder="Digite o nome do produto"
                            class="w-full p-3 bg-gray-700 border border-gray-600 text-black rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                        />
                        @error('name')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Preço do produto --}}
                    <div>
                        <label for="amount" class="block text-sm font-bold text-green-500 mb-2">Preço</label>
                        <input
                            type="text"
                            id="amount"
                            wire:model.defer="amount"
                            placeholder="0,00"
                            x-data="{ formatPrice(event) {
                                let value = event.target.value.replace(/\D/g, '');
                                let formatted = (parseFloat(value) / 100).toFixed(2).replace('.', ',');
                                event.target.value = formatted;
                            }}"
                            x-on:input="formatPrice"
                            class="w-full p-3 bg-gray-700 border border-gray-600 text-black rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                        />
                        @error('amount')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Marca do Produto --}}
                    <div>
                        <label for="marca" class="block text-sm font-bold text-green-500 mb-2">Marca</label>
                        <select wire:model="marca_id" id="marca"
                                class="w-full p-3 bg-gray-700 border border-gray-600 text-black rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                            <option value="">Selecionar Marca</option>
                            @foreach($marcas as $marca)
                                <option value="{{ $marca->id }}">{{ $marca->name }}</option>
                            @endforeach
                        </select>
                        @error('marca_id')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Categoria do Produto --}}
                    <div>
                        <label for="categoria" class="block text-sm font-bold text-green-500 mb-2">Categoria</label>
                        <select wire:model="categoria_id" id="categoria"
                                class="w-full p-3 bg-gray-700 border border-gray-600 text-black rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                            <option value="">Selecionar Categoria</option>
                            @foreach($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->name }}</option>
                            @endforeach
                        </select>
                        @error('categoria_id')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status do Produto --}}
                    <div>
                        <label for="status" class="block text-sm font-bold text-green-500 mb-2">Status</label>
                        <select wire:model="status" id="status"
                                class="w-full p-3 bg-gray-700 border border-gray-500 text-black rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all">
                            <option value="">Selecionar Status</option>
                            <option value="1">Ativo</option>
                            <option value="0">Inativo</option>
                        </select>
                        @error('status')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                {{-- Descrição do Produto --}}
                <div>
                    <label for="description" class="block text-sm font-bold text-green-500 mb-2">Descrição</label>
                    <textarea
                        id="description"
                        wire:model.defer="description"
                        rows="4"
                        placeholder="Digite a descrição do produto"
                        class="w-full p-3 bg-gray-700 border border-gray-600 text-black rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all"
                    ></textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Foto do Produto --}}
                <div>
                    <label for="photo" class="block text-sm font-bold text-green-500 mb-2">Foto do Produto</label>
                    <input
                        type="file"
                        id="photo"
                        wire:model="photo"
                        class="w-full p-3 bg-gray-700 border border-gray-600 text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-500 file:text-white hover:file:bg-green-600"
                    />
                    @error('photo')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror

                    @if ($photo && method_exists($photo, 'temporaryUrl'))
                        <div class="mt-3">
                            <img src="{{ $photo->temporaryUrl() }}" class="h-20 w-20 object-cover rounded-lg border border-gray-600">
                        </div>
                    @elseif($produtoId && $produto_photo)
                        <div class="mt-3">
                            <img src="{{ asset('storage/' . $produto_photo ) }}" class="h-20 w-20 object-cover rounded-lg border border-gray-600">
                        </div>
                    @endif
                </div>
                {{-- Enviar --}}
                <div class="flex space-x-4">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200 disabled:opacity-50">
                        @if($produtoId) Salvar Alterações @else Cadastrar Produto @endif
                    </button>

                    @if($produtoId)
                        <button type="button" wire:click="cancelEdit" class="bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200">
                            Cancelar
                        </button>
                    @endif
                </div>
            </form>
        </div>
        {{-- Tabela dos produtos --}}
        <div class="bg-white rounded-lg shadow-lg border border-gray-700 overflow-hidden">
            <div class="p-6 border-b border-gray-700">
                <h2 class="text-xl font-bold text-green-400">Produtos Cadastrados</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-500 uppercase tracking-wider">Foto</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-500 uppercase tracking-wider">Nome</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-500 uppercase tracking-wider">Marca</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-500 uppercase tracking-wider">Categoria</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-500 uppercase tracking-wider">Preço</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-green-500 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    {{-- Listagem dos produtos --}}
                    <tbody class="bg-white divide-y divide-gray-700">
                        @foreach ($produtos as $produto)
                            <tr class=" {{ $produtoId === $produto->id ? 'bg-green-900 bg-opacity-30' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($produto->photo)
                                        <img src="{{ asset('storage/' . $produto->photo) }}" class="h-20 w-20 object-cover rounded-lg border border-gray-600">
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-lg text-gray-600">
                                    <div class="font-normal">{{ $produto->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-lg text-gray-600">
                                    {{ $produto->marca->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 text-lg text-gray-600">
                                    {{ $produto->categoria->name ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4 text-lg text-gray-600">
                                    R$ {{ number_format($produto->amount, 2, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    @if($produto->status)
                                        <span class="inline-flex px-2 py-1 text-lg font-normal rounded-full bg-green-900 text-green-300">Ativo</span>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-lg font-normal rounded-full bg-red-900 text-red-300">Inativo</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-2">
                                    <button wire:click.prevent="edit({{ $produto->id }})" class="text-green-500 font-bold">Editar</button>
                                    <button wire:click.prevent="delete({{ $produto->id}})" class="text-red-500 hover:text-red-300 transition-colors font-bold" onclick="return confirm('Tem certeza?')">Excluir</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{-- Paginação --}}
        @if($produtos->hasPages())
            <div class="mt-8">
                {{ $produtos->links()}}
            </div>
        @endif
    </div>
</div>
