<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\{
    HomeController,
    AdminHomeController,
    AuthController,
    ProfileController,
    PermissionController,
    RoleController,
    UserController,
    UsuarioController,
    AdminQuemSomosController,
    AdminHistoriaController,
    AdminDiretoriaController,
    AdminEstatutoController,
    AdminTransparenciaController,
    AdminSocialController,
    AdminCulturalController,
    AdminAcoesController,
    AdminVideoController,
    AdminModalidadesController,
    AdminAtletasController,
    AdminCampeonatosController,
    AdminResultadosController,
    AdminImprensaController,
    AdminGaleriaFotosController,
    AdminNoticiasController,
    AdminApoioController,
    AdminOficinasController,
    AdminCarteirinhaController,
    AdminInterpreteController,
    AdminTabelaController,
    AdminElencoController,
    AdminJogosController,
    AdminCategoriasController,
    AdminFotosVideosController,
    AdminCalendarioEventosController,
    AdminContatoController,
};

use App\Http\Controllers\Web\{
    QuemSomosController,
    HistoriaController,
    HomeController as WebHomeController,
    DiretoriaController,
    EstatutoController,
    TransparenciaController,
    AssocieSeController,
    EsporteController,
    VoluntarioController,
    ParceirosController,
    CulturaController,
    AcoesController,
    VideoController,
    ImprensaController,
    GaleriaFotosController,
    NoticiasController,
    ApoioController,
    OficinasController,
    CarteirinhaController,
    InterpreteController,
    TabelaController,
    ElencoController,
    JogosController,
    CategoriasController,
    FotosVideosController,
    CalendarioEventosController,
    ContatoController,
    ModalidadesController,
    AtletasController,
    CampeonatosController,
    ResultadosController,
};




