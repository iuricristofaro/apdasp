        <div class="col-md-12">
            <label class="form-label" for="settings-name">Nome Completo:</label>
            <input type="text" class="form-control" id="settings-name" name="name" placeholder="Nome Completo" value="{{ old('name', Auth::user()->name) }}" required>
            @error('name')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label class="form-label" for="settings-email">Email:</label>
            <input type="email" class="form-control" id="settings-email" name="email" placeholder="E-Mail" value="{{ old('email', Auth::user()->email) }}" required>
            @error('email')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label class="form-label" for="date_of_birth">Data de Nascimento:</label>
            <input type="text" class="form-control mask-birth" id="date_of_birth" name="date_of_birth" placeholder="Data de Nascimento" value="{{ old('date_of_birth', Auth::user()->date_of_birth) }}" required>
            @error('date_of_birth')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label class="form-label" for="settings-telephone">Telefone:</label>
            <input type="text" class="form-control mask-phone" id="settings-telephone" placeholder="Telefone" name="telephone" value="{{ old('telephone', Auth::user()->telephone) }}">
            @error('telephone')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label class="form-label" for="settings-mobile">Celular:</label>
            <input type="text" class="form-control mask-cell" id="settings-mobile" name="mobile" placeholder="Celular" value="{{ old('mobile', Auth::user()->mobile) }}">
            @error('mobile')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label class="form-label" for="genre">Gênero:</label>
            <select class="form-select" name="genre" id="genre">
                <option value="male" {{ old('genre', Auth::user()->genre) == 'male' ? 'selected' : '' }}>Masculino</option>
                <option value="female" {{ old('genre', Auth::user()->genre) == 'female' ? 'selected' : '' }}>Feminino</option>
                <option value="other" {{ old('genre', Auth::user()->genre) == 'other' ? 'selected' : '' }}>Outros</option>
            </select>
            @error('genre')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label for="document">CPF:</label>
            <input type="text" class="form-control mask-doc" id="document" name="document" placeholder="CPF" value="{{ old('document', Auth::user()->document) }}">
            @error('document')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label for="civil_status" class="form-label">Estado Civil:</label>
            <select class="form-select" name="civil_status" id="civil_status">
                <option value="">Selecione...</option>
                <option value="single" {{ old('civil_status', Auth::user()->civil_status) == 'single' ? 'selected' : '' }}>Solteiro(a)</option>
                <option value="married" {{ old('civil_status', Auth::user()->civil_status) == 'married' ? 'selected' : '' }}>Casado(a)</option>
                <option value="divorced" {{ old('civil_status', Auth::user()->civil_status) == 'divorced' ? 'selected' : '' }}>Divorciado(a)</option>
                <option value="widowed" {{ old('civil_status', Auth::user()->civil_status) == 'widowed' ? 'selected' : '' }}>Viúvo(a)</option>
                <option value="stable_union" {{ old('civil_status', Auth::user()->civil_status) == 'stable_union' ? 'selected' : '' }}>União Estável</option>
            </select>
            @error('civil_status')<span class="text-danger">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-12">
            <label for="carga">Profissional:</label>
            <input type="text" class="form-control" id="carga" name="carga" placeholder="Profissional" value="{{ old('carga', Auth::user()->carga) }}">
            @error('carga')<span class="text-danger">{{ $message }}</span>@enderror
        </div>
        <div class="col-md-12">
            <label for="cep">CEP:</label>
            <div class="input-group">
                <input type="text" class="form-control mask-cep" id="cep" name="cep" placeholder="CEP" value="{{ old('cep', Auth::user()->cep) }}">
                <button type="button" class="btn btn-outline-secondary" id="btn-search-cep">Buscar</button>
            </div>
            @error('cep')<span class="text-danger">{{ $message }}</span>@enderror
        </div>
        
        <div class="col-md-12">
            <label for="neighborhood">Bairro:</label>
            <input type="text" class="form-control" id="neighborhood" name="neighborhood" placeholder="Bairro" value="{{ old('neighborhood', Auth::user()->neighborhood) }}">
            @error('neighborhood')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label for="street">Rua:</label>
            <input type="text" class="form-control" id="street" name="street" placeholder="Rua" value="{{ old('street', Auth::user()->street) }}">
            @error('street')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label for="number">Número:</label>
            <input type="text" class="form-control" id="number" name="number" placeholder="Número" value="{{ old('number', Auth::user()->number) }}">
            @error('number')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label for="complement">Complemento:</label>
            <input type="text" class="form-control" id="complement" name="complement" placeholder="Complemento" value="{{ old('complement', Auth::user()->complement) }}">
            @error('complement')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label for="state">Estado:</label>
            <input type="text" class="form-control" id="state" name="state" placeholder="UF" maxlength="2" value="{{ old('state', Auth::user()->state) }}">
            @error('state')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label for="city">Cidade:</label>
            <input type="text" class="form-control" id="city" name="city" placeholder="Cidade" value="{{ old('city', Auth::user()->city) }}">
            @error('city')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-12">
            <label class="form-label" for="settings-image">Foto de Perfil:</label>
            <input type="file" class="form-control" id="settings-image" name="image">
            @error('image')<span class="text-danger">{{ $message }}</span>@enderror
        </div>

        
</div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    </div>