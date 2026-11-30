<?php
/** Área do Participante — UC10 a UC14. */
class ParticipanteController extends Controller
{
    /** UC12 As minhas inscrições (com as ações UC11, UC13 e UC14 em cada linha). */
    public function index(): void
    {
        $u = $this->exigirPerfil('PARTICIPANTE');
        $this->render('participante/index', [
            'titulo'     => t('menu.minhas_inscricoes'),
            'inscricoes' => (new Inscricao())->doParticipante((int) $u['id_utilizador']),
        ]);
    }

    /** UC10 Inscrever-se — POST id_festival; segue para o pagamento. */
    public function inscrever(): void
    {
        $u = $this->exigirPerfil('PARTICIPANTE');
        $idFestival = $this->inteiro('id_festival');
        if (!$this->ePost() || !$idFestival) {
            redirecionar('festivais/index');
        }
        try {
            $id = (new Inscricao())->inscrever((int) $u['id_utilizador'], $idFestival);
            flash('success', t('inscricao.criada'));
            redirecionar('participante/pagar', ['id' => $id]);
        } catch (NegocioException $e) {
            flash('danger', $e->mensagem());
            redirecionar('festivais/ver', ['id' => $idFestival]);
        }
    }

    /** UC11 Pagamento simulado. */
    public function pagar(): void
    {
        $u = $this->exigirPerfil('PARTICIPANTE');
        $modelo = new Inscricao();
        $id = $this->inteiro('id') ?? 0;
        $inscricao = $modelo->doParticipantePorId($id, (int) $u['id_utilizador']);
        if (!$inscricao) {
            App::erro(404);
        }
        if ($inscricao['estado'] !== 'pendente') {
            flash('info', t('erro.INSCRICAO_NAO_PENDENTE'));
            redirecionar('participante/index');
        }

        if ($this->ePost()) {
            $metodo   = $this->texto('metodo');
            $aprovado = empty($_POST['simular_recusa']);
            try {
                if ($modelo->pagar($id, (int) $u['id_utilizador'], $metodo, $aprovado)) {
                    flash('success', t('pagamento.aprovado'));
                    redirecionar('participante/bilhete', ['id' => $id]);
                }
                flash('danger', t('pagamento.recusado'));
            } catch (NegocioException $e) {
                flash('danger', $e->mensagem());
            }
            redirecionar('participante/pagar', ['id' => $id]);
        }

        $this->render('participante/pagar', [
            'titulo'     => t('pagamento.titulo'),
            'i'          => $inscricao,
            'tentativas' => $modelo->pagamentos($id),
        ]);
    }

    /** UC13 Bilhete com código QR. */
    public function bilhete(): void
    {
        $u = $this->exigirPerfil('PARTICIPANTE');
        $i = (new Inscricao())->doParticipantePorId($this->inteiro('id') ?? 0, (int) $u['id_utilizador']);
        if (!$i) {
            App::erro(404);
        }
        if ($i['estado'] !== 'confirmada' || !$i['codigo_qr'] || $i['revogado_em']) {
            flash('warning', t('bilhete.indisponivel'));
            redirecionar('participante/index');
        }
        $this->render('participante/bilhete', [
            'titulo'  => t('bilhete.titulo'),
            'i'       => $i,
            // o QR leva o endereço de validação: lido por qualquer câmara, abre a página do Staff
            'conteudoQr' => url_absoluta('staff/ler', ['c' => $i['codigo_qr']]),
            'scripts' => ['qrcode'],
        ]);
    }

    /** UC14 Cancelar inscrição — POST id. */
    public function cancelar(): void
    {
        $u = $this->exigirPerfil('PARTICIPANTE');
        if ($this->ePost()) {
            try {
                (new Inscricao())->cancelar($this->inteiro('id') ?? 0, (int) $u['id_utilizador']);
                flash('success', t('inscricao.cancelada_ok'));
            } catch (NegocioException $e) {
                flash('danger', $e->mensagem());
            }
        }
        redirecionar('participante/index');
    }
}