//Tela de Login
Route::get('admin', [AuthController::class, 'showLoginForm'])->name('admin.auth.login');
Route::post('admin', [AuthController::class, 'processLogin'])->name('login.process');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth', 'verified')->prefix('admin')->group(function () {
    /** Dashboard */
    Route::get('dashboard', [HomeController::class, 'index'])->name('dashboard.index');
    

    // Route::resource('perfil', PerfilController::class);
    // Route::get('perfil', [PerfilController::class, 'index'])->name('perfil.index');


    // Route::get('minha-perfil', [PerfilController::class, 'perfil'])->name('perfil.index');
    // Route::put('atualizar-perfil', [PerfilController::class, 'profileUpadate'])->name('perfil.update');

    // Route::put('atualizar-photos', [PerfilController::class, 'photosUpdate'])->name('file.update');
    // Route::get('minha-photos', [PerfilController::class, 'photos'])->name('perfil.index');


    // Route::get('senha-perfil', [PerfilController::class, 'password'])->name('perfil.index');
    // Route::put('atualizar-senha', [PerfilController::class, 'passwordUpdate'])->name('senha.update');

    Route::get('profiles', [ProfileController::class, 'index'])->name('admin.profiles.index');
    Route::get('profiles/{id}/edit', [ProfileController::class, 'edit'])->name('admin.profiles.edit');
    Route::put('profiles/{id}', [ProfileController::class, 'update'])->name('admin.profiles.update');
    Route::get('/cep/{cep}', [ProfileController::class, 'searchCep'])->name('cep.search');
    Route::get('profiles/password', [ProfileController::class, 'password'])->name('admin.profiles.password');
    Route::put('profiles/{id}/password', [ProfileController::class, 'updatePassword'])->name('admin.profiles.password.update');


    // Route::put('perfil/{id}', [PerfilController::class, 'update'])->name('perfil.update');
    // Route::delete('/profile', [PerfilController::class, 'destroy'])->name('profile.destroy');

    // ----------

    
        // Route::redirect('/', '/admin/home/slider');

        Route::get('admin/home/slider', [AdminHomeController::class, 'index'])->name('admin.home.slider'); 

        $secoes = 'slider|noticias|calendario|servicos|parceiros';

        Route::get('{secao}', [AdminHomeController::class, 'index'])->where('secao', $secoes)->name('admin.home.index');
        Route::get('{secao}/novo', [AdminHomeController::class, 'create'])->where('secao', $secoes)->name('admin.home.create');
        Route::post('{secao}', [AdminHomeController::class, 'store'])->where('secao', $secoes)->name('admin.home.store');
        Route::get('{secao}/{item}/editar', [AdminHomeController::class, 'edit'])->where('secao', $secoes)->name('admin.home.edit');
        Route::put('{secao}/{item}', [AdminHomeController::class, 'update'])->where('secao', $secoes)->name('admin.home.update');
        Route::delete('{secao}/{item}', [AdminHomeController::class, 'destroy'])->where('secao', $secoes)->name('admin.home.destroy');



        Route::resource('quemsomos', AdminQuemSomosController::class)->except('show')
        ->parameters(['quemsomos' => 'quemsomos'])
        ->names('admin.quemsomos');

        Route::resource('nossa-historia', AdminHistoriaController::class)
        ->except('show')
        ->parameters(['nossa-historia' => 'marco'])
        ->names('admin.historia');

        Route::resource('diretoria', AdminDiretoriaController::class)
        ->except('show')
        ->parameters(['diretoria' => 'membro'])
        ->names('admin.diretoria');

        Route::get('estatuto/pdf', [AdminEstatutoController::class, 'pdf'])->name('admin.estatuto.pdf');
        Route::post('estatuto/pdf', [AdminEstatutoController::class, 'pdfUpdate'])->name('admin.estatuto.pdf.update');
        Route::delete('estatuto/pdf', [AdminEstatutoController::class, 'pdfDestroy'])->name('admin.estatuto.pdf.destroy');

        Route::resource('estatuto', AdminEstatutoController::class)
            ->except('show')
            ->parameters(['estatuto' => 'capitulo'])
            ->names('admin.estatuto');

        Route::resource('transparencia', AdminTransparenciaController::class)
        ->except('show')
        ->parameters(['transparencia' => 'documento'])
        ->names('admin.transparencia');

        Route::resource('social/parceiros', AdminSocialController::class)
        ->except('show')
        ->parameters(['parceiros' => 'parceiro'])
        ->names('admin.social.parceiros');

        Route::resource('social/cultura', AdminCulturalController::class)
        ->except('show')
        ->parameters(['cultura' => 'atividade'])
        ->names('admin.social.cultura');

        Route::resource('social/acoes', AdminAcoesController::class)
        ->except('show')
        ->parameters(['acoes' => 'acao'])
        ->names('admin.social.acoes');

        Route::resource('multimidia/videos', AdminVideoController::class)
        ->except('show')
        ->parameters(['videos' => 'video'])
        ->names('admin.multimidia.videos');

         Route::get('multimidia/imprensa/config', [AdminImprensaController::class, 'config'])
        ->name('admin.multimidia.imprensa.config');
        Route::put('multimidia/imprensa/config', [AdminImprensaController::class, 'configUpdate'])
        ->name('admin.multimidia.imprensa.config.update');

        Route::resource('multimidia/imprensa', AdminImprensaController::class)
        ->except('show')
        ->parameters(['imprensa' => 'materia'])
        ->names('admin.multimidia.imprensa');

        Route::resource('multimidia/fotos', AdminGaleriaFotosController::class)
        ->except('show')
        ->parameters(['fotos' => 'foto'])
        ->names('admin.multimidia.fotos');

        Route::resource('multimidia/noticias', AdminNoticiasController::class)
        ->except('show')
        ->parameters(['noticias' => 'noticia'])
        ->names('admin.multimidia.noticias');

        Route::resource('servicos/apoio', AdminApoioController::class)
        ->except('show')
        ->parameters(['apoio' => 'pedido'])
        ->names('admin.servicos.apoio');

        Route::get('servicos/oficinas/{oficina}/inscritos', [AdminOficinasController::class, 'inscritos'])
        ->name('admin.servicos.oficinas.inscritos');
        Route::delete('servicos/oficinas/inscritos/{inscricao}', [AdminOficinasController::class, 'destroyInscricao'])
        ->name('admin.servicos.oficinas.inscritos.destroy');
        Route::resource('servicos/oficinas', AdminOficinasController::class)
        ->except('show')
        ->parameters(['oficinas' => 'oficina'])
        ->names('admin.servicos.oficinas');

        Route::get('servicos/carteirinha/{pedido}/foto', [AdminCarteirinhaController::class, 'foto'])
        ->name('admin.servicos.carteirinha.foto');
        Route::get('servicos/carteirinha/{pedido}/imprimir', [AdminCarteirinhaController::class, 'imprimir'])
        ->name('admin.servicos.carteirinha.imprimir');
        Route::resource('servicos/carteirinha', AdminCarteirinhaController::class)
        ->except('show')
        ->parameters(['carteirinha' => 'pedido'])
        ->names('admin.servicos.carteirinha');

        Route::resource('servicos/interprete', AdminInterpreteController::class)
        ->except('show')
        ->parameters(['interprete' => 'pedido'])
        ->names('admin.servicos.interprete');

        Route::resource('futebol/tabela', AdminTabelaController::class)
        ->except('show')
        ->parameters(['tabela' => 'campeonato'])
        ->names('admin.futebol.tabela');

        Route::resource('futebol/elenco', AdminElencoController::class)
        ->except('show')
        ->parameters(['elenco' => 'membro'])
        ->names('admin.futebol.elenco');

        Route::resource('futebol/jogos', AdminJogosController::class)
        ->except('show')
        ->parameters(['jogos' => 'jogo'])
        ->names('admin.futebol.jogos');

        Route::resource('futebol/categorias', AdminCategoriasController::class)
        ->except('show')
        ->parameters(['categorias' => 'categoria'])
        ->names('admin.futebol.categorias');

        Route::resource('futebol/midias', AdminFotosVideosController::class)
        ->except('show')
        ->parameters(['midias' => 'midia'])
        ->names('admin.futebol.midias');

        Route::resource('calendario-eventos', AdminCalendarioEventosController::class)
        ->except('show')
        ->parameters(['calendario-eventos' => 'evento'])
        ->names('admin.calendario-eventos');

        Route::get('contato/dados', [AdminContatoController::class, 'dados'])->name('admin.contato.dados.edit');
        Route::put('contato/dados', [AdminContatoController::class, 'salvarDados'])->name('admin.contato.dados.update');
        Route::resource('contato/mensagens', AdminContatoController::class)
        ->except('show')
        ->parameters(['mensagens' => 'mensagem'])
        ->names('admin.contato.mensagens');

        Route::resource('modalidades', AdminModalidadesController::class)
        ->except('show')
        ->parameters(['modalidades' => 'modalidade'])
        ->names('admin.esporte.modalidades');

        Route::resource('esporte/atletas', AdminAtletasController::class)
        ->except('show')
        ->parameters(['atletas' => 'atleta'])
        ->names('admin.esporte.atletas');

        Route::resource('esporte/campeonatos', AdminCampeonatosController::class)
        ->except('show')
        ->parameters(['campeonatos' => 'campeonato'])
        ->names('admin.esporte.campeonatos');

        Route::resource('esporte/resultados', AdminResultadosController::class)
        ->except('show')
        ->parameters(['resultados' => 'resultado'])
        ->names('admin.esporte.resultados');

        /** Users */
        Route::resource('users', UserController::class);


        //Routes Usuários
        Route::resource('usuarios', UsuarioController::class);
        Route::get('usuarios/papel/{id}', [UsuarioController::class, 'papel'])->name('usuarios.papel');
        Route::post('usuarios/papel/{papel}', [UsuarioController::class, 'papelStore'])->name('usuarios.papel.store');
        Route::delete('usuarios/papel/{usuario}/{papel}', [UsuarioController::class, 'papelDestroy'])->name('usuarios.papel.destroy');

        Route::middleware('can:acl')->group(function () {
            Route::resource('permissions', PermissionController::class)->name('admin.permissions', 'index', 'create', 'store', 'show', 'edit', 'update', 'destroy');
            Route::resource('roles', RoleController::class)->name('admin.roles', 'index', 'create', 'store', 'show', 'edit', 'update', 'destroy');
        });

});




