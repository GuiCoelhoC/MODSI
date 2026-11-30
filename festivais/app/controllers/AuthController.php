<?php
/** UC06 Registar conta, UC07 Iniciar sessão, UC08 Terminar sessão. */
class AuthController extends Controller
{
    /** UC07 */
    public function login(): void
    {
        if (Auth::utilizador()) {
            redirecionar(Auth::rotaInicial(Auth::perfil()));
        }
        $dados = ['email' => ''];
        $erro  = null;

        if ($this->ePost()) {
            $dados['email'] = $this->texto('email');
            $password = (string) ($_POST['password'] ?? '');
            try {
                $u = (new Utilizador())->autenticar($dados['email'], $password);
                if ($u) {
                    Auth::iniciar($u);
                    flash('success', t('auth.bem_vindo', ['nome' => $u['nome']]));
                    $this->irParaDestino($u['perfil_codigo']);
                }
                // mensagem genérica: não indica se o erro está no email ou na palavra-passe
                $erro = t('erro.CREDENCIAIS_INVALIDAS');
            } catch (NegocioException $e) {
                $erro = $e->mensagem();
            }
        }

        $this->render('auth/login', ['titulo' => t('auth.entrar'), 'dados' => $dados, 'erro' => $erro]);
    }

    /** UC08 — só por POST (com CSRF), para não se poder terminar a sessão de alguém com um link. */
    public function logout(): void
    {
        if ($this->ePost()) {
            Auth::terminar();
            flash('info', t('auth.sessao_terminada'));
        }
        redirecionar();
    }

    /** UC06 */
    public function registo(): void
    {
        if (Auth::utilizador()) {
            redirecionar(Auth::rotaInicial(Auth::perfil()));
        }
        $dados = ['nome' => '', 'email' => ''];
        $erros = [];

        if ($this->ePost()) {
            $dados = ['nome' => $this->texto('nome'), 'email' => $this->texto('email')];
            $password    = (string) ($_POST['password'] ?? '');
            $confirmacao = (string) ($_POST['password_confirmacao'] ?? '');
            $erros = Validacao::conta($dados['nome'], $dados['email'], $password, $confirmacao);

            $modelo = new Utilizador();
            if (!isset($erros['email']) && $modelo->emailExiste($dados['email'])) {
                $erros['email'] = t('erro.EMAIL_JA_REGISTADO');
            }
            if (!$erros) {
                try {
                    $id = $modelo->registar($dados['nome'], $dados['email'], $password, Lang::atual());
                    Auth::iniciar($modelo->porId($id));
                    flash('success', t('auth.conta_criada'));
                    $this->irParaDestino('PARTICIPANTE');
                } catch (NegocioException $e) {
                    $erros['email'] = $e->mensagem();
                }
            }
        }

        $this->render('auth/registo', ['titulo' => t('auth.criar_conta'), 'dados' => $dados, 'erros' => $erros]);
    }

    /** Volta à página que pediu login (só endereços deste site) ou vai para a área do perfil. */
    private function irParaDestino(string $perfil): void
    {
        $voltar = $_SESSION['voltar'] ?? '';
        unset($_SESSION['voltar']);
        if (is_string($voltar) && strpos($voltar, BASE_URL) === 0 && strpos($voltar, '//') === false) {
            header('Location: ' . $voltar);
            exit;
        }
        redirecionar(Auth::rotaInicial($perfil));
    }
}
