<td>
  <div class="acoes">
    <a class="btn claro" href="{{ route('admin.home.edit', [$secao, $item]) }}">Editar</a>
    <form method="POST" action="{{ route('admin.home.destroy', [$secao, $item]) }}" onsubmit="return confirm('Remover este item?')">
      @csrf @method('DELETE')
      <button class="btn perigo" type="submit">Remover</button>
    </form>
  </div>
</td>
