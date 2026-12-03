<?php $pageTitle = 'Financeiro'; $currentPage = 'finance'; ?>
<?php ob_start(); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
    <div>
        <h5 class="mb-0"><i class="bi bi-cash-coin"></i> Financeiro</h5>
        <small class="text-muted">Um resumo simples do seu caixa: o que entra, o que sai e quanto sobra.</small>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span id="lastSyncLabel" class="small text-muted">Carregando…</span>
        <button id="btnSync" class="btn btn-sm btn-dark">
            <i class="bi bi-arrow-repeat"></i> Atualizar
        </button>
    </div>
</div>

<?php
    $companies = $companies ?? [];
    $tokens = $tokens ?? [];
    $currentCompany = $currentCompany ?? 'completo';
?>

<!-- Seletor de EMPRESA (3 visões) -->
<ul class="nav nav-pills mb-3 gap-1" id="companyTabs">
    <li class="nav-item">
        <button class="nav-link company-tab <?= $currentCompany === 'completo' ? 'active' : '' ?>" data-company="completo">
            <i class="bi bi-diagram-2"></i> Financeiro Completo
        </button>
    </li>
    <?php foreach ($companies as $key => $label): ?>
    <li class="nav-item">
        <button class="nav-link company-tab <?= $currentCompany === $key ? 'active' : '' ?>" data-company="<?= htmlspecialchars($key) ?>">
            <i class="bi bi-building"></i> <?= htmlspecialchars($label) ?>
            <?php if (empty($tokens[$key])): ?><span class="badge bg-warning text-dark ms-1" title="Sem token">!</span><?php endif; ?>
        </button>
    </li>
    <?php endforeach; ?>
</ul>

<!-- Configuração de token (apenas nas abas de empresa específica) -->
<div id="tokenConfig" class="card border-0 shadow-sm mb-3 d-none">
    <div class="card-body py-2">
        <form id="tokenForm">
            <label class="form-label small mb-1">Token da API Nibo — <span id="tokenCompanyLabel"></span></label>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <input type="text" id="tokenInput" class="form-control form-control-sm" style="flex:1 1 320px; min-width:220px;" placeholder="Cole aqui o ApiToken desta empresa (Nibo → Configurações → API)">
                <button type="submit" class="btn btn-sm btn-dark text-nowrap"><i class="bi bi-save"></i> Salvar token</button>
                <span id="tokenStatus" class="small"></span>
            </div>
            <small class="text-muted d-block mt-1">Cada empresa usa seu próprio token. O token fica salvo no sistema.</small>
        </form>
    </div>
</div>

<!-- Aviso quando falta token -->
<div id="noTokenAlert" class="alert alert-warning d-none align-items-center gap-2">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div id="noTokenText">O token do Nibo desta empresa ainda não foi configurado.</div>
</div>

<div id="syncStatus" class="alert alert-info d-none" role="alert">
    <div class="d-flex align-items-center gap-2 mb-1">
        <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
        <span id="syncStatusText">Buscando seus dados no Nibo…</span>
        <span class="ms-auto small text-muted" id="syncCounts"></span>
    </div>
    <div class="progress" style="height:8px;">
        <div id="syncProgress" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width:0%"></div>
    </div>
    <div class="small text-muted mt-1">Pode continuar navegando — a busca segue em segundo plano.</div>
</div>
<div id="syncError" class="alert alert-warning d-none" role="alert"></div>

<div id="emptyState" class="text-center py-5 d-none">
    <i class="bi bi-cloud-arrow-down display-4 text-muted"></i>
    <p class="mt-3 mb-1">Nenhum dado carregado ainda.</p>
    <p class="text-muted small">Clique em <strong>Atualizar</strong> para buscar as informações do Nibo.</p>
</div>

<div id="dashboard" class="d-none">

    <!-- BARRA ÚNICA DE FILTROS (vale para todas as abas) -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-2">
            <div class="row g-2 align-items-end">
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label small mb-1">Período</label>
                    <select id="filterPeriod" class="form-select form-select-sm">
                        <option value="today">Hoje</option>
                        <option value="7">Próximos 7 dias</option>
                        <option value="15">Próximos 15 dias</option>
                        <option value="20">Próximos 20 dias</option>
                        <option value="30">Próximos 30 dias</option>
                        <option value="60">Próximos 60 dias</option>
                        <option value="90">Próximos 90 dias</option>
                        <option value="this-month">Este mês</option>
                        <option value="this-year" selected>Este ano</option>
                        <option value="all">Tudo (desde dez/2025)</option>
                        <option value="custom">Datas personalizadas</option>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-xl-2 filter-custom-date d-none">
                    <label class="form-label small mb-1">De</label>
                    <input type="date" id="filterStart" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-3 col-xl-2 filter-custom-date d-none">
                    <label class="form-label small mb-1">Até</label>
                    <input type="date" id="filterEnd" class="form-control form-control-sm">
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label small mb-1">Fornecedor / Cliente</label>
                    <input id="filterContactInput" class="form-control form-control-sm" list="contactList" placeholder="Todos — digite para buscar" autocomplete="off">
                    <datalist id="contactList"></datalist>
                    <input type="hidden" id="filterContact" value="">
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label small mb-1">Centro de custo</label>
                    <input id="filterCostCenterInput" class="form-control form-control-sm" list="costCenterList" placeholder="Todos — digite para buscar" autocomplete="off">
                    <datalist id="costCenterList"></datalist>
                    <input type="hidden" id="filterCostCenter" value="">
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label small mb-1">Categoria</label>
                    <input id="filterCategoryInput" class="form-control form-control-sm" list="categoryList" placeholder="Todas — digite para buscar" autocomplete="off">
                    <datalist id="categoryList"></datalist>
                    <input type="hidden" id="filterCategory" value="">
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label small mb-1">Situação</label>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary w-100 dropdown-toggle text-start d-flex justify-content-between align-items-center" type="button" id="statusDropdownBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <span id="statusDropdownLabel">Todas</span>
                        </button>
                        <div class="dropdown-menu p-2" style="min-width:220px;">
                            <label class="dropdown-item px-2 py-1 d-flex align-items-center gap-2" style="cursor:pointer;">
                                <input class="form-check-input m-0 status-opt" type="checkbox" value="open"> Em aberto
                            </label>
                            <label class="dropdown-item px-2 py-1 d-flex align-items-center gap-2" style="cursor:pointer;">
                                <input class="form-check-input m-0 status-opt" type="checkbox" value="overdue"> Vencidas
                            </label>
                            <label class="dropdown-item px-2 py-1 d-flex align-items-center gap-2" style="cursor:pointer;">
                                <input class="form-check-input m-0 status-opt" type="checkbox" value="paid"> Já pagas/recebidas
                            </label>
                            <div class="dropdown-divider"></div>
                            <label class="dropdown-item px-2 py-1 d-flex align-items-center gap-2" style="cursor:pointer; color:#6f42c1;">
                                <input class="form-check-input m-0 status-opt" type="checkbox" value="postponed"> <i class="bi bi-arrow-repeat"></i> Só postergadas
                            </label>
                            <div class="dropdown-divider"></div>
                            <button type="button" class="btn btn-sm btn-link p-0 px-2" id="statusClearOpts">Limpar seleção</button>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-xl-2 d-flex align-items-end">
                    <button id="btnClearFilters" class="btn btn-sm btn-outline-secondary w-100"><i class="bi bi-x-lg"></i> Limpar filtros</button>
                </div>
            </div>
            <div class="small text-muted mt-2" id="periodRangeLabel"></div>
        </div>
    </div>

    <!-- Cards grandes: a pergunta que todo mundo faz -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-1 text-primary">
                        <i class="bi bi-wallet2 fs-5"></i>
                        <span class="small text-uppercase fw-semibold" style="letter-spacing:.5px;">Tenho hoje</span>
                        <button type="button" id="btnEditSaldo" class="btn btn-sm btn-link text-primary p-0 ms-auto" title="Editar saldo (o Nibo mostra com até 24h de atraso)" onclick="saldoAbrirEdicao()"><i class="bi bi-pencil-fill"></i></button>
                    </div>
                    <div class="fs-3 fw-bold text-primary" id="cardBalance">—</div>
                    <div class="small text-muted" id="cardBalanceNote">Saldo somado das contas</div>
                    <div id="saldoEditor" class="d-none mt-2 border-top pt-2"></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm bg-success-subtle">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-1 text-success">
                        <i class="bi bi-arrow-down-circle fs-5"></i>
                        <span class="small text-uppercase fw-semibold" style="letter-spacing:.5px;">Vou receber</span>
                    </div>
                    <div class="fs-3 fw-bold text-success" id="cardReceive">—</div>
                    <div class="small text-muted"><span id="cardReceiveCount">0</span> contas no período</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm bg-danger-subtle">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-1 text-danger">
                        <i class="bi bi-arrow-up-circle fs-5"></i>
                        <span class="small text-uppercase fw-semibold" style="letter-spacing:.5px;">Tenho que pagar</span>
                    </div>
                    <div class="fs-3 fw-bold text-danger" id="cardPay">—</div>
                    <div class="small text-muted"><span id="cardPayCount">0</span> contas no período</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card h-100 border-0 shadow-sm" id="cardLeftWrap">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2 mb-1" id="cardLeftHead">
                        <i class="bi bi-piggy-bank fs-5"></i>
                        <span class="small text-uppercase fw-semibold" style="letter-spacing:.5px;">Vai sobrar</span>
                    </div>
                    <div class="fs-3 fw-bold" id="cardLeft">—</div>
                    <div class="small text-muted">Tenho + recebo − pago</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alerta de saldo negativo -->
    <div id="negativeAlert" class="alert alert-danger d-none align-items-center gap-2">
        <i class="bi bi-exclamation-octagon-fill fs-5"></i>
        <div>Atenção: no período escolhido as saídas superam o que você tem mais o que vai receber. <strong id="negativeGap"></strong></div>
    </div>


    <!-- Abas -->
    <ul class="nav nav-tabs mb-3" id="financeTabs" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-resumo" type="button"><i class="bi bi-grid-1x2"></i> Resumo</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-semanal" data-period="7" type="button"><i class="bi bi-calendar-week"></i> Semanal</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-mensal" data-period="30" type="button"><i class="bi bi-calendar-month"></i> Mensal</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-anual" data-period="this-year" type="button"><i class="bi bi-calendar3"></i> Anual</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-contas" type="button"><i class="bi bi-list-columns-reverse"></i> Contas a Pagar e Receber</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-detalhe" type="button"><i class="bi bi-table"></i> Detalhado</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-diag" type="button"><i class="bi bi-bug"></i> Diagnóstico</button></li>
        <li class="nav-item ms-auto" role="presentation"><button class="nav-link text-primary" type="button" id="btnContabilidade" onclick="contabilidadeAbrir()"><i class="bi bi-clipboard-data"></i> Resumo contabilidade</button></li>
    </ul>

    <div class="tab-content">

        <!-- ═══ RESUMO ═══ -->
        <div class="tab-pane fade show active" id="tab-resumo" role="tabpanel">

            <!-- VENCIDAS: independe do filtro de tempo; só sai quando for paga -->
            <div class="card border-0 shadow-sm mb-3" style="border-left:4px solid #fd7e14 !important;">
                <div class="card-header d-flex flex-wrap align-items-center gap-2" style="background-color:#fff3e6;">
                    <div>
                        <span class="fw-semibold" style="color:#c05600;">
                            <i class="bi bi-exclamation-triangle-fill"></i> Contas vencidas (a pagar)
                            <span class="badge bg-secondary ms-1" id="overdueCount">0</span>
                        </span>
                        <div class="small text-muted">Ignora o filtro de tempo — só some quando for paga ou excluída da origem.</div>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <input type="search" id="searchOverdue" class="form-control form-control-sm" placeholder="Filtrar por nome…" style="max-width:200px;">
                        <span class="badge text-white" id="overdueTotal" style="background-color:#fd7e14;">R$ 0,00</span>
                    </div>
                </div>
                <div class="table-responsive" style="max-height:280px;">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light" style="position:sticky;top:0;">
                            <tr class="text-uppercase text-muted" style="font-size:.68rem; letter-spacing:.3px;">
                                <th class="text-nowrap" title="Data de vencimento cadastrada no Nibo. Nunca é alterada.">Vencimento original</th>
                                <th class="text-nowrap" title="Primeira previsão de pagamento registrada">Previsão inicial</th>
                                <th class="text-nowrap" title="Data em que o pagamento deve acontecer. Usada em todos os cálculos. Clique na linha para alterar.">Data prevista de pagamento</th>
                                <th class="text-nowrap">Dias venc.</th>
                                <th>Quem</th><th>Descrição</th><th>Centro de custo</th><th>Categoria</th><th class="text-end">Quanto</th><th>Aprovação</th>
                            </tr>
                        </thead>
                        <tbody id="overdueList"><tr><td colspan="10" class="text-center text-muted py-3">—</td></tr></tbody>
                    </table>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-danger"><i class="bi bi-arrow-up-circle"></i> Contas a pagar no período</span>
                            <span class="badge bg-danger" id="payListTotal">R$ 0,00</span>
                        </div>
                        <div class="table-responsive" style="max-height:420px;">
                            <table class="table table-sm table-hover mb-0 align-middle">
                                <thead class="table-light" style="position:sticky;top:0;">
                                    <tr><th class="text-nowrap" title="Data de vencimento cadastrada no Nibo. Nunca é alterada.">Vencimento original</th><th class="text-nowrap" title="Data em que o pagamento deve acontecer. Usada em todos os cálculos. Clique na linha para alterar.">Data prevista de pagamento</th><th>Quem</th><th>Obra / Centro de custo</th><th>Categoria</th><th class="text-end">Quanto</th><th>Situação</th><th>Aprovação</th></tr>
                                </thead>
                                <tbody id="payList"><tr><td colspan="8" class="text-center text-muted py-3">—</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-success"><i class="bi bi-arrow-down-circle"></i> Contas a receber no período</span>
                            <span class="badge bg-success" id="recListTotal">R$ 0,00</span>
                        </div>
                        <div class="table-responsive" style="max-height:420px;">
                            <table class="table table-sm table-hover mb-0 align-middle">
                                <thead class="table-light" style="position:sticky;top:0;">
                                    <tr><th class="text-nowrap" title="Data de vencimento cadastrada no Nibo. Nunca é alterada.">Vencimento original</th><th class="text-nowrap" title="Data em que o pagamento deve acontecer. Usada em todos os cálculos. Clique na linha para alterar.">Data prevista de pagamento</th><th>Quem</th><th>Obra / Centro de custo</th><th>Categoria</th><th class="text-end">Quanto</th><th>Situação</th><th>Aprovação</th></tr>
                                </thead>
                                <tbody id="recList"><tr><td colspan="8" class="text-center text-muted py-3">—</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white"><i class="bi bi-bar-chart"></i> Entradas e saídas ao longo do período</div>
                <div class="card-body"><canvas id="chartInOut" height="90"></canvas></div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-semibold"><i class="bi bi-trophy"></i> Para quem você mais paga</div>
                        <ul class="list-group list-group-flush" id="topSuppliers"></ul>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-semibold"><i class="bi bi-trophy"></i> De quem você mais recebe</div>
                        <ul class="list-group list-group-flush" id="topCustomers"></ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══ SEMANAL ═══ -->
        <div class="tab-pane fade" id="tab-semanal" role="tabpanel">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white"><i class="bi bi-bar-chart"></i> Entradas x Saídas por semana (próximas 12 semanas)</div>
                <div class="card-body"><canvas id="chartWeekly" height="90"></canvas></div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-sm mb-0 align-middle">
                        <thead class="table-light"><tr><th>Semana</th><th class="text-end text-success">Entradas</th><th class="text-end text-danger">Saídas</th><th class="text-end">Saldo do período</th></tr></thead>
                        <tbody id="tblWeekly"><tr><td colspan="4" class="text-center text-muted py-3">—</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══ MENSAL ═══ -->
        <div class="tab-pane fade" id="tab-mensal" role="tabpanel">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white"><i class="bi bi-bar-chart"></i> Entradas x Saídas por mês (próximos 12 meses)</div>
                <div class="card-body"><canvas id="chartMonthly" height="90"></canvas></div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-sm mb-0 align-middle">
                        <thead class="table-light"><tr><th>Mês</th><th class="text-end text-success">Entradas</th><th class="text-end text-danger">Saídas</th><th class="text-end">Saldo do período</th></tr></thead>
                        <tbody id="tblMonthly"><tr><td colspan="4" class="text-center text-muted py-3">—</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══ ANUAL ═══ -->
        <div class="tab-pane fade" id="tab-anual" role="tabpanel">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white"><i class="bi bi-bar-chart"></i> Entradas x Saídas por ano</div>
                <div class="card-body"><canvas id="chartYearly" height="90"></canvas></div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-sm mb-0 align-middle">
                        <thead class="table-light"><tr><th>Ano</th><th class="text-end text-success">Entradas</th><th class="text-end text-danger">Saídas</th><th class="text-end">Saldo do período</th></tr></thead>
                        <tbody id="tblYearly"><tr><td colspan="4" class="text-center text-muted py-3">—</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══ CONTAS A PAGAR E RECEBER ═══ -->
        <div class="tab-pane fade" id="tab-contas" role="tabpanel">

            <!-- Cards de totais -->
            <div class="row g-3 mb-3">
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-danger">
                        <div class="card-body">
                            <div class="small text-uppercase text-danger fw-semibold" style="letter-spacing:.5px;">A pagar</div>
                            <div class="fs-4 fw-bold text-danger" id="ctaPayTotal">—</div>
                            <div class="small text-muted"><span id="ctaPayCount">0</span> contas</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-success">
                        <div class="card-body">
                            <div class="small text-uppercase text-success fw-semibold" style="letter-spacing:.5px;">A receber</div>
                            <div class="fs-4 fw-bold text-success" id="ctaRecTotal">—</div>
                            <div class="small text-muted"><span id="ctaRecCount">0</span> contas</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 border-start border-4" style="border-color:#fd7e14 !important;">
                        <div class="card-body">
                            <div class="small text-uppercase fw-semibold" style="letter-spacing:.5px; color:#c05600;">Vencidas (a pagar)</div>
                            <div class="fs-4 fw-bold" id="ctaOverdueTotal" style="color:#fd7e14;">—</div>
                            <div class="small text-muted"><span id="ctaOverdueCount">0</span> contas</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-primary">
                        <div class="card-body">
                            <div class="small text-uppercase text-primary fw-semibold" style="letter-spacing:.5px;">Diferença (recebe − paga)</div>
                            <div class="fs-4 fw-bold" id="ctaDiff">—</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumos por centro de custo, categoria e fornecedor/cliente -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-semibold"><i class="bi bi-diagram-3"></i> Total por centro de custo</div>
                        <div class="table-responsive" style="max-height:320px;">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light" style="position:sticky;top:0;"><tr><th>Centro de custo</th><th class="text-end text-success">Recebe</th><th class="text-end text-danger">Paga</th></tr></thead>
                                <tbody id="byCostCenter"><tr><td colspan="3" class="text-center text-muted py-3">—</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-semibold"><i class="bi bi-tags"></i> Total por categoria</div>
                        <div class="table-responsive" style="max-height:320px;">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light" style="position:sticky;top:0;"><tr><th>Categoria</th><th class="text-end text-success">Recebe</th><th class="text-end text-danger">Paga</th></tr></thead>
                                <tbody id="byCategory"><tr><td colspan="3" class="text-center text-muted py-3">—</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white fw-semibold"><i class="bi bi-people"></i> Total por fornecedor / cliente</div>
                        <div class="table-responsive" style="max-height:320px;">
                            <table class="table table-sm mb-0 align-middle">
                                <thead class="table-light" style="position:sticky;top:0;"><tr><th>Fornecedor / Cliente</th><th class="text-end text-success">Recebe</th><th class="text-end text-danger">Paga</th></tr></thead>
                                <tbody id="byContact"><tr><td colspan="3" class="text-center text-muted py-3">—</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Listagem completa: A PAGAR -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-semibold text-danger"><i class="bi bi-arrow-up-circle"></i> Contas a Pagar (detalhado)</span>
                    <div class="d-flex align-items-center gap-2">
                        <input type="search" id="searchPay" class="form-control form-control-sm" placeholder="Buscar nesta lista…" style="max-width:220px;">
                        <span class="badge bg-danger" id="ctaPayListTotal">R$ 0,00</span>
                    </div>
                </div>
                <div class="table-responsive" style="max-height:500px;">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light" style="position:sticky;top:0;">
                            <tr><th class="text-nowrap" title="Data de vencimento cadastrada no Nibo. Nunca é alterada.">Vencimento original</th><th class="text-nowrap" title="Data em que o pagamento deve acontecer. Usada em todos os cálculos. Clique na linha para alterar.">Data prevista de pagamento</th><th>Fornecedor</th><th>Descrição</th><th>Obra / Centro de custo</th><th>Categoria</th><th class="text-end">Valor</th><th>Situação</th><th>Aprovação</th></tr>
                        </thead>
                        <tbody id="fullPayList"><tr><td colspan="9" class="text-center text-muted py-3">—</td></tr></tbody>
                    </table>
                </div>
            </div>

            <!-- Listagem completa: A RECEBER -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-semibold text-success"><i class="bi bi-arrow-down-circle"></i> Contas a Receber (detalhado)</span>
                    <div class="d-flex align-items-center gap-2">
                        <input type="search" id="searchRec" class="form-control form-control-sm" placeholder="Buscar nesta lista…" style="max-width:220px;">
                        <span class="badge bg-success" id="ctaRecListTotal">R$ 0,00</span>
                    </div>
                </div>
                <div class="table-responsive" style="max-height:500px;">
                    <table class="table table-sm table-hover mb-0 align-middle">
                        <thead class="table-light" style="position:sticky;top:0;">
                            <tr><th class="text-nowrap" title="Data de vencimento cadastrada no Nibo. Nunca é alterada.">Vencimento original</th><th class="text-nowrap" title="Data em que o pagamento deve acontecer. Usada em todos os cálculos. Clique na linha para alterar.">Data prevista de pagamento</th><th>Cliente</th><th>Descrição</th><th>Obra / Centro de custo</th><th>Categoria</th><th class="text-end">Valor</th><th>Situação</th><th>Aprovação</th></tr>
                        </thead>
                        <tbody id="fullRecList"><tr><td colspan="9" class="text-center text-muted py-3">—</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══ DETALHADO (matriz) ═══ -->
        <div class="tab-pane fade" id="tab-detalhe" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><i class="bi bi-table"></i> Previsão de fluxo de caixa por período</span>
                    <select id="flowGrouping" class="form-select form-select-sm" style="width:auto;">
                        <option value="day" selected>Por dia</option>
                        <option value="week">Por semana</option>
                        <option value="month">Por mês</option>
                    </select>
                </div>
                <div class="table-responsive" style="max-height:65vh;">
                    <table class="table table-sm table-bordered mb-0 finance-flow" style="font-size:.8rem; white-space:nowrap;">
                        <thead id="flowHead"></thead>
                        <tbody id="flowBody"></tbody>
                    </table>
                </div>
                <div class="card-footer bg-white small text-muted">
                    O <strong>saldo final</strong> de cada período vira o saldo inicial do próximo. Entradas somam, saídas reduzem.
                </div>
            </div>
        </div>

        <!-- ═══ DIAGNÓSTICO (logs de erro) ═══ -->
        <div class="tab-pane fade" id="tab-diag" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span><i class="bi bi-bug"></i> Log da sincronização (diagnóstico)</span>
                    <div class="d-flex gap-2">
                        <button id="btnReloadLogs" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i> Recarregar</button>
                        <button id="btnCopyLogs" class="btn btn-sm btn-outline-primary"><i class="bi bi-clipboard"></i> Copiar</button>
                        <button id="btnClearLogs" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Limpar</button>
                    </div>
                </div>
                <div class="card-body">
                    <p class="small text-muted">Se a atualização falhar, este log mostra em qual etapa e endpoint ocorreu o erro (mestres, saldo, contas a pagar/receber), com a mensagem retornada pela API do Nibo.</p>
                    <textarea id="logBox" class="form-control font-monospace" rows="18" readonly style="font-size:.75rem; white-space:pre;"></textarea>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal "expandir bloco" (mostra o conteúdo completo de um card) -->