// Web
Route::get('/', [WebHomeController::class, 'index'])->name('web.home');
Route::get('/quem-somos', [QuemSomosController::class, 'index'])->name('quem-somos');
Route::get('/nossa-historia', [HistoriaController::class, 'index'])->name('nossa-historia');
Route::get('/diretoria', [DiretoriaController::class, 'index'])->name('diretoria');
Route::get('/estatuto', [EstatutoController::class, 'index'])->name('estatuto');
Route::get('/transparencia', [TransparenciaController::class, 'index'])->name('transparencia');
Route::get('/associe-se', [AssocieSeController::class, 'index'])->name('associe-se');
Route::post('/associe-se', [AssocieSeController::class, 'store'])
    ->middleware('throttle:5,1')            // no máximo 5 envios por minuto por IP
    ->name('associe-se.store');
Route::get('modalidades', [ModalidadesController::class, 'index'])->name('modalidades');
Route::get('atletas', [AtletasController::class, 'index'])->name('atletas');
Route::get('campeonatos', [CampeonatosController::class, 'index'])->name('campeonatos');
Route::get('resultados', [ResultadosController::class, 'index'])->name('resultados');

Route::get('/seja-voluntario', [VoluntarioController::class, 'index'])->name('seja-voluntario');
Route::post('/seja-voluntario', [VoluntarioController::class, 'store'])
    ->middleware('throttle:5,1')            // no máximo 5 envios por minuto por IP
    ->name('voluntario.store');

