<div class="card-body">
    <div class="mb-3">
        <label for="name" class="form-label">Nome</label>
        <input type="text" name="name" id="name" class="form-control" placeholder="Nome" value="{{ old('name', $data->name ?? '') }}">
        @error('name')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Descrição</label>
        <input type="description" class="form-control" name="description" id="description" placeholder="Descrição" value="{{ old('description', $data->description ?? '') }}">
        @error('description')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="select-multiple">Permissões</label>
               
            @php
                $selectedIds = old('permissions')
                    ?? (isset($data) ? $data->permissions->pluck('id')->toArray() : []);
            @endphp

            <select class="form-select" id="select-multiple" multiple name="permissions[]" size="5">
                @foreach ($permissions as $value)
                    <option
                        {{ in_array($value->id, $selectedIds) ? 'selected' : '' }}
                        value="{{ $value->id }}"
                    >{{ $value->name }}</option>
                @endforeach
            </select>
            @error('permissions')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        
    </div>
</div>