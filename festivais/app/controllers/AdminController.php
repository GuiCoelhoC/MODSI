<?php
/** Área do Administrador — UC27 a UC31. */
class AdminController extends Controller
{
    const POR_PAGINA = 15;

    /** UC31 Indicadores globais (dashboard). */
    public function index(): void
    {
        $this->exigirPerfil('ADMIN');
        $modelo = new Administracao();
        $this->render('admin/index', [
            'titulo'     => t('menu.administracao'),
            'ind'        => $modelo->indicadores(),
            'porPerfil'  => $modelo->utilizadoresPorPerfil(),
            'porMes'     => $modelo->pagamentosPorMes(12),
            'scripts'    => ['graficos'],
        ]);
    }

    /** UC27 Contas de utilizador (pesquisa, filtros, paginação). */
    public function utilizadores(): void
    {
        $this->exigirPerfil('ADMIN');
        $modelo = new Administracao();
        $filtros = [
            'pesquisa' => mb_substr($this->texto('pesquisa'), 0, 100),
            'perfil'   => $this->texto('perfil'),
            'ativo'    => $this->texto('ativo'),
        ];
        $total   = $modelo->contarUtilizadores($filtros);
        $paginas = max(1, (int) ceil($total / self::POR_PAGINA));
        $pagina  = min(max(1, $this->inteiro('pagina') ?? 1), $paginas);
        $this->render('admin/utilizadores', [
            'titulo'       => t('admin.utilizadores'),
            'filtros'      => $filtros,
            'utilizadores' => $modelo->utilizadores($filtros, self::POR_PAGINA, ($pagina - 1) * self::POR_PAGINA),
            'total'        => $total,
            'pagina'       => $pagina,
            'paginas'      => $paginas,
        ]);
    }

    /** UC27 Criar conta (qualquer perfil). */
    public function novoUtilizador(): void
    {
        $this->exigirPerfil('ADMIN');
        $dados = ['nome' => '', 'email' => '', 'perfil_codigo' => 'PARTICIPANTE', 'idioma' => 'pt'];
        $erros = [];
        if ($this->ePost()) {
            $dados = [
                'nome' => $this->texto('nome'), 'email' => $this->texto('email'),
                'perfil_codigo' => $this->texto('perfil_codigo'), 'idioma' => $this->texto('idioma'),
            ];
            $password = (string) ($_POST['password'] ?? '');
            $erros = Validacao::conta($dados['nome'], $dados['email'], $password, (string) ($_POST['password_confirmacao'] ?? ''));
            if (!Validacao::idioma($dados['idioma'])) {
                $erros['idioma'] = t('validacao.idioma');
            }
            if (!$erros) {
                try {
                    (new Administracao())->criarConta($dados['nome'], $dados['email'], $password, $dados['perfil_codigo'], $dados['idioma']);
                    flash('success', t('admin.conta_criada'));
                    redirecionar('admin/utilizadores');
                } catch (NegocioException $e) {
                    $erros['email'] = $e->mensagem();
                }
            }
        }
        $this->render('admin/form_utilizador', [
            'titulo' => t('admin.nova_conta'), 'dados' => $dados, 'erros' => $erros, 'conta' => null,
        ]);
    }

    /** UC27 Editar conta + UC28 Atribuir perfil. */
    public function editarUtilizador(): void
    {
        $admin = $this->exigirPerfil('ADMIN');
        $conta = (new Utilizador())->porId($this->inteiro('id') ?? 0);
        if (!$conta) {
            App::erro(404);
        }
        $dados = $conta;
        $erros = [];
        if ($this->ePost()) {
            $dados = array_merge($conta, [
                'nome' => $this->texto('nome'), 'email' => $this->texto('email'),
                'perfil_codigo' => $this->texto('perfil_codigo'), 'ativo' => !empty($_POST['ativo']) ? 1 : 0,
            ]);
            $erros = array_filter(['nome' => Validacao::nome($dados['nome']), 'email' => Validacao::email($dados['email'])]);
            if (!$erros) {
                try {
                    (new Administracao())->atualizarConta(
                        (int) $conta['id_utilizador'], $dados['nome'], $dados['email'], $dados['perfil_codigo'],
                        (bool) $dados['ativo'], (int) $admin['id_utilizador']
                    );
                    flash('success', t('admin.conta_atualizada'));
                    redirecionar('admin/utilizadores');
                } catch (NegocioException $e) {
                    flash('danger', $e->mensagem());
                }
            }
        }
        $this->render('admin/form_utilizador', [
            'titulo' => $conta['nome'], 'dados' => $dados, 'erros' => $erros, 'conta' => $conta,
        ]);
    }

    /** UC29 Todos os festivais. */
    public function festivais(): void
    {
        $this->exigirPerfil('ADMIN');
        $estado = $this->texto('estado');
        $ativo  = $this->texto('ativo');
        $this->render('admin/festivais', [
            'titulo'    => t('admin.festivais'),
            'estado'    => $estado,
            'ativo'     => $ativo,
            'festivais' => (new FestivalGestao())->todosParaAdmin($estado, $ativo),
        ]);
    }

    /** UC30 Ativar ou desativar festival — POST id, ativo. */
    public function ativarFestival(): void
    {
        $this->exigirPerfil('ADMIN');
        if ($this->ePost()) {
            try {
                $ativo = !empty($_POST['ativo']);
                (new FestivalGestao())->definirAtivo($this->inteiro('id') ?? 0, $ativo);
                flash('success', t($ativo ? 'admin.festival_ativado' : 'admin.festival_desativado'));
            } catch (NegocioException $e) {
                flash('danger', $e->mensagem());
            }
        }
        redirecionar('admin/festivais');
    }
}
