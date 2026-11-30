<?php
/** Parte pública: UC01–UC05 (acessível a todos, incluindo visitantes). */
class FestivaisController extends Controller
{
    const POR_PAGINA = 9;

    /** UC01 lista, UC02 pesquisa por nome, UC03 filtros por data/localização (AJAX). */
    public function index(): void
    {
        $filtros = [
            'pesquisa' => mb_substr($this->texto('pesquisa'), 0, 100),
            'local'    => $this->texto('local'),
            'data_de'  => $this->texto('data_de'),
            'data_ate' => $this->texto('data_ate'),
        ];
        $erroFiltro = null;
        foreach (['data_de', 'data_ate'] as $campo) {
            if ($filtros[$campo] !== '' && !Validacao::data($filtros[$campo])) {
                $filtros[$campo] = '';
            }
        }
        if ($filtros['data_de'] && $filtros['data_ate'] && $filtros['data_ate'] < $filtros['data_de']) {
            $erroFiltro = t('festival.erro_intervalo');
            $filtros['data_ate'] = '';
        }

        $modelo  = new Festival();
        $total   = $modelo->contarPublicos($filtros);
        $paginas = max(1, (int) ceil($total / self::POR_PAGINA));
        $pagina  = min(max(1, $this->inteiro('pagina') ?? 1), $paginas);

        $dados = [
            'titulo'     => t('menu.festivais'),
            'filtros'    => $filtros,
            'festivais'  => $modelo->publicos($filtros, self::POR_PAGINA, ($pagina - 1) * self::POR_PAGINA),
            'total'      => $total,
            'pagina'     => $pagina,
            'paginas'    => $paginas,
            'erroFiltro' => $erroFiltro,
        ];

        if ($this->eAjax()) {
            $this->parcial('festivais/_resultados', $dados);
            return;
        }
        $dados['localizacoes'] = $modelo->localizacoes();
        $dados['estatisticas'] = $modelo->estatisticasPublicas();
        $this->render('festivais/index', $dados);
    }

    /** UC04 detalhes + UC05 programação, palcos e artistas. */
    public function ver(): void
    {
        $id = $this->inteiro('id');
        $modelo = new Festival();
        $festival = $id ? $modelo->publico($id) : null;
        if (!$festival) {
            flash('warning', t('festival.indisponivel'));
            redirecionar('festivais/index');
        }

        $inscricao = null;
        if (Auth::tem('PARTICIPANTE')) {
            $inscricao = $modelo->inscricaoAtiva($id, Auth::id());
        }

        $this->render('festivais/ver', [
            'titulo'      => $festival['nome'],
            'f'           => $festival,
            'programacao' => $modelo->programacao($id),
            'artistas'    => $modelo->artistas($id),
            'inscricao'   => $inscricao,
        ]);
    }
}
