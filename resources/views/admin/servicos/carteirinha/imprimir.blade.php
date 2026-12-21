<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Carteirinha: {{ $pedido->nome }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #eef1f6; color: #0b1f3f; }

        .barra { max-width: 640px; margin: 24px auto 0; padding: 0 16px; display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .barra button, .barra a { font: inherit; padding: 8px 14px; border-radius: 6px; border: 1px solid #1557a8; text-decoration: none; cursor: pointer; }
        .barra button { background: #1557a8; color: #fff; }
        .barra a { background: #fff; color: #1557a8; }
        .aviso { max-width: 640px; margin: 12px auto 0; padding: 0 16px; font-size: 14px; color: #8a5a00; }
        .dica { max-width: 640px; margin: 8px auto 0; padding: 0 16px; font-size: 13px; color: #55607a; }

        .tela { display: flex; justify-content: center; padding: 24px 0 40px; }

        /* Tamanho de cartão de crédito: 85,6 x 54 mm */
        .cartao {
            width: 85.6mm; height: 54mm; background: #fff; border: 0.4mm solid #1557a8; border-radius: 3mm;
            overflow: hidden; display: flex; flex-direction: column;
        }
        .cartao header { background: #1557a8; color: #fff; font-weight: 700; font-size: 4.2mm; padding: 1.6mm 3mm; letter-spacing: .3mm; }
        .cartao .corpo { display: flex; gap: 3mm; padding: 3mm; flex: 1; }
        .cartao .foto { width: 22mm; height: 29.3mm; background: #eef1f6; border: 0.2mm solid #cfd7e6; flex: none; }
        .cartao .foto img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .cartao .dados { font-size: 3mm; line-height: 1.45; min-width: 0; }
        .cartao .dados strong { display: block; font-size: 3.5mm; line-height: 1.2; margin-bottom: 1.2mm; word-break: break-word; }

        @page { size: 85.6mm 54mm; margin: 0; }
        @media print {
            body { background: #fff; }
            .barra, .aviso, .dica { display: none; }
            .tela { padding: 0; display: block; }
            .cartao { border-radius: 0; }
        }
    </style>
</head>
<body>
    <div class="barra">
        <button type="button" onclick="window.print()">Imprimir ou salvar em PDF</button>
        <a href="{{ route('admin.servicos.carteirinha.edit', $pedido) }}">Voltar ao pedido</a>
    </div>

    @if (! $pedido->matricula || ! $pedido->validade || ! $pedido->foto)
        <p class="aviso">
            Faltam dados na carteirinha:
            {{ collect([! $pedido->matricula ? 'matrícula' : null, ! $pedido->validade ? 'validade' : null, ! $pedido->foto ? 'foto' : null])->filter()->implode(', ') }}.
            Preencha no pedido antes de imprimir.
        </p>
    @endif
    <p class="dica">Na janela de impressão, escolha "Salvar como PDF" e desligue "Cabeçalhos e rodapés" para o cartão sair limpo.</p>

    <div class="tela">
        <div class="cartao">
            <header>APDASP</header>
            <div class="corpo">
                <div class="foto">
                    @if ($pedido->foto)
                        <img src="{{ route('admin.servicos.carteirinha.foto', $pedido) }}" alt="Foto 3x4">
                    @endif
                </div>
                <div class="dados">
                    <strong>{{ $pedido->nome }}</strong>
                    Matrícula {{ $pedido->matricula ?: '—' }}<br>
                    Validade {{ $pedido->validade_formatada ?: '—' }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
