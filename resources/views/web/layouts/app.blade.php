<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>APDASP – Associação Paulista Desportiva, Cultural, Lazer e Recreação de Deficientes Auditivos</title>
  <meta name="description" content="APDASP: esporte, cultura, lazer e inclusão para a comunidade surda de São Paulo desde 1993.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@700;800&family=Atkinson+Hyperlegible:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/web/css/style.css') }}">
</head>
<body>
  @include('web.layouts.header')

  @include('web.layouts.menu')

  <main id="conteudo">
    @yield('content')
  </main>

@include('web.layouts.footer')

  {{-- <footer>
    <div class="container">
      <p>&copy; {{ date('Y') }} APDASP. Todos os direitos reservados.</p>
    </div>
  </footer> --}}

  <script src="script.js"></script>