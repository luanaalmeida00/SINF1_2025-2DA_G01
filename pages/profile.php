<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>O Meu Perfil – Queima das Fitas do Porto 2026</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
  
</head>
<body>

  <?php include '../includes/header.php'; ?>

  <div class="page-header">
    <div class="container">
      <p style="color:#6a0dad;font-size:0.78rem;text-transform:uppercase;letter-spacing:0.15em;margin-bottom:0.4rem">Conta · Queima das Fitas 2026</p>
      <h1>O Meu <span>Perfil</span></h1>
      <p class="mt-2">Gere as tuas informações pessoais, agenda e avaliações.</p>
    </div>
  </div>

  <!-- Tabs de navegação -->
  <div class="perfil-tabs">
    <div class="container d-flex gap-1">
      <button class="perfil-tab activo" onclick="mudarTab(this,'tab-perfil')">
        <i class="bi bi-person me-1"></i>Perfil
      </button>
      <button class="perfil-tab" onclick="mudarTab(this,'tab-agenda')">
        <i class="bi bi-calendar3 me-1"></i>A Minha Agenda
      </button>
      <button class="perfil-tab" onclick="mudarTab(this,'tab-avaliacoes')">
        <i class="bi bi-star me-1"></i>As Minhas Avaliações
      </button>
      <button class="perfil-tab" onclick="mudarTab(this,'tab-seguranca')">
        <i class="bi bi-shield-lock me-1"></i>Segurança
      </button>
    </div>
  </div>

  <section>
    <div class="container">

      <!-- ══════════════ TAB: PERFIL ══════════════ -->
      <div id="tab-perfil" class="tab-content activo">
        <div class="row g-4">

          <!-- Cartão de identidade -->
          <div class="col-lg-4">
            <div class="painel text-center">
              <div class="avatar-grande mx-auto mb-3">JS</div>
              <div class="fw-bold mb-1" style="font-size:1.05rem">João Silva</div>
              <div class="mb-2" style="font-size:0.8rem;color:#888">joao.silva@fe.up.pt</div>
              <span class="role-badge">Estudante</span>
              <hr style="border-color:#222;margin:1.2rem 0">
              <div class="row g-3">
                <div class="col-4 mini-stat"><div class="mini-num">7</div><div class="mini-lbl">Eventos</div></div>
                <div class="col-4 mini-stat"><div class="mini-num">4</div><div class="mini-lbl">Avaliações</div></div>
                <div class="col-4 mini-stat"><div class="mini-num">3</div><div class="mini-lbl">Barracas</div></div>
              </div>
              <hr style="border-color:#222;margin:1.2rem 0">
              <div style="font-size:0.75rem;color:#555"><i class="bi bi-calendar-check me-1"></i>Membro desde Março 2026</div>
            </div>
          </div>

          <!-- Formulário de edição -->
          <div class="col-lg-8">
            <div class="painel">
              <div class="painel-titulo">Informações Pessoais</div>
              <form onsubmit="guardarPerfil(event)">
                <div class="row g-3">
                  <div class="col-sm-6">
                    <div class="form-label-q">Nome próprio</div>
                    <input class="form-control-q" type="text" value="João" id="f-nome">
                  </div>
                  <div class="col-sm-6">
                    <div class="form-label-q">Apelido</div>
                    <input class="form-control-q" type="text" value="Silva" id="f-apelido">
                  </div>
                  <div class="col-sm-6">
                    <div class="form-label-q">E-mail institucional</div>
                    <input class="form-control-q" type="email" value="joao.silva@fe.up.pt" id="f-email">
                  </div>
                  <div class="col-sm-6">
                    <div class="form-label-q">Número de estudante</div>
                    <input class="form-control-q" type="text" value="up202300001" disabled>
                  </div>
                  <div class="col-12">
                    <div class="form-label-q">Faculdade</div>
                    <select class="form-control-q" id="f-fac">
                      <option selected>Faculdade de Engenharia (FEUP)</option>
                      <option>Faculdade de Belas Artes (FBAUP)</option>
                      <option>Faculdade de Medicina (FMUP)</option>
                      <option>Faculdade de Direito (FDUP)</option>
                      <option>Faculdade de Letras (FLUP)</option>
                      <option>Faculdade de Economia (FEP)</option>
                      <option>Faculdade de Ciências (FCUP)</option>
                      <option>Instituto Biomédico Abel Salazar (ICBAS)</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <div class="form-label-q">Curso</div>
                    <input class="form-control-q" type="text" value="Engenharia Informática e Computação" id="f-curso">
                  </div>
                  <div class="col-12">
                    <div class="form-label-q">Bio (opcional)</div>
                    <textarea class="form-control-q" rows="3" placeholder="Escreve algo sobre ti..." id="f-bio">Estudante de LEIC na FEUP, apaixonado por música e tecnologia.</textarea>
                  </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                  <button type="submit" class="btn-roxo"><i class="bi bi-check-lg me-1"></i>Guardar Alterações</button>
                  <button type="button" class="btn-outline" onclick="cancelarEdicao()">Cancelar</button>
                </div>
                <div id="msg-perfil" style="display:none;margin-top:0.75rem;font-size:0.8rem;color:#6a0dad">
                  <i class="bi bi-check-circle me-1"></i>Perfil actualizado com sucesso.
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- ══════════════ TAB: AGENDA ══════════════ -->
      <div id="tab-agenda" class="tab-content">

        <!-- Alerta 48h -->
        <div class="alerta-48h mb-4">
          <i class="bi bi-alarm me-2"></i><strong>Evento nas próximas 48 horas!</strong>
          O <strong>Concerto – Bruno Mars</strong> começa em menos de 48h · 6 Mai às 23h00 · Palco Principal.
        </div>

        <div class="row g-4">
          <div class="col-lg-8">
            <div class="painel">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="painel-titulo mb-0">Eventos Seleccionados</div>
                <a href="eventos.php" style="font-size:0.78rem;color:#6a0dad;text-decoration:none"><i class="bi bi-plus me-1"></i>Adicionar eventos</a>
              </div>
              <div class="d-flex flex-column gap-2" id="listaAgenda">

                <div class="agenda-item" data-id="1">
                  <div class="agenda-data"><div class="agenda-dia">03</div><div class="agenda-mes">Mai</div></div>
                  <div class="flex-grow-1">
                    <div class="agenda-nome">Serenata Monumental</div>
                    <div class="agenda-meta"><i class="bi bi-clock me-1"></i>22h00 · <i class="bi bi-geo-alt me-1"></i>Praça dos Leões</div>
                    <div class="mt-1"><span class="evento-tipo tipo-ceremonia">Cerimónia</span></div>
                  </div>
                  <button class="btn-perigo" onclick="removerAgenda(this,1)" title="Remover da agenda"><i class="bi bi-trash"></i></button>
                </div>

                <div class="agenda-item" data-id="2">
                  <div class="agenda-data"><div class="agenda-dia">05</div><div class="agenda-mes">Mai</div></div>
                  <div class="flex-grow-1">
                    <div class="agenda-nome">Noite Heavy Metal – Metallica</div>
                    <div class="agenda-meta"><i class="bi bi-clock me-1"></i>23h30 · <i class="bi bi-geo-alt me-1"></i>Palco Principal</div>
                    <div class="mt-1"><span class="evento-tipo tipo-concerto">Concerto</span></div>
                  </div>
                  <button class="btn-perigo" onclick="removerAgenda(this,2)" title="Remover da agenda"><i class="bi bi-trash"></i></button>
                </div>

                <div class="agenda-item" data-id="3">
                  <div class="agenda-data"><div class="agenda-dia">06</div><div class="agenda-mes">Mai</div></div>
                  <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2">
                      <div class="agenda-nome">Concerto – Bruno Mars</div>
                      <span class="agenda-alerta"><i class="bi bi-alarm me-1"></i>&lt; 48h</span>
                    </div>
                    <div class="agenda-meta"><i class="bi bi-clock me-1"></i>23h00 · <i class="bi bi-geo-alt me-1"></i>Palco Principal</div>
                    <div class="mt-1"><span class="evento-tipo tipo-concerto">Concerto</span></div>
                  </div>
                  <button class="btn-perigo" onclick="removerAgenda(this,3)" title="Remover da agenda"><i class="bi bi-trash"></i></button>
                </div>

                <div class="agenda-item" data-id="4">
                  <div class="agenda-data"><div class="agenda-dia">07</div><div class="agenda-mes">Mai</div></div>
                  <div class="flex-grow-1">
                    <div class="agenda-nome">Concerto – Billie Eilish</div>
                    <div class="agenda-meta"><i class="bi bi-clock me-1"></i>23h30 · <i class="bi bi-geo-alt me-1"></i>Palco Principal</div>
                    <div class="mt-1"><span class="evento-tipo tipo-concerto">Concerto</span></div>
                  </div>
                  <button class="btn-perigo" onclick="removerAgenda(this,4)" title="Remover da agenda"><i class="bi bi-trash"></i></button>
                </div>

                <div class="agenda-item" data-id="5">
                  <div class="agenda-data"><div class="agenda-dia">08</div><div class="agenda-mes">Mai</div></div>
                  <div class="flex-grow-1">
                    <div class="agenda-nome">Grande Queimada</div>
                    <div class="agenda-meta"><i class="bi bi-clock me-1"></i>21h00 · <i class="bi bi-geo-alt me-1"></i>Parque da Cidade</div>
                    <div class="mt-1"><span class="evento-tipo tipo-ceremonia">Cerimónia</span></div>
                  </div>
                  <button class="btn-perigo" onclick="removerAgenda(this,5)" title="Remover da agenda"><i class="bi bi-trash"></i></button>
                </div>

                <div class="agenda-item" data-id="6">
                  <div class="agenda-data"><div class="agenda-dia">08</div><div class="agenda-mes">Mai</div></div>
                  <div class="flex-grow-1">
                    <div class="agenda-nome">Concerto – The Weeknd</div>
                    <div class="agenda-meta"><i class="bi bi-clock me-1"></i>23h30 · <i class="bi bi-geo-alt me-1"></i>Palco Principal</div>
                    <div class="mt-1"><span class="evento-tipo tipo-concerto">Concerto</span></div>
                  </div>
                  <button class="btn-perigo" onclick="removerAgenda(this,6)" title="Remover da agenda"><i class="bi bi-trash"></i></button>
                </div>

                <div class="agenda-item" data-id="7">
                  <div class="agenda-data"><div class="agenda-dia">09</div><div class="agenda-mes">Mai</div></div>
                  <div class="flex-grow-1">
                    <div class="agenda-nome">Concerto de Encerramento – Linkin Park</div>
                    <div class="agenda-meta"><i class="bi bi-clock me-1"></i>00h30 · <i class="bi bi-geo-alt me-1"></i>Palco Principal</div>
                    <div class="mt-1"><span class="evento-tipo tipo-concerto">Concerto</span></div>
                  </div>
                  <button class="btn-perigo" onclick="removerAgenda(this,7)" title="Remover da agenda"><i class="bi bi-trash"></i></button>
                </div>

              </div>
              <div id="agendaVazia" class="text-center py-4" style="display:none">
                <i class="bi bi-calendar-x" style="font-size:2rem;color:#333"></i>
                <p class="mt-2" style="color:#555;font-size:0.85rem">A tua agenda está vazia. <a href="eventos.php" style="color:#6a0dad">Adiciona eventos!</a></p>
              </div>
            </div>
          </div>

          <!-- Mini-resumo da agenda -->
          <div class="col-lg-4">
            <div class="painel mb-3">
              <div class="painel-titulo">Resumo da Agenda</div>
              <div class="row g-3 text-center">
                <div class="col-6 mini-stat"><div class="mini-num" id="totalAgenda">7</div><div class="mini-lbl">Eventos</div></div>
                <div class="col-6 mini-stat"><div class="mini-num">3</div><div class="mini-lbl">Concertos</div></div>
                <div class="col-6 mini-stat"><div class="mini-num">2</div><div class="mini-lbl">Cerimónias</div></div>
                <div class="col-6 mini-stat"><div class="mini-num">1</div><div class="mini-lbl">Cultural</div></div>
              </div>
            </div>
            <div class="painel">
              <div class="painel-titulo">Próximo Evento</div>
              <div style="font-size:0.88rem;font-weight:bold;margin-bottom:0.25rem">Concerto – Bruno Mars</div>
              <div style="font-size:0.75rem;color:#888"><i class="bi bi-calendar3 me-1"></i>6 Mai às 23h00</div>
              <div style="font-size:0.75rem;color:#888"><i class="bi bi-geo-alt me-1"></i>Palco Principal</div>
              <a href="evento.php?id=12" style="font-size:0.78rem;color:#6a0dad;text-decoration:none;display:inline-block;margin-top:0.6rem">Ver detalhes →</a>
            </div>
          </div>
        </div>
      </div>

      <!-- ══════════════ TAB: AVALIAÇÕES ══════════════ -->
      <div id="tab-avaliacoes" class="tab-content">
        <div class="row g-4">

          <!-- Avaliações feitas -->
          <div class="col-lg-7">
            <div class="painel">
              <div class="painel-titulo">As Minhas Avaliações</div>
              <div class="d-flex flex-column gap-3">

                <div class="rating-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="rating-nome">Noite Heavy Metal – Metallica</div>
                      <div class="rating-tipo"><span class="evento-tipo tipo-concerto">Concerto</span> · 5 Mai 2026</div>
                    </div>
                    <div class="d-flex gap-1">
                      <i class="bi bi-star-fill star-fill"></i><i class="bi bi-star-fill star-fill"></i>
                      <i class="bi bi-star-fill star-fill"></i><i class="bi bi-star-fill star-fill"></i>
                      <i class="bi bi-star-fill star-fill"></i>
                    </div>
                  </div>
                  <div class="rating-comentario">Simplesmente incrível! O melhor concerto a que já fui.</div>
                  <div class="d-flex gap-2 mt-2">
                    <button class="btn-outline" style="font-size:0.72rem;padding:0.2rem 0.6rem" onclick="editarAvaliacao(this)"><i class="bi bi-pencil me-1"></i>Editar</button>
                    <button class="btn-perigo" onclick="apagarAvaliacao(this)"><i class="bi bi-trash me-1"></i>Apagar</button>
                  </div>
                </div>

                <div class="rating-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="rating-nome">Grande Queimada</div>
                      <div class="rating-tipo"><span class="evento-tipo tipo-ceremonia">Cerimónia</span> · 8 Mai 2026</div>
                    </div>
                    <div class="d-flex gap-1">
                      <i class="bi bi-star-fill star-fill"></i><i class="bi bi-star-fill star-fill"></i>
                      <i class="bi bi-star-fill star-fill"></i><i class="bi bi-star-fill star-fill"></i>
                      <i class="bi bi-star star-empty"></i>
                    </div>
                  </div>
                  <div class="rating-comentario">Experiência única, muito emotiva para todos os finalistas.</div>
                  <div class="d-flex gap-2 mt-2">
                    <button class="btn-outline" style="font-size:0.72rem;padding:0.2rem 0.6rem" onclick="editarAvaliacao(this)"><i class="bi bi-pencil me-1"></i>Editar</button>
                    <button class="btn-perigo" onclick="apagarAvaliacao(this)"><i class="bi bi-trash me-1"></i>Apagar</button>
                  </div>
                </div>

                <div class="rating-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="rating-nome">Barraca da Engenharia (FEUP)</div>
                      <div class="rating-tipo"><span class="evento-tipo tipo-cultural">Barraca</span> · visitada em 5 Mai 2026</div>
                    </div>
                    <div class="d-flex gap-1">
                      <i class="bi bi-star-fill star-fill"></i><i class="bi bi-star-fill star-fill"></i>
                      <i class="bi bi-star-fill star-fill"></i><i class="bi bi-star-fill star-fill"></i>
                      <i class="bi bi-star-half star-fill"></i>
                    </div>
                  </div>
                  <div class="rating-comentario">Óptimo ambiente, bebidas acessíveis e boa música!</div>
                  <div class="d-flex gap-2 mt-2">
                    <button class="btn-outline" style="font-size:0.72rem;padding:0.2rem 0.6rem" onclick="editarAvaliacao(this)"><i class="bi bi-pencil me-1"></i>Editar</button>
                    <button class="btn-perigo" onclick="apagarAvaliacao(this)"><i class="bi bi-trash me-1"></i>Apagar</button>
                  </div>
                </div>

                <div class="rating-item">
                  <div class="d-flex justify-content-between align-items-start">
                    <div>
                      <div class="rating-nome">Serenata Monumental</div>
                      <div class="rating-tipo"><span class="evento-tipo tipo-ceremonia">Cerimónia</span> · 3 Mai 2026</div>
                    </div>
                    <div class="d-flex gap-1">
                      <i class="bi bi-star-fill star-fill"></i><i class="bi bi-star-fill star-fill"></i>
                      <i class="bi bi-star-fill star-fill"></i><i class="bi bi-star-fill star-fill"></i>
                      <i class="bi bi-star-fill star-fill"></i>
                    </div>
                  </div>
                  <div class="rating-comentario">Arrepiante. A tradição académica a preservar para sempre.</div>
                  <div class="d-flex gap-2 mt-2">
                    <button class="btn-outline" style="font-size:0.72rem;padding:0.2rem 0.6rem" onclick="editarAvaliacao(this)"><i class="bi bi-pencil me-1"></i>Editar</button>
                    <button class="btn-perigo" onclick="apagarAvaliacao(this)"><i class="bi bi-trash me-1"></i>Apagar</button>
                  </div>
                </div>

              </div>
            </div>
          </div>

          <!-- Nova avaliação + estatísticas -->
          <div class="col-lg-5">
            <div class="painel mb-3">
              <div class="painel-titulo">Nova Avaliação</div>
              <form onsubmit="submeterAvaliacao(event)">
                <div class="mb-3">
                  <div class="form-label-q">Tipo</div>
                  <select class="form-control-q" id="av-tipo" onchange="carregarItens()">
                    <option value="evento">Evento</option>
                    <option value="barraca">Barraca</option>
                  </select>
                </div>
                <div class="mb-3">
                  <div class="form-label-q">Seleccionar</div>
                  <select class="form-control-q" id="av-item">
                    <option>Serenata Monumental</option>
                    <option>Cortejo Académico</option>
                    <option>Concerto – Billie Eilish</option>
                    <option>Concerto – The Weeknd</option>
                    <option>Grande Queimada</option>
                    <option>Cerimónia de Encerramento</option>
                  </select>
                </div>
                <div class="mb-3">
                  <div class="form-label-q">Classificação</div>
                  <div class="star-input" id="starInput" onclick="seleccionarEstrelas(event)">
                    <i class="bi bi-star" data-v="1"></i>
                    <i class="bi bi-star" data-v="2"></i>
                    <i class="bi bi-star" data-v="3"></i>
                    <i class="bi bi-star" data-v="4"></i>
                    <i class="bi bi-star" data-v="5"></i>
                  </div>
                  <input type="hidden" id="av-estrelas" value="0">
                </div>
                <div class="mb-3">
                  <div class="form-label-q">Comentário (opcional)</div>
                  <textarea class="form-control-q" rows="3" id="av-comentario" placeholder="Partilha a tua experiência..."></textarea>
                </div>
                <button type="submit" class="btn-roxo w-100"><i class="bi bi-send me-1"></i>Publicar Avaliação</button>
                <div id="msg-av" style="display:none;margin-top:0.6rem;font-size:0.8rem;color:#6a0dad;text-align:center">
                  <i class="bi bi-check-circle me-1"></i>Avaliação publicada!
                </div>
              </form>
            </div>

            <div class="painel">
              <div class="painel-titulo">Estatísticas Pessoais</div>
              <div class="row g-3 text-center">
                <div class="col-6 mini-stat"><div class="mini-num">4</div><div class="mini-lbl">Avaliações</div></div>
                <div class="col-6 mini-stat"><div class="mini-num">4.6</div><div class="mini-lbl">Média Dada</div></div>
                <div class="col-6 mini-stat"><div class="mini-num">3</div><div class="mini-lbl">Eventos Avaliados</div></div>
                <div class="col-6 mini-stat"><div class="mini-num">1</div><div class="mini-lbl">Barracas Avaliadas</div></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ══════════════ TAB: SEGURANÇA ══════════════ -->
      <div id="tab-seguranca" class="tab-content">
        <div class="row g-4">
          <div class="col-lg-6">
            <div class="painel">
              <div class="painel-titulo">Alterar Palavra-passe</div>
              <form onsubmit="alterarPassword(event)">
                <div class="mb-3">
                  <div class="form-label-q">Palavra-passe actual</div>
                  <input class="form-control-q" type="password" id="pw-atual" placeholder="••••••••">
                </div>
                <div class="mb-3">
                  <div class="form-label-q">Nova palavra-passe</div>
                  <input class="form-control-q" type="password" id="pw-nova" placeholder="••••••••" oninput="verificarForca()">
                  <div id="forca-bar" style="height:3px;border-radius:2px;margin-top:6px;background:#222;transition:all 0.3s"></div>
                  <div id="forca-txt" style="font-size:0.7rem;color:#555;margin-top:3px"></div>
                </div>
                <div class="mb-4">
                  <div class="form-label-q">Confirmar nova palavra-passe</div>
                  <input class="form-control-q" type="password" id="pw-conf" placeholder="••••••••">
                </div>
                <button type="submit" class="btn-roxo"><i class="bi bi-shield-check me-1"></i>Actualizar Palavra-passe</button>
                <div id="msg-pw" style="display:none;margin-top:0.75rem;font-size:0.8rem"></div>
              </form>
            </div>
          </div>

          <div class="col-lg-6">

          </div>
        </div>
      </div>

    </div><!-- /container -->
  </section>

  <?php include '../includes/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    /* ── Tabs ── */
    function mudarTab(btn, id) {
      document.querySelectorAll('.perfil-tab').forEach(t => t.classList.remove('activo'));
      document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('activo'));
      btn.classList.add('activo');
      document.getElementById(id).classList.add('activo');
    }

    /* ── Guardar perfil ── */
    function guardarPerfil(e) {
      e.preventDefault();
      const msg = document.getElementById('msg-perfil');
      msg.style.display = 'block';
      setTimeout(() => msg.style.display = 'none', 3000);
    }
    function cancelarEdicao() {
      document.getElementById('f-nome').value = 'João';
      document.getElementById('f-apelido').value = 'Silva';
    }

    /* ── Agenda ── */
    function removerAgenda(btn, id) {
      const item = btn.closest('.agenda-item');
      item.style.opacity = '0'; item.style.transition = 'opacity 0.3s';
      setTimeout(() => {
        item.remove();
        const lista = document.getElementById('listaAgenda');
        const total = lista.querySelectorAll('.agenda-item').length;
        document.getElementById('totalAgenda').textContent = total;
        if (total === 0) document.getElementById('agendaVazia').style.display = 'block';
      }, 300);
    }

    /* ── Estrelas ── */
    let estrelasSeleccionadas = 0;
    function seleccionarEstrelas(e) {
      const star = e.target.closest('i');
      if (!star) return;
      estrelasSeleccionadas = parseInt(star.dataset.v);
      document.getElementById('av-estrelas').value = estrelasSeleccionadas;
      renderEstrelas();
    }
    document.getElementById('starInput').addEventListener('mouseover', e => {
      const star = e.target.closest('i');
      if (!star) return;
      const v = parseInt(star.dataset.v);
      document.querySelectorAll('#starInput i').forEach((s, i) => {
        s.className = i < v ? 'bi bi-star-fill' : 'bi bi-star';
        s.style.color = i < v ? '#6a0dad' : '#333';
      });
    });
    document.getElementById('starInput').addEventListener('mouseleave', renderEstrelas);
    function renderEstrelas() {
      document.querySelectorAll('#starInput i').forEach((s, i) => {
        s.className = i < estrelasSeleccionadas ? 'bi bi-star-fill' : 'bi bi-star';
        s.style.color = i < estrelasSeleccionadas ? '#6a0dad' : '#333';
      });
    }

    /* ── Submeter avaliação ── */
    function submeterAvaliacao(e) {
      e.preventDefault();
      if (estrelasSeleccionadas === 0) { alert('Por favor selecciona uma classificação.'); return; }
      const msg = document.getElementById('msg-av');
      msg.style.display = 'block';
      estrelasSeleccionadas = 0; renderEstrelas();
      document.getElementById('av-comentario').value = '';
      setTimeout(() => msg.style.display = 'none', 3000);
    }

    /* ── Avaliações ── */
    function apagarAvaliacao(btn) {
      if (!confirm('Tens a certeza que queres apagar esta avaliação?')) return;
      const item = btn.closest('.rating-item');
      item.style.opacity = '0'; item.style.transition = 'opacity 0.3s';
      setTimeout(() => item.remove(), 300);
    }
    function editarAvaliacao(btn) {
      alert('Funcionalidade de edição em desenvolvimento.');
    }

    /* ── Força da password ── */
    function verificarForca() {
      const pw = document.getElementById('pw-nova').value;
      const bar = document.getElementById('forca-bar');
      const txt = document.getElementById('forca-txt');
      let score = 0;
      if (pw.length >= 8) score++;
      if (/[A-Z]/.test(pw)) score++;
      if (/[0-9]/.test(pw)) score++;
      if (/[^A-Za-z0-9]/.test(pw)) score++;
      const cores = ['#c0392b','#e67e22','#f1c40f','#27ae60'];
      const labels = ['Fraca','Razoável','Boa','Forte'];
      bar.style.width = (score * 25) + '%';
      bar.style.background = cores[score - 1] || '#222';
      txt.textContent = pw.length ? labels[score - 1] || '' : '';
      txt.style.color = cores[score - 1] || '#555';
    }

    /* ── Alterar password ── */
    function alterarPassword(e) {
      e.preventDefault();
      const nova = document.getElementById('pw-nova').value;
      const conf = document.getElementById('pw-conf').value;
      const msg = document.getElementById('msg-pw');
      if (nova !== conf) {
        msg.textContent = '⚠ As palavras-passe não coincidem.';
        msg.style.color = '#c0392b';
      } else if (nova.length < 8) {
        msg.textContent = '⚠ A palavra-passe deve ter pelo menos 8 caracteres.';
        msg.style.color = '#e67e22';
      } else {
        msg.textContent = '✓ Palavra-passe actualizada com sucesso.';
        msg.style.color = '#6a0dad';
        setTimeout(() => msg.style.display = 'none', 3000);
      }
      msg.style.display = 'block';
    }


  </script>
</body>
</html>