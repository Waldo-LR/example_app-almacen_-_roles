<?php
use App\Models\Producto;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component {
    // null: crear. Con producto: editar
    public ?Producto $producto = null;
    public $codigo = '';
    public $nombre = '';
    public $descripcion = '';
    public $precio = '';

    protected function rules(): array
    {
        return [
            'codigo' => ['required', 'max:20', 'alpha_dash',
                Rule::unique('productos', 'codigo')->ignore($this->producto?->id)],
            'nombre' => ['required', 'max:100'],
            'descripcion' => ['required', 'max:500'],
            'precio' => ['required', 'numeric', 'gt:0', 'max:999999.99', 'decimal:0,2'],
        ];
    }

    protected function messages(): array
    {
        return [
            'codigo.required' => 'El código es obligatorio.',
            'codigo.max' => 'El código admite como máximo 20 caracteres.',
            'codigo.alpha_dash' => 'El código solo admite letras, números y guiones.',
            'codigo.unique' => 'Ya existe un producto con ese código.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre admite como máximo 100 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.max' => 'La descripción admite como máximo 500 caracteres.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.gt' => 'El precio debe ser mayor que cero.',
            'precio.max' => 'El precio no puede superar 999999.99.',
            'precio.decimal' => 'El precio admite como máximo 2 decimales.',
        ];
    }

    // Pasos 4 y caso borde: valida en tiempo real y recorta el código
    public function updated($propiedad)
    {
        if ($propiedad === 'codigo') {
            $this->codigo = trim((string) $this->codigo);
        }
        $this->validateOnly($propiedad);
    }

    // Paso 7: la tabla pide editar un producto
    #[On('editar-producto')]
    public function editar($id)
    {
        Gate::authorize('es-admin');

        $this->producto = Producto::findOrFail($id);
        $this->fill($this->producto->only(
            'codigo', 'nombre', 'descripcion', 'precio'));
        $this->resetValidation();
    }

    // Paso 6: guardar() crea o actualiza
    public function guardar()
    {
        // Matriz de roles: crear o editar productos solo admin
        Gate::authorize('es-admin');

        $datos = $this->validate();

        if ($this->producto) {
            $this->producto->update($datos);
        } else {
            Producto::create($datos);
        }

        $this->cancelar();
        session()->flash('ok', 'Producto guardado correctamente.');
        $this->dispatch('producto-guardado');
    }

    public function cancelar()
    {
        $this->reset();
        $this->resetValidation();
    }
};
?>

<div class="bg-white rounded-xl shadow p-6 mb-6">
    @if (session('ok'))
        <p class="mb-4 rounded bg-green-100 px-3 py-2 text-green-700">{{ session('ok') }}</p>
    @endif

    <form wire:submit="guardar" class="space-y-4">
        <h2 class="text-xl font-semibold">{{ $producto ? 'Editar producto' : 'Nuevo producto' }}</h2>

        <div class="grid gap-4 md:grid-cols-3">
            <div>
                <label for="codigo" class="block text-sm font-medium">Código</label>
                <input id="codigo" type="text" wire:model.blur="codigo" class="border rounded px-3 py-2 w-full">
                @error('codigo')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nombre" class="block text-sm font-medium">Nombre</label>
                <input id="nombre" type="text" wire:model.blur="nombre" class="border rounded px-3 py-2 w-full">
                @error('nombre')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="precio" class="block text-sm font-medium">Precio</label>
                <input id="precio" type="text" wire:model.blur="precio" class="border rounded px-3 py-2 w-full">
                @error('precio')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="descripcion" class="block text-sm font-medium">Descripción</label>
            <textarea id="descripcion" wire:model.blur="descripcion" rows="2" class="border rounded px-3 py-2 w-full"></textarea>
            @error('descripcion')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-x-2">
            <button type="submit" class="rounded bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Guardar</button>
            @if ($producto)
                <button type="button" wire:click="cancelar" class="rounded bg-gray-300 px-4 py-2 hover:bg-gray-400">Cancelar</button>
            @endif
        </div>
    </form>
</div>