<div class="modal fade" id="expandModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-lg-down modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="expandTitle"><i class="bi bi-search"></i> Detalhes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body" id="expandBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Tooltip financeiro (posicionado por JS) -->
<div class="fin-tip" id="finTip"></div>

<!-- Modal de detalhamento (lançamentos que compõem o ponto do gráfico) -->
<div class="modal fade" id="drillModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="drillTitle"><i class="bi bi-list-ul"></i> Detalhamento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div id="drillHistory" class="d-none"></div>
                <div class="d-flex flex-wrap gap-2 mb-2" id="drillSummary"></div>
                <div class="mb-2">
                    <input type="search" id="drillSearch" class="form-control form-control-sm" placeholder="Buscar por fornecedor/cliente, descrição, centro de custo…">
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead class="table-light" style="position:sticky;top:0;">
                            <tr>
                                <th class="text-nowrap" title="Data de vencimento cadastrada no Nibo. Nunca é alterada.">Vencimento original</th><th class="text-nowrap" title="Data em que o pagamento deve acontecer. Usada em todos os cálculos. Clique na linha para alterar.">Data prevista de pagamento</th><th>Tipo</th><th>Fornecedor / Cliente</th>
                                <th>Descrição do lançamento</th><th>Obra / Centro de custo</th><th>Categoria</th>
                                <th class="text-end">Valor</th><th>Situação</th><th>Aprovação</th>
                            </tr>
                        </thead>
                        <tbody id="drillBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <span class="small text-muted">Clique em outra barra do gráfico para ver outro período.</span>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: editar data prevista de pagamento / aprovação de um lançamento -->
<div class="modal fade" id="lancModal" tabindex="-1" aria-hidden="true" style="z-index:1065">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title mb-0" id="lancTitle">Lançamento</h5>
                    <div class="small text-muted" id="lancSub"></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-4">
                        <div class="border rounded p-2 h-100 bg-light">
                            <div class="small text-uppercase text-muted fw-semibold">Vencimento original</div>
                            <div class="fs-5 fw-bold" id="lancVenc">—</div>
                            <div class="small text-muted">Cadastrado no Nibo. Não é alterado.</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="border rounded p-2 h-100 bg-light">
                            <div class="small text-uppercase text-muted fw-semibold">Previsão no Nibo</div>
                            <div class="fs-5 fw-bold" id="lancPrevNibo">—</div>
                            <div class="small text-muted">Data prevista vinda do Nibo.</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="border border-primary rounded p-2 h-100" style="background:#eff6ff">
                            <div class="small text-uppercase text-primary fw-semibold">Data prevista de pagamento</div>
                            <input type="date" id="lancNovaData" class="form-control form-control-sm fw-bold mt-1">
                            <div class="small text-muted mt-1" id="lancDataInfo">Usada no saldo, fluxo e indicadores.</div>
                            <div class="small mt-1" id="lancDataAviso"></div>
                        </div>
                    </div>
                </div>
                <label class="form-label small mb-1" for="lancMotivo">Motivo / observação da alteração</label>
                <textarea id="lancMotivo" class="form-control form-control-sm mb-2" rows="2" placeholder="Ex.: pagamento postergado pelo fornecedor"></textarea>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <button class="btn btn-sm btn-primary" id="lancSalvar"><i class="bi bi-check2"></i> Salvar data prevista</button>
                    <button class="btn btn-sm btn-outline-secondary d-none" id="lancVoltarNibo"><i class="bi bi-arrow-counterclockwise"></i> Voltar à previsão do Nibo</button>
                    <span class="ms-auto" id="lancAprov"></span>
                </div>
                <div id="lancResultado" class="mb-2"></div>
                <div class="small text-muted mb-3"><i class="bi bi-shield-lock"></i> Alteração interna do painel: o Nibo não é modificado (integração somente leitura).</div>
                <table class="table table-sm mb-3"><tbody id="lancDados"></tbody></table>
                <h6 class="fw-semibold"><i class="bi bi-clock-history"></i> Histórico de alterações da data prevista</h6>
                <div id="lancHist" class="small text-muted">Carregando…</div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: histórico de postergações de um lançamento -->
<div class="modal fade" id="histModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clock-history text-primary"></i> Histórico de alterações</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="histBody"><div class="text-center text-muted py-4">Carregando…</div></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: resumo para a contabilidade -->
<div class="modal fade" id="contabModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clipboard-data text-primary"></i> Resumo para Contabilidade</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 align-items-end mb-3">
                    <div class="col-6 col-md-2"><label class="form-label small mb-1">De</label><input type="date" id="ctbDe" class="form-control form-control-sm"></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1">Até</label><input type="date" id="ctbAte" class="form-control form-control-sm"></div>
                    <div class="col-6 col-md-2"><label class="form-label small mb-1 d-block">&nbsp;</label>
                        <div class="form-check form-switch pt-1"><input class="form-check-input" type="checkbox" id="ctbSoNaoComun"><label class="form-check-label small" for="ctbSoNaoComun">Só não comunicados</label></div>
                    </div>
                    <div class="col-auto"><button class="btn btn-sm btn-primary" onclick="contabilidadeCarregar()"><i class="bi bi-search"></i> Buscar</button></div>
                </div>
                <div id="contabResultado"></div>
                <div class="d-none" id="contabTextoWrap">
                    <hr>
                    <label class="form-label small mb-1"><i class="bi bi-clipboard"></i> Texto copiável</label>
                    <textarea id="contabTexto" class="form-control font-monospace small" rows="14" readonly></textarea>
                </div>
            </div>
            <div class="modal-footer gap-2">
                <button class="btn btn-sm btn-success d-none" id="btnContabCopiar" onclick="contabilidadeCopiar()"><i class="bi bi-clipboard-check"></i> Copiar</button>
                <button class="btn btn-sm btn-warning d-none" id="btnContabMarcar" onclick="contabilidadeMarcar()"><i class="bi bi-check2-circle"></i> Marcar como comunicado</button>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<style>