Route::get('/parceiros', [ParceirosController::class, 'index'])->name('parceiros');
Route::get('/cultura-e-lazer', [CulturaController::class, 'index'])->name('cultura-e-lazer');
Route::get('/acoes-sociais', [AcoesController::class, 'index'])->name('acoes-sociais');
Route::get('/videos-em-libras', [VideoController::class, 'index'])->name('videos-em-libras');
Route::get('/imprensa', [ImprensaController::class, 'index'])->name('imprensa');
Route::get('/galeria-de-fotos', [GaleriaFotosController::class, 'index'])->name('galeria-de-fotos');
Route::get('/noticias', [NoticiasController::class, 'index'])->name('noticias');
Route::get('/noticias/{noticia:slug}', [NoticiasController::class, 'show'])->name('noticias.show');
Route::get('/orientacao-e-apoio', [ApoioController::class, 'index'])->name('orientacao-e-apoio');
Route::post('/orientacao-e-apoio', [ApoioController::class, 'store'])->middleware('throttle:5,1')->name('orientacao-e-apoio.store');
Route::get('/cursos-e-oficinas', [OficinasController::class, 'index'])->name('cursos-e-oficinas');
Route::post('/cursos-e-oficinas/{oficina}/inscricao', [OficinasController::class, 'inscrever'])
        ->middleware('throttle:5,1')
        ->name('cursos-e-oficinas.inscrever');
Route::get('/carteirinha-de-associado', [CarteirinhaController::class, 'index'])->name('carteirinha-de-associado');
Route::post('/carteirinha-de-associado', [CarteirinhaController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('carteirinha-de-associado.store');
Route::get('/interprete-de-libras', [InterpreteController::class, 'index'])->name('interprete-de-libras');
Route::post('/interprete-de-libras', [InterpreteController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('interprete-de-libras.store');
Route::get('/futebol/tabela-de-classificacao', [TabelaController::class, 'index'])->name('tabela-de-classificacao');
Route::get('/futebol/elenco', [ElencoController::class, 'index'])->name('elenco');
Route::get('/futebol/jogos-e-resultados', [JogosController::class, 'index'])->name('jogos-e-resultados');
Route::get('/futebol/categorias', [CategoriasController::class, 'index'])->name('categorias');
Route::get('/futebol/fotos-e-videos', [FotosVideosController::class, 'index'])->name('fotos-e-videos');
Route::get('/calendario-de-eventos', [CalendarioEventosController::class, 'index'])->name('calendario-de-eventos');
Route::get('/fale-conosco', [ContatoController::class, 'index'])->name('contato');
Route::post('/fale-conosco', [ContatoController::class, 'store'])->name('contato.store')->middleware('throttle:5,1');