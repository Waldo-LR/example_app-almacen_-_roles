<?php
use App\Models\Almacen;
use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    // Sesión 02: los filtros viven en la URL (#[Url]): sobreviven al F5 y se comparten
    #[Url]
    public $buscar = '';

    #[Url]
    public $categoria_id = '';

    #[Url]
    public $almacen_id = '';

    // Sesión 02, paso 4: al cambiar un filtro, vuelve a la página 1
    public function updatedBuscar()
    {
        $this->resetPage();
    }

    public function updatedCategoriaId()
    {
        $this->resetPage();
    }

    public function updatedAlmacenId()
    {
        $this->resetPage();
    }

    // Sesión 03, paso 7: el formulario avisa que guardó; Livewire vuelve a pintar la tabla
    #[On('producto-guardado')]
    public function refrescar()
    {
    }

    // Sesiones 08-09: Gate::authorize es la barrera real (403); @can solo oculta el botón
    public function eliminar($id)
    {
        Gate::authorize('es-admin');

        $producto = Producto::findOrFail($id);
        $producto->cantidad()->delete();
        $producto->delete();
    }

    public function with(): array
    {
        // select('productos.*'): con el join del filtro por almacén, evita que
        // el id de stock__almacen pise el id del producto.
        $consulta = Producto::with(['categoria', 'cantidad.almacen'])->select('productos.*');

        if ($this->buscar) {
            $consulta->where('nombre', 'like', '%' . $this->buscar . '%');
        }

        // Sesión 02, paso 3: dos filtros, un if para cada uno
        if ($this->categoria_id) {
            $consulta->where('categoria_id', $this->categoria_id);
        }

        if ($this->almacen_id) {
            $consulta->join('stock__almacen', 'productos.id', '=', 'stock__almacen.producto_id');
            $consulta->where('stock__almacen.almacen_id', $this->almacen_id);
        }

        return [
            'productos' => $consulta->orderBy('nombre')->paginate(10),
            'categorias' => Categoria::orderBy('nombre')->get(),
            'almacenes' => Almacen::orderBy('nombre')->get(),
        ];
    }
};
?>

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-xl font-semibold mb-4">Productos</h2>

    <div class="grid gap-3 md:grid-cols-3 mb-4">
        <input type="text"
            wire:model.live.debounce.400ms="buscar"
            placeholder="Buscar por nombre o código"
            class="border rounded px-3 py-2 w-full">

        <select wire:model.live="categoria_id" class="border rounded px-3 py-2 w-full">
            <option value="">-- Todas las categorías --</option>
            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
            @endforeach
        </select>

        <select wire:model.live="almacen_id" class="border rounded px-3 py-2 w-full">
            <option value="">-- Todos los almacenes --</option>
            @foreach ($almacenes as $almacen)
                <option value="{{ $almacen->id }}">{{ $almacen->nombre }}</option>
            @endforeach
        </select>
    </div>

    <table class="w-full text-sm text-left border-collapse">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2">Código</th>
                <th class="p-2">Nombre</th>
                <th class="p-2">Categoría</th>
                <th class="p-2 text-right">Precio</th>
                <th class="p-2 text-right">Stock</th>
                <th class="p-2">Almacén</th>
                <th class="p-2">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($productos as $producto)
                @php
                    // Stock del almacén filtrado; si no hay filtro, el del primer almacén
                    $fila = $almacen_id
                        ? $producto->cantidad->firstWhere('almacen_id', $almacen_id)
                        : $producto->cantidad->first();
                @endphp
                <tr wire:key="producto-{{ $producto->id }}" class="border-b hover:bg-gray-50">
                    <td class="p-2">{{ $producto->codigo }}</td>
                    <td class="p-2">{{ $producto->nombre }}</td>
                    <td class="p-2">{{ $producto->categoria?->nombre }}</td>
                    <td class="p-2 text-right">{{ $producto->precio }}</td>
                    <td class="p-2 text-right">{{ $fila?->stock }}</td>
                    <td class="p-2">{{ $fila?->almacen?->nombre }}</td>
                    <td class="p-2 space-x-2">
                        @can('es-admin')
                            <button wire:click="$dispatch('editar-producto', { id: {{ $producto->id }} })"
                                class="text-blue-700 hover:underline">Editar</button>
                        @endcan
                        @can('es-admin')
                            <button wire:confirm="¿Eliminar?"
                                wire:click="eliminar({{ $producto->id }})"
                                class="text-red-700 hover:underline">Eliminar</button>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="p-4 text-center text-gray-500">Sin datos</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="text-sm text-gray-600 mt-3">
        Mostrando {{ $productos->firstItem() ?? 0 }} a {{ $productos->lastItem() ?? 0 }} de {{ $productos->total() }}
    </p>

    <div class="mt-4">
        {{ $productos->links() }}
    </div>
</div>
