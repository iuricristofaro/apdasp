@extends('web.layouts.app')

@section('content')
<style>
    .cart-previa { width: 100%; max-width: 340px; border: 2px solid #1557a8; border-radius: 10px; overflow: hidden;
                   background: #fff; box-shadow: 0 6px 18px rgba(21, 87, 168, .18); margin-bottom: 2rem; }
    .cart-previa header { background: #1557a8; color: #fff; font-weight: 700; padding: .5rem .9rem; letter-spacing: .03em; }
    .cart-previa .corpo { display: flex; gap: .9rem; padding: .9rem; min-height: 150px; }
    .cart-previa .foto { width: 70px; height: 90px; flex: none; background: #eef1f6; border: 1px solid #cfd7e6;
                         display: flex; align-items: center; justify-content: center; font-size: .75rem; color: #55607a; }
    .cart-previa .dados { font-size: .85rem; line-height: 1.5; }
    .cart-previa .dados strong { display: block; }
    .como-obter { list-style: none; padding: 0; margin: 1rem 0 0; counter-reset: passo; }
    .como-obter li { display: flex; align-items: center; gap: .75rem; padding: .8rem 0; border-bottom: 1px solid #d9dee8; }
    .como-obter li::before { counter-increment: passo; content: counter(passo) "."; min-width: 1.2rem; }
    .como-obter .quadro { width: 14px; height: 14px; background: #ffe600; border: 2px solid #1557a8; flex: none; }
</style>

<section class="page-header">
    <nav><a href="{{ url('/') }}">Home</a> › Serviços › Carteirinha de associado</nav>
    <h1>Carteirinha de associado</h1>
    <p>Peça a primeira via ou renove a sua carteirinha.</p>
</section>

<section class="container py-5">
    <div class="row g-5">
        <div class="col-lg-5">
            {{-- prévia ilustrativa --}}
            <div class="cart-previa" aria-hidden="true">
                <header>APDASP</header>
                <div class="corpo">
                    <div class="foto">Foto 3x4</div>
                    <div class="dados">
                        <strong>Nome do associado</strong>
                        Matrícula 0000<br>
                        Validade 00/0000
                    </div>
                </div>
            </div>

            <h2>Como obter</h2>
            <ol class="como-obter">
                <li><span class="quadro"></span> Seja associado em dia com a anuidade.</li>
                <li><span class="quadro"></span> Preencha o pedido e envie uma foto 3x4.</li>
                <li><span class="quadro"></span> Retire na sede ou receba por e-mail em PDF.</li>
            </ol>
        </div>

        <div class="col-lg-7">
            @if (session('success'))
                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
            @endif

            <form action="{{ route('carteirinha.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf

                {{-- campo-isca anti-robô --}}
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <label>Não preencha <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label for="nome" class="form-label fw-bold">Nome completo</label>
                        <input type="text" id="nome" name="nome" value="{{ old('nome') }}"
                               class="form-control @error('nome') is-invalid @enderror" autocomplete="name">
                        @error('nome') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-bold">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" autocomplete="email">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="whatsapp" class="form-label fw-bold">WhatsApp (mensagem)</label>
                        <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                               placeholder="(11) 99999-9999" inputmode="numeric"
                               class="form-control @error('whatsapp') is-invalid @enderror" autocomplete="tel">
                        @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="matricula" class="form-label fw-bold">Matrícula (se tiver)</label>
                        <input type="text" id="matricula" name="matricula" maxlength="30" value="{{ old('matricula') }}"
                               class="form-control @error('matricula') is-invalid @enderror">
                        @error('matricula') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tipo" class="form-label fw-bold">Tipo de pedido</label>
                        <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror">
                            @foreach ($tipos as $tipo)
                                <option value="{{ $tipo }}" @selected(old('tipo') === $tipo)>{{ $tipo }}</option>
                            @endforeach
                        </select>
                        @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label for="foto" class="form-label fw-bold">Foto 3x4</label>
                        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('foto') is-invalid @enderror">
                        <div class="form-text">Foto de rosto, com fundo claro. JPG, PNG ou WebP, até 5 MB.</div>
                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <p class="small text-muted mb-2">
                            Usamos seus dados e sua foto só para emitir a carteirinha.
                        </p>
                        <button type="submit" class="btn btn-primary">Pedir carteirinha</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    // Máscara simples do WhatsApp: (11) 99999-9999
    document.getElementById('whatsapp')?.addEventListener('input', function (e) {
        let v = e.target.value.replace(/\D/g, '').slice(0, 11);
        if (v.length > 10)      v = v.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
        else if (v.length > 6)  v = v.replace(/^(\d{2})(\d{4})(\d{0,4}).*/, '($1) $2-$3');
        else if (v.length > 2)  v = v.replace(/^(\d{2})(\d{0,5}).*/, '($1) $2');
        e.target.value = v;
    });
</script>
@endsection