.finance-flow th, .finance-flow td { text-align:right; }
.finance-flow th:first-child, .finance-flow td:first-child { text-align:left; position:sticky; left:0; background:#fff; z-index:2; min-width:230px; }
.finance-flow thead th { position:sticky; top:0; background:#f8f9fa; z-index:3; }
.finance-flow thead th:first-child { z-index:4; }
.finance-flow .row-label { font-weight:600; }
.finance-flow .sec-in td, .finance-flow .sec-in th { background:#0d6efd; color:#fff; }
.finance-flow .sec-out td, .finance-flow .sec-out th { background:#dc3545; color:#fff; }
.finance-flow .val-in { color:#198754; }
.finance-flow .val-out { color:#dc3545; }
.finance-flow .row-detail td:first-child { padding-left:1.25rem; font-weight:400; color:#444; }
.finance-flow .balance-row td { background:#fff3cd; font-weight:700; }
.finance-flow .zero { color:#bbb; }
/* Linhas com data postergada — fundo roxo claro (cobre o bg das células do Bootstrap) */
tr.row-postponed > td { background-color:#efe6fb !important; }
tr.row-postponed:hover > td { background-color:#e6d8f7 !important; }
/* Linhas aprovadas — fundo verde muito suave */
tr.row-approved > td { background-color:#f0fdf4 !important; }
tr.row-approved:hover > td { background-color:#dcfce7 !important; }
/* Override de data — badge azul */
.badge-override { background:#2563eb; color:#fff; font-size:10px; padding:2px 6px; border-radius:4px; cursor:pointer; }
/* Tooltip financeiro simples */
#flowBody [data-flow] { cursor:pointer; }
#flowBody [data-flow]:hover { outline:1px dashed #2563eb; outline-offset:-2px; }
.fin-tip { position:fixed; background:#1e293b; color:#f8fafc; font-size:12px; padding:8px 12px; border-radius:8px;
           max-width:360px; white-space:pre-wrap; line-height:1.5; z-index:9999; pointer-events:none;
           box-shadow:0 4px 20px rgba(0,0,0,.35); display:none; }
</style>

<script>
    window.FINANCE_TOKENS = <?= json_encode($tokens ?? [], JSON_UNESCAPED_UNICODE) ?>;
    window.FINANCE_COMPANIES = <?= json_encode($companies ?? [], JSON_UNESCAPED_UNICODE) ?>;
    window.FINANCE_COMPANY = <?= json_encode($currentCompany ?? 'completo') ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    'use strict';

    const el = (id) => document.getElementById(id);
    const charts = {};
    let state = { payables: [], receivables: [], accounts: [], totals: {}, filters: {} };
    let currentCompany = window.FINANCE_COMPANY || 'completo';
    const tokens = window.FINANCE_TOKENS || {};
    const companyLabels = window.FINANCE_COMPANIES || {};

    const WEEKDAYS = ['dom','seg','ter','qua','qui','sex','sáb'];
    const MONTHS = ['jan','fev','mar','abr','mai','jun','jul','ago','set','out','nov','dez'];

    function fmtMoney(v) { v = Number(v)||0; return v.toLocaleString('pt-BR', { minimumFractionDigits:2, maximumFractionDigits:2 }); }
    function fmtMoneyFull(v) { v = Number(v)||0; return v.toLocaleString('pt-BR', { style:'currency', currency:'BRL' }); }
    function parseDate(s) {
        if (!s) return null;
        // A API do Nibo envia datas em UTC (…T00:00:00Z). Para evitar que o
        // fuso do Brasil (UTC-3) jogue a data para o dia anterior, usamos
        // SEMPRE apenas a parte da data (YYYY-MM-DD) como meia-noite LOCAL.
        const str = String(s);
        const m = str.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (m) return new Date(+m[1], +m[2] - 1, +m[3]);
        const d = new Date(str);
        return isNaN(d.getTime()) ? null : d;
    }
    function toKey(d) { return d.toISOString().slice(0,10); }
    function esc(s) { return String(s==null?'':s).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c])); }
    function moneyCell(v) { return !v ? '<span class="zero">0,00</span>' : fmtMoney(v); }
    function statusBadge(st) {
        if (st === 'paid') return '<span class="badge bg-success">Liquidada</span>';
        if (st === 'overdue') return '<span class="badge bg-danger">Vencida</span>';
        return '<span class="badge bg-primary">Em aberto</span>';
    }
    function dateLabel(s) {
        const d = parseDate(s);
        if (!d) return '—';
        return d.toLocaleDateString('pt-BR', { day:'2-digit', month:'2-digit', year:'2-digit' }) + ' <span class="text-muted small">' + WEEKDAYS[d.getDay()] + '</span>';
    }

    // ── Janela de datas do período selecionado (barra única) ──────────
    function periodRange() {
        const today = new Date(); today.setHours(0,0,0,0);
        const val = el('filterPeriod').value;
        let start = new Date(today), end = new Date(today);
        if (val === 'all') {
            // Toda a base sincronizada
            return { start: new Date(2000,0,1), end: new Date(2100,0,1) };
        } else if (val === 'today') {
            // Apenas o dia de hoje
            return { start: new Date(today), end: new Date(today) };
        } else if (val === 'this-month') {
            start = new Date(today.getFullYear(), today.getMonth(), 1);
            end = new Date(today.getFullYear(), today.getMonth()+1, 0);
        } else if (val === 'this-year') {
            start = new Date(today.getFullYear(), 0, 1);
            end = new Date(today.getFullYear(), 11, 31);
        } else if (val === 'custom') {
            const s = parseDate(el('filterStart').value), e = parseDate(el('filterEnd').value);
            start = s || new Date(2000,0,1);
            end = e || new Date(2100,0,1);
        } else {
            end.setDate(end.getDate() + parseInt(val, 10));
        }
        return { start, end };
    }

    // ── Filtros (barra única) ─────────────────────────────────────────
    function getFilters() {
        const checked = Array.from(document.querySelectorAll('.status-opt:checked')).map(c => c.value);
        const postponed = checked.includes('postponed');
        const statuses = checked.filter(v => v !== 'postponed'); // open/overdue/paid
        return {
            costCenter: el('filterCostCenter').value,
            contact: el('filterContact').value,
            category: el('filterCategory').value,
            statuses: statuses,     // multiseleção de situação
            postponed: postponed,   // combinável
        };
    }
    // Atualiza o rótulo do dropdown de situação
    function updateStatusLabel() {
        const checked = Array.from(document.querySelectorAll('.status-opt:checked'));
        const labels = checked.map(c => c.parentElement.textContent.trim());
        el('statusDropdownLabel').textContent = labels.length ? labels.join(', ') : 'Todas';
    }
    // Mapas id→nome dos cadastros, para casar filtro por ID ou por nome
    let ccNameById = {}, contactNameById = {};
    function buildLookups() {
        ccNameById = {}; contactNameById = {};
        (state.filters.costcenters || []).forEach(c => { if (c.id) ccNameById[String(c.id)] = c.name; });
        (state.filters.contacts || []).forEach(c => { if (c.id) contactNameById[String(c.id)] = c.name; });
    }

    // Filtro ÚNICO: fornecedor/centro/situação + janela de datas do período.
    // Vale igualmente para TODAS as abas, evitando inconsistências.
    function matchesAll(x) {
        const f = getFilters();
        if (f.statuses.length && !f.statuses.includes(x.status)) return false;
        if (f.postponed && !x.date_changed) return false; // combina com a situação
        if (f.costCenter && !matchContact(x, f.costCenter, 'cost_center')) return false;
        if (f.contact && !matchContact(x, f.contact, 'contact')) return false;
        if (f.category && !matchContact(x, f.category, 'category')) return false;
        const { start, end } = periodRange();
        const d = payDate(x);   // período pela data prevista de pagamento (efetiva)
        if (!d) return false;
        return d >= start && d <= end;
    }
    function filteredPayables() { return state.payables.filter(matchesAll); }
    // Data efetiva do pagamento: data interna (painel) > previsão do Nibo > vencimento original.
    // O servidor já substitui forecast_date pela data interna quando ela existe.
    function payDateStr(x) { return x.forecast_override || x.forecast_date || x.due_date || ''; }
    function payDate(x) { return parseDate(payDateStr(x)); }
    function filteredReceivables() { return state.receivables.filter(matchesAll); }

    // Casa um lançamento com o valor do filtro (que pode ser um ID ou um nome)
    // kind: 'cost_center' | 'contact' | 'category'
    function matchContact(x, filterValue, kind) {
        if (filterValue === '__none__') return false; // texto digitado não bate com nada
        if (kind === 'cost_center') {
            return String(x.cost_center_id||'') === filterValue || (x.cost_center||'') === filterValue;
        }
        if (kind === 'category') {
            return String(x.category_id||'') === filterValue || (x.category||'') === filterValue;
        }
        return String(x.contact_id||'') === filterValue || (x.contact_name||'') === filterValue;
    }

    // Filtros SEM a janela de data (usado pelo quadro de Vencidas)
    function matchesFiltersNoDate(x) {
        const f = getFilters();
        if (f.postponed && !x.date_changed) return false;
        if (f.costCenter && !matchContact(x, f.costCenter, 'cost_center')) return false;
        if (f.contact && !matchContact(x, f.contact, 'contact')) return false;
        if (f.category && !matchContact(x, f.category, 'category')) return false;
        return true;
    }
    // Vencimento contábil: SEMPRE a data de vencimento (fixa, due_date).
    // A postergação altera apenas o "previsto para" (forecast_date).
    function accountingDate(x) {
        return parseDate(x.due_date);
    }
    // Contas a pagar vencidas e ainda NÃO pagas — independem do filtro de tempo.
    // "Vencida" é medido pela DATA DE VENCIMENTO (fixa).
    function overduePayables() {
        const today = new Date(); today.setHours(0,0,0,0);
        return state.payables.filter(x => {
            if (x.status === 'paid') return false;
            if (!matchesFiltersNoDate(x)) return false;
            const d = accountingDate(x);
            return d && d < today;
        });
    }
    // Aliases usados pelas abas (mesma fonte, filtro único)
    const allPayables = filteredPayables;
    const allReceivables = filteredReceivables;
    const sum = (arr) => arr.reduce((a,x) => a + (Number(x.value)||0), 0);

    // Popula os seletores a partir dos CADASTROS completos vindos da API
    // (todos os centros de custo e contatos), não apenas os que aparecem nos
    // lançamentos. Fallback: se a API não trouxe as listas, monta a partir dos
    // próprios lançamentos.
    function populateFilterOptions() {
        const fdata = state.filters || {};
        // União: começa com as listas da API e agrega TUDO que aparece nos
        // lançamentos carregados (garante lista completa de fornecedores/clientes).
        const cMap = {}, kMap = {}, catMap = {};
        (fdata.costcenters || []).forEach(c => { if (c && c.name) cMap[c.id || c.name] = c.name; });
        (fdata.contacts || []).forEach(c => { if (c && c.name) kMap[c.id || c.name] = c.name; });
        (fdata.categories || []).forEach(c => { if (c && c.name) catMap[c.id || c.name] = c.name; });

        [...state.payables, ...state.receivables].forEach(x => {
            if (x.cost_center && x.cost_center !== '—') cMap[x.cost_center_id || x.cost_center] = x.cost_center;
            const nm = (x.contact_name && x.contact_name !== '—') ? x.contact_name
                     : ((x.description && !x.contact_id) ? null : null);
            if (nm) kMap[x.contact_id || nm] = nm;
            if (x.category && x.category !== '—') catMap[x.category_id || x.category] = x.category;
        });

        const centers = Object.entries(cMap).map(([id,name]) => ({ id, name }))
            .sort((a,b) => a.name.localeCompare(b.name));
        const contacts = Object.entries(kMap).map(([id,name]) => ({ id, name }))
            .sort((a,b) => a.name.localeCompare(b.name));
        const categories = Object.entries(catMap).map(([id,name]) => ({ id, name }))
            .sort((a,b) => a.name.localeCompare(b.name));

        // Guarda as listas para casar nome→valor ao digitar
        contactOptions = contacts;
        costCenterOptions = centers;
        categoryOptions = categories;
        fillDatalist('contactList', contacts);
        fillDatalist('costCenterList', centers);
        fillDatalist('categoryList', categories);
    }
    // Mapas de opções {id,name} para os campos digitáveis
    let contactOptions = [], costCenterOptions = [], categoryOptions = [];
    // values = [{id, name}] — preenche o <datalist> com os NOMES
    function fillDatalist(datalistId, values) {
        const dl = el(datalistId);
        dl.innerHTML = values
            .filter(v => v && v.name)
            .map(v => '<option value="'+esc(v.name)+'"></option>').join('');
    }
    // Ao digitar/escolher no campo, resolve o nome para a chave (id ou nome)
    // e guarda no hidden correspondente. Vazio = Todos.
    function resolveTypedFilter(inputId, hiddenId, options) {
        const txt = (el(inputId).value || '').trim();
        if (!txt) { el(hiddenId).value = ''; return; }
        const low = txt.toLowerCase();
        // match exato primeiro; senão, primeiro que contém
        let opt = options.find(o => o.name.toLowerCase() === low)
               || options.find(o => o.name.toLowerCase().includes(low));
        el(hiddenId).value = opt ? (opt.id || opt.name) : '__none__'; // __none__ = nada encontrado
    }

    // ── Saldo editável ("Tenho hoje") ─────────────────────────────────
    // O Nibo mostra o saldo das contas com até 24h de atraso. O usuário pode informar o saldo atual;
    // ele substitui o do Nibo no card e no fluxo (aba Detalhe) até ser removido. Não altera o Nibo.
    let saldoInfo = {};
    function effectiveBalance() {
        const base = Number(state.totals.balance) || 0;
        if (currentCompany !== 'completo') {
            const m = saldoInfo[currentCompany] && saldoInfo[currentCompany].manual;
            return m ? Number(m.valor) : base;
        }
        let v = base;
        Object.keys(saldoInfo).forEach(k => { const i = saldoInfo[k]; if (i && i.manual) v += Number(i.manual.valor) - Number(i.nibo || 0); });
        return v;
    }
    function saldoEscopo() { return currentCompany === 'completo' ? Object.keys(saldoInfo) : [currentCompany]; }
    function renderSaldoNote() {
        const note = el('cardBalanceNote'); if (!note) return;
        const ajustes = saldoEscopo().map(k => ({ k, i: saldoInfo[k] })).filter(x => x.i && x.i.manual);
        if (!ajustes.length) { note.innerHTML = 'Saldo somado das contas'; return; }
        note.innerHTML = ajustes.map(x => {
            const em = new Date(String(x.i.manual.em).replace(' ', 'T')).toLocaleString('pt-BR', { day:'2-digit', month:'2-digit', hour:'2-digit', minute:'2-digit' });
            return '<div><i class="bi bi-pencil-fill"></i> ' + (currentCompany === 'completo' ? esc(x.i.label) + ': ' : 'Ajustado manualmente · ') + 'em ' + em + ' · Nibo: ' + fmtMoneyFull(x.i.nibo) + '</div>';
        }).join('');
    }
    async function saldoCarregar() {
        try {
            const r = await (await fetch('/admin/finance/saldo')).json();
            if (r.ok) { saldoInfo = r.companies || {}; if (!el('dashboard').classList.contains('d-none')) refresh(); }
        } catch (e) { /* mantém o saldo do Nibo */ }
    }
    function saldoAbrirEdicao() {
        const box = el('saldoEditor');
        if (!box.classList.contains('d-none')) { box.classList.add('d-none'); return; }
        const cs = saldoEscopo();
        if (!cs.length) { showError('Dados de saldo ainda não carregados.'); return; }
        box.innerHTML = cs.map(k => {
            const i = saldoInfo[k] || { label: k, nibo: 0, manual: null };
            const atual = i.manual ? i.manual.valor : i.nibo;
            return '<div class="mb-2"><label class="form-label small mb-1">' + esc(i.label || k) + ' <span class="text-muted">(Nibo: ' + fmtMoneyFull(i.nibo) + ')</span></label>'
                 + '<div class="input-group input-group-sm"><span class="input-group-text">R$</span>'
                 + '<input type="text" inputmode="decimal" class="form-control" data-saldo-co="' + esc(k) + '" value="' + String(Number(atual).toFixed(2)).replace('.', ',') + '">'
                 + (i.manual ? '<button class="btn btn-outline-secondary" type="button" title="Voltar a usar o saldo do Nibo" onclick="saldoSalvar(\'' + esc(k) + '\', true)">Usar Nibo</button>' : '')
                 + '</div></div>';
        }).join('')
        + '<div class="d-flex gap-2"><button class="btn btn-sm btn-primary" type="button" onclick="saldoSalvarTodos()">Salvar</button>'
        + '<button class="btn btn-sm btn-light" type="button" onclick="saldoFechar()">Cancelar</button></div>';
        box.classList.remove('d-none');
        const first = box.querySelector('input'); if (first) { first.focus(); first.select(); }
    }
    function saldoParse(t) {
        let v = String(t || '').replace(/[^\d,.\-]/g, '');
        if (v.indexOf(',') >= 0) v = v.replace(/\./g, '').replace(',', '.');
        const n = parseFloat(v);
        return isNaN(n) ? null : n;
    }
    async function saldoSalvar(company, remover) {
        let body = new URLSearchParams({ company });
        if (remover) body.set('valor', '');
        else {
            const inp = document.querySelector('[data-saldo-co="' + company + '"]');
            const n = saldoParse(inp && inp.value);
            if (n === null) { showError('Valor inválido.'); return false; }
            body.set('valor', n.toFixed(2));
        }
        try {
            const r = await (await fetch('/admin/finance/saldo/salvar', { method: 'POST', body })).json();
            if (!r.ok) { showError(r.error || 'Não foi possível salvar o saldo.'); return false; }
            if (remover) { el('saldoEditor').classList.add('d-none'); await saldoCarregar(); }
            return true;
        } catch (e) { showError('Falha de conexão ao salvar o saldo.'); return false; }
    }
    async function saldoSalvarTodos() {
        for (const k of saldoEscopo()) {
            const i = saldoInfo[k]; const inp = document.querySelector('[data-saldo-co="' + k + '"]');
            if (!inp) continue;
            const n = saldoParse(inp.value);
            const atual = i && i.manual ? Number(i.manual.valor) : Number(i ? i.nibo : 0);
            if (n !== null && Math.abs(n - atual) < 0.005) continue;   // não mudou
            if (!(await saldoSalvar(k, false))) return;
        }
        el('saldoEditor').classList.add('d-none');
        await saldoCarregar();
    }
    window.saldoAbrirEdicao = saldoAbrirEdicao; window.saldoSalvar = saldoSalvar; window.saldoSalvarTodos = saldoSalvarTodos;
    window.saldoFechar = () => el('saldoEditor').classList.add('d-none');

    // ── Cards de resumo ───────────────────────────────────────────────
    function renderCards(fpay, frec) {
        const balance = effectiveBalance();
        renderSaldoNote();
        const toPay = sum(fpay);
        const toReceive = sum(frec);
        const left = balance + toReceive - toPay;

        el('cardBalance').textContent = fmtMoneyFull(balance);
        el('cardReceive').textContent = fmtMoneyFull(toReceive);
        el('cardReceiveCount').textContent = frec.length;
        el('cardPay').textContent = fmtMoneyFull(toPay);
        el('cardPayCount').textContent = fpay.length;
        el('cardLeft').textContent = fmtMoneyFull(left);
        // Adiciona tooltips nos cards
        renderCardsWithTips(fpay, frec, state.accounts);

        // Cor do "vai sobrar"
        const wrap = el('cardLeftWrap'), head = el('cardLeftHead'), val = el('cardLeft');
        if (left < 0) {
            wrap.className = 'card h-100 border-0 shadow-sm bg-danger-subtle';
            head.className = 'd-flex align-items-center gap-2 mb-1 text-danger';
            val.className = 'fs-3 fw-bold text-danger';
        } else {
            wrap.className = 'card h-100 border-0 shadow-sm bg-primary-subtle';
            head.className = 'd-flex align-items-center gap-2 mb-1 text-primary';
            val.className = 'fs-3 fw-bold text-primary';
        }

        // Alerta de saldo negativo
        if (left < 0) {
            el('negativeAlert').classList.remove('d-none');
            el('negativeAlert').classList.add('d-flex');
            el('negativeGap').textContent = 'Faltam ' + fmtMoneyFull(Math.abs(left)) + ' para cobrir os pagamentos.';
        } else {
            el('negativeAlert').classList.add('d-none');
            el('negativeAlert').classList.remove('d-flex');
        }

        // Rótulo do período
        const periodVal = el('filterPeriod').value;
        if (periodVal === 'all') {
            el('periodRangeLabel').innerHTML = '<i class="bi bi-calendar-range"></i> Mostrando toda a base sincronizada';
        } else {
            const range = periodRange();
            el('periodRangeLabel').innerHTML = '<i class="bi bi-calendar-range"></i> Recorte atual: ' + range.start.toLocaleDateString('pt-BR') + ' até ' + range.end.toLocaleDateString('pt-BR');
        }
    }

    // ── Quadro de vencidas (ignora filtro de tempo) ───────────────────
    function renderOverdue() {
        let rows = overduePayables().sort((a,b) => (parseDate(a.due_date)||0) - (parseDate(b.due_date)||0));
        const q = (el('searchOverdue').value || '').trim().toLowerCase();
        if (q) {
            rows = rows.filter(r =>
                (r.contact_name||'').toLowerCase().includes(q) ||
                (r.description||'').toLowerCase().includes(q) ||
                (r.cost_center||'').toLowerCase().includes(q));
        }
        el('overdueTotal').textContent = fmtMoneyFull(sum(rows));
        el('overdueCount').textContent = rows.length;
        const tb = el('overdueList');
        if (!rows.length) {
            tb.innerHTML = '<tr><td colspan="9" class="text-center text-success py-3"><i class="bi bi-check2-circle"></i> Nenhuma conta vencida em aberto.</td></tr>';
            return;
        }
        const today = new Date(); today.setHours(0,0,0,0);
        tb.innerHTML = rows.map((r, i) => {
            const venc = parseDate(r.due_date);
            // Dias vencidos SEMPRE pela data de VENCIMENTO (fixa)
            const dias = venc ? Math.round((today - venc) / 86400000) : 0;
            const changed = !!r.date_changed;
            const nChanges = (r.date_history || []).length + (r.forecast_override ? 1 : 0);
            // Previsto inicial e postergado (previsto atual)
            // Primeira previsão conhecida (do Nibo); a data interna do painel não entra aqui
            const previstoInicial = r.original_forecast_date || r.forecast_nibo || (r.forecast_override ? r.due_date : r.forecast_date) || r.due_date;
            const postergado = changed
                ? dateLabel(r.forecast_date)
                    + ' <i class="bi bi-arrow-repeat" style="color:#6f42c1;" title="Previsto postergado"></i>'
                    + ' <span class="badge" style="background-color:#6f42c1;" title="Postergado ' + nChanges + ' vez(es)">' + nChanges + 'x</span>'
                : '<span class="text-muted">—</span>';
            const rowApproved = !!r._approved;
            const rowClass = 'overdue-row' + (rowApproved ? ' row-approved' : (changed ? ' row-postponed' : ''));
            const valColor = rowApproved ? '#198754' : (changed ? '#6f42c1' : '#c05600');
            const isRateado = r._rateado === true;
            const rateadoBadge = isRateado
                ? ' <span class="badge bg-info" style="font-size:9px">RATEADO</span>'
                : '';
            return '<tr class="lanc-row ' + rowClass + '"' + lancAttrs(r) + ' style="cursor:pointer;" title="Clique para alterar a data prevista ou aprovar">'
                + '<td class="text-nowrap">' + vencCell(r) + '</td>'
                + '<td class="text-nowrap">' + dateLabel(previstoInicial) + '</td>'
                + '<td class="text-nowrap">' + overrideCell(r) + '</td>'
                + '<td><span class="badge bg-danger">' + dias + ' d</span></td>'
                + '<td>' + esc(r.contact_name) + rateadoBadge + '</td>'
                + '<td style="min-width:220px; white-space:normal; word-break:break-word;">' + esc(r.description) + dateHistoryHtml(r) + '</td>'
                + '<td>' + (r.cost_centers && r.cost_centers.length > 1
                    ? `${esc(r.cost_center || '—')} <a href="#" onclick="showRateioModal(event, '${r.id}')" style="text-decoration:none" title="Ver distribuição"><i class="bi bi-pie-chart-fill text-primary"></i></a>`
                    : esc(r.cost_center || '—')) + '</td>'
                + '<td>' + esc(r.category || '—') + '</td>'
                + '<td class="text-end fw-semibold" style="color:' + valColor + ';" data-fin-tip="' + esc(fmtMoneyFull(r.value) + '\nVencimento: ' + (r.due_date ? new Date(r.due_date.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—') + '\nSituação: ' + r.status) + '">' + fmtMoneyFull(r.value) + '</td>'
                + '<td>' + approvalCell(r) + '</td></tr>';
        }).join('');
    }

    // ── Listas quem pagar / quem recebe ───────────────────────────────
    function renderSimpleList(tbodyId, totalId, items, valClass) {
        const rows = items.slice().sort((a,b) => (payDate(a)||0) - (payDate(b)||0));
        el(totalId).textContent = fmtMoneyFull(sum(rows));
        const tb = el(tbodyId);
        if (!rows.length) { tb.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-3">Nada no período.</td></tr>'; return; }
        tb.innerHTML = rows.map(r => {
            const changed = !!r.date_changed;
            const hasOverride = !!r.forecast_override;
            const rowApproved = !!r._approved;
            const rowClass = rowApproved ? ' class="row-approved"' : (changed ? ' class="row-postponed"' : '');
            const mark = changed ? ' <i class="bi bi-arrow-repeat" style="color:#6f42c1;" title="Data postergada"></i>' : '';
            const isRateado = r._rateado === true;
            const hasRateio = r.cost_centers && r.cost_centers.length > 1;
            const rateadoBadge = isRateado
                ? ' <span class="badge bg-info" style="font-size:9px" title="Valor rateado entre múltiplos centros de custo">RATEADO</span>'
                : '';
            const ccDisplay = hasRateio
                ? `${esc(r.cost_center || '—')} <a href="#" onclick="showRateioModal(event, '${r.id}')" style="text-decoration:none" title="Ver distribuição"><i class="bi bi-pie-chart-fill text-primary"></i></a>`
                : esc(r.cost_center || '—');
            const dueTip = 'Vencimento (fixo Nibo): ' + (r.due_date ? new Date(r.due_date.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—') + '\nPrevisão atual: ' + (r.forecast_date ? new Date(r.forecast_date.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—') + (hasOverride ? '\n(ajustado manualmente)' : '');
            return '<tr' + rowClass.replace('class="', 'class="lanc-row ') + (rowClass ? '' : ' class="lanc-row"') + lancAttrs(r) + ' style="cursor:pointer" title="Clique para alterar a data prevista ou aprovar">'
                + '<td data-fin-tip="' + esc(dueTip) + '">' + vencCell(r) + mark + '</td>'
                + '<td>' + overrideCell(r) + '</td>'
                + '<td>' + esc(r.contact_name && r.contact_name !== '—' ? r.contact_name : (r.description||'—')) + rateadoBadge + '</td>'
                + '<td>' + ccDisplay + '</td>'
                + '<td>' + esc(r.category || '—') + '</td>'
                + '<td class="text-end fw-semibold ' + valClass + '" data-fin-tip="' + esc(esc(r.contact_name || r.description || '?') + '\n' + fmtMoneyFull(r.value) + '\nSituação: ' + r.status) + '">' + fmtMoneyFull(r.value) + '</td>'
                + '<td>' + statusBadge(r.status) + '</td>'
                + '<td>' + approvalCell(r) + '</td></tr>';
        }).join('');
    }

    // ── Ranking (top contatos) ────────────────────────────────────────
    function renderRanking(ulId, items, valClass) {
        const by = {};
        items.forEach(x => {
            const name = x.contact_name && x.contact_name !== '—' ? x.contact_name : (x.description||'Outros');
            by[name] = (by[name]||0) + (Number(x.value)||0);
        });
        const top = Object.entries(by).sort((a,b)=>b[1]-a[1]).slice(0,5);
        const ul = el(ulId);
        if (!top.length) { ul.innerHTML = '<li class="list-group-item text-muted small">Nada no período.</li>'; return; }
        ul.innerHTML = top.map(([name,val]) =>
            '<li class="list-group-item d-flex justify-content-between align-items-center">'
            + '<span class="text-truncate me-2">' + esc(name) + '</span>'
            + '<span class="fw-semibold ' + valClass + '">' + fmtMoneyFull(val) + '</span></li>'
        ).join('');
    }

    // ── Drill-down: abre modal com os lançamentos de um ponto ─────────
    let drillModal = null;
    let drillItems = [];
    function openDrill(title, items, introHtml) {
        drillItems = items.slice().sort((a,b) => (payDate(a)||0) - (payDate(b)||0));
        el('drillTitle').innerHTML = '<i class="bi bi-list-ul"></i> ' + esc(title);

        // Origem do valor (texto explicativo) + painel de rastreabilidade de datas, quando houver
        const box = el('drillHistory');
        let topo = introHtml || '';
        if (items.length === 1 && (items[0].date_history || []).length) topo += historyPanel(items[0]);
        if (topo) { box.innerHTML = topo; box.classList.remove('d-none'); }
        else { box.innerHTML = ''; box.classList.add('d-none'); }

        renderDrill('');
        if (!drillModal) drillModal = new bootstrap.Modal(el('drillModal'));
        drillModal.show();
    }

    // Painel de rastreabilidade das mudanças de data (previsto para)
    function historyPanel(r) {
        const hist = r.date_history || [];
        const rows = hist.map((h, i) => {
            const from = h.from ? new Date(h.from+'T00:00:00').toLocaleDateString('pt-BR') : '?';
            const to = h.to ? new Date(h.to+'T00:00:00').toLocaleDateString('pt-BR') : '?';
            const at = h.at ? new Date(String(h.at).replace(' ','T')).toLocaleString('pt-BR') : '';
            return '<tr><td class="text-muted">' + (i+1) + 'ª</td>'
                + '<td>' + from + '</td>'
                + '<td><i class="bi bi-arrow-right-short"></i></td>'
                + '<td class="fw-semibold">' + to + '</td>'
                + '<td class="text-muted small">' + at + '</td></tr>';
        }).join('');
        return '<div class="alert" style="background:#efe6fb; border:1px solid #d6c2f0;">'
            + '<div class="fw-semibold mb-2" style="color:#6f42c1;">'
            + '<i class="bi bi-clock-history"></i> Histórico de postergações — ' + hist.length + 'x'
            + '</div>'
            + '<div class="small mb-2">Vencimento (fixo): <strong>' + dateLabel(r.due_date).replace(/<[^>]+>/g,'') + '</strong>'
            + ' · Previsto inicial: <strong>' + (r.original_forecast_date ? new Date(r.original_forecast_date.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—') + '</strong>'
            + ' · Previsto atual: <strong style="color:#6f42c1;">' + (r.forecast_date ? new Date(r.forecast_date.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—') + '</strong></div>'
            + '<table class="table table-sm mb-0"><thead><tr class="small text-muted"><th>#</th><th>De</th><th></th><th>Para</th><th>Quando</th></tr></thead><tbody>'
            + rows + '</tbody></table></div>';
    }
    // Monta o texto do histórico de mudanças de data de um lançamento
    function dateHistoryHtml(r) {
        const hist = r.date_history || [];
        const hasOverride = !!r.forecast_override;
        const allHist = hist.slice();
        // Injeta override manual no visual inline
        if (hasOverride && (!allHist.length || allHist[allHist.length-1].to !== r.forecast_override)) {
            allHist.push({ from: r.previous_forecast_date || r.due_date, to: r.forecast_override, at: null, origem: 'manual', note: r.forecast_override_note });
        }
        if (!allHist.length) return '';
        const parts = allHist.map(h => {
            const from = h.from ? new Date(h.from+'T00:00:00').toLocaleDateString('pt-BR') : '?';
            const to = h.to ? new Date(h.to+'T00:00:00').toLocaleDateString('pt-BR') : '?';
            const at = h.at ? ' <span class="text-muted">(' + new Date(String(h.at).replace(' ','T')).toLocaleDateString('pt-BR') + ')</span>' : '';
            const badge = h.origem === 'manual' ? ' <span class="badge-override">manual</span>' : '';
            return '<div><i class="bi bi-arrow-right-short"></i> ' + from + ' → <strong>' + to + '</strong>' + at + badge + '</div>';
        }).join('');
        return '<div class="small mt-1" style="color:#6f42c1;"><i class="bi bi-clock-history"></i> Mudanças de data:' + parts + '</div>';
    }

    // ── Override interno de forecast_date ────────────────────────────
    // O usuário altera manualmente a data prevista; a alteração fica no banco e é
    // aplicada pelo servidor sobre o snapshot antes de retornar o payload.
    // (substituído por lancAbrir)


    // ── Histórico completo de postergações (modal) ────────────────────
    let histModal = null;
    // (substituído por lancAbrir)


    // ── Aprovação de pagamento ────────────────────────────────────────
    // (substituído por lancAbrir)


    function approvalCell(r) {
        const co = r.company || currentCompany;
        const sid = r.id || '';
        if (r._approved) {
            const em = r._approved_at ? new Date(String(r._approved_at).replace(' ','T')).toLocaleString('pt-BR') : '';
            return '<span class="badge bg-success" title="Aprovado por ' + esc(r._approved_by || '?') + (em ? ' em ' + em : '') + '" style="cursor:pointer" onclick="flagToggle(\'' + esc(sid) + '\',\'' + esc(co) + '\',true)">'
                + '<i class="bi bi-check2-circle"></i> Aprovado</span>';
        }
        return '<button class="btn btn-sm btn-outline-success py-0" style="font-size:11px" onclick="flagToggle(\'' + esc(sid) + '\',\'' + esc(co) + '\',false)">'
            + '<i class="bi bi-circle"></i> Aprovar</button>';
    }

    // Chave de um lançamento (empresa + id do Nibo) usada nas linhas clicáveis
    function lancAttrs(r) { return ' data-lco="' + esc(r.company || currentCompany) + '" data-lid="' + esc(r.id || '') + '"'; }
    function fmtD(sv) { return sv ? new Date(String(sv).slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—'; }
    // Célula "Data prevista de pagamento": data efetiva + origem + botão evidente de alterar
    function overrideCell(r) {
        const cur = payDateStr(r);
        const hasOverride = !!r.forecast_override;
        const nibo = r.forecast_nibo || r.forecast_date || r.due_date;
        const mudou = String(cur).slice(0,10) !== String(r.due_date || '').slice(0,10);
        const origem = hasOverride ? '<div class="small" style="color:#2563eb">ajustada no painel</div>'
                     : (mudou ? '<div class="small" style="color:#6f42c1">postergada no Nibo</div>' : '');
        const antes = hasOverride && nibo && String(nibo).slice(0,10) !== String(cur).slice(0,10)
            ? '<div class="small text-muted text-decoration-line-through" title="Previsão do Nibo">' + esc(fmtD(nibo)) + '</div>' : '';
        return '<div class="d-flex align-items-start gap-1">'
            + '<div>' + antes + '<span class="fw-semibold' + (hasOverride ? ' badge-override' : '') + '">' + esc(fmtD(cur)) + '</span>' + origem + '</div>'
            + '<button type="button" class="btn btn-sm btn-outline-primary py-0 px-1 lanc-edit" style="font-size:11px" title="Alterar data prevista de pagamento"' + lancAttrs(r) + '><i class="bi bi-pencil"></i> alterar</button>'
            + '</div>';
    }
    // Célula "Vencimento original" (fixa, do Nibo)
    function vencCell(r) { return '<span class="text-nowrap" title="Vencimento original (Nibo) — não é alterado">' + dateLabel(r.due_date) + '</span>'; }

    // ── Modal do lançamento: alterar data prevista, aprovar e ver histórico ──
    let lancModal = null, lancAtual = null;
    function acharLanc(co, id) {
        return [...state.payables, ...state.receivables].find(x => String(x.id || '') === String(id) && (!x.company || x.company === co || currentCompany !== 'completo'));
    }
    window.lancAbrir = function (co, id) {
        const r = acharLanc(co, id);
        if (!r) { showError('Lançamento não encontrado.'); return; }
        lancAtual = { r, co: r.company || co || currentCompany, id: String(id) };
        if (!lancModal) lancModal = new bootstrap.Modal(el('lancModal'));
        el('lancTitle').textContent = (r.contact_name && r.contact_name !== '—' ? r.contact_name : (r.description || 'Lançamento')) + ' — ' + fmtMoneyFull(r._valor_original || r.value);
        el('lancSub').textContent = (r.type === 'receivable' ? 'A receber' : 'A pagar') + (r.company_label ? ' · ' + r.company_label : '') + (r._rateado ? ' · rateado: esta linha = ' + fmtMoneyFull(r.value) : '');
        el('lancVenc').textContent = fmtD(r.due_date);
        el('lancPrevNibo').textContent = fmtD(r.forecast_nibo || (r.forecast_override ? null : r.forecast_date) || r.due_date);
        el('lancNovaData').value = String(payDateStr(r)).slice(0,10);
        el('lancMotivo').value = '';
        lancAvisoData(el('lancNovaData').value);
        el('lancDataInfo').innerHTML = r.forecast_override
            ? 'Ajustada no painel' + (r.forecast_override_at ? ' em ' + esc(new Date(String(r.forecast_override_at).replace(' ','T')).toLocaleString('pt-BR')) : '') + (r.forecast_override_note ? '<br>Motivo: ' + esc(r.forecast_override_note) : '')
            : 'Usada no saldo, fluxo e indicadores.';
        el('lancVoltarNibo').classList.toggle('d-none', !r.forecast_override);
        el('lancAprov').innerHTML = r._approved
            ? '<span class="badge bg-success me-1"><i class="bi bi-check2-circle"></i> Pagamento aprovado</span><span class="small text-muted">' + esc(r._approved_by || '') + (r._approved_at ? ' · ' + esc(new Date(String(r._approved_at).replace(' ','T')).toLocaleString('pt-BR')) : '') + '</span> <button class="btn btn-sm btn-link text-danger p-0 ms-1" onclick="lancAprovar(false)">remover aprovação</button>'
            : '<button class="btn btn-sm btn-outline-success" onclick="lancAprovar(true)"><i class="bi bi-check2-circle"></i> Marcar pagamento aprovado</button>';
        el('lancDados').innerHTML =
            '<tr><th class="text-muted fw-normal" style="width:180px">Descrição</th><td>' + esc(r.description || '—') + '</td></tr>'
          + '<tr><th class="text-muted fw-normal">Obra / Centro de custo</th><td>' + esc(r.cost_center || '—') + '</td></tr>'
          + '<tr><th class="text-muted fw-normal">Categoria</th><td>' + esc(r.category || '—') + '</td></tr>'
          + '<tr><th class="text-muted fw-normal">Situação</th><td>' + statusBadge(r.status) + '</td></tr>';
        el('lancHist').innerHTML = 'Carregando…';
        el('lancResultado').innerHTML = '';
        lancModal.show();
        lancCarregarHist();
    };
    // Explica onde a data escolhida vai aparecer (ano, dia da semana e se está dentro do período filtrado)
    function lancAvisoData(v) {
        const box = el('lancDataAviso'); if (!box) return;
        const d = parseDate(v); if (!d) { box.innerHTML = ''; return; }
        const hoje = new Date(); hoje.setHours(0,0,0,0);
        const { start, end } = periodRange();
        const txtD = d.toLocaleDateString('pt-BR', { weekday:'long', day:'2-digit', month:'long', year:'numeric' });
        let h = '<span class="fw-semibold">' + esc(txtD) + '</span>';
        if (d < hoje) h += '<br><span class="text-danger"><i class="bi bi-exclamation-triangle"></i> Data no passado (' + Math.round((hoje - d) / 86400000) + ' dias atrás). Confira o ano.</span>';
        if (d < start || d > end) h += '<br><span class="text-warning-emphasis"><i class="bi bi-funnel"></i> Fora do período do filtro (' + start.toLocaleDateString('pt-BR') + ' a ' + end.toLocaleDateString('pt-BR') + '): o lançamento não aparecerá no fluxo até você ajustar o Período.</span>';
        box.innerHTML = h;
    }
    async function lancCarregarHist() {
        const { r, co, id } = lancAtual;
        let db = [];
        try { db = (await (await fetch('/admin/finance/override/historico?company=' + encodeURIComponent(co) + '&schedule_id=' + encodeURIComponent(id))).json()).historico || []; } catch (e) {}
        const snap = (r.date_history || []).map(h => ({ from_date: h.from, to_date: h.to, created_at: h.at, origem: 'nibo' }));
        const all = [...snap, ...db].sort((a, b) => String(a.created_at || '').localeCompare(String(b.created_at || '')));
        el('lancHist').innerHTML = !all.length ? 'Nenhuma alteração registrada.'
            : '<table class="table table-sm mb-0"><thead class="table-light"><tr><th>Alterado em</th><th>Previsão anterior</th><th>Nova previsão</th><th>Responsável</th><th>Observação</th><th>Origem</th></tr></thead><tbody>'
              + all.map(h => '<tr><td>' + esc(h.created_at ? new Date(String(h.created_at).replace(' ','T')).toLocaleString('pt-BR') : '—') + '</td><td>' + esc(fmtD(h.from_date)) + '</td><td class="fw-semibold">' + esc(fmtD(h.to_date)) + '</td><td>' + esc(h.created_by_name || '—') + '</td><td>' + esc(h.note || '—') + '</td><td>'
                + (h.origem === 'manual' ? '<span class="badge bg-primary">Alterado no painel</span>' : '<span class="badge" style="background:#6f42c1">Importado do Nibo</span>') + '</td></tr>').join('')
              + '</tbody></table>';
    }
    async function lancGravarData(data) {
        const { co, id, r: lr } = lancAtual;
        const niboD = String(lr.forecast_nibo || (lr.forecast_override ? '' : lr.forecast_date) || lr.due_date || '').slice(0,10);
        const r = await (await fetch('/admin/finance/override/salvar', { method: 'POST', body: new URLSearchParams({ company: co, schedule_id: id, forecast_date: data, note: el('lancMotivo').value.trim(), from_date: String(payDateStr(lr)).slice(0,10), nibo_date: niboD }) })).json();
        if (!r.ok) { showError(r.error || 'Não foi possível salvar.'); return false; }
        clearCache(co); clearCache('completo');
        await loadData(true);
        lancAbrir(co, id);   // reabre com os dados recalculados
        if (data) {
            const d = parseDate(data), { start, end } = periodRange();
            const dentro = d && d >= start && d <= end;
            el('lancResultado').innerHTML = '<div class="alert ' + (dentro ? 'alert-success' : 'alert-warning') + ' py-2 small mb-0"><i class="bi bi-check2-circle"></i> Data salva: <strong>' + esc(fmtD(data)) + '</strong>. '
                + (dentro ? 'O lançamento agora aparece nessa data no fluxo de caixa e nos totais.' : 'Essa data está <strong>fora do período do filtro</strong> (' + start.toLocaleDateString('pt-BR') + ' a ' + end.toLocaleDateString('pt-BR') + '), por isso o lançamento sai do fluxo exibido. Ajuste o Período para vê-lo.') + '</div>';
        } else {
            el('lancResultado').innerHTML = '<div class="alert alert-info py-2 small mb-0">Ajuste removido: voltou à previsão do Nibo.</div>';
        }
        return true;
    }
    window.lancAprovar = async function (aprovar) {
        const { co, id } = lancAtual;
        if (!aprovar && !confirm('Remover a aprovação deste pagamento? A remoção fica registrada.')) return;
        const r = await (await fetch('/admin/finance/flag/salvar', { method: 'POST', body: new URLSearchParams({ company: co, schedule_id: id, action: aprovar ? 'approve' : 'remove', note: el('lancMotivo').value.trim() }) })).json();
        if (!r.ok) { showError(r.error || 'Não foi possível salvar.'); return; }
        clearCache(co); clearCache('completo');
        await loadData(true);
        lancAbrir(co, id);
    };
    // Mantém as funções antigas (botões existentes) apontando para o novo modal
    window.overrideEditar = function (sid, co) { lancAbrir(co, sid); };
    window.overrideHistorico = function (sid, co) { lancAbrir(co, sid); };
    window.flagToggle = async function (sid, co, aprovado) { lancAtual = { r: acharLanc(co, sid), co, id: sid }; await lancAprovar(!aprovado); };

    // ── Contabilidade: resumo de alterações ───────────────────────────
    let _ctbPostergs = [], _ctbFlags = [], contabModal = null;
    window.contabilidadeAbrir = function() {
        if (!contabModal) contabModal = new bootstrap.Modal(el('contabModal'));
        const today = new Date().toISOString().slice(0,10);
        const firstDay = today.slice(0,8) + '01';
        if (!el('ctbDe').value) el('ctbDe').value = firstDay;
        if (!el('ctbAte').value) el('ctbAte').value = today;
        contabModal.show();
        contabilidadeCarregar();
    };
    window.contabilidadeCarregar = async function() {
        el('contabResultado').innerHTML = '<div class="text-center text-muted py-4"><span class="spinner-border spinner-border-sm"></span> Carregando…</div>';
        el('contabTextoWrap').classList.add('d-none');
        el('btnContabCopiar').classList.add('d-none');
        el('btnContabMarcar').classList.add('d-none');
        const co = currentCompany;
        const de = el('ctbDe').value || '';
        const ate = el('ctbAte').value || '';
        const apenasNC = el('ctbSoNaoComun').checked ? '1' : '0';
        try {
            const res = await (await fetch('/admin/finance/contabilidade/lista?company=' + encodeURIComponent(co) + '&de=' + de + '&ate=' + ate + '&apenas_nao_comunicados=' + apenasNC)).json();
            _ctbPostergs = res.postergacoes || [];
            _ctbFlags = res.flags || [];
            if (!_ctbPostergs.length && !_ctbFlags.length) {
                el('contabResultado').innerHTML = '<p class="text-muted text-center py-4">Nenhuma alteração encontrada no período.</p>'; return;
            }
            const ftDate = s => s ? new Date(s.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—';
            const ftDtHr = s => s ? new Date(String(s).replace(' ','T')).toLocaleString('pt-BR') : '—';
            let html = '';
            if (_ctbPostergs.length) {
                html += '<h6 class="fw-semibold mb-2"><i class="bi bi-arrow-repeat text-primary"></i> Alterações de data prevista (' + _ctbPostergs.length + ')</h6>';
                html += '<table class="table table-sm table-hover mb-3"><thead class="table-light"><tr><th>Empresa</th><th>Lançamento (ID)</th><th>Prev. anterior</th><th>Nova previsão</th><th>Origem</th><th>Responsável</th><th>Observação</th><th>Alterado em</th><th>Comunicado</th></tr></thead><tbody>';
                html += _ctbPostergs.map(p => '<tr><td>' + esc(p.company) + '</td><td><small class="font-monospace">' + esc(p.schedule_id.slice(-12)) + '</small></td><td>' + esc(ftDate(p.from_date)) + '</td><td class="fw-semibold">' + esc(ftDate(p.to_date)) + '</td><td>'
                    + (p.origem === 'manual' ? '<span class="badge bg-primary">Painel</span>' : '<span class="badge" style="background:#6f42c1">Nibo</span>') + '</td>'
                    + '<td>' + esc(p.created_by_name || '—') + '</td><td>' + esc(p.note || '—') + '</td><td>' + esc(ftDtHr(p.created_at)) + '</td>'
                    + '<td>' + (p.comunicado ? '<span class="badge bg-success">Sim</span>' : '<span class="badge bg-warning text-dark">Não</span>') + '</td></tr>').join('');
                html += '</tbody></table>';
            }
            if (_ctbFlags.length) {
                html += '<h6 class="fw-semibold mb-2"><i class="bi bi-check2-circle text-success"></i> Aprovações de pagamento (' + _ctbFlags.length + ')</h6>';
                html += '<table class="table table-sm table-hover mb-3"><thead class="table-light"><tr><th>Empresa</th><th>Lançamento (ID)</th><th>Ação</th><th>Responsável</th><th>Observação</th><th>Registrado em</th></tr></thead><tbody>';
                html += _ctbFlags.map(f => '<tr><td>' + esc(f.company) + '</td><td><small class="font-monospace">' + esc(f.schedule_id.slice(-12)) + '</small></td>'
                    + '<td>' + (f.removed_at ? '<span class="badge bg-secondary">Aprovação removida por ' + esc(f.removed_by_name || '?') + '</span>' : '<span class="badge bg-success">Aprovado</span>') + '</td>'
                    + '<td>' + esc(f.created_by_name || '—') + '</td><td>' + esc(f.note || '—') + '</td><td>' + esc(ftDtHr(f.created_at)) + '</td></tr>').join('');
                html += '</tbody></table>';
            }
            el('contabResultado').innerHTML = html;
            contabilidadeGerarTexto();
            el('contabTextoWrap').classList.remove('d-none');
            el('btnContabCopiar').classList.remove('d-none');
            const naoComun = _ctbPostergs.filter(p => !p.comunicado).length;
            if (naoComun > 0) el('btnContabMarcar').classList.remove('d-none');
        } catch(e) { el('contabResultado').innerHTML = '<p class="text-danger text-center py-4">Erro ao carregar: ' + esc(String(e)) + '</p>'; }
    };
    function contabilidadeGerarTexto() {
        const ftDate = s => s ? new Date(s.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—';
        const ftDtHr = s => s ? new Date(String(s).replace(' ','T')).toLocaleString('pt-BR') : '—';
        const hoje = new Date().toLocaleDateString('pt-BR');
        let txt = 'Alterações financeiras realizadas no painel em ' + hoje + ':\n';
        txt += '(As alterações abaixo são internas e precisam ser replicadas no Nibo pela contabilidade quando aplicável)\n\n';
        _ctbPostergs.forEach(p => {
            // Tenta localizar o lançamento no state para exibir descrição e valor
            const all = [...state.payables, ...state.receivables];
            const lanc = all.find(x => String(x.id) === String(p.schedule_id));
            if (lanc) txt += 'Lançamento: ' + (lanc.contact_name || lanc.description || p.schedule_id) + ' — ' + fmtMoneyFull(lanc.value) + '\n';
            else txt += 'Lançamento ID: ...' + p.schedule_id.slice(-12) + '\n';
            txt += '  Vencimento original: ' + ftDate(lanc ? lanc.due_date : null) + '\n';
            txt += '  Prev. anterior: ' + ftDate(p.from_date) + '\n';
            txt += '  Nova previsão: ' + ftDate(p.to_date) + '\n';
            txt += '  Origem: ' + (p.origem === 'manual' ? 'Alterado manualmente no painel' : 'Importado do Nibo') + '\n';
            if (p.note) txt += '  Observação: ' + p.note + '\n';
            if (p.created_by_name) txt += '  Responsável: ' + p.created_by_name + '\n';
            if (lanc && lanc._approved) txt += '  Status: Pagamento aprovado\n';
            txt += '\n';
        });
        if (_ctbPostergs.length && _ctbFlags.filter(f => !f.removed_at).length) txt += '\n';
        _ctbFlags.filter(f => !f.removed_at).forEach(f => {
            const all = [...state.payables, ...state.receivables];
            const lanc = all.find(x => String(x.id) === String(f.schedule_id));
            if (lanc) txt += 'Pagamento aprovado: ' + (lanc.contact_name || lanc.description || f.schedule_id) + ' — ' + fmtMoneyFull(lanc.value) + '\n';
            else txt += 'Pagamento aprovado ID: ...' + f.schedule_id.slice(-12) + '\n';
            txt += '  Responsável: ' + (f.created_by_name || '—') + '\n';
            if (f.note) txt += '  Observação: ' + f.note + '\n';
            txt += '  Registrado em: ' + ftDtHr(f.created_at) + '\n\n';
        });
        txt += '---\nGerado em: ' + new Date().toLocaleString('pt-BR');
        el('contabTexto').value = txt;
    }
    window.contabilidadeCopiar = function() {
        const ta = el('contabTexto'); ta.select();
        try { document.execCommand('copy'); } catch(e) { navigator.clipboard.writeText(ta.value).catch(()=>{}); }
        el('btnContabCopiar').textContent = '✓ Copiado!';
        setTimeout(() => { el('btnContabCopiar').innerHTML = '<i class="bi bi-clipboard-check"></i> Copiar'; }, 2500);
    };
    window.contabilidadeMarcar = async function() {
        const ids = _ctbPostergs.filter(p => !p.comunicado).map(p => p.id);
        if (!ids.length) return;
        try {
            const r = await (await fetch('/admin/finance/contabilidade/comunicar', { method:'POST', body: new URLSearchParams({ ids: JSON.stringify(ids) }) })).json();
            if (r.ok) { showError = s => {}; contabilidadeCarregar(); }
        } catch(e) {}
    };

    // ── Tooltip financeiro (simples, não usa Bootstrap) ───────────────
    const _ftip = { el: null, vis: false };
    function finTipShow(html, mx, my) {
        if (!_ftip.el) _ftip.el = el('finTip');
        if (!_ftip.el) return;
        _ftip.el.innerHTML = html;
        _ftip.el.style.display = 'block';
        finTipPos(mx, my);
        _ftip.vis = true;
    }
    function finTipHide() {
        if (_ftip.el) _ftip.el.style.display = 'none';
        _ftip.vis = false;
    }
    function finTipPos(mx, my) {
        if (!_ftip.el) return;
        const W = window.innerWidth, H = window.innerHeight;
        const ew = _ftip.el.offsetWidth || 320, eh = _ftip.el.offsetHeight || 100;
        let left = mx + 14, top = my + 14;
        if (left + ew > W - 8) left = mx - ew - 8;
        if (top + eh > H - 8) top = my - eh - 8;
        _ftip.el.style.left = Math.max(4, left) + 'px';
        _ftip.el.style.top  = Math.max(4, top) + 'px';
    }
    document.addEventListener('mousemove', e => { if (_ftip.vis) finTipPos(e.clientX, e.clientY); });
    document.addEventListener('scroll', finTipHide, true);
    // Delegação: qualquer elemento com data-fin-tip abre o tooltip
    document.addEventListener('mouseover', e => {
        const t = e.target && e.target.closest ? e.target.closest('[data-fin-tip]') : null;
        if (t) finTipShow(t.getAttribute('data-fin-tip'), e.clientX, e.clientY);
    });
    document.addEventListener('mouseout', e => {
        const t = e.target && e.target.closest ? e.target.closest('[data-fin-tip]') : null;
        if (t) finTipHide();
    });

    // ── Tooltips nos cards de KPI ─────────────────────────────────────
    function renderCardsWithTips(fpay, frec, accounts) {
        const bal = effectiveBalance();
        const toPay = sum(fpay);
        const toReceive = sum(frec);
        const left = bal + toReceive - toPay;
        // Tooltip "Tenho hoje"
        let balTip = '<strong>Saldo das contas bancárias</strong>\n';
        (accounts || state.accounts || []).forEach(a => { balTip += (a.name || a.description || '?') + ': ' + fmtMoneyFull(Number(a.balance||a.value||0)) + '\n'; });
        if (saldoInfo && Object.keys(saldoInfo).length) {
            Object.keys(saldoInfo).forEach(k => { const i = saldoInfo[k]; if (i && i.manual) balTip += '\n' + esc(i.label) + ': ajustado manualmente para ' + fmtMoneyFull(i.manual.valor); });
        }
        el('cardBalance').setAttribute('data-fin-tip', balTip);
        // Tooltip "Vou receber"
        const topRec = frec.slice().sort((a,b)=>b.value-a.value).slice(0,5);
        let recTip = '<strong>Maiores recebíveis no período</strong>\n';
        topRec.forEach(r => { recTip += esc(r.contact_name || r.description || '?') + ': ' + fmtMoneyFull(r.value) + '\n'; });
        if (frec.length > 5) recTip += '…e mais ' + (frec.length-5);
        el('cardReceive').setAttribute('data-fin-tip', recTip);
        // Tooltip "Tenho que pagar"
        const topPay = fpay.slice().sort((a,b)=>b.value-a.value).slice(0,5);
        let payTip = '<strong>Maiores pagamentos no período</strong>\n';
        topPay.forEach(r => { payTip += esc(r.contact_name || r.description || '?') + ': ' + fmtMoneyFull(r.value) + '\n'; });
        if (fpay.length > 5) payTip += '…e mais ' + (fpay.length-5);
        el('cardPay').setAttribute('data-fin-tip', payTip);
        // Tooltip "Vai sobrar"
        // Clique nos cards: abre a composição (origem do valor)
        const rotaPeriodo = el('periodRangeLabel') ? el('periodRangeLabel').textContent.trim() : '';
        const base = (txt) => '<div class="alert alert-light border small mb-2"><strong>Origem do valor:</strong> ' + txt + (rotaPeriodo ? '<br><span class="text-muted">' + esc(rotaPeriodo) + '</span>' : '') + '</div>';
        const clk = (id, fn) => { const n = el(id); n.style.cursor = 'pointer'; n.onclick = fn; };
        clk('cardBalance', () => openDrill('Tenho hoje — composição do saldo', [], base('soma do saldo de cada conta bancária vinda do Nibo' + saldoOrigemTxt() + ' Total exibido: <strong>' + fmtMoneyFull(bal) + '</strong>.') + contasTabelaHtml()));
        clk('cardReceive', () => openDrill('Vou receber — lançamentos que compõem', frec, base('soma dos <strong>' + frec.length + '</strong> lançamentos a receber com data prevista de pagamento no período e dentro dos filtros = <strong>' + fmtMoneyFull(toReceive) + '</strong>.')));
        clk('cardPay', () => openDrill('Tenho que pagar — lançamentos que compõem', fpay, base('soma dos <strong>' + fpay.length + '</strong> lançamentos a pagar com data prevista de pagamento no período e dentro dos filtros = <strong>' + fmtMoneyFull(toPay) + '</strong>.')));
        clk('cardLeft', () => openDrill('Vai sobrar — composição', [...frec, ...fpay], base('Tenho hoje + Vou receber − Tenho que pagar<br>= ' + fmtMoneyFull(bal) + ' + ' + fmtMoneyFull(toReceive) + ' − ' + fmtMoneyFull(toPay) + ' = <strong>' + fmtMoneyFull(left) + '</strong>.<br>Abaixo, as entradas e saídas do período.')));
        el('cardLeft').setAttribute('data-fin-tip', 'Saldo + Receber − Pagar\n= ' + fmtMoneyFull(bal) + ' + ' + fmtMoneyFull(toReceive) + ' − ' + fmtMoneyFull(toPay) + '\n= ' + fmtMoneyFull(left));
    }

    function renderDrill(search) {
        let rows = drillItems;
        if (search) {
            const q = search.toLowerCase();
            rows = rows.filter(r =>
                (r.contact_name||'').toLowerCase().includes(q) ||
                (r.description||'').toLowerCase().includes(q) ||
                (r.cost_center||'').toLowerCase().includes(q) ||
                (r.category||'').toLowerCase().includes(q));
        }
        const totIn = rows.filter(r => r.type === 'receivable').reduce((a,x)=>a+(Number(x.value)||0),0);
        const totOut = rows.filter(r => r.type === 'payable').reduce((a,x)=>a+(Number(x.value)||0),0);
        el('drillSummary').innerHTML =
            '<span class="badge bg-success">Entradas: ' + fmtMoneyFull(totIn) + '</span>'
            + '<span class="badge bg-danger">Saídas: ' + fmtMoneyFull(totOut) + '</span>'
            + '<span class="badge bg-secondary">' + rows.length + ' lançamentos</span>';
        const tb = el('drillBody');
        if (!rows.length) { tb.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-3">Nenhum lançamento.</td></tr>'; return; }
        tb.innerHTML = rows.map(r => {
            const tipo = r.type === 'payable'
                ? '<span class="badge bg-danger-subtle text-danger">Saída</span>'
                : '<span class="badge bg-success-subtle text-success">Entrada</span>';
            const changed = !!r.date_changed;
            const rowApproved = !!r._approved;
            const rowClass = rowApproved ? ' class="row-approved"' : (changed ? ' class="row-postponed"' : '');
            const curForecast = r.forecast_date || r.due_date;
            const isRateado = r._rateado === true;
            const rateadoBadge = isRateado
                ? ' <span class="badge bg-info" style="font-size:9px">RATEADO</span>'
                : '';
            return '<tr' + rowClass.replace('class="', 'class="lanc-row ') + (rowClass ? '' : ' class="lanc-row"') + lancAttrs(r) + ' style="cursor:pointer" title="Clique para alterar a data prevista ou aprovar">'
                + '<td class="text-nowrap">' + vencCell(r) + '</td>'
                + '<td class="text-nowrap">' + overrideCell(r) + '</td>'
                + '<td>' + tipo + '</td>'
                + '<td>' + esc(r.contact_name) + rateadoBadge + (r.company_label ? '<div class="small text-muted">' + esc(r.company_label) + '</div>' : '') + '</td>'
                + '<td style="min-width:260px; white-space:normal; word-break:break-word;">' + esc(r.description) + dateHistoryHtml(r) + '</td>'
                + '<td>' + (r.cost_centers && r.cost_centers.length > 1
                    ? `${esc(r.cost_center)} <a href="#" onclick="showRateioModal(event, '${r.id}')" style="text-decoration:none" title="Ver distribuição"><i class="bi bi-pie-chart-fill text-primary"></i></a>`
                    : esc(r.cost_center)) + '</td>'
                + '<td>' + esc(r.category) + '</td>'
                + '<td class="text-end fw-semibold text-nowrap" data-fin-tip="' + esc(fmtMoneyFull(r.value) + '\nVencimento: ' + (r.due_date ? new Date(r.due_date.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—') + '\nPrevisão: ' + (curForecast ? new Date(curForecast.slice(0,10)+'T00:00:00').toLocaleDateString('pt-BR') : '—') + '\nSituação: ' + r.status) + '">' + fmtMoneyFull(r.value) + '</td>'
                + '<td>' + statusBadge(r.status) + '</td>'
                + '<td>' + approvalCell(r) + '</td></tr>';
        }).join('');
    }

    // ── Gráfico entradas x saídas ─────────────────────────────────────
    function renderChart(fpay, frec) {
        let { start, end } = periodRange();
        // Se for "Tudo", ajusta a janela aos dados existentes
        if (start.getFullYear() <= 2000 || end.getFullYear() >= 2100) {
            const dates = [...fpay, ...frec].map(x => payDate(x)).filter(Boolean).sort((a,b)=>a-b);
            if (dates.length) { start = dates[0]; end = dates[dates.length-1]; }
        }
        // Escolhe o agrupamento conforme o tamanho da janela
        const spanDays = Math.round((end - start) / 86400000);
        const grouping = spanDays <= 20 ? 'day' : (spanDays <= 120 ? 'week' : 'month');
        const periods = buildPeriods(start, end, grouping);
        const map = {};
        periods.forEach(p => map[p.key] = { in:0, out:0, inItems:[], outItems:[] });
        frec.forEach(x => { const k = periodKeyForDate(payDate(x), grouping); if (map[k]) { map[k].in += Number(x.value)||0; map[k].inItems.push(x); } });
        fpay.forEach(x => { const k = periodKeyForDate(payDate(x), grouping); if (map[k]) { map[k].out += Number(x.value)||0; map[k].outItems.push(x); } });

        const labels = periods.map(p => p.plain);
        if (charts.inOut) charts.inOut.destroy();
        charts.inOut = new Chart(el('chartInOut'), {
            type: 'bar',
            data: { labels, datasets: [
                { label: 'Entra', data: periods.map(p=>map[p.key].in), backgroundColor: 'rgba(25,135,84,.8)' },
                { label: 'Sai', data: periods.map(p=>map[p.key].out), backgroundColor: 'rgba(220,53,69,.8)' },
            ]},
            options: {
                responsive: true, maintainAspectRatio: true,
                onClick: (evt, elements) => {
                    if (!elements.length) return;
                    const e = elements[0];
                    const p = periods[e.index];
                    const isIn = e.datasetIndex === 0;
                    const items = isIn ? map[p.key].inItems : map[p.key].outItems;
                    openDrill((isIn ? 'Entradas' : 'Saídas') + ' — ' + p.plain, items);
                },
                plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': ' + fmtMoneyFull(c.raw) + ' (clique para ver os lançamentos)' } } },
                scales: { y: { ticks: { callback: v => 'R$ ' + (v/1000).toFixed(0) + 'k' } } }
            }
        });
    }

    // ── Visões Semanal / Mensal / Anual ───────────────────────────────
    // Agrupa TODOS os lançamentos filtrados (sem a janela de dias) por período.
    function groupInOut(fpay, frec, grouping) {
        const map = {};
        const ensure = k => { if (!map[k]) map[k] = { in:0, out:0, inItems:[], outItems:[] }; return map[k]; };
        frec.forEach(x => { const d = payDate(x); if (!d) return; const m = ensure(periodKeyForDate(d, grouping)); m.in += Number(x.value)||0; m.inItems.push(x); });
        fpay.forEach(x => { const d = payDate(x); if (!d) return; const m = ensure(periodKeyForDate(d, grouping)); m.out += Number(x.value)||0; m.outItems.push(x); });
        return Object.keys(map).sort().map(k => ({ key:k, in:map[k].in, out:map[k].out, inItems:map[k].inItems, outItems:map[k].outItems }));
    }
    function keyToLabel(key, grouping) {
        if (grouping === 'week') { const d = parseDate(key); const e = new Date(d); e.setDate(e.getDate()+6); return d.getDate()+'/'+(d.getMonth()+1)+' a '+e.getDate()+'/'+(e.getMonth()+1); }
        if (grouping === 'month') { const [y,m] = key.split('-'); return MONTHS[parseInt(m,10)-1]+'/'+y; }
        return key; // ano
    }
    function renderPeriodView(grouping, canvasId, tblId) {
        // Usa o MESMO recorte (filtros + janela) das demais abas
        const fpay = filteredPayables(), frec = filteredReceivables();
        let rows = groupInOut(fpay, frec, grouping);

        const labels = rows.map(r => keyToLabel(r.key, grouping));
        if (charts[canvasId]) charts[canvasId].destroy();
        if (el(canvasId)) {
            charts[canvasId] = new Chart(el(canvasId), {
                type: 'bar',
                data: { labels, datasets: [
                    { label: 'Entradas', data: rows.map(r=>r.in), backgroundColor: 'rgba(25,135,84,.8)' },
                    { label: 'Saídas', data: rows.map(r=>r.out), backgroundColor: 'rgba(220,53,69,.8)' },
                ]},
                options: {
                    responsive: true, maintainAspectRatio: true,
                    onClick: (evt, elements) => {
                        if (!elements.length) return;
                        const e = elements[0];
                        const r = rows[e.index];
                        const isIn = e.datasetIndex === 0;
                        openDrill((isIn ? 'Entradas' : 'Saídas') + ' — ' + keyToLabel(r.key, grouping), isIn ? r.inItems : r.outItems);
                    },
                    plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': ' + fmtMoneyFull(c.raw) + ' (clique para ver os lançamentos)' } } },
                    scales: { y: { ticks: { callback: v => 'R$ ' + (v/1000).toFixed(0) + 'k' } } }
                }
            });
        }
        const tb = el(tblId);
        if (!rows.length) { tb.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-3">Sem dados.</td></tr>'; return; }
        tb.innerHTML = rows.map((r, i) => {
            const bal = r.in - r.out;
            const cls = bal >= 0 ? 'text-success' : 'text-danger';
            return '<tr class="drill-row" style="cursor:pointer" data-view="'+esc(grouping)+'" data-idx="'+i+'" title="Clique para ver os lançamentos">'
                + '<td>'+esc(keyToLabel(r.key, grouping))+'</td>'
                + '<td class="text-end text-success">'+fmtMoneyFull(r.in)+'</td>'
                + '<td class="text-end text-danger">'+fmtMoneyFull(r.out)+'</td>'
                + '<td class="text-end fw-semibold '+cls+'">'+fmtMoneyFull(bal)+'</td></tr>';
        }).join('');
        // Guarda as linhas para o clique da tabela
        periodRows[grouping] = rows;
    }
    // Armazena as linhas por visão para os cliques nas tabelas
    const periodRows = {};

    // ── Períodos (colunas) para gráfico e matriz ──────────────────────
    function startOfWeek(d) { const t = new Date(d); t.setHours(0,0,0,0); const day=(t.getDay()+6)%7; t.setDate(t.getDate()-day); return t; }
    function buildPeriods(start, end, grouping) {
        const periods = [];
        let cur = new Date(start); cur.setHours(0,0,0,0);
        if (grouping==='week') cur = startOfWeek(cur);
        if (grouping==='month') cur = new Date(cur.getFullYear(), cur.getMonth(), 1);
        let guard = 0;
        while (cur <= end && guard < 800) {
            guard++;
            let next, key, label, plain;
            if (grouping==='day') {
                key = toKey(cur);
                const yy = String(cur.getFullYear()).slice(2);
                plain = cur.getDate()+'/'+(cur.getMonth()+1)+'/'+yy;
                label = plain + '<br><span class="small opacity-75">'+WEEKDAYS[cur.getDay()]+'</span>';
                next = new Date(cur); next.setDate(next.getDate()+1);
            } else if (grouping==='week') {
                const we = new Date(cur); we.setDate(we.getDate()+6);
                key = toKey(cur);
                plain = cur.getDate()+'/'+(cur.getMonth()+1)+'/'+String(cur.getFullYear()).slice(2)+' a '+we.getDate()+'/'+(we.getMonth()+1)+'/'+String(we.getFullYear()).slice(2);
                label = cur.getDate()+'/'+(cur.getMonth()+1)+'/'+String(cur.getFullYear()).slice(2)+'<br><span class="small opacity-75">a '+we.getDate()+'/'+(we.getMonth()+1)+'/'+String(we.getFullYear()).slice(2)+'</span>';
                next = new Date(cur); next.setDate(next.getDate()+7);
            } else {
                key = cur.getFullYear()+'-'+String(cur.getMonth()+1).padStart(2,'0');
                plain = MONTHS[cur.getMonth()]+'/'+cur.getFullYear();
                label = MONTHS[cur.getMonth()]+'<br><span class="small opacity-75">'+cur.getFullYear()+'</span>';
                next = new Date(cur.getFullYear(), cur.getMonth()+1, 1);
            }
            periods.push({ key, label, plain });
            cur = next;
        }
        return periods;
    }
    function periodKeyForDate(d, grouping) {
        if (!d) return null;
        if (grouping==='day') return toKey(d);
        if (grouping==='week') return toKey(startOfWeek(d));
        return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0');
    }

    // ── Aba Contas a Pagar e Receber ──────────────────────────────────
    function renderContas() {
        const fpay = allPayables(), frec = allReceivables();
        const openPay = fpay.filter(x => x.status !== 'paid');
        const openRec = frec.filter(x => x.status !== 'paid');
        const overdue = fpay.filter(x => x.status === 'overdue');
        const totPay = sum(openPay), totRec = sum(openRec);

        el('ctaPayTotal').textContent = fmtMoneyFull(totPay);
        el('ctaPayCount').textContent = openPay.length;
        el('ctaRecTotal').textContent = fmtMoneyFull(totRec);
        el('ctaRecCount').textContent = openRec.length;
        el('ctaOverdueTotal').textContent = fmtMoneyFull(sum(overdue));
        el('ctaOverdueCount').textContent = overdue.length;
        const diff = totRec - totPay;
        const diffEl = el('ctaDiff');
        diffEl.textContent = fmtMoneyFull(diff);
        diffEl.className = 'fs-4 fw-bold ' + (diff < 0 ? 'text-danger' : 'text-success');

        // Resumo por centro de custo
        renderGroupTable('byCostCenter', fpay, frec, x => (x.cost_center && x.cost_center !== '—') ? x.cost_center : 'Sem centro de custo');
        // Resumo por categoria
        renderGroupTable('byCategory', fpay, frec, x => (x.category && x.category !== '—') ? x.category : 'Sem categoria');
        // Resumo por fornecedor/cliente
        renderGroupTable('byContact', fpay, frec, x => (x.contact_name && x.contact_name !== '—') ? x.contact_name : (x.description || 'Outros'));

        // Listagens completas (com busca textual)
        renderFullList('fullPayList', 'ctaPayListTotal', fpay, el('searchPay').value);
        renderFullList('fullRecList', 'ctaRecListTotal', frec, el('searchRec').value);
    }

    // Agrupa recebe/paga por uma chave (centro de custo ou contato)
    function renderGroupTable(tbodyId, fpay, frec, keyFn) {
        const map = {};
        const ensure = k => { if (!map[k]) map[k] = { in:0, out:0 }; return map[k]; };
        frec.forEach(x => ensure(keyFn(x)).in += Number(x.value)||0);
        fpay.forEach(x => ensure(keyFn(x)).out += Number(x.value)||0);
        const rows = Object.entries(map)
            .map(([name,v]) => ({ name, in:v.in, out:v.out }))
            .sort((a,b) => (b.in+b.out) - (a.in+a.out));
        const tb = el(tbodyId);
        if (!rows.length) { tb.innerHTML = '<tr><td colspan="3" class="text-center text-muted py-3">Sem dados.</td></tr>'; return; }
        tb.innerHTML = rows.map(r =>
            '<tr><td class="text-truncate" style="max-width:280px;">' + esc(r.name) + '</td>'
            + '<td class="text-end text-success">' + (r.in ? fmtMoneyFull(r.in) : '—') + '</td>'
            + '<td class="text-end text-danger">' + (r.out ? fmtMoneyFull(r.out) : '—') + '</td></tr>'
        ).join('');
    }

    // Listagem detalhada com todas as colunas
    function renderFullList(tbodyId, totalId, items, searchText) {
        let rows = items.slice();
        if (searchText) {
            const q = searchText.toLowerCase();
            rows = rows.filter(r =>
                (r.contact_name||'').toLowerCase().includes(q) ||
                (r.description||'').toLowerCase().includes(q) ||
                (r.cost_center||'').toLowerCase().includes(q) ||
                (r.category||'').toLowerCase().includes(q));
        }
        rows.sort((a,b) => (payDate(a)||0) - (payDate(b)||0));
        const openTotal = rows.filter(r => r.status !== 'paid').reduce((a,x)=>a+(Number(x.value)||0),0);
        el(totalId).textContent = fmtMoneyFull(openTotal);
        const tb = el(tbodyId);
        if (!rows.length) { tb.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-3">Nenhuma conta encontrada.</td></tr>'; return; }
        tb.innerHTML = rows.map(r => {
            const changed = !!r.date_changed;
            const rowClass = changed ? ' class="row-postponed"' : '';
            const curForecast = r.forecast_date || r.due_date;
            const rc = r._approved ? 'row-approved' : (changed ? 'row-postponed' : '');
            return '<tr class="lanc-row ' + rc + '"' + lancAttrs(r) + ' style="cursor:pointer" title="Clique para alterar a data prevista ou aprovar">'
                + '<td>' + vencCell(r) + '</td>'
                + '<td>' + overrideCell(r) + '</td>'
                + '<td>' + esc(r.contact_name) + '</td>'
                + '<td class="text-truncate" style="max-width:240px;">' + esc(r.description) + '</td>'
                + '<td>' + esc(r.cost_center) + '</td>'
                + '<td>' + esc(r.category) + '</td>'
                + '<td class="text-end fw-semibold">' + fmtMoneyFull(r.value) + '</td>'
                + '<td>' + statusBadge(r.status) + '</td>'
                + '<td>' + approvalCell(r) + '</td></tr>';
        }).join('');
    }

    // ── Matriz detalhada ──────────────────────────────────────────────
    function renderFlow() {
        const fpay = filteredPayables(), frec = filteredReceivables();
        const grouping = el('flowGrouping').value;
        // Usa a MESMA janela do período selecionado na barra de filtros
        let { start, end } = periodRange();
        // Se for "Tudo" (janela gigante), limita a matriz aos dados existentes
        if (start.getFullYear() <= 2000 || end.getFullYear() >= 2100) {
            const dates = [...fpay, ...frec].map(x => payDate(x)).filter(Boolean).sort((a,b)=>a-b);
            if (dates.length) { start = dates[0]; end = dates[dates.length-1]; }
            else { start = new Date(); end = new Date(); }
        }
        const periods = buildPeriods(start, end, grouping);
        const map = {};
        periods.forEach(p => map[p.key] = { in:0, out:0, inBy:{}, outBy:{}, inItems:[], outItems:[], inByItems:{}, outByItems:{} });
        function add(list, field, byField) {
            list.forEach(x => {
                const k = periodKeyForDate(payDate(x), grouping);
                if (!map[k]) return;
                const v = Number(x.value)||0;
                map[k][field] += v;
                const name = x.contact_name && x.contact_name!=='—' ? x.contact_name : (x.description||'Outros');
                map[k][byField][name] = (map[k][byField][name]||0) + v;
                const itemsKey = field === 'in' ? 'inItems' : 'outItems', byKey = field === 'in' ? 'inByItems' : 'outByItems';
                map[k][itemsKey].push(x);
                (map[k][byKey][name] = map[k][byKey][name] || []).push(x);
            });
        }
        add(frec, 'in', 'inBy'); add(fpay, 'out', 'outBy');
        const incomeNames = new Set(), expenseNames = new Set();
        periods.forEach(p => { Object.keys(map[p.key].inBy).forEach(n=>incomeNames.add(n)); Object.keys(map[p.key].outBy).forEach(n=>expenseNames.add(n)); });
        let running = effectiveBalance();
        periods.forEach(p => { const m=map[p.key]; m.open=running; m.close=running+m.in-m.out; running=m.close; });

        // Registro dos números clicáveis: cada célula abre a composição (lançamentos, obra, datas) do valor
        flowReg = {}; flowSeq = 0;
        const plainOf = {}; periods.forEach(p => { plainOf[p.key] = p.plain; });
        const empresasDe = list => { const u = [...new Set(list.map(x => x.company_label).filter(Boolean))]; return u.length ? ' Empresa(s): ' + u.join(', ') + '.' : ''; };
        const regFlow = (title, items, intro) => { const id = 'f' + (++flowSeq); flowReg[id] = { title, items, intro }; return ' data-flow="' + id + '"'; };
        const quando = k => grouping === 'day' ? 'o dia ' + plainOf[k] : (grouping === 'week' ? 'a semana ' + plainOf[k] : 'o mês ' + plainOf[k]);
        const introLista = (rotulo, nome, k, items) => '<div class="alert alert-light border small mb-2"><strong>Origem do valor:</strong> soma dos <strong>' + items.length + '</strong> lançamento(s) ' + rotulo + (nome ? ' de <strong>' + esc(nome) + '</strong>' : '') + ' cuja <strong>data prevista de pagamento</strong> cai em ' + esc(quando(k)) + '. Valor = <strong>' + fmtMoneyFull(sum(items)) + '</strong>.' + esc(empresasDe(items)) + ' Os dados vêm do Nibo (última sincronização) e respeitam os filtros da tela.</div>';
        let head = '<tr><th>DATA</th>' + periods.map(p=>'<th>'+p.label+'</th>').join('') + '</tr>';
        el('flowHead').innerHTML = head;
        const cols = periods.map(p=>p.key);
        let body = '';
        body += '<tr class="row-label"><td>SALDO INICIAL</td>' + cols.map((k, ci)=>{
            const primeiro = ci === 0;
            const intro = primeiro
                ? '<div class="alert alert-light border small mb-2"><strong>Origem do valor:</strong> saldo inicial do 1º período = <strong>saldo atual das contas</strong> (card “Tenho hoje”) = <strong>' + fmtMoneyFull(map[k].open) + '</strong>.' + esc(saldoOrigemTxt()) + '</div>' + contasTabelaHtml()
                : '<div class="alert alert-light border small mb-2"><strong>Origem do valor:</strong> é o <strong>saldo final do período anterior</strong> (' + esc(plainOf[cols[ci-1]]) + ') = ' + fmtMoneyFull(map[cols[ci-1]].open) + ' + entradas ' + fmtMoneyFull(map[cols[ci-1]].in) + ' − saídas ' + fmtMoneyFull(map[cols[ci-1]].out) + ' = <strong>' + fmtMoneyFull(map[k].open) + '</strong>. Abaixo, os lançamentos do período anterior.</div>';
            const itens = primeiro ? [] : [...map[cols[ci-1]].inItems, ...map[cols[ci-1]].outItems];
            return '<td' + regFlow('Saldo inicial — ' + plainOf[k], itens, intro) + ' data-fin-tip="Saldo inicial do período = ' + esc(fmtMoneyFull(map[k].open)) + '\n(clique para ver a origem)">' + moneyCell(map[k].open) + '</td>';
        }).join('') + '</tr>';
        body += '<tr class="sec-in row-label"><td>TOTAL DE ENTRADAS</td>' + cols.map(k=>'<td' + regFlow('Total de entradas — ' + plainOf[k], map[k].inItems, introLista('a RECEBER', '', k, map[k].inItems)) + ' data-fin-tip="Total de entradas = ' + esc(fmtMoneyFull(map[k].in)) + '\n(clique para ver os lançamentos)">' + moneyCell(map[k].in) + '</td>').join('') + '</tr>';
        [...incomeNames].sort((a,b)=>a.localeCompare(b)).forEach(name => {
            body += '<tr class="row-detail"><td>'+esc(name)+'</td>' + cols.map(k=>'<td class="val-in"' + ((map[k].inByItems[name]||[]).length ? regFlow(name + ' — ' + plainOf[k], map[k].inByItems[name], introLista('a RECEBER', name, k, map[k].inByItems[name])) : '') + ' data-fin-tip="' + esc(name + ': ' + fmtMoneyFull(map[k].inBy[name]||0)) + ((map[k].inByItems[name]||[]).length ? '\n(clique para ver a composição)' : '') + '">' + moneyCell(map[k].inBy[name]||0) + '</td>').join('') + '</tr>';
        });
        body += '<tr class="sec-out row-label"><td>TOTAL DE SAÍDAS</td>' + cols.map(k=>'<td' + regFlow('Total de saídas — ' + plainOf[k], map[k].outItems, introLista('a PAGAR', '', k, map[k].outItems)) + ' data-fin-tip="Total de saídas = ' + esc(fmtMoneyFull(map[k].out)) + '\n(clique para ver os lançamentos)">' + moneyCell(map[k].out) + '</td>').join('') + '</tr>';
        [...expenseNames].sort((a,b)=>a.localeCompare(b)).forEach(name => {
            body += '<tr class="row-detail"><td>'+esc(name)+'</td>' + cols.map(k=>'<td class="val-out"' + ((map[k].outByItems[name]||[]).length ? regFlow(name + ' — ' + plainOf[k], map[k].outByItems[name], introLista('a PAGAR', name, k, map[k].outByItems[name])) : '') + ' data-fin-tip="' + esc(name + ': ' + fmtMoneyFull(map[k].outBy[name]||0)) + ((map[k].outByItems[name]||[]).length ? '\n(clique para ver a composição)' : '') + '">' + moneyCell(map[k].outBy[name]||0) + '</td>').join('') + '</tr>';
        });
        body += '<tr class="balance-row"><td>SALDO FINAL</td>' + cols.map(k=>{const v=map[k].close; const introF = '<div class="alert alert-light border small mb-2"><strong>Origem do valor:</strong> saldo final = saldo inicial + entradas − saídas<br>= ' + fmtMoneyFull(map[k].open) + ' + ' + fmtMoneyFull(map[k].in) + ' − ' + fmtMoneyFull(map[k].out) + ' = <strong>' + fmtMoneyFull(v) + '</strong>.<br>Abaixo estão todas as entradas e saídas do período (pela data prevista de pagamento).</div>';
            return '<td class="'+(v<0?'text-danger':'')+'"' + regFlow('Saldo final — ' + plainOf[k], [...map[k].inItems, ...map[k].outItems], introF) + ' data-fin-tip="Saldo final (clique para ver a composição)\n= ' + esc(fmtMoneyFull(map[k].open) + ' + ' + fmtMoneyFull(map[k].in) + ' − ' + fmtMoneyFull(map[k].out) + ' = ' + fmtMoneyFull(v)) + '">' + moneyCell(v) + '</td>';}).join('') + '</tr>';
        el('flowBody').innerHTML = body;
    }
    let flowReg = {}, flowSeq = 0;
    document.addEventListener('click', e => {
        const t = e.target && e.target.closest ? e.target.closest('#flowBody [data-flow]') : null;
        if (!t) return;
        const r = flowReg[t.getAttribute('data-flow')];
        if (r) { finTipHide(); openDrill(r.title, r.items, r.intro); }
    });
    // Texto/tabela com a origem do saldo (contas do Nibo + ajuste manual)
    function saldoOrigemTxt() {
        const aj = saldoEscopo().map(k => saldoInfo[k]).filter(i => i && i.manual);
        return aj.length ? ' Inclui ajuste manual de saldo: ' + aj.map(i => i.label + ' ' + fmtMoneyFull(i.manual.valor) + ' (Nibo: ' + fmtMoneyFull(i.nibo) + ')').join('; ') + '.' : ' Valor vindo do Nibo (pode ter até 24h de atraso).';
    }
    function contasTabelaHtml() {
        const cs = (state.accounts || []).filter(a => currentCompany === 'completo' || !a.company || a.company === currentCompany);
        if (!cs.length) return '';
        return '<table class="table table-sm mb-2"><thead class="table-light"><tr><th>Conta</th><th>Empresa</th><th class="text-end">Saldo no Nibo</th></tr></thead><tbody>'
            + cs.map(a => '<tr><td>' + esc(a.name || '(conta)') + '</td><td>' + esc(a.company_label || companyLabels[currentCompany] || '') + '</td><td class="text-end">' + fmtMoneyFull(a.balance) + '</td></tr>').join('')
            + '<tr class="fw-semibold"><td colspan="2">Total das contas (Nibo)</td><td class="text-end">' + fmtMoneyFull(cs.reduce((x, a) => x + (Number(a.balance) || 0), 0)) + '</td></tr></tbody></table>';
    }

    // ── Recalcula tudo conforme período + filtros ─────────────────────
    // Qual aba está ativa no momento
    function activeTab() {
        const btn = document.querySelector('#financeTabs .nav-link.active');
        return btn ? btn.getAttribute('data-bs-target') : '#tab-resumo';
    }

    // Renderiza SOMENTE a aba visível (renderização preguiçosa) — evita
    // desenhar milhares de linhas e 4 gráficos de uma vez a cada mudança.
    function renderActiveTab() {
        const fpay = filteredPayables(), frec = filteredReceivables();
        // KPIs e vencidas ficam fora das abas: sempre atualizam
        renderCards(fpay, frec);
        renderOverdue();

        switch (activeTab()) {
            case '#tab-resumo':
                renderSimpleList('payList', 'payListTotal', fpay, 'text-danger');
                renderSimpleList('recList', 'recListTotal', frec, 'text-success');
                renderRanking('topSuppliers', fpay, 'text-danger');
                renderRanking('topCustomers', frec, 'text-success');
                renderChart(fpay, frec);
                break;
            case '#tab-semanal':
                renderPeriodView('week', 'chartWeekly', 'tblWeekly');
                break;
            case '#tab-mensal':
                renderPeriodView('month', 'chartMonthly', 'tblMonthly');
                break;
            case '#tab-anual':
                renderPeriodView('year', 'chartYearly', 'tblYearly');
                break;
            case '#tab-contas':
                renderContas();
                break;
            case '#tab-detalhe':
                renderFlow();
                break;
        }
    }

    // Alias mantido: recalcula a aba ativa
    function refresh() { renderActiveTab(); }

    function applyData(data) {
        state.payables = data.payables || [];
        state.receivables = data.receivables || [];
        state.accounts = data.accounts || [];
        state.totals = data.totals || {};
        state.filters = data.filters || {};
        buildLookups();
        el('emptyState').classList.add('d-none');
        el('dashboard').classList.remove('d-none');
        populateFilterOptions();
        refresh();
    }

    function showError(msg) {
        const box = el('syncError');
        box.textContent = msg;
        box.classList.remove('d-none');
        setTimeout(() => box.classList.add('d-none'), 9000);
    }

    // ── Cache no navegador (localStorage) por empresa ─────────────────
    // A tela carrega instantâneo do cache; só busca do servidor quando não
    // houver cache ou quando o usuário clicar em Atualizar.
    const CACHE_PREFIX = 'finance_cache_v1_';
    function cacheKey(company) { return CACHE_PREFIX + company; }
    function saveCache(company, data, syncedAt) {
        try {
            localStorage.setItem(cacheKey(company), JSON.stringify({ data, synced_at: syncedAt, cached_at: Date.now() }));
        } catch (e) { /* quota excedida: ignora */ }
    }
    function readCache(company) {
        try {
            const raw = localStorage.getItem(cacheKey(company));
            return raw ? JSON.parse(raw) : null;
        } catch (e) { return null; }
    }
    function clearCache(company) {
        try { localStorage.removeItem(cacheKey(company)); } catch (e) {}
    }
    function setLastSyncLabel(syncedAt, fromCache) {
        if (syncedAt) {
            el('lastSyncLabel').textContent = (fromCache ? 'Em cache · ' : '') + 'Atualizado em '
                + new Date(String(syncedAt).replace(' ','T')).toLocaleString('pt-BR');
        } else {
            el('lastSyncLabel').textContent = 'Nunca atualizado';
        }
    }

    // Carrega os dados: usa o CACHE primeiro (instantâneo). Só vai ao servidor
    // se não houver cache para a empresa. Passar force=true ignora o cache.
    async function loadData(force) {
        el('dashboard').classList.add('d-none');
        el('emptyState').classList.add('d-none');

        if (!force) {
            const cached = readCache(currentCompany);
            if (cached && cached.data) {
                applyData(cached.data);
                setLastSyncLabel(cached.synced_at, true);
                return;
            }
        }

        el('lastSyncLabel').textContent = 'Carregando…';
        try {
            const res = await fetch('/admin/finance/data?company=' + encodeURIComponent(currentCompany));
            const json = await res.json();
            if (json.ok && json.has_data) {
                applyData(json.data);
                saveCache(currentCompany, json.data, json.synced_at);
                setLastSyncLabel(json.synced_at, false);
            } else {
                el('emptyState').classList.remove('d-none');
                el('lastSyncLabel').textContent = 'Nunca atualizado';
            }
        } catch (e) { el('emptyState').classList.remove('d-none'); }
    }

    // Ajusta a UI conforme a empresa selecionada (token, botão atualizar)
    function applyCompanyUI() {
        const isConsolidated = currentCompany === 'completo';
        // Config de token só nas abas de empresa específica
        if (isConsolidated) {
            el('tokenConfig').classList.add('d-none');
            el('noTokenAlert').classList.add('d-none');
            el('btnSync').classList.add('d-none'); // consolidado não sincroniza direto
        } else {
            el('btnSync').classList.remove('d-none');
            el('tokenConfig').classList.remove('d-none');
            el('tokenCompanyLabel').textContent = companyLabels[currentCompany] || currentCompany;
            el('tokenInput').value = '';
            el('tokenStatus').textContent = tokens[currentCompany] ? '✓ token salvo' : '';
            el('tokenStatus').className = 'small align-self-center ' + (tokens[currentCompany] ? 'text-success' : 'text-muted');
            const hasToken = !!tokens[currentCompany];
            el('btnSync').disabled = !hasToken;
            if (!hasToken) {
                el('noTokenAlert').classList.remove('d-none');
                el('noTokenAlert').classList.add('d-flex');
                el('noTokenText').textContent = 'O token do Nibo para "' + (companyLabels[currentCompany] || currentCompany) + '" ainda não foi configurado. Cadastre abaixo para poder atualizar os dados.';
            } else {
                el('noTokenAlert').classList.add('d-none');
                el('noTokenAlert').classList.remove('d-flex');
            }
        }
    }

    function switchCompany(company) {
        currentCompany = company;
        document.querySelectorAll('.company-tab').forEach(b => b.classList.toggle('active', b.dataset.company === company));
        applyCompanyUI();
        loadData();
        saldoCarregar();
    }

    function setSyncStatus(text) {
        el('syncStatusText').textContent = text;
    }
    function setProgress(pct, counts) {
        pct = Math.max(0, Math.min(100, Math.round(pct)));
        el('syncProgress').style.width = pct + '%';
        if (counts !== undefined) el('syncCounts').textContent = counts;
    }
    let syncRunning = false;

    async function postJson(url, body) {
        const res = await fetch(url, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body ? new URLSearchParams(body).toString() : ''
        });
        return res.json();
    }

    // Sincronização EM ETAPAS (várias chamadas curtas) para não estourar o
    // timeout do proxy. Roda em SEGUNDO PLANO: o usuário pode continuar
    // navegando (trocar de aba/filtro) enquanto a barra de progresso avança.
    async function doSync() {
        if (syncRunning) return; // já está rodando
        if (currentCompany === 'completo') {
            showError('Selecione uma empresa (Brooks ou Vétriks) para atualizar. A visão consolidada é montada a partir das empresas.');
            return;
        }

        syncRunning = true;
        const btn = el('btnSync');
        const btnOriginal = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Atualizando…';
        el('syncStatus').classList.remove('d-none');
        el('syncError').classList.add('d-none');
        setProgress(2, '');

        const from = '2025-12-01';
        const MAX_PAGES = 500;
        const co = currentCompany;

        // Estimativas para dar sensação de progresso (ajustadas em tempo real)
        let estPayPages = 40, estRecPages = 20;

        try {
            setSyncStatus('Lendo saldo das contas…');
            const start = await postJson('/admin/finance/sync-start', { from, company: co });
            if (!start.ok) throw new Error(start.error || 'Falha ao iniciar.');
            setProgress(5, 'saldo ok');

            // Contas a pagar (débito) — 5% a 60%
            let skip = 0, page = 0, payTotal = 0;
            while (page < MAX_PAGES) {
                page++;
                const r = await postJson('/admin/finance/sync-page', { type: 'payable', skip, company: co });
                if (!r.ok) throw new Error('Contas a pagar: ' + (r.error || 'erro'));
                payTotal = r.accumulated;
                if (r.total) estPayPages = Math.max(1, Math.ceil(r.total / 100));
                else if (page > estPayPages) estPayPages = page + 2;
                setSyncStatus('Buscando contas a pagar…');
                setProgress(5 + Math.min(1, page / estPayPages) * 55, payTotal + ' contas a pagar' + (r.total ? ' de ' + r.total : ''));
                if (r.done || r.received === 0) break;
                skip = r.next_skip;
            }
            setProgress(60, payTotal + ' contas a pagar');

            // Contas a receber (crédito) — 60% a 92%
            skip = 0; page = 0; let recTotal = 0;
            while (page < MAX_PAGES) {
                page++;
                const r = await postJson('/admin/finance/sync-page', { type: 'receivable', skip, company: co });
                if (!r.ok) throw new Error('Contas a receber: ' + (r.error || 'erro'));
                recTotal = r.accumulated;
                if (r.total) estRecPages = Math.max(1, Math.ceil(r.total / 100));
                else if (page > estRecPages) estRecPages = page + 2;
                setSyncStatus('Buscando contas a receber…');
                setProgress(60 + Math.min(1, page / estRecPages) * 32, payTotal + ' a pagar · ' + recTotal + ' a receber');
                if (r.done || r.received === 0) break;
                skip = r.next_skip;
            }

            // Pagamentos realizados (datas reais de baixa) — 92% a 96%. Não fatal: sem isso o
            // sync segue normalmente e os pagos ficam sem data de pagamento.
            try {
                skip = 0; page = 0;
                while (page < MAX_PAGES) {
                    page++;
                    setSyncStatus('Buscando datas de pagamento…');
                    const r = await postJson('/admin/finance/sync-page', { type: 'payment', skip, company: co });
                    if (!r.ok) throw new Error(r.error || 'erro');
                    setProgress(92 + Math.min(1, page / 10) * 4, payTotal + ' a pagar · ' + recTotal + ' a receber');
                    if (r.done || r.received === 0) break;
                    skip = r.next_skip;
                }
            } catch (e) {
                console.warn('Pagamentos (datas reais) indisponíveis:', e.message);
            }

            setSyncStatus('Consolidando e salvando…');
            setProgress(96, payTotal + ' a pagar · ' + recTotal + ' a receber');
            const fin = await postJson('/admin/finance/sync-finish', { company: co });
            if (!fin.ok) throw new Error(fin.error || 'Falha ao finalizar.');

            setProgress(100, 'concluído');
            // Atualiza o cache da empresa sincronizada
            saveCache(co, fin.data, fin.synced_at);
            // A consolidada depende das duas empresas: invalida o cache dela
            clearCache('completo');

            // Só aplica na tela se o usuário ainda estiver na mesma empresa
            if (currentCompany === co) {
                applyData(fin.data);
                setLastSyncLabel(fin.synced_at, false);
            } else if (currentCompany === 'completo') {
                loadData(true); saldoCarregar(); // recarrega consolidado do servidor
            }
            setSyncStatus('Concluído!');
            setTimeout(() => { el('syncStatus').classList.add('d-none'); }, 1200);
        } catch (e) {
            showError('Não foi possível atualizar: ' + e.message + '. Veja a aba Diagnóstico. Os dados anteriores foram mantidos.');
            el('syncStatus').classList.add('d-none');
        } finally {
            syncRunning = false;
            btn.disabled = false;
            btn.innerHTML = btnOriginal;
            setSyncStatus('Buscando seus dados no Nibo…');
            setProgress(0, '');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        el('btnSync').addEventListener('click', doSync);

        // Mostra/esconde os campos de data personalizada
        function toggleCustomDates() {
            const custom = el('filterPeriod').value === 'custom';
            document.querySelectorAll('.filter-custom-date').forEach(d => d.classList.toggle('d-none', !custom));
        }

        // BARRA ÚNICA: qualquer filtro recalcula TODAS as abas
        ['filterPeriod','filterStart','filterEnd']
            .forEach(id => el(id).addEventListener('change', function () {
                toggleCustomDates();
                refresh();
            }));

        // Campos digitáveis de Fornecedor/Cliente e Centro de custo (datalist)
        el('filterContactInput').addEventListener('input', function () {
            resolveTypedFilter('filterContactInput', 'filterContact', contactOptions);
            refresh();
        });
        el('filterCostCenterInput').addEventListener('input', function () {
            resolveTypedFilter('filterCostCenterInput', 'filterCostCenter', costCenterOptions);
            refresh();
        });
        el('filterCategoryInput').addEventListener('input', function () {
            resolveTypedFilter('filterCategoryInput', 'filterCategory', categoryOptions);
            refresh();
        });

        // Multiseleção de Situação (checkboxes no dropdown)
        document.querySelectorAll('.status-opt').forEach(c => c.addEventListener('change', function () {
            updateStatusLabel();
            refresh();
        }));
        el('statusClearOpts').addEventListener('click', function () {
            document.querySelectorAll('.status-opt').forEach(c => c.checked = false);
            updateStatusLabel();
            refresh();
        });

        // Agrupamento da matriz detalhada (só re-renderiza a matriz)
        el('flowGrouping').addEventListener('change', renderFlow);

        // Buscas das listagens de contas (dentro do recorte atual)
        el('searchPay').addEventListener('input', () => renderFullList('fullPayList', 'ctaPayListTotal', filteredPayables(), el('searchPay').value));
        el('searchRec').addEventListener('input', () => renderFullList('fullRecList', 'ctaRecListTotal', filteredReceivables(), el('searchRec').value));

        el('btnClearFilters').addEventListener('click', function () {
            el('filterPeriod').value = 'this-year';
            el('filterStart').value = ''; el('filterEnd').value = '';
            el('filterContact').value = ''; el('filterCostCenter').value = ''; el('filterCategory').value = '';
            el('filterContactInput').value = ''; el('filterCostCenterInput').value = ''; el('filterCategoryInput').value = '';
            document.querySelectorAll('.status-opt').forEach(c => c.checked = false);
            updateStatusLabel();
            toggleCustomDates();
            refresh();
        });

        // ── Diagnóstico / logs ────────────────────────────────────────
        async function loadLogs() {
            try {
                const res = await fetch('/admin/finance/logs');
                const json = await res.json();
                el('logBox').value = (json.lines && json.lines.length) ? json.lines.join('\n') : (json.message || 'Nenhum log ainda.');
                el('logBox').scrollTop = el('logBox').scrollHeight;
            } catch (e) {
                el('logBox').value = 'Falha ao carregar o log: ' + e.message;
            }
        }
        el('btnReloadLogs').addEventListener('click', loadLogs);
        el('btnCopyLogs').addEventListener('click', async function () {
            const t = el('logBox').value;
            try { await navigator.clipboard.writeText(t); } catch (e) { el('logBox').select(); document.execCommand('copy'); }
            const o = this.innerHTML; this.innerHTML = '<i class="bi bi-check2"></i> Copiado'; setTimeout(()=>this.innerHTML=o, 1500);
        });
        el('btnClearLogs').addEventListener('click', async function () {
            await fetch('/admin/finance/clear-logs', { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest' } });
            loadLogs();
        });
        // Carrega o log ao abrir a aba de diagnóstico
        document.querySelector('[data-bs-target="#tab-diag"]').addEventListener('shown.bs.tab', loadLogs);

        // Busca dentro do modal de detalhamento
        el('drillSearch').addEventListener('input', function () { renderDrill(this.value); });

        // Filtro por nome no quadro de vencidas
        el('searchOverdue').addEventListener('input', renderOverdue);

        // Clique em qualquer lançamento (ou no botão "alterar") abre o modal para alterar a data prevista / aprovar
        document.addEventListener('click', function (ev) {
            const btn = ev.target.closest('.lanc-edit');
            const tr = btn || ev.target.closest('tr.lanc-row');
            if (!tr) return;
            if (!btn && ev.target.closest('a, button, input, select, textarea')) return;   // outros botões da linha
            ev.preventDefault();
            lancAbrir(tr.dataset.lco, tr.dataset.lid);
        });
        el('lancNovaData').addEventListener('input', function () { lancAvisoData(this.value); });
        el('lancSalvar').addEventListener('click', async function () {
            const v = el('lancNovaData').value;
            if (!v) { showError('Informe a data prevista de pagamento.'); return; }
            this.disabled = true; try { await lancGravarData(v); } finally { this.disabled = false; }
        });
        el('lancVoltarNibo').addEventListener('click', async function () {
            if (!confirm('Remover a data interna e voltar a usar a previsão do Nibo?')) return;
            this.disabled = true; try { await lancGravarData(''); } finally { this.disabled = false; }
        });

        // Clique nas linhas das tabelas Semanal/Mensal/Anual abre o detalhamento
        document.addEventListener('click', function (ev) {
            const tr = ev.target.closest('.drill-row');
            if (!tr) return;
            const view = tr.dataset.view;
            const idx = parseInt(tr.dataset.idx, 10);
            const rows = periodRows[view];
            if (!rows || !rows[idx]) return;
            const r = rows[idx];
            const all = (r.inItems || []).concat(r.outItems || []);
            openDrill(keyToLabel(r.key, view) + ' — entradas e saídas', all);
        });

        // Troca de empresa (Completo / Brooks / Vétriks)
        document.querySelectorAll('.company-tab').forEach(b => b.addEventListener('click', function () {
            switchCompany(this.dataset.company);
        }));

        // Salvar token da empresa atual
        el('tokenForm').addEventListener('submit', async function (ev) {
            ev.preventDefault();
            if (currentCompany === 'completo') return;
            const token = el('tokenInput').value.trim();
            el('tokenStatus').textContent = 'salvando…';
            el('tokenStatus').className = 'small align-self-center text-muted';
            try {
                const r = await postJson('/admin/finance/save-token', { company: currentCompany, token });
                if (r.ok) {
                    tokens[currentCompany] = r.has_token;
                    el('tokenInput').value = '';
                    applyCompanyUI();
                    // Atualiza o badge "!" da aba
                    const tabBtn = document.querySelector('.company-tab[data-company="'+currentCompany+'"]');
                    const badge = tabBtn ? tabBtn.querySelector('.badge') : null;
                    if (r.has_token && badge) badge.remove();
                    el('tokenStatus').textContent = r.has_token ? '✓ token salvo' : 'token removido';
                    el('tokenStatus').className = 'small align-self-center ' + (r.has_token ? 'text-success' : 'text-muted');
                } else {
                    el('tokenStatus').textContent = r.error || 'falha ao salvar';
                    el('tokenStatus').className = 'small align-self-center text-danger';
                }
            } catch (e) {
                el('tokenStatus').textContent = 'erro: ' + e.message;
                el('tokenStatus').className = 'small align-self-center text-danger';
            }
        });

        // As abas Semanal/Mensal/Anual já agrupam os dados na sua granularidade
        // fixa (semana/mês/ano) sobre o período do filtro. Não alteramos o
        // dropdown de período ao trocar de aba (evita a confusão de trocar sozinho).

        // Renderização preguiçosa + sincronismo do período com a aba.
        // As abas Semanal/Mensal/Anual têm data-period: ao abrir, o dropdown
        // de período muda para o valor correspondente (um filtro só, sem conflito).
        document.querySelectorAll('#financeTabs [data-bs-toggle="tab"]').forEach(btn => {
            btn.addEventListener('shown.bs.tab', function () {
                const p = this.getAttribute('data-period');
                if (p && el('filterPeriod').value !== p) {
                    el('filterPeriod').value = p;
                    const custom = el('filterPeriod').value === 'custom';
                    document.querySelectorAll('.filter-custom-date').forEach(d => d.classList.toggle('d-none', !custom));
                }
                renderActiveTab();
            });
        });

        // ── Lupa em cada bloco: abre pop-up com o conteúdo completo ────
        setupExpandButtons();

        toggleCustomDates();
        updateStatusLabel();
        applyCompanyUI();
        loadData();
        saldoCarregar();
    });

    // Injeta um botão de lupa no canto superior direito de cada card e do
    // bloco de vencidas, abrindo um modal com o conteúdo completo do bloco.
    let expandModal = null;
    function setupExpandButtons() {
        const dash = el('dashboard');
        if (!dash) return;
        const cards = dash.querySelectorAll('.card');
        cards.forEach(card => {
            const header = card.querySelector('.card-header');
            if (!header || header.querySelector('.btn-expand-block')) return;
            // Não coloca lupa nos 4 cards de KPI (não têm card-header mesmo)
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-link text-secondary p-0 ms-2 btn-expand-block';
            btn.title = 'Ver tudo';
            btn.innerHTML = '<i class="bi bi-search"></i>';
            btn.addEventListener('click', function (ev) {
                ev.stopPropagation();
                openExpand(card, header);
            });
            const alreadyFlex = header.classList.contains('justify-content-between')
                || header.classList.contains('d-flex');
            header.classList.add('d-flex', 'align-items-center');
            // Se o header ainda não empurra conteúdo à direita, a lupa usa ms-auto
            if (!alreadyFlex) btn.classList.add('ms-auto');
            header.appendChild(btn);
        });
    }

    function openExpand(card, header) {
        // Título: usa o primeiro rótulo do header (span/fw-semibold), senão o texto todo
        let titleEl = header.querySelector('.fw-semibold, span');
        let titleText = (titleEl ? titleEl.textContent : header.textContent || 'Detalhes').trim();
        titleText = titleText.replace(/\s+/g, ' ');
        el('expandTitle').innerHTML = '<i class="bi bi-search"></i> ' + esc(titleText);

        // Clona o corpo do card (tabela/canvas/lista) para o modal, sem limite de altura
        const body = el('expandBody');
        body.innerHTML = '';
        const parts = card.querySelectorAll('.table-responsive, .card-body, .list-group, .card-footer');
        if (parts.length) {
            parts.forEach(p => {
                const clone = p.cloneNode(true);
                clone.style.maxHeight = 'none';
                clone.querySelectorAll('[style*="max-height"]').forEach(e => e.style.maxHeight = 'none');
                // Canvas (gráficos) não sobrevivem ao clone: troca por imagem
                const srcCanvases = p.querySelectorAll('canvas');
                const dstCanvases = clone.querySelectorAll('canvas');
                srcCanvases.forEach((src, i) => {
                    try {
                        const img = document.createElement('img');
                        img.src = src.toDataURL('image/png');
                        img.className = 'img-fluid';
                        if (dstCanvases[i] && dstCanvases[i].parentNode) {
                            dstCanvases[i].parentNode.replaceChild(img, dstCanvases[i]);
                        }
                    } catch (e) { /* ignora */ }
                });
                body.appendChild(clone);
            });
        } else {
            body.appendChild(card.cloneNode(true));
        }
        if (!expandModal) expandModal = new bootstrap.Modal(el('expandModal'));
        expandModal.show();
    }
    
    // ── Modal de Rateio por Centro de Custo ──────────────────────────
    window.showRateioModal = function(event, lancamentoId) {
        event.preventDefault();
        event.stopPropagation();
        
        // Busca o lançamento em todas as listas
        const allLancs = [...state.payables, ...state.receivables];
        let lanc = allLancs.find(l => l.id === lancamentoId);
        
        if (!lanc) {
            alert('Lançamento não encontrado.');
            return;
        }
        
        // Se foi rateado, busca todos os lançamentos com mesmo ID para reconstruir o rateio completo
        let costCenters = lanc.cost_centers || [];
        let valorTotal = Number(lanc.value || 0);
        
        // Se o lançamento foi expandido (_rateado = true), reconstrói o array de centros de custo
        if (lanc._rateado && costCenters.length <= 1) {
            const lancamentosRateados = allLancs.filter(l => l.id === lancamentoId);
            
            if (lancamentosRateados.length > 1) {
                // Reconstrói o array de centros de custo a partir dos lançamentos expandidos
                costCenters = lancamentosRateados.map(l => ({
                    id: l.cost_center_id,
                    name: l.cost_center,
                    percent: l._percent || 0,
                    value: l.value // Valor já está correto em cada entrada expandida
                }));
                
                // Usa o valor original (total) do primeiro lançamento expandido
                valorTotal = Number(lancamentosRateados[0]._valor_original || lanc._valor_original || valorTotal);
                
                // Usa o primeiro lançamento como referência para descrição e contato
                lanc = lancamentosRateados[0];
            }
        }
        
        // Se o lançamento tem _valor_original (foi rateado), usa ele como total
        if (lanc._valor_original && Number(lanc._valor_original) > 0) {
            valorTotal = Number(lanc._valor_original);
        }
        
        if (!costCenters || costCenters.length <= 1) {
            alert('Rateio não disponível para este lançamento.');
            return;
        }
        
        // Calcula o total real somando os valores dos centros de custo
        const totalCalculado = costCenters.reduce((sum, cc) => sum + Math.abs(Number(cc.value || 0)), 0);
        
        const tipo = lanc.type === 'receivable' ? 'Receita' : 'Despesa';
        
        let html = `
            <div style="position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:9999;display:flex;align-items:center;justify-content:center;padding:20px" onclick="this.remove()">
                <div style="background:white;border-radius:12px;padding:24px;max-width:600px;width:100%;max-height:90vh;overflow-y:auto" onclick="event.stopPropagation()">
                    <div style="display:flex;justify-content:space-between;align-items:start;margin-bottom:16px">
                        <div>
                            <h5 style="margin:0;color:#1e293b"><i class="bi bi-pie-chart-fill text-primary"></i> Rateio por Centro de Custo</h5>
                            <small style="color:#64748b">${tipo} de ${fmtMoneyFull(totalCalculado)}</small>
                        </div>
                        <button onclick="this.closest('[style*=fixed]').remove()" style="background:none;border:none;font-size:24px;color:#64748b;cursor:pointer;padding:0;line-height:1">&times;</button>
                    </div>
                    
                    <div style="background:#f1f5f9;border-radius:8px;padding:12px;margin-bottom:16px">
                        <strong style="color:#475569;font-size:13px">${esc(lanc.contact_name || 'Sem contato')}</strong>
                        <div style="color:#64748b;font-size:12px;margin-top:4px">${esc(lanc.description || '—')}</div>
                    </div>
                    
                    <table style="width:100%;border-collapse:collapse">
                        <thead>
                            <tr style="border-bottom:2px solid #e2e8f0">
                                <th style="text-align:left;padding:8px;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase">Centro de Custo</th>
                                <th style="text-align:center;padding:8px;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase">%</th>
                                <th style="text-align:right;padding:8px;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
        `;
        
        costCenters.forEach(cc => {
            const ccName = cc.name || '—';
            const ccPercent = Number(cc.percent || 0);
            const ccValue = Math.abs(Number(cc.value || 0));
            const barWidth = Math.min(ccPercent, 100);
            
            html += `
                <tr style="border-bottom:1px solid #f1f5f9">
                    <td style="padding:12px 8px">
                        <div style="font-size:13px;color:#1e293b;font-weight:500">${esc(ccName)}</div>
                        <div style="margin-top:4px;background:#e0e7ff;height:4px;border-radius:2px;overflow:hidden">
                            <div style="background:#3b82f6;height:100%;width:${barWidth}%"></div>
                        </div>
                    </td>
                    <td style="padding:12px 8px;text-align:center">
                        <span style="background:#dbeafe;color:#1e40af;padding:4px 8px;border-radius:4px;font-size:12px;font-weight:600">${ccPercent.toFixed(2)}%</span>
                    </td>
                    <td style="padding:12px 8px;text-align:right;font-weight:600;color:#1e293b;font-size:14px">
                        ${fmtMoneyFull(ccValue)}
                    </td>
                </tr>
            `;
        });
        
        html += `
                        </tbody>
                    </table>
                    
                    <div style="margin-top:16px;padding-top:16px;border-top:2px solid #e2e8f0;display:flex;justify-content:space-between;align-items:center">
                        <strong style="color:#1e293b">Total</strong>
                        <strong style="color:#1e293b;font-size:16px">${fmtMoneyFull(totalCalculado)}</strong>
                    </div>
                    
                    <button onclick="this.closest('[style*=fixed]').remove()" style="margin-top:16px;width:100%;background:#3b82f6;color:white;border:none;padding:10px;border-radius:6px;font-weight:600;cursor:pointer">
                        Fechar
                    </button>
                </div>
            </div>
        `;
        
        document.body.insertAdjacentHTML('beforeend', html);
    };
})();
</script>

<?php $content = ob_get_clean(); ?>
<?php require ROOT_PATH . '/app/Views/admin/layouts/app.php'; ?>
