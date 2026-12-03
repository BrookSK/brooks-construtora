<?php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Database;
use App\Services\NiboService;
use App\Models\NiboSyncSnapshot;

/**
 * Dashboard Financeiro (Fluxo de Caixa) — SOMENTE LEITURA.
 * Suporta múltiplas empresas do Nibo (ex.: Brooks e Vétriks), cada uma com
 * seu token. A visão "completo" consolida todas. Nunca escreve no Nibo.
 */
class FinanceController extends Controller
{
    public function __construct()
    {
        if (!Auth::check()) {
            $this->redirect('/admin/login');
            exit;
        }
        // Acesso ao financeiro: apenas quem tem permissão de pagamento/financeiro
        // (super_admin e admin já têm 'orders.payment'; role 'financeiro' também).
        // PIN role 'payment' → 'financeiro' e 'all' → 'admin' são mapeados no login.
        if (!Auth::hasPermission('orders.payment')) {
            $this->redirect('/admin/dashboard');
            exit;
        }
    }

    /**
     * Resolve a empresa a partir do input. Retorna uma chave válida
     * (brooks/vetriks) ou 'completo' para a visão consolidada.
     */
    private function resolveCompany(string $default = 'brooks'): string
    {
        $c = (string) $this->input('company', $default);
        if ($c === 'completo' || NiboService::isValidCompany($c)) return $c;
        return $default;
    }

    /**
     * Página do dashboard. Carrega o último snapshot (exibição instantânea).
     */
    public function index(): void
    {
        $company = $this->resolveCompany('completo');

        // Status do token de cada empresa (para a UI mostrar avisos)
        $tokens = [];
        foreach (NiboService::companies() as $key => $label) {
            $tokens[$key] = NiboService::token($key) !== '';
        }

        $this->view('admin.finance.index', [
            'companies' => NiboService::companies(),
            'tokens' => $tokens,
            'currentCompany' => $company,
            'user' => Auth::user(),
            'flash' => $this->getFlash(),
            'pageTitle' => 'Financeiro',
            'currentPage' => 'finance',
        ]);
    }

    /**
     * Salva o token de uma empresa (via POST).
     */
    public function saveToken(): void
    {
        if (!$this->isPost()) { $this->json(['ok' => false, 'error' => 'Método inválido.'], 400); return; }
        $company = (string) $this->input('company', '');
        if (!NiboService::isValidCompany($company)) {
            $this->json(['ok' => false, 'error' => 'Empresa inválida.'], 422);
            return;
        }
        $token = trim((string) $this->input('token', ''));
        NiboService::saveToken($company, $token);
        self::log("Token salvo para {$company} (" . ($token === '' ? 'vazio' : 'definido') . ')');
        $this->json(['ok' => true, 'company' => $company, 'has_token' => $token !== '']);
    }

    /**
     * Saldo por empresa: valor do Nibo (último snapshot) e ajuste manual, se houver.
     * O ajuste NÃO altera o snapshot nem o Nibo; a tela o aplica sobre o saldo exibido.
     */
    public function saldoManual(): void
    {
        $out = [];
        $manuais = [];
        try {
            foreach (Database::fetchAll("SELECT company, valor, nibo_valor_ref, updated_at FROM finance_saldo_manual") as $r) $manuais[$r['company']] = $r;
        } catch (\Throwable $e) { self::log('saldoManual: ' . $e->getMessage()); }
        foreach (NiboService::companies() as $key => $label) {
            $row = NiboSyncSnapshot::latest($key);
            $nibo = $row ? (float) (NiboSyncSnapshot::decodePayload($row)['totals']['balance'] ?? 0) : 0.0;
            $m = $manuais[$key] ?? null;
            $out[$key] = [
                'label' => $label,
                'nibo' => $nibo,
                'manual' => $m ? ['valor' => (float) $m['valor'], 'nibo_ref' => $m['nibo_valor_ref'] !== null ? (float) $m['nibo_valor_ref'] : null, 'em' => $m['updated_at']] : null,
            ];
        }
        $this->json(['ok' => true, 'companies' => $out]);
    }

    /** Salva (ou remove, com valor vazio) o saldo manual de UMA empresa. POST: company, valor. */
    public function saldoSalvar(): void
    {
        if (!$this->isPost()) { $this->json(['ok' => false, 'error' => 'Método inválido.'], 400); return; }
        $company = (string) $this->input('company', '');
        if (!NiboService::isValidCompany($company)) { $this->json(['ok' => false, 'error' => 'Empresa inválida.'], 422); return; }
        $raw = trim((string) $this->input('valor', ''));
        try {
            if ($raw === '') {
                Database::query("DELETE FROM finance_saldo_manual WHERE company = ?", [$company]);
                self::log("Saldo manual removido ({$company}) por " . (Auth::user()['id'] ?? '?'));
                $this->json(['ok' => true, 'removido' => true]);
                return;
            }
            if (!is_numeric($raw)) { $this->json(['ok' => false, 'error' => 'Valor inválido.'], 422); return; }
            $valor = round((float) $raw, 2);
            $row = NiboSyncSnapshot::latest($company);
            $nibo = $row ? (float) (NiboSyncSnapshot::decodePayload($row)['totals']['balance'] ?? 0) : null;
            Database::query(
                "INSERT INTO finance_saldo_manual (company, valor, nibo_valor_ref, updated_by) VALUES (?, ?, ?, ?)
                 ON DUPLICATE KEY UPDATE valor = VALUES(valor), nibo_valor_ref = VALUES(nibo_valor_ref), updated_by = VALUES(updated_by)",
                [$company, $valor, $nibo, Auth::user()['id'] ?? null]
            );
            self::log("Saldo manual definido ({$company}): {$valor} (Nibo: " . ($nibo ?? 'n/d') . ") por " . (Auth::user()['id'] ?? '?'));
            $this->json(['ok' => true, 'valor' => $valor]);
        } catch (\Throwable $e) {
            self::log('saldoSalvar erro: ' . $e->getMessage());
            $this->json(['ok' => false, 'error' => 'Não foi possível salvar. A migration 059 foi executada?'], 500);
        }
    }

    /**
     * Carrega overrides + flags do banco e os mergeia nos lançamentos.
     * Chamado por data() e consolidated() antes de retornar o payload.
     * Não altera o snapshot — trabalha sobre uma cópia em memória.
     */
    private function applyInternalOverrides(array &$list, string $company): void
    {
        try {
            $rows = Database::fetchAll(
                "SELECT schedule_id, DATE_FORMAT(forecast_override,'%Y-%m-%d') AS forecast_override, note, COALESCE(updated_at, created_at) AS created_at
                 FROM finance_lancamento_overrides WHERE company=?",
                [$company]
            );
            $overIdx = [];
            foreach ($rows as $r) $overIdx[(string) $r['schedule_id']] = $r;
            $flags = Database::fetchAll(
                "SELECT schedule_id, created_by_name, created_at
                 FROM finance_lancamento_flags WHERE company=? AND flag_type='approved' AND removed_at IS NULL",
                [$company]
            );
            $flagIdx = [];
            foreach ($flags as $f) $flagIdx[(string) $f['schedule_id']] = $f;
            foreach ($list as &$x) {
                $sid = (string) ($x['id'] ?? '');
                if (isset($overIdx[$sid])) {
                    $ov = $overIdx[$sid];
                    // Guarda a previsão original do Nibo antes de aplicar a data interna (o Nibo não é alterado)
                    $x['forecast_nibo'] = $x['forecast_date'] ?? null;
                    $x['forecast_override_at'] = $ov['created_at'] ?? null;
                    $x['forecast_override'] = $ov['forecast_override'];
                    $x['forecast_override_note'] = $ov['note'] ?? null;
                    // Substitui forecast_date para cálculos/filtros na UI
                    $x['forecast_date'] = $ov['forecast_override'];
                    $x['date_changed'] = true;
                }
                if (isset($flagIdx[$sid])) {
                    $x['_approved'] = true;
                    $x['_approved_by'] = $flagIdx[$sid]['created_by_name'] ?? null;
                    $x['_approved_at'] = $flagIdx[$sid]['created_at'] ?? null;
                } else {
                    $x['_approved'] = false;
                }
            }
            unset($x);
        } catch (\Throwable $e) {
            self::log('applyInternalOverrides[' . $company . ']: ' . $e->getMessage());
        }
    }

    /**
     * Retorna o último snapshot como JSON. Para 'completo', consolida as
     * empresas cadastradas em tempo de leitura.
     */
    public function data(): void
    {
        $company = $this->resolveCompany('completo');

        if ($company === 'completo') {
            $merged = $this->consolidated();
            if ($merged === null) {
                $this->json(['ok' => true, 'has_data' => false]);
                return;
            }
            $this->json([
                'ok' => true,
                'has_data' => true,
                'synced_at' => $merged['generated_at'] ?? null,
                'data' => $merged,
            ]);
            return;
        }

        $latest = NiboSyncSnapshot::latest($company);
        if (!$latest) {
            $this->json(['ok' => true, 'has_data' => false]);
            return;
        }
        $payload = NiboSyncSnapshot::decodePayload($latest);
        $payload['payables'] = $payload['payables'] ?? [];
        $payload['receivables'] = $payload['receivables'] ?? [];
        $this->applyInternalOverrides($payload['payables'], $company);
        $this->applyInternalOverrides($payload['receivables'], $company);
        $this->json([
            'ok' => true,
            'has_data' => true,
            'synced_at' => $latest['created_at'],
            'data' => $payload,
        ]);
    }

    /**
     * Consolida os últimos snapshots de todas as empresas numa estrutura só.
     * Marca cada lançamento/conta com a empresa de origem.
     */
    private function consolidated(): ?array
    {
        $payables = $receivables = $accounts = [];
        $balance = 0.0;
        $ccMap = [];
        $contactMap = [];
        $latestAt = null;
        $found = false;

        foreach (array_keys(NiboService::companies()) as $key) {
            $row = NiboSyncSnapshot::latest($key);
            if (!$row) continue;
            $found = true;
            $p = NiboSyncSnapshot::decodePayload($row);
            $label = NiboService::companies()[$key];

            // Overrides/aprovações internos desta empresa são aplicados ANTES de marcar a empresa (cópia em memória)
            $pp = $p['payables'] ?? [];
            $rr = $p['receivables'] ?? [];
            $this->applyInternalOverrides($pp, $key);
            $this->applyInternalOverrides($rr, $key);
            foreach ($pp as $x) { $x['company'] = $key; $x['company_label'] = $label; $payables[] = $x; }
            foreach ($rr as $x) { $x['company'] = $key; $x['company_label'] = $label; $receivables[] = $x; }
            foreach (($p['accounts'] ?? []) as $a) { $a['company'] = $key; $a['company_label'] = $label; $accounts[] = $a; }
            $balance += (float) ($p['totals']['balance'] ?? 0);

            foreach (($p['filters']['costcenters'] ?? []) as $cc) { if (!empty($cc['id'])) $ccMap[$cc['id']] = $cc['name']; }
            foreach (($p['filters']['contacts'] ?? []) as $ct) { if (!empty($ct['id'])) $contactMap[$ct['id']] = $ct['name']; }
            if (!isset($catMap)) $catMap = [];
            foreach (($p['filters']['categories'] ?? []) as $ca) { if (!empty($ca['id'])) $catMap[$ca['id']] = $ca['name']; }

            if ($latestAt === null || ($row['created_at'] ?? '') > $latestAt) $latestAt = $row['created_at'] ?? null;
        }

        if (!$found) return null;

        $toList = function (array $m) {
            $out = [];
            foreach ($m as $id => $name) $out[] = ['id' => $id, 'name' => $name];
            usort($out, fn($a, $b) => strcasecmp($a['name'], $b['name']));
            return $out;
        };

        return [
            'generated_at' => $latestAt,
            'masters' => [],
            'filters' => [
                'costcenters' => $toList($ccMap),
                'contacts'    => $toList($contactMap),
                'categories'  => $toList($catMap ?? []),
            ],
            'accounts'    => $accounts,
            'payables'    => $payables,
            'receivables' => $receivables,
            'totals' => [
                'balance'     => $balance,
                'payables'    => count($payables),
                'receivables' => count($receivables),
            ],
            'errors' => [],
        ];
    }

    // ═══════════════════════════════════════════════════════════════════
    // SYNC EM ETAPAS (evita timeout do proxy). Orquestrado pelo navegador:
    // syncStart → syncPage (várias) → syncFinish. Cada chamada é curta.
    // Sempre associada a UMA empresa (não se sincroniza 'completo').
    // ═══════════════════════════════════════════════════════════════════

    public function syncStart(): void
    {
        if (!$this->isPost()) { $this->json(['ok' => false, 'error' => 'Método inválido.'], 400); return; }
        $company = $this->resolveCompany('brooks');
        if ($company === 'completo') {
            $this->json(['ok' => false, 'error' => 'Selecione uma empresa específica para atualizar.'], 422);
            return;
        }
        if (NiboService::token($company) === '') {
            $this->json(['ok' => false, 'error' => 'Token do Nibo não configurado para esta empresa. Cadastre o token nesta aba.'], 422);
            return;
        }
        @set_time_limit(60);

        $from = $this->input('from', '2025-12-01');
        try {
            $bal = NiboService::accountsBalance(null, $company);
        } catch (\Throwable $e) {
            self::log("syncStart[{$company}] erro saldo: " . $e->getMessage());
            $bal = ['accounts' => [], 'balance' => 0];
        }

        $_SESSION['finance_sync'] = [
            'company' => $company,
            'from' => $from,
            'accounts' => $bal['accounts'],
            'balance' => $bal['balance'],
            'payables' => [],
            'receivables' => [],
            'started_at' => date('Y-m-d H:i:s'),
        ];
        self::log("syncStart[{$company}] from={$from} contas=" . count($bal['accounts']) . " saldo={$bal['balance']}");
        $this->json(['ok' => true, 'company' => $company, 'accounts' => count($bal['accounts']), 'balance' => $bal['balance']]);
    }

    public function syncPage(): void
    {
        if (!$this->isPost()) { $this->json(['ok' => false, 'error' => 'Método inválido.'], 400); return; }
        if (empty($_SESSION['finance_sync'])) {
            $this->json(['ok' => false, 'error' => 'Sessão de sincronização não iniciada.'], 409);
            return;
        }
        @set_time_limit(60);

        $company = $_SESSION['finance_sync']['company'] ?? 'brooks';
        $typeIn = (string) $this->input('type', 'payable');
        $type = $typeIn === 'receivable' ? 'receivable' : ($typeIn === 'payment' ? 'payment' : 'payable');
        $skip = max(0, (int) $this->input('skip', 0));
        $pageSize = 100;
        $from = $_SESSION['finance_sync']['from'] ?? '2025-12-01';

        // Pagamentos realizados (GET /payments): datas reais de baixa por scheduleId
        if ($type === 'payment') {
            if ($skip === 0) $_SESSION['finance_sync']['payments'] = [];
            try {
                $res = NiboService::paymentsPage($skip, $from, null, $pageSize, $company);
            } catch (\Throwable $e) {
                self::log("syncPage[{$company}] payments skip={$skip} ERRO: " . $e->getMessage());
                $this->json(['ok' => false, 'error' => $e->getMessage(), 'type' => $type, 'skip' => $skip], 502);
                return;
            }
            foreach ($res['items'] as $p) $_SESSION['finance_sync']['payments'][] = $p;
            $received = $res['received'];
            $total = $res['total'];
            $accumulated = count($_SESSION['finance_sync']['payments']);
            $this->json([
                'ok' => true, 'type' => 'payment', 'received' => $received, 'accumulated' => $accumulated,
                'total' => $total, 'next_skip' => $skip + $pageSize,
                'done' => ($received < $pageSize) || ($total !== null && ($skip + $received) >= $total) || ($skip >= 100000),
            ]);
            return;
        }

        try {
            $res = NiboService::schedulePage($type, $skip, $from, null, $pageSize, $company);
        } catch (\Throwable $e) {
            self::log("syncPage[{$company}] {$type} skip={$skip} ERRO: " . $e->getMessage());
            $this->json(['ok' => false, 'error' => $e->getMessage(), 'type' => $type, 'skip' => $skip], 502);
            return;
        }

        $items = $res['items'] ?? [];
        $received = $res['received'] ?? count($items);
        $total = $res['total'] ?? null;
        $pagingReliable = $res['paging_reliable'] ?? true;

        $bucket = $type === 'receivable' ? 'receivables' : 'payables';
        foreach ($items as $it) $_SESSION['finance_sync'][$bucket][] = $it;
        $accumulated = count($_SESSION['finance_sync'][$bucket]);

        // Critérios de término (evita loop infinito):
        //  - página incompleta (menos que o pageSize), OU
        //  - já acumulamos tudo que a API informou (count), OU
        //  - a paginação não é confiável (sem $skip) — pega só a 1ª página, OU
        //  - trava dura por segurança (evita loop caso a API repita itens)
        $done = ($received < $pageSize)
            || (!$pagingReliable)
            || ($total !== null && $accumulated >= $total)
            || ($skip >= 100000);

        $this->json([
            'ok' => true,
            'type' => $type,
            'received' => $received,
            'accumulated' => $accumulated,
            'total' => $total,
            'next_skip' => $skip + $pageSize,
            'done' => $done,
        ]);
    }

    public function syncFinish(): void
    {
        if (!$this->isPost()) { $this->json(['ok' => false, 'error' => 'Método inválido.'], 400); return; }
        if (empty($_SESSION['finance_sync'])) {
            $this->json(['ok' => false, 'error' => 'Sessão de sincronização não iniciada.'], 409);
            return;
        }
        @set_time_limit(120);

        $acc = $_SESSION['finance_sync'];
        $company = $acc['company'] ?? 'brooks';
        $payables = $acc['payables'] ?? [];
        $receivables = $acc['receivables'] ?? [];
        $accounts = $acc['accounts'] ?? [];
        $balance = $acc['balance'] ?? 0;

        // ── Rastreabilidade de mudanças de data de vencimento ──────────
        // Compara com o snapshot anterior da mesma empresa. Preserva a data
        // original (original_due_date) e guarda o histórico de alterações.
        $prevRow = NiboSyncSnapshot::latest($company);
        $prevById = [];
        if ($prevRow) {
            $prevPayload = NiboSyncSnapshot::decodePayload($prevRow);
            foreach (array_merge($prevPayload['payables'] ?? [], $prevPayload['receivables'] ?? []) as $px) {
                if (!empty($px['id'])) $prevById[(string) $px['id']] = $px;
            }
        }
        $nowStamp = date('Y-m-d H:i:s');
        $applyTracking = function (array &$list) use ($prevById, $nowStamp) {
            foreach ($list as &$x) {
                $id = isset($x['id']) ? (string) $x['id'] : '';
                $prev = $id !== '' ? ($prevById[$id] ?? null) : null;

                // O que muda ao postergar é a data PREVISTA (forecast_date).
                // O vencimento (due_date) é fixo. Rastreamos o previsto.
                $curForecast = $x['forecast_date'] ?? $x['due_date'] ?? null;

                // Previsto original: herda do anterior; se não existir, é o atual
                $x['original_forecast_date'] = $prev['original_forecast_date']
                    ?? ($prev['forecast_date'] ?? $prev['due_date'] ?? $curForecast);
                $x['date_history'] = $prev['date_history'] ?? [];

                // Detecta alteração da data PREVISTA entre sincronizações
                $prevForecast = $prev['forecast_date'] ?? $prev['due_date'] ?? null;
                if ($prev && !empty($prevForecast) && !empty($curForecast)
                    && substr($prevForecast, 0, 10) !== substr($curForecast, 0, 10)) {
                    $x['date_history'][] = [
                        'from' => substr($prevForecast, 0, 10),
                        'to' => substr($curForecast, 0, 10),
                        'at' => $nowStamp,
                    ];
                }
                $x['date_changed'] = !empty($x['date_history']);
                $x['previous_forecast_date'] = $prevForecast;
            }
            unset($x);
        };
        $applyTracking($payables);
        $applyTracking($receivables);

        // ── Data real de pagamento (GET /payments, campo "date") ──────────
        // Anexa a cada débito: payments[] (data/valor de cada baixa) e payment_date (última baixa).
        // Não altera due_date nem forecast_date: previsto e pago ficam em campos separados.
        $payByScheduleId = [];
        foreach (($acc['payments'] ?? []) as $p) {
            $payByScheduleId[(string) $p['schedule_id']][] = ['date' => $p['date'], 'value' => $p['value']];
        }
        $semDataPagamento = 0;
        foreach ($payables as &$px) {
            $list = $payByScheduleId[(string) ($px['id'] ?? '')] ?? [];
            if ($list) {
                usort($list, fn($a, $b) => strcmp($a['date'], $b['date']));
                $px['payments'] = $list;
                $px['payment_date'] = end($list)['date'];
            } elseif (($px['status'] ?? '') === 'paid') {
                $semDataPagamento++;
            }
        }
        unset($px);
        self::log("syncFinish[{$company}] pagamentos: " . count($acc['payments'] ?? []) . " baixas; pagos sem data de pagamento: {$semDataPagamento}");
        
        // NOVO: Expande lançamentos com rateio por centro de custo
        $expandRateio = function (array $list): array {
            $expanded = [];
            foreach ($list as $item) {
                $costCenters = $item['cost_centers'] ?? [];
                $hasRateio = !empty($costCenters) && count($costCenters) > 1;
                
                if ($hasRateio) {
                    $valorTotal = (float) $item['value'];
                    $rateioItems = [];
                    $somaOutros = 0;
                    $totalCCs = count($costCenters);
                    
                    // Log SOMENTE para lançamento específico (MARCIO LUIZ) para debug
                    $descricao = $item['description'] ?? '';
                    $contactName = $item['contact_name'] ?? '';
                    $logThis = (stripos($descricao, 'MARCIO') !== false || stripos($contactName, 'MARCIO') !== false);
                    
                    if ($logThis) {
                        self::log("════════════════════════════════════════════");
                        self::log("🔍 DEBUG RATEIO MARCIO LUIZ - AJUSTE PRIMEIRO CC");
                        self::log("  Descrição: " . $descricao);
                        self::log("  Fornecedor: " . $contactName);
                        self::log("  Valor TOTAL original: R$ " . number_format($valorTotal, 2, ',', '.'));
                        self::log("  Quantidade de centros de custo: " . $totalCCs);
                        self::log("  ─────────────────────────────────────────");
                    }
                    
                    // PRIMEIRA PASSAGEM: calcula todos EXCETO o primeiro
                    for ($idx = 1; $idx < $totalCCs; $idx++) {
                        $cc = $costCenters[$idx];
                        $percentual = (float) ($cc['percent'] ?? 0);
                        $valorRateado = round($valorTotal * ($percentual / 100), 2);
                        $somaOutros += $valorRateado;
                        
                        $rateioItems[$idx] = [
                            'cc' => $cc,
                            'valor' => $valorRateado,
                            'idx' => $idx,
                            'ajustado' => false,
                        ];
                    }
                    
                    // PRIMEIRO CC: ajusta para fechar o total
                    $cc = $costCenters[0];
                    $valorPrimeiro = round($valorTotal - $somaOutros, 2);
                    $rateioItems[0] = [
                        'cc' => $cc,
                        'valor' => $valorPrimeiro,
                        'idx' => 0,
                        'ajustado' => true,
                    ];
                    
                    // Log e criação dos lançamentos
                    foreach ($rateioItems as $item_rateio) {
                        $cc = $item_rateio['cc'];
                        $valorRateado = $item_rateio['valor'];
                        $idx = $item_rateio['idx'];
                        
                        if ($logThis) {
                            self::log("  Centro de Custo " . ($idx + 1) . ":");
                            self::log("    Nome: " . ($cc['name'] ?? 'sem nome'));
                            self::log("    Percentual: " . ($cc['percent'] ?? 0) . "%");
                            self::log("    Valor API Nibo: R$ " . number_format((float)($cc['value'] ?? 0), 2, ',', '.'));
                            self::log("    Valor FINAL: R$ " . number_format($valorRateado, 2, ',', '.'));
                            if ($item_rateio['ajustado']) {
                                self::log("    ✓ AJUSTADO (primeiro CC = total - soma dos demais)");
                            }
                            self::log("  ─────────────────────────────────────────");
                        }
                        
                        $expandedItem = $item;
                        $expandedItem['value'] = $valorRateado;
                        $expandedItem['cost_center_id'] = $cc['id'] ?? $item['cost_center_id'];
                        $expandedItem['cost_center'] = $cc['name'] ?? $item['cost_center'];
                        $expandedItem['_rateado'] = true;
                        $expandedItem['_valor_original'] = $valorTotal;
                        $expandedItem['_percent'] = $cc['percent'] ?? 0;
                        
                        $expanded[] = $expandedItem;
                    }
                    
                    if ($logThis) {
                        $somaTotal = array_sum(array_column($rateioItems, 'valor'));
                        self::log("  Total verificado: R$ " . number_format($somaTotal, 2, ',', '.'));
                        self::log("════════════════════════════════════════════");
                    }
                } else {
                    // Lançamento sem rateio, mantém como está
                    $item['_rateado'] = false;
                    $expanded[] = $item;
                }
            }
            
            error_log("[FinanceSync] Total expandido: " . count($list) . " -> " . count($expanded) . " lançamentos");
            return $expanded;
        };
        
        $payables = $expandRateio($payables);
        $receivables = $expandRateio($receivables);
        
        // Log para debug
        $rateadosCount = count(array_filter($payables, fn($x) => $x['_rateado'] ?? false));
        self::log("Expansão de rateio: {$rateadosCount} lançamentos rateados de " . count($payables) . " a pagar");

        $ccMap = [];
        $contactMap = [];
        $catMap = [];
        foreach (array_merge($payables, $receivables) as $x) {
            if (!empty($x['cost_center_id']) && !empty($x['cost_center']) && $x['cost_center'] !== '—') {
                $ccMap[(string) $x['cost_center_id']] = $x['cost_center'];
            }
            if (!empty($x['contact_id']) && !empty($x['contact_name']) && $x['contact_name'] !== '—') {
                $contactMap[(string) $x['contact_id']] = $x['contact_name'];
            }
            if (!empty($x['category_id']) && !empty($x['category']) && $x['category'] !== '—') {
                $catMap[(string) $x['category_id']] = $x['category'];
            }
        }
        $toList = function (array $m) {
            $out = [];
            foreach ($m as $id => $name) $out[] = ['id' => $id, 'name' => $name];
            usort($out, fn($a, $b) => strcasecmp($a['name'], $b['name']));
            return $out;
        };

        $result = [
            'ok' => true,
            'generated_at' => date('Y-m-d H:i:s'),
            'masters' => [],
            'filters' => [
                'costcenters' => $toList($ccMap),
                'contacts'    => $toList($contactMap),
                'categories'  => $toList($catMap),
            ],
            'accounts'    => $accounts,
            'payables'    => $payables,
            'receivables' => $receivables,
            'totals' => [
                'balance'     => $balance,
                'payables'    => count($payables),
                'receivables' => count($receivables),
            ],
            'errors' => [],
        ];

        $createdBy = Auth::user()['name'] ?? 'Sistema';
        $niboSnapId = 0;
        try {
            $niboSnapId = NiboSyncSnapshot::store($result, $createdBy, $company);
        } catch (\Throwable $e) {
            self::log("syncFinish[{$company}] erro ao salvar: " . $e->getMessage());
            $this->json(['ok' => false, 'error' => 'Falha ao salvar os dados: ' . $e->getMessage()], 500);
            return;
        }

        self::log(sprintf('syncFinish[%s] OK — payables=%d receivables=%d contas=%d', $company, count($payables), count($receivables), count($accounts)));
        unset($_SESSION['finance_sync']);

        // Congela uma fotografia imutável desta sincronização (nunca altera snapshots anteriores)
        $painelSnapId = null;
        $painelSnapErro = null;
        try {
            if ($niboSnapId > 0) $painelSnapId = \App\Services\PainelSnapshotService::criar($niboSnapId, $company);
        } catch (\Throwable $e) {
            $painelSnapErro = $e->getMessage();
            self::log("syncFinish[{$company}] snapshot do painel NÃO gerado: " . $painelSnapErro);
        }

        // Atualiza a visão ATUAL da previsão semanal com os novos dados (não afeta o resultado do sync)
        try {
            \App\Services\PrevisaoSemanalService::recalcularTodas();
        } catch (\Throwable $e) {
            self::log("syncFinish[{$company}] previsão semanal não recalculada: " . $e->getMessage());
        }

        $this->json([
            'ok' => true, 'company' => $company, 'synced_at' => $result['generated_at'], 'data' => $result,
            // Rastreabilidade: informa se a fotografia histórica foi gravada (null + erro = falhou; o sync em si não é afetado)
            'painel_snapshot_id' => $painelSnapId, 'painel_snapshot_erro' => $painelSnapErro,
        ]);
    }

    // ═══════════════════════════════════════════════════════════════════
    // OVERRIDES INTERNOS (forecast_date, aprovação)
    // Nunca alteram o snapshot nem o Nibo — somente leitura da integração.
    // ═══════════════════════════════════════════════════════════════════

    /** Retorna overrides + flags para a empresa/companies carregadas (GET: company). */
    public function overridesList(): void
    {
        $company = $this->resolveCompany('completo');
        try {
            $companies = $company === 'completo' ? array_keys(NiboService::companies()) : [$company];
            $ph = implode(',', array_fill(0, count($companies), '?'));
            $overrides = Database::fetchAll(
                "SELECT company, schedule_id, DATE_FORMAT(forecast_override,'%Y-%m-%d') AS forecast_override, note, created_by, created_at
                 FROM finance_lancamento_overrides WHERE company IN ($ph)",
                $companies
            );
            $flags = Database::fetchAll(
                "SELECT company, schedule_id, flag_type, note, created_by_name, created_at
                 FROM finance_lancamento_flags
                 WHERE company IN ($ph) AND removed_at IS NULL",
                $companies
            );
            $this->json(['ok' => true, 'overrides' => $overrides, 'flags' => $flags]);
        } catch (\Throwable $e) {
            self::log('overridesList: ' . $e->getMessage());
            $this->json(['ok' => true, 'overrides' => [], 'flags' => [], 'error' => $e->getMessage()]);
        }
    }

    /** Salva ou atualiza o override de forecast_date de um lançamento. POST: company, schedule_id, forecast_date, note. */
    public function overrideSalvar(): void
    {
        if (!$this->isPost()) { $this->json(['ok' => false, 'error' => 'Método inválido.'], 400); return; }
        $company     = (string) $this->input('company', '');
        $scheduleId  = trim((string) $this->input('schedule_id', ''));
        $rawDate     = trim((string) $this->input('forecast_date', ''));
        $note        = trim((string) $this->input('note', ''));
        if (!NiboService::isValidCompany($company) || !$scheduleId) {
            $this->json(['ok' => false, 'error' => 'Dados incompletos.'], 422); return;
        }
        if ($rawDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawDate)) {
            $this->json(['ok' => false, 'error' => 'Formato de data inválido (YYYY-MM-DD).'], 422); return;
        }
        $user = Auth::user();
        $userId = $user['id'] ?? null;
        $userName = $user['name'] ?? null;
        try {
            // Forecast anterior (para o log)
            $prev = Database::fetch(
                "SELECT DATE_FORMAT(forecast_override,'%Y-%m-%d') AS f FROM finance_lancamento_overrides WHERE company=? AND schedule_id=?",
                [$company, $scheduleId]
            );
            // Previsão anterior: a interna (se havia) ou a data que a tela mostrava (previsão do Nibo)
            $fromCli = trim((string) $this->input('from_date', ''));
            $fromDate = $prev ? $prev['f'] : (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromCli) ? $fromCli : null);
            $niboCli = trim((string) $this->input('nibo_date', ''));

            if ($rawDate === '') {
                // Remove o override
                Database::query(
                    "DELETE FROM finance_lancamento_overrides WHERE company=? AND schedule_id=?",
                    [$company, $scheduleId]
                );
            } else {
                Database::query(
                    "INSERT INTO finance_lancamento_overrides (company, schedule_id, forecast_override, note, created_by)
                     VALUES (?,?,?,?,?)
                     ON DUPLICATE KEY UPDATE forecast_override=VALUES(forecast_override), note=VALUES(note), created_by=VALUES(created_by)",
                    [$company, $scheduleId, $rawDate, $note ?: null, $userId]
                );
            }
            // Remoção do ajuste também fica no histórico (volta à previsão do Nibo)
            if ($rawDate === '' && $prev && preg_match('/^\d{4}-\d{2}-\d{2}$/', $niboCli)) {
                Database::query(
                    "INSERT INTO finance_postponement_log (company, schedule_id, from_date, to_date, origem, note, created_by, created_by_name)
                     VALUES (?,?,?,?,'manual',?,?,?)",
                    [$company, $scheduleId, $fromDate, $niboCli, trim('Ajuste removido: voltou à previsão do Nibo. ' . $note), $userId, $userName]
                );
            }
            // Grava no log de postergação
            if ($rawDate !== '' && $rawDate !== $fromDate) {
                Database::query(
                    "INSERT INTO finance_postponement_log (company, schedule_id, from_date, to_date, origem, note, created_by, created_by_name)
                     VALUES (?,?,?,?,'manual',?,?,?)",
                    [$company, $scheduleId, $fromDate ?: null, $rawDate, $note ?: null, $userId, $userName]
                );
            }
            $this->json(['ok' => true, 'removed' => $rawDate === '']);
        } catch (\Throwable $e) {
            self::log('overrideSalvar erro: ' . $e->getMessage());
            $this->json(['ok' => false, 'error' => 'Não foi possível salvar. As migrations 061/062 foram executadas?'], 500);
        }
    }

    /** Retorna o histórico completo de postergações de um lançamento (GET: company, schedule_id). */
    public function overrideHistorico(): void
    {
        $company    = $this->resolveCompany('brooks');
        $scheduleId = trim((string) $this->input('schedule_id', ''));
        if (!$scheduleId) { $this->json(['ok' => false, 'error' => 'schedule_id obrigatório.'], 422); return; }
        try {
            $rows = Database::fetchAll(
                "SELECT from_date, to_date, origem, note, created_by_name, created_at
                 FROM finance_postponement_log
                 WHERE company=? AND schedule_id=? ORDER BY created_at ASC",
                [$company, $scheduleId]
            );
            $this->json(['ok' => true, 'historico' => $rows]);
        } catch (\Throwable $e) {
            $this->json(['ok' => true, 'historico' => [], 'error' => $e->getMessage()]);
        }
    }

    /** Aprova ou remove aprovação de um lançamento. POST: company, schedule_id, action=approve|remove, note. */
    public function flagSalvar(): void
    {
        if (!$this->isPost()) { $this->json(['ok' => false, 'error' => 'Método inválido.'], 400); return; }
        $company    = (string) $this->input('company', '');
        $scheduleId = trim((string) $this->input('schedule_id', ''));
        $action     = (string) $this->input('action', 'approve');
        $note       = trim((string) $this->input('note', ''));
        if (!NiboService::isValidCompany($company) || !$scheduleId) {
            $this->json(['ok' => false, 'error' => 'Dados incompletos.'], 422); return;
        }
        $user = Auth::user(); $userId = $user['id'] ?? null; $userName = $user['name'] ?? null;
        try {
            if ($action === 'remove') {
                Database::query(
                    "UPDATE finance_lancamento_flags SET removed_at=NOW(), removed_by=?, removed_by_name=?
                     WHERE company=? AND schedule_id=? AND flag_type='approved' AND removed_at IS NULL",
                    [$userId, $userName, $company, $scheduleId]
                );
            } else {
                // Verifica se já existe ativa
                $ex = Database::fetch(
                    "SELECT id FROM finance_lancamento_flags WHERE company=? AND schedule_id=? AND flag_type='approved' AND removed_at IS NULL",
                    [$company, $scheduleId]
                );
                if (!$ex) {
                    Database::insert('finance_lancamento_flags', [
                        'company' => $company, 'schedule_id' => $scheduleId, 'flag_type' => 'approved',
                        'note' => $note ?: null, 'created_by' => $userId, 'created_by_name' => $userName,
                    ]);
                }
            }
            $this->json(['ok' => true]);
        } catch (\Throwable $e) {
            self::log('flagSalvar erro: ' . $e->getMessage());
            $this->json(['ok' => false, 'error' => 'Não foi possível salvar. A migration 063 foi executada?'], 500);
        }
    }

    /**
     * Lista de alterações internas para o resumo da contabilidade.
     * GET: company, de (YYYY-MM-DD), ate, apenas_nao_comunicados (0|1).
     */
    public function contabilidadeLista(): void
    {
        $company = $this->resolveCompany('completo');
        $de     = (string) $this->input('de',   date('Y-m-01'));
        $ate    = (string) $this->input('ate',   date('Y-m-t'));
        $apenasNaoComun = (bool) $this->input('apenas_nao_comunicados', '0');
        try {
            $companies = $company === 'completo' ? array_keys(NiboService::companies()) : [$company];
            $ph = implode(',', array_fill(0, count($companies), '?'));
            $where = "company IN ($ph) AND created_at BETWEEN ? AND ?";
            $params = array_merge($companies, [$de . ' 00:00:00', $ate . ' 23:59:59']);
            if ($apenasNaoComun) { $where .= ' AND comunicado=0'; }
            $log = Database::fetchAll(
                "SELECT company, schedule_id, from_date, to_date, origem, note, created_by_name, created_at, comunicado
                 FROM finance_postponement_log WHERE $where ORDER BY created_at ASC",
                $params
            );
            $flagWhere = "company IN ($ph) AND created_at BETWEEN ? AND ?";
            $flags = Database::fetchAll(
                "SELECT company, schedule_id, flag_type, note, created_by_name, created_at, removed_at, removed_by_name
                 FROM finance_lancamento_flags WHERE $flagWhere ORDER BY created_at ASC",
                array_merge($companies, [$de . ' 00:00:00', $ate . ' 23:59:59'])
            );
            $this->json(['ok' => true, 'postergacoes' => $log, 'flags' => $flags]);
        } catch (\Throwable $e) {
            self::log('contabilidadeLista: ' . $e->getMessage());
            $this->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /** Marca registros de postergação como comunicados. POST: ids (JSON array de int). */
    public function contabilidadeMarcarComunicado(): void
    {
        if (!$this->isPost()) { $this->json(['ok' => false, 'error' => 'Método inválido.'], 400); return; }
        $idsRaw = (string) $this->input('ids', '[]');
        $ids = array_values(array_filter(array_map('intval', json_decode($idsRaw, true) ?: []), fn($v) => $v > 0));
        if (!$ids) { $this->json(['ok' => true, 'n' => 0]); return; }
        try {
            $ph = implode(',', array_fill(0, count($ids), '?'));
            Database::query("UPDATE finance_postponement_log SET comunicado=1, comunicado_em=NOW() WHERE id IN ($ph) AND comunicado=0", $ids);
            $this->json(['ok' => true, 'n' => count($ids)]);
        } catch (\Throwable $e) {
            $this->json(['ok' => false, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Histórico de sincronizações (data/hora + resumo).
     */
    public function history(): void
    {
        $company = $this->resolveCompany('completo');
        $rows = NiboSyncSnapshot::history(30, $company === 'completo' ? null : $company);
        foreach ($rows as &$r) {
            $r['totals'] = json_decode($r['totals_json'] ?? '', true) ?: [];
            unset($r['totals_json']);
        }
        $this->json(['ok' => true, 'history' => $rows]);
    }

    private static function logFile(): string
    {
        $dir = ROOT_PATH . '/storage/logs';
        if (!is_dir($dir)) @mkdir($dir, 0775, true);
        return $dir . '/finance_sync.log';
    }

    private static function log(string $message): void
    {
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        @file_put_contents(self::logFile(), $line, FILE_APPEND | LOCK_EX);
        error_log('[finance] ' . $message);
    }

    public function logs(): void
    {
        $file = self::logFile();
        if (!is_file($file)) {
            $this->json(['ok' => true, 'lines' => [], 'message' => 'Nenhum log ainda.']);
            return;
        }
        $content = @file_get_contents($file);
        $lines = $content !== false ? explode(PHP_EOL, trim($content)) : [];
        $lines = array_slice($lines, -200);
        $this->json(['ok' => true, 'lines' => $lines]);
    }

    public function clearLogs(): void
    {
        @file_put_contents(self::logFile(), '');
        $this->json(['ok' => true]);
    }

    /**
     * Retorna as categorias do Nibo para uma empresa — usadas no filtro da tela de Financeiro.
     * Lê do snapshot (campo filters.categories) ou do cache do NiboCategoriesService.
     */
    public function categories(): void
    {
        $company = $this->resolveCompany('brooks');

        // 1. Tenta pegar do snapshot (já salvo, sem nova chamada à API)
        if ($company !== 'completo') {
            $snapshot = NiboSyncSnapshot::latest($company);
            if ($snapshot) {
                $payload = NiboSyncSnapshot::decodePayload($snapshot);
                $cats = $payload['filters']['categories'] ?? [];
                if (!empty($cats)) {
                    $this->json(['ok' => true, 'company' => $company, 'categories' => $cats]);
                    return;
                }
            }
        }

        // 2. Fallback: NiboCategoriesService (cache local ou API)
        try {
            $map = \App\Services\NiboCategoriesService::mapa($company === 'completo' ? 'brooks' : $company);
            $cats = [];
            foreach ($map as $id => $info) {
                $cats[] = ['id' => $id, 'name' => $info['nome'], 'type' => $info['tipo'], 'path' => $info['caminho']];
            }
            usort($cats, fn($a, $b) => strcasecmp($a['name'], $b['name']));
            $this->json(['ok' => true, 'company' => $company, 'categories' => $cats]);
        } catch (\Throwable $e) {
            $this->json(['ok' => true, 'company' => $company, 'categories' => [], 'error' => $e->getMessage()]);
        }
    }
}
