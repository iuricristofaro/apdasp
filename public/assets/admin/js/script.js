// $(document).ready(function(){
//   $('#cpf').mask('000.000.000-00');
// });


var cleave = new Cleave('#cpf', {
    blocks: [3, 3, 3, 2],
    delimiters: ['.', '.', '-'],
    numericOnly: true
});


function maskCPF(input) {
    let value = input.value;
    
    // Remove tudo que não é dígito
    value = value.replace(/\D/g, "");
    
    // Coloca ponto entre o terceiro e o quarto dígitos
    value = value.replace(/(\d{3})(\d)/, "$1.$2");
    
    // Coloca ponto entre o sexto e o sétimo dígitos
    value = value.replace(/(\d{3})(\d)/, "$1.$2");
    
    // Coloca hífen entre o nono e o décimo dígitos
    value = value.replace(/(\d{3})(\d{1,2})$/, "$1-$2");
    
    input.value = value;
}