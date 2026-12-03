<?php $pageTitle = 'Painel de Obras'; $currentPage = 'painel_obras'; ?>
<?php ob_start(); ?>
<link rel="stylesheet" href="/assets/css/painel-obras-light.css">
<style>
/* Override do layout para tema escuro nesta página */
.main-content { background: #f8f9fa !important; }
body { background: #f8f9fa !important; }
.top-bar { background: #ffffff !important; color: #1e293b !important; box-shadow: none !important; border-bottom: 1px solid #1e293b !important; }
.top-bar h5 { color: #0f172a !important; }
.top-bar .text-muted { color: #64748b !important; }
.top-bar .badge { background: rgba(59,130,246,.2) !important; color: #93c5fd !important; }

/* Design System */
:root {
  --po-bg:#f8f9fa; --po-card:#ffffff; --po-input:#f1f5f9;
  --po-border:#1e293b; --po-txt:#1e293b; --po-txt2:#64748b;
  --po-blue:#3b82f6; --po-blue-t:#2563eb; --po-cyan:#22d3ee;
  --po-green:#10b981; --po-green-t:#059669;
  --po-yellow:#f59e0b; --po-yellow-t:#d97706;
  --po-red:#ef4444; --po-red-t:#dc2626;
  --po-gray:#64748b; --po-gray2:#334155;
}
#po { font-family:'Inter',system-ui,sans-serif; font-variant-numeric:tabular-nums; color:var(--po-txt); padding-bottom:48px; }
.po-card { background:var(--po-card); border:1px solid var(--po-border); border-radius:16px; padding:20px; box-shadow:0 8px 24px rgba(0,0,0,.25); }
.po-pill { display:inline-flex;align-items:center;gap:5px;font-size:11px;font-weight:600;padding:2px 8px;border-radius:20px; }
.po-pill .dot { width:6px;height:6px;border-radius:50%; }
.po-pill.ok     { color:var(--po-green-t); background:rgba(16,185,129,.14); }
.po-pill.warn   { color:var(--po-yellow-t);background:rgba(245,158,11,.14); }
.po-pill.danger { color:var(--po-red-t);   background:rgba(239,68,68,.14); }
.po-pill.info   { color:#93c5fd;           background:rgba(59,130,246,.14); }
.po-pill.pending{ color:#cbd5e1;           background:rgba(100,116,139,.14);}
.po-badge-ref { font-size:11px;font-weight:600;padding:2px 8px;border-radius:8px;color:#67e8f9;background:rgba(103,232,249,.12); }
.po-badge-con { font-size:11px;font-weight:600;padding:2px 8px;border-radius:8px;color:#93c5fd;background:rgba(147,197,253,.14); }
.po-btn { display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:12px;font-size:13px;font-weight:600;cursor:pointer;border:none; }
.po-btn-primary { background:linear-gradient(135deg,var(--po-blue),var(--po-cyan));color:#fff;box-shadow:0 4px 12px rgba(59,130,246,.3); }
.po-btn-ghost   { background:var(--po-card);border:1px solid var(--po-border);color:var(--po-txt); }
.po-btn:hover   { opacity:.85; }
.po-input-dark  { background:var(--po-input);border:1px solid var(--po-border);color:var(--po-txt);border-radius:8px;padding:7px 12px;outline:none;font-size:13px; }
.po-input-dark:focus { border-color:var(--po-blue); }
.po-subnav { display:flex;gap:6px;flex-wrap:wrap;margin-bottom:20px; }
.po-subnav a { font-size:13px;padding:6px 14px;border-radius:8px;color:var(--po-txt2);text-decoration:none;border:1px solid var(--po-border);transition:all .15s; }
.po-subnav a:hover,.po-subnav a.active { background:rgba(59,130,246,.12);color:var(--po-blue-t);border-color:rgba(59,130,246,.3); }
/* KPIs */
.po-kpis { display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-bottom:20px; }
@media(max-width:1280px){.po-kpis{grid-template-columns:repeat(3,1fr);}}
@media(max-width:760px) {.po-kpis{grid-template-columns:repeat(2,1fr);}}
.po-kpi { position:relative; }
#kpi-1 { display:none; } /* Orçamento Estimado: oculto a pedido */
.po-kpi-icon { width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:17px;margin-bottom:10px; }
.po-kpi-pill { position:absolute;top:16px;right:16px;font-size:10px;font-weight:600;padding:2px 8px;border-radius:20px; }
.po-kpi-label { font-size:12px;color:var(--po-txt2);margin-bottom:4px; }
.po-kpi-value { font-size:22px;font-weight:700;color:#0f172a;line-height:1.1; }
.po-kpi-bar   { height:6px;background:rgba(255,255,255,.07);border-radius:3px;margin-top:10px;overflow:hidden; }
.po-kpi-bar-fill { height:100%;border-radius:3px;transition:width .9s ease; }
.po-kpi-note  { font-size:11px;color:var(--po-txt2);margin-top:5px; }
/* Alertas */
.po-alertas { display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px; }
@media(max-width:1280px){.po-alertas{grid-template-columns:repeat(2,1fr);}}
@media(max-width:760px) {.po-alertas{grid-template-columns:1fr;}}
.po-alerta-card { border-left:3px solid var(--po-red); }
.po-alerta-card.warn { border-left-color:var(--po-yellow); }
/* Tabela */
.po-table-wrap { overflow-x:auto; }
.po-table { width:100%;border-collapse:collapse; }
.po-table th { font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:var(--po-txt2);padding:10px 14px;border-bottom:1px solid var(--po-border);white-space:nowrap; }
.po-table th.r,.po-table td.r { text-align:right; }
.po-table td { padding:10px 14px;border-bottom:1px solid var(--po-border);font-size:13px;color:var(--po-txt);white-space:nowrap; }
.po-table tr:last-child td { border-bottom:none; }
.po-table tbody tr:hover { background:rgba(59,130,246,.05); }
.po-code { font-size:11px;font-weight:600;color:var(--po-blue-t);display:block; }
.po-name { font-weight:600;color:#0f172a; }
.po-desvio-pos { color:var(--po-red-t); }
.po-desvio-neg { color:var(--po-green-t); }
/* Saldo = Orçado − Gasto: positivo (ainda há orçamento) = verde; negativo (estourado) = vermelho */
.po-saldo-pos,.po-table td.po-saldo-pos { color:var(--po-green-t);font-weight:700; }
.po-saldo-neg,.po-table td.po-saldo-neg { color:var(--po-red-t);font-weight:700; }
.po-saldo-zero,.po-table td.po-saldo-zero { color:var(--po-txt2);font-weight:700; }
/* Tabela de desempenho: cabe inteira na tela, sem rolagem lateral */
.po-table-wrap.po-table-fit-wrap { overflow:visible; }
.po-table.po-table-fit { table-layout:fixed;width:100%; }
.po-table.po-table-fit th,.po-table.po-table-fit td { padding:10px 8px;white-space:normal;overflow-wrap:anywhere; }
.po-table.po-table-fit th { font-size:10.5px;letter-spacing:.3px; }
.po-table.po-table-fit td { font-size:12.5px; }
.po-table.po-table-fit td.r,.po-table.po-table-fit th.r { white-space:nowrap;overflow-wrap:normal; }
.po-table.po-table-fit .po-pill { white-space:nowrap;text-align:center;justify-content:center;padding:2px 7px; }
.po-table.po-table-fit th:not(.r) { text-align:left; }
.po-table.po-table-fit .po-bar-track { width:100%;max-width:120px; }
/* telas estreitas: some Tipo e Consumo para a tabela continuar inteira, sem rolagem lateral */
@media(max-width:1099px){ .po-hide-sm{display:none !important;} }
@media(max-width:949px){ .po-hide-xs{display:none !important;} }
@media(max-width:1280px){ .po-table.po-table-fit th{font-size:9.5px;letter-spacing:0;} .po-table.po-table-fit td{font-size:11.5px;} .po-table.po-table-fit th,.po-table.po-table-fit td{padding:8px 5px;} }
.po-bar-track { height:6px;background:rgba(255,255,255,.07);border-radius:3px;overflow:hidden; }
.po-bar-fill  { height:100%;border-radius:3px; }
/* Filtros */
.po-filters { display:flex;gap:10px;flex-wrap:wrap;padding:14px 20px;border-bottom:1px solid var(--po-border); }
/* Categorias */
.po-cat-row { display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--po-border); }
.po-cat-row:last-child { border-bottom:none; }
.po-cat-label { width:170px;font-size:13px;color:var(--po-txt);flex-shrink:0; }
.po-cat-bars  { flex:1; }
.po-cat-bar   { height:10px;border-radius:5px;margin-bottom:4px; }

/* Quadro Orçado x Gasto: seletor Mês/Semana/Dia e números em destaque */
.po-cat-legend { display:flex;gap:16px;font-size:14px;font-weight:600; }
.po-cat-toolbar { display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin:8px 0 12px; }
.po-seg { display:inline-flex;border:1.5px solid #6b7785;border-radius:10px;overflow:hidden; }
.po-seg button { background:#fff;color:#6b7785;border:none;border-right:1.5px solid #6b7785;padding:9px 22px;font-size:17px;font-weight:600;cursor:pointer;line-height:1.1; }
.po-seg button:last-child { border-right:none; }
.po-seg button.active { background:#6b7785;color:#fff; }
.po-seg button:not(.active):hover { background:#f1f5f9; }
.po-cat-nav { display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap; }
.po-cat-navbtn { background:#fff;border:1.5px solid #cbd5e1;border-radius:8px;padding:6px 14px;font-size:16px;font-weight:700;color:#334155;cursor:pointer; }
.po-cat-navbtn:hover { background:#f1f5f9; }
.po-cat-hoje { font-size:14px; }
.po-cat-navlabel { font-size:16px;font-weight:700;color:#0f172a;min-width:240px;text-align:center; }
.po-cat-date { border:1.5px solid #cbd5e1;border-radius:8px;padding:6px 10px;font-size:14px;color:#334155; }
.po-cat-row { align-items:flex-start;padding:16px 0;min-width:0;max-width:100%; }
.po-cat-bars,.po-cat-figs>div,.po-fora-row>.po-cat-figs { min-width:0; }
.po-cat-bar { max-width:100%; }
.po-cat-label { width:200px;font-size:16px;font-weight:600;color:#0f172a;line-height:1.3; }
.po-cat-bar { height:12px;border-radius:6px;margin-bottom:6px; }
.po-cat-figs { display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px 18px;margin-top:8px; }
.po-fig-l { font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.4px;color:var(--po-txt2); }
.po-fig-v { font-size:20px;font-weight:700;color:#0f172a;line-height:1.25; }
.po-fig-l i { font-style:normal;margin-right:4px; }
@media(max-width:760px){ .po-cat-row{flex-direction:column;gap:6px;} .po-cat-label{width:auto;} }
/* Tooltip explicativo dos números */
.po-has-tip { cursor:help; }
.po-has-tip .po-fig-v { display:inline-block;border-bottom:1.5px dotted #94a3b8; }
[data-tip] { cursor:help; }
.po-tv { border-bottom:1.5px dotted #94a3b8; }
.po-has-tip:focus { outline:2px solid rgba(59,130,246,.55);outline-offset:4px;border-radius:6px; }
#po-tip { display:none;position:fixed;z-index:10000;max-width:380px;background:#0f172a;color:#f1f5f9;padding:12px 15px;border-radius:10px;font-size:13px;line-height:1.55;box-shadow:0 12px 32px rgba(0,0,0,.4);pointer-events:none; }
#po-tip strong { display:block;font-size:14px;color:#fff;margin-bottom:5px; }
/* Escopo do quadro (obras filtradas) */
.po-cat-escopo { display:block;margin-top:8px;padding:8px 12px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;font-size:14px;color:#1e40af; }
.po-cat-escopo a { margin-left:8px;font-weight:700;color:#1d4ed8;text-decoration:underline; }
/* Fora do orçamento semanal (conciliação Mês x Semana/Dia) */
.po-fora { margin-top:22px;border:1.5px solid #fcd34d;background:#fffbeb;border-radius:12px;padding:16px 18px; }
.po-fora-t { font-size:17px;font-weight:700;color:#92400e;margin-bottom:4px; }
.po-fora-sub { font-size:14px;color:#78350f;margin:0 0 12px; }
.po-fora-h { display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;font-size:15px;font-weight:700;color:#78350f;border-top:1px solid #fde68a;padding:12px 0 6px; }
.po-fora-h span { font-weight:600;font-size:14px; }
.po-fora-row { display:flex;gap:14px;align-items:flex-start;padding:8px 0;border-bottom:1px dashed #fde68a; }
.po-fora-row:last-child { border-bottom:none; }
.po-fora-nome { width:230px;flex-shrink:0;font-size:15px;color:#0f172a; }
.po-fora-nome span { display:block;font-size:13px;color:#78350f; }
.po-fora-aviso { margin-top:12px;padding:10px 14px;background:#fffbeb;border:1px solid #fcd34d;border-radius:8px;font-size:14px;color:#92400e;font-weight:600; }
@media(max-width:760px){ .po-fora-row{flex-direction:column;} .po-fora-nome{width:auto;} }
#po-tip .po-tip-txt { white-space:pre-line; }
#po-tip.rico { max-width:600px;min-width:360px; }
.po-tip-tab { width:100%;border-collapse:collapse;margin-top:8px; }
.po-tip-tab td { padding:5px 0;border-bottom:1px solid #1e293b;vertical-align:top;font-size:13px; }
.po-tip-tab tr:last-child td { border-bottom:none; }
.po-tip-tab td small { display:block;color:#94a3b8;font-size:11.5px;margin-top:1px; }
.po-tip-tab td.v { text-align:right;white-space:nowrap;padding-left:16px;font-weight:700;color:#fff; }
.po-tip-total { display:flex;justify-content:space-between;gap:16px;border-top:1px solid #475569;margin-top:8px;padding-top:8px;font-weight:700;font-size:14px;color:#fff; }
.po-tip-nota { margin-top:6px;font-size:12px;color:#94a3b8; }
/* Fluxo */
.po-fluxo-chart { display:flex;align-items:flex-end;gap:4px;height:220px;padding-bottom:20px;position:relative; }
.po-fluxo-col   { flex:1;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;gap:2px; }
.po-fluxo-bar   { width:100%;max-width:38px;border-radius:4px 4px 0 0;min-height:2px; }
.po-fluxo-mes   { font-size:10px;color:var(--po-txt2);margin-top:4px; }
.po-fluxo-boxes { display:flex;gap:12px;margin-top:12px;flex-wrap:wrap; }
.po-fluxo-box   { flex:1;min-width:120px;background:var(--po-input);border:1px solid var(--po-border);border-radius:10px;padding:12px 16px; }
/* Conciliação */
.po-conc-cards { display:flex;gap:12px;margin-bottom:16px;flex-wrap:wrap; }
.po-conc-card  { flex:1;min-width:110px;background:var(--po-input);border:1px solid var(--po-border);border-radius:10px;padding:14px 16px;text-align:center; }
/* Ações */
.po-acoes { display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px; }
@media(max-width:760px){.po-acoes{grid-template-columns:1fr;}}
/* Seção */
.po-stitle { font-size:16px;font-weight:600;color:#0f172a;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:4px; }
.po-ssub   { font-size:13px;color:var(--po-txt2);margin-bottom:14px; }
/* Warn bar */
.po-warn-bar { background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.2);border-radius:10px;padding:10px 16px;font-size:13px;color:var(--po-yellow-t);margin-bottom:16px;display:flex;align-items:center;gap:8px; }
/* Toast */
#po-toast { position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px; }
.po-toast-item { background:var(--po-card);border:1px solid var(--po-border);border-radius:10px;padding:12px 20px;font-size:13px;color:var(--po-txt);box-shadow:0 8px 24px rgba(0,0,0,.4); }
.po-toast-item.ok { border-color:rgba(16,185,129,.4); }
.po-toast-item.error { border-color:rgba(239,68,68,.4); }
/* Skeletons */
.po-skel { background:linear-gradient(90deg,rgba(255,255,255,.04) 0%,rgba(255,255,255,.08) 50%,rgba(255,255,255,.04) 100%);background-size:200%;animation:shimmer 1.5s infinite;border-radius:6px; }
@keyframes shimmer{0%{background-position:200%}100%{background-position:-200%}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important;}}
/* Periodo select */
.po-period-sel { background:var(--po-input);border:1px solid var(--po-border);color:var(--po-txt);border-radius:8px;padding:6px 10px;font-size:13px;outline:none;cursor:pointer; }
.po-sync-badge { display:flex;align-items:center;gap:6px;font-size:12px;color:var(--po-green-t);background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);border-radius:20px;padding:4px 12px; }
.po-sync-badge .dot { width:7px;height:7px;border-radius:50%;background:var(--po-green);animation:pulse 2s infinite; }
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.4}}
/* Modal */
.po-modal{position:fixed;inset:0;background:rgba(0,0,0,.8);z-index:2000;display:flex;align-items:center;justify-content:center;padding:20px}
.po-modal-box{background:var(--po-card-bg);border:1px solid rgba(255,255,255,.08);border-radius:16px;width:100%;max-height:90vh;overflow-y:auto;padding:28px;box-shadow:0 20px 60px rgba(0,0,0,.5)}
.po-modal-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}
.po-modal-title{margin:0;color:var(--po-txt);font-size:18px;font-weight:600}
.po-btn-close{background:none;border:none;color:var(--po-txt2);font-size:28px;line-height:1;cursor:pointer;padding:0;width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:6px;transition:all .15s}
.po-btn-close:hover{background:rgba(255,255,255,.05);color:var(--po-txt)}
.po-modal-footer{border-top:1px solid var(--po-border);padding-top:20px;margin-top:20px}
.po-btn-secondary{background:rgba(100,116,139,.15);border:1px solid rgba(100,116,139,.3);color:var(--po-txt2);padding:8px 18px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;transition:all .15s}
.po-btn-secondary:hover{background:rgba(100,116,139,.25);border-color:rgba(100,116,139,.4)}
</style>

<div id="po">

<!-- Aviso de pendências -->
<div id="po-pending-bar" class="po-warn-bar" style="display:none">
  <i class="bi bi-exclamation-triangle-fill"></i>
  <span id="po-pending-msg"></span>
  <a href="/admin/painel-obras/depara" style="color:inherit;margin-left:4px;text-decoration:underline">Mapear categorias</a>
</div>

<!-- Cabeçalho -->
<div style="display:flex;justify-content:space-between;align-items:flex-start;padding:4px 0 20px;gap:12px;flex-wrap:wrap">
  <div>
    <div style="display:inline-flex;align-items:center;gap:6px;font-size:11px;font-weight:600;color:var(--po-blue-t);background:rgba(59,130,246,.12);border:1px solid rgba(59,130,246,.25);border-radius:20px;padding:3px 10px;margin-bottom:8px">
      <i class="bi bi-building"></i> Controladoria • Obras
    </div>
    <h4 style="font-size:26px;font-weight:700;color:#0f172a;margin:0 0 4px">Painel Financeiro de Obras</h4>
    <p style="font-size:14px;color:var(--po-txt2);margin:0">Visão consolidada — <span id="po-ativas">…</span> obras ativas</p>
  </div>
  <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
    <div class="po-sync-badge"><span class="dot"></span><span id="po-sync-time">Carregando…</span></div>
    <div style="display:flex;align-items:center;gap:6px">
      <label style="font-size:12px;color:var(--po-txt2)">Período:</label>
      <select id="po-periodo" class="po-period-sel" onchange="poLoad()">
        <?php
        $meses = ['Jan','Fev','Mar','Abr','Mai','Jun','Jul','Ago','Set','Out','Nov','Dez'];
        $ano = (int)date('Y');
        for($m=1;$m<=12;$m++){
          $v=sprintf('%04d-%02d',$ano,$m);
          $sel=($v===$competencia)?' selected':'';
          echo "<option value=\"{$v}\"{$sel}>{$meses[$m-1]}/{$ano}</option>";
        }
        for($q=1;$q<=4;$q++){
          $v="{$ano}-Q{$q}";
          $sel=($v===$competencia)?' selected':'';
          echo "<option value=\"{$v}\"{$sel}>Trimestre {$q}/{$ano}</option>";
        }
        ?>
      </select>
      <select id="po-company" class="po-period-sel" onchange="poTrocarEmpresa()">
        <?php foreach($companies as $k=>$l): ?>
        <option value="<?=$k?>" <?=$k===$company?'selected':''?>><?=htmlspecialchars($l)?></option>
        <?php endforeach; ?>
      </select>
      <label style="font-size:12px;color:var(--po-txt2);margin-left:6px">Snapshot:</label>
      <select id="po-snapshot" class="po-period-sel" onchange="poLoad()" title="Consultar uma sincronização anterior (somente leitura)">
        <option value="">Atual (ao vivo)</option>
      </select>
    </div>
    <button class="po-btn po-btn-ghost" onclick="poCopiar()" style="font-size:12px;padding:6px 12px"><i class="bi bi-clipboard"></i> Copiar resumo</button>
    <button class="po-btn po-btn-primary" onclick="window.print()" style="font-size:12px;padding:6px 12px"><i class="bi bi-download"></i> Exportar</button>
  </div>
</div>

<!-- Sub-nav -->
<div class="po-subnav">
  <a href="/admin/painel-obras" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="/admin/painel-obras/obras"><i class="bi bi-buildings"></i> Obras</a>
  <a href="#" onclick="poAbrirConfirmacoes();return false"><i class="bi bi-check2-circle"></i> Confirmações de pagamento</a>
  <button class="po-btn-config" onclick="poAbrirConfig()" style="background:rgba(59,130,246,.1);border:1px solid rgba(59,130,246,.3);color:#2563eb;padding:6px 14px;border-radius:8px;font-size:13px;cursor:pointer;margin-left:auto">
    <i class="bi bi-funnel"></i> Filtros
  </button>
</div>

<!-- Banner de snapshot histórico -->
<div id="po-snap-banner" style="display:none;margin-bottom:16px;background:#fffbeb;border:1px solid #fcd34d;border-radius:10px;padding:12px 16px">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
    <div style="font-size:13px;color:#92400e"><i class="bi bi-camera"></i> <strong>Snapshot de <span id="po-snap-em"></span></strong> — fotografia imutável da sincronização, somente leitura. Os dados atuais não foram alterados.</div>
    <div style="display:flex;gap:8px">
      <button class="po-btn po-btn-ghost" style="font-size:12px;padding:5px 10px" onclick="poSnapToggle()"><i class="bi bi-list-ul"></i> Configuração das obras</button>
      <button class="po-btn po-btn-primary" style="font-size:12px;padding:5px 10px" onclick="poSnapVoltar()"><i class="bi bi-arrow-return-left"></i> Voltar à visão atual</button>
    </div>
  </div>
  <div id="po-snap-detalhe" style="display:none;margin-top:12px;font-size:12px;color:var(--po-txt)"></div>
</div>

<!-- KPIs -->
<div class="po-kpis">
  <?php for($i=0;$i<7;$i++): ?>
  <div class="po-card po-kpi" id="kpi-<?=$i?>">
    <div class="po-skel" style="height:30px;margin-bottom:8px"></div>
    <div class="po-skel" style="height:16px;width:60%"></div>
  </div>
  <?php endfor; ?>
</div>
<p style="font-size:11px;color:var(--po-txt2);margin:-8px 0 20px">Valores consolidados de todas as obras ativas no período selecionado.</p>

<!-- Obras em Alerta -->
<div style="margin-bottom:20px">
  <div class="po-stitle">Obras em Alerta <span class="po-pill danger" id="po-alerta-pill"><span class="dot" style="background:var(--po-red)"></span>…</span></div>
  <p class="po-ssub">As três obras que mais exigem decisão da diretoria neste mês</p>
  <div class="po-alertas" id="po-alertas">
    <?php for($i=0;$i<3;$i++): ?>
    <div class="po-card"><div class="po-skel" style="height:80px"></div></div>
    <?php endfor; ?>
  </div>
</div>

<!-- Alertas de orçamento acumulado (previsão semanal x Nibo) -->
<div style="margin-bottom:20px;display:none" id="po-orc-wrap">
  <div class="po-stitle">Estouro de Orçamento por Categoria <span class="po-pill danger" id="po-orc-pill"><span class="dot" style="background:var(--po-red)"></span>0</span></div>
  <p class="po-ssub">Categorias cujo gasto efetivo ultrapassou todo o orçamento semanal acumulado até a semana de referência</p>
  <div class="po-alertas" id="po-orc-alertas"></div>
</div>

<!-- Tabela Desempenho -->
<div class="po-card" style="padding:0;margin-bottom:20px">
  <div style="padding:16px 20px 0">
    <div class="po-stitle">Desempenho por Obra <span class="po-pill info" id="po-obras-pill"><span class="dot" style="background:var(--po-blue)"></span>…</span></div>
    <p class="po-ssub" style="margin-bottom:12px">Reformas e construções ordenadas pelo código</p>
  </div>
  <div class="po-filters">
    <input type="text" id="po-busca" class="po-input-dark" style="flex:1;min-width:200px" placeholder="Buscar por nome ou código (ex.: REF-07)" oninput="poFiltrar()">
    <select id="po-ftipo" class="po-input-dark" onchange="poFiltrar()">
      <option value="">Todos os tipos</option><option>Reforma</option><option>Construção</option>
    </select>
    <select id="po-fsit" class="po-input-dark" onchange="poFiltrar()">
      <option value="">Todas as situações</option><option value="ok">OK</option><option value="warn">Atenção</option><option value="danger">Estouro</option>
    </select>
    <select id="po-fcat" class="po-input-dark" onchange="poFiltrar()">
      <option value="">Todas as categorias</option>
      <?php foreach($categoriasObra as $c): ?><option><?=htmlspecialchars($c)?></option><?php endforeach; ?>
    </select>
    <button class="po-btn po-btn-ghost" onclick="poResetFiltros()" style="padding:7px 12px;font-size:12px">Limpar</button>
  </div>
  <div class="po-table-wrap po-table-fit-wrap">
    <table class="po-table po-table-fit">
      <colgroup>
        <col style="width:18%"><col class="po-hide-sm" style="width:8%"><col class="po-hide-xs" style="width:11%"><col style="width:11%"><col style="width:10%">
        <col style="width:12%"><col class="po-hide-sm" style="width:11%"><col style="width:10%"><col class="po-hide-xs" style="width:9%">
      </colgroup>
      <thead><tr>
        <th>Obra</th><th class="po-hide-sm">Tipo</th><th class="r po-hide-xs">Contratado</th><th class="r">Orçado</th>
        <th class="r">Gasto</th><th class="r" title="Orçado − Gasto. Verde: ainda há orçamento. Vermelho: orçamento estourado.">Saldo</th><th class="po-hide-sm">Consumo</th><th>Situação</th><th class="po-hide-xs">Conciliação</th>
      </tr></thead>
      <tbody id="po-tbody"><tr><td colspan="9" style="text-align:center;padding:32px;color:var(--po-txt2)">Carregando…</td></tr></tbody>
    </table>
  </div>
  <div style="padding:10px 20px;font-size:12px;color:var(--po-txt2);border-top:1px solid var(--po-border)">
    Mostrando <span id="po-mostrando">0</span> obras •
    Saldo = Orçado − Gasto: <strong style="color:var(--po-green-t)">verde</strong> = ainda há orçamento disponível; <strong style="color:var(--po-red-t)">vermelho</strong> = orçamento estourado. Atenção até 5% acima do orçado; estouro acima de 5%.
  </div>
</div>

<!-- Orçado x Gasto por Categoria -->
<div class="po-card" style="margin-bottom:20px">
  <div class="po-stitle">Orçado × Gasto por Categoria
    <div id="po-cat-legend" class="po-cat-legend"></div>
  </div>
  <div class="po-cat-toolbar">
    <div class="po-seg" id="po-cat-seg" role="group" aria-label="Visão do quadro">
      <button type="button" data-m="mes" class="active" onclick="poCatModo('mes')">Mês</button>
      <button type="button" data-m="semana" onclick="poCatModo('semana')">Semana</button>
      <button type="button" data-m="dia" onclick="poCatModo('dia')">Dia</button>
    </div>
    <div class="po-cat-nav" id="po-cat-nav" style="display:none">
      <button type="button" class="po-cat-navbtn" onclick="poCatMover(-1)" title="Período anterior">‹</button>
      <span id="po-cat-nav-label" class="po-cat-navlabel"></span>
      <input type="date" id="po-cat-date" class="po-cat-date" onchange="poCatData(this.value)">
      <button type="button" class="po-cat-navbtn" onclick="poCatMover(1)" title="Próximo período">›</button>
      <button type="button" class="po-cat-navbtn po-cat-hoje" onclick="poCatHoje()">Hoje</button>
    </div>
  </div>
  <p class="po-ssub" id="po-cat-sub"></p>
  <div id="po-cat-rows"><div class="po-skel" style="height:200px"></div></div>
</div>

<!-- Conciliação Nibo (oculta a pedido; o JS continua preenchendo) -->
<div class="po-card" style="margin-bottom:20px;display:none">
  <div class="po-stitle">Conciliação Nibo <span class="po-pill ok" id="po-conc-pill"><span class="dot" style="background:var(--po-green)"></span>…</span></div>
  <p class="po-ssub">Comparativo entre lançamentos do Nibo e a planilha de controle de obra</p>
  <div class="po-conc-cards" id="po-conc-cards">
    <div class="po-conc-card"><div class="po-skel" style="height:40px"></div></div>
    <div class="po-conc-card"><div class="po-skel" style="height:40px"></div></div>
    <div class="po-conc-card"><div class="po-skel" style="height:40px"></div></div>
  </div>
  <div class="po-table-wrap">
    <table class="po-table">
      <thead><tr><th>Obra</th><th class="r">Total Nibo</th><th class="r">Total Planilha</th><th class="r">Diferença</th></tr></thead>
      <tbody id="po-conc-tbody"></tbody>
    </table>
  </div>
</div>

<!-- Fluxo Anual (oculto a pedido; o JS continua preenchendo os elementos) -->
<div class="po-card" style="margin-bottom:20px;display:none">
  <div class="po-stitle">Fluxo de Caixa <?=date('Y')?>
    <div style="display:flex;gap:12px;font-size:12px">
      <span style="color:#3b82f6">■ Realizado</span>
      <span style="color:#22d3ee">■ A pagar</span>
      <span style="color:var(--po-gray2)">■ Previsto</span>
    </div>
  </div>
  <p class="po-ssub">Realizado, a pagar e previsto por mês — em R$ mil</p>
  <div class="po-fluxo-chart" id="po-fluxo-chart"><div class="po-skel" style="width:100%;height:200px"></div></div>
  <div class="po-fluxo-boxes" id="po-fluxo-boxes"></div>
</div>

<!-- Ações Rápidas (ocultas a pedido) -->
<div class="po-acoes" style="display:none">
  <div class="po-card">
    <div style="font-size:14px;font-weight:600;color:#0f172a;margin-bottom:6px">Exportar relatório</div>
    <div style="font-size:13px;color:var(--po-txt2);margin-bottom:12px">Resumo textual do painel para a diretoria.</div>
    <button class="po-btn po-btn-primary" onclick="poCopiar()"><i class="bi bi-clipboard-check"></i> Gerar relatório</button>
  </div>
  <div class="po-card">
    <div style="font-size:14px;font-weight:600;color:#0f172a;margin-bottom:6px">Registrar revisão</div>
    <div style="font-size:13px;color:var(--po-txt2);margin-bottom:12px">Adiciona obras em alerta à pauta de sexta.</div>
    <button class="po-btn po-btn-ghost" onclick="poAdicionarPauta()"><i class="bi bi-calendar-plus"></i> Adicionar à pauta</button>
  </div>
  <div class="po-card">
    <div style="font-size:14px;font-weight:600;color:#0f172a;margin-bottom:6px">Limpar filtros</div>
    <div style="font-size:13px;color:var(--po-txt2);margin-bottom:12px">Restaura a tabela sem restrições.</div>
    <button class="po-btn po-btn-ghost" onclick="poResetFiltros()"><i class="bi bi-arrow-counterclockwise"></i> Redefinir filtros</button>
  </div>
</div>

<!-- Lançamentos sem obra vinculada -->
<div id="po-sem-obra-wrap" style="display:none!important;margin-bottom:20px"><!-- oculto a pedido -->
  <div class="po-card">
    <div class="po-stitle" style="color:var(--po-yellow-t)"><i class="bi bi-exclamation-triangle-fill"></i> Lançamentos sem obra vinculada <span id="po-sem-obra-count" class="po-pill warn"></span></div>
    <p class="po-ssub">Centro de custo não está vinculado a nenhuma obra. <a href="/admin/painel-obras/obras" style="color:var(--po-blue-t)">Vincular agora</a></p>
    <div class="po-table-wrap">
      <table class="po-table" id="po-sem-obra-table">
        <thead><tr><th>Data</th><th>Contato</th><th>Centro de custo</th><th>Descrição</th><th class="r">Valor</th><th>Status</th></tr></thead>
        <tbody id="po-sem-obra-tbody"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Rodapé -->
<div style="border-top:1px solid var(--po-border);padding-top:14px;display:flex;justify-content:space-between;font-size:12px;color:var(--po-txt2);flex-wrap:wrap;gap:8px">
  <span>Brooks Construtora — Painel Financeiro</span>
  <span id="po-footer-sync">—</span>
</div>

</div><!-- /po -->
<div id="po-toast"></div>

<!-- Modal de Lançamentos -->
<div id="po-modal-lancamentos" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.7);z-index:10000;overflow-y:auto;padding:20px">
  <div style="max-width:1200px;margin:40px auto;background:var(--po-card);border-radius:16px;border:1px solid var(--po-border)">
    <div style="padding:20px;border-bottom:1px solid var(--po-border);display:flex;justify-content:space-between;align-items:center">
      <div>
        <div style="font-size:18px;font-weight:700;color:#0f172a" id="po-modal-title">Lançamentos da Obra</div>
        <div style="font-size:13px;color:var(--po-txt2);margin-top:4px" id="po-modal-subtitle"></div>
      </div>
      <button onclick="poFecharModal()" style="background:none;border:none;color:var(--po-txt);font-size:24px;cursor:pointer;padding:0;width:32px;height:32px">&times;</button>
    </div>
    
    <!-- Tabs -->
    <div id="po-modal-tabs" style="display:flex;gap:4px;padding:16px 20px 0;border-bottom:1px solid var(--po-border)">
      <button class="po-tab active" data-tab="pagos" onclick="poMudarTab('pagos')">Pagos (<span id="po-tab-count-pagos">0</span>)</button>
      <button class="po-tab" data-tab="a_pagar" onclick="poMudarTab('a_pagar')">A Pagar (<span id="po-tab-count-a_pagar">0</span>)</button>
    </div>
    
    <div style="padding:20px;max-height:60vh;overflow-y:auto" id="po-modal-body"></div>
  </div>
</div>

<style>
.po-tab { background:transparent;border:none;padding:10px 16px;font-size:13px;font-weight:600;color:var(--po-txt2);cursor:pointer;border-bottom:2px solid transparent;transition:all .15s; }
.po-tab.active { color:var(--po-blue-t);border-bottom-color:var(--po-blue); }
.po-tab:hover { color:var(--po-txt); }
.po-lanc-item { padding:12px;background:var(--po-input);border:1px solid var(--po-border);border-radius:8px;margin-bottom:8px; }
.po-lanc-header { display:flex;justify-content:space-between;align-items:start;margin-bottom:8px; }
.po-lanc-valor { font-size:16px;font-weight:700;color:var(--po-blue-t); }
.po-lanc-info { font-size:12px;color:var(--po-txt2);margin-bottom:2px; }
.po-lanc-cat { display:inline-block;background:rgba(59,130,246,.15);color:var(--po-blue-t);padding:2px 8px;border-radius:6px;font-size:11px;font-weight:600;margin-top:4px; }
</style>

<script>
(function(){
'use strict';
let _d = null;
let _obras = [];
const BRL = v => (v==null || v===undefined)?'—':new Intl.NumberFormat('pt-BR',{style:'currency',currency:'BRL'}).format(v);
const PCT = v => (v>0?'+':'')+v.toFixed(1).replace('.',',')+' %';
const mesAtual = new Date().getMonth()+1;
const catObra = <?=json_encode($categoriasObra)?>;

console.log('[PAINEL OBRAS] Categorias carregadas:', catObra);
console.log('[PAINEL OBRAS] Total de categorias:', catObra ? catObra.length : 0);

// ─── Filtros compartilhados entre Dashboard e Obras (localStorage) ───
const PO_FKEY='po_filtros';
function poFiltrosLer(){try{return JSON.parse(localStorage.getItem(PO_FKEY)||'{}')||{};}catch(e){return {};}}
function poFiltrosSalvar(){
  try{
    const v=id=>document.getElementById(id)?.value||'';
    const f=Object.assign(poFiltrosLer(),{busca:v('po-busca'),tipo:v('po-ftipo'),sit:v('po-fsit'),cat:v('po-fcat'),periodo:v('po-periodo'),company:v('po-company')});
    localStorage.setItem(PO_FKEY,JSON.stringify(f));
  }catch(e){}
}
(function poFiltrosRestaurar(){
  const f=poFiltrosLer();
  const set=(id,val)=>{
    const el=document.getElementById(id); if(!el||val==null||val==='') return;
    if(el.tagName==='SELECT'&&![...el.options].some(o=>o.value===String(val)||o.text===String(val))) return;
    el.value=val;
  };
  set('po-busca',f.busca);set('po-ftipo',f.tipo);set('po-fsit',f.sit);set('po-fcat',f.cat);
  set('po-periodo',f.periodo);set('po-company',f.company);
})();

window._abrirConf=/[?&]confirmacoes=1/.test(location.search);
window.poLoad = function(){
  poFiltrosSalvar();
  console.log('%c[PAINEL OBRAS] ========== CARREGANDO DADOS ==========', 'color: #3b82f6; font-weight: bold; font-size: 14px');
  
  const poEl = document.getElementById('po');
  if (!poEl) {
    console.error('Elemento #po não encontrado');
    return;
  }
  
  const per = document.getElementById('po-periodo')?.value || '<?=date('Y-m')?>';
  const co  = document.getElementById('po-company')?.value || 'brooks';
  
  console.log('[PAINEL OBRAS] Parâmetros:', { periodo: per, company: co });
  
  // Mostra overlay de loading (não destroi o DOM)
  let loadingOverlay = document.getElementById('po-loading-overlay');
  if (!loadingOverlay) {
    loadingOverlay = document.createElement('div');
    loadingOverlay.id = 'po-loading-overlay';
    loadingOverlay.style.cssText = 'position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(11,18,32,0.95);z-index:9999;display:flex;align-items:center;justify-content:center;flex-direction:column;color:#64748b';
    document.body.appendChild(loadingOverlay);
  }
  loadingOverlay.innerHTML = '<div class="spinner-border" role="status"></div><div style="margin-top:16px">Carregando dados do Nibo...</div>';
  loadingOverlay.style.display = 'flex';
  
  const snapId = document.getElementById('po-snapshot')?.value || '';
  const url = '/admin/painel-obras/dashboard-data?periodo='+per+'&company='+co+(snapId?'&snapshot_id='+encodeURIComponent(snapId):'');
  console.log('[PAINEL OBRAS] Fazendo requisição para:', url);
  
  fetch(url)
    .then(r=>{
      console.log('[PAINEL OBRAS] Resposta recebida, status:', r.status);
      return r.json();
    })
    .then(res=>{
      console.log('[PAINEL OBRAS] Dados JSON parseados:', res);
      
      loadingOverlay.style.display = 'none';
      
      if(!res.ok){
        const msg = res.error || 'Erro desconhecido';
        console.error('[PAINEL OBRAS] ❌ Erro no backend:', msg);
        loadingOverlay.innerHTML = '<div style="text-align:center;padding:40px;max-width:500px"><div style="color:#dc2626;font-size:48px;margin-bottom:16px"><i class="bi bi-exclamation-triangle"></i></div><div style="color:#0f172a;font-size:18px;font-weight:600;margin-bottom:8px">Erro ao carregar dados</div><div style="color:#64748b;font-size:14px;margin-bottom:24px">'+msg+'</div><button class="po-btn-primary" onclick="location.reload()"><i class="bi bi-arrow-clockwise"></i> Tentar novamente</button></div>';
        loadingOverlay.style.display = 'flex';
        poToast('Erro: '+msg,'error');
        return;
      }
      
      console.log('%c[PAINEL OBRAS] ✅ Dados carregados com sucesso!', 'color: #10b981; font-weight: bold');
      console.log('[PAINEL OBRAS] 📊 KPIs:', res.data.kpis);
      console.log('[PAINEL OBRAS] 🏗️  Total de obras:', res.data.obras?.length || 0);
      console.log('[PAINEL OBRAS] 📋 Lançamentos por obra:', Object.keys(res.data.lancamentos_por_obra || {}).length + ' obras com lançamentos');
      
      // ⚠️ ALERTA: Se houver mais obras com lançamentos do que obras cadastradas
      const obrasComLancs = Object.keys(res.data.lancamentos_por_obra || {}).length;
      const obrasCadastradas = res.data.obras?.length || 0;
      if (obrasComLancs > obrasCadastradas) {
        console.warn('%c[PAINEL OBRAS] ⚠️  ATENÇÃO: Há ' + obrasComLancs + ' obras com lançamentos, mas apenas ' + obrasCadastradas + ' cadastradas!', 'color: #f59e0b; font-weight: bold; font-size: 13px');
        console.warn('[PAINEL OBRAS] Isso significa que existem centros de custo no Nibo que não foram convertidos em obras.');
        console.warn('[PAINEL OBRAS] IDs das obras com lançamentos:', Object.keys(res.data.lancamentos_por_obra || {}));
        console.warn('[PAINEL OBRAS] IDs das obras cadastradas:', (res.data.obras || []).map(o => o.id));
      }
      
      console.log('[PAINEL OBRAS] 🏷️  Categorias Nibo:', Object.keys(res.data.categorias_nibo || {}).length + ' categorias');
      if (Object.keys(res.data.categorias_nibo || {}).length > 0) {
        console.log('[PAINEL OBRAS] 📋 Lista de categorias Nibo:', Object.keys(res.data.categorias_nibo || {}).slice(0, 10).join(', ') + '...');
      }
      console.log('[PAINEL OBRAS] 📦 Gasto por categoria obra:', Object.keys(res.data.gasto_por_cat || {}).length + ' categorias');
      if (Object.keys(res.data.gasto_por_cat || {}).length > 0) {
        console.log('[PAINEL OBRAS] 💰 Categorias com gasto:', Object.keys(res.data.gasto_por_cat || {}).join(', '));
      }
      console.log('[PAINEL OBRAS] ⚠️  Sem obra vinculada:', res.data.sem_obra_count || 0, 'lançamentos (total: R$', (res.data.sem_obra_total || 0).toFixed(2), ')');
      console.log('[PAINEL OBRAS] 🔄 Sincronização:', res.synced_at || 'N/A');
      
      // Mostra mensagem se obras foram criadas
      if(res.sync_info && res.sync_info.criadas > 0) {
        console.log('[PAINEL OBRAS] 🆕 Obras criadas automaticamente:', res.sync_info.criadas);
        poToast(res.sync_info.criadas + ' obra(s) criada(s) automaticamente a partir dos centros de custo do Nibo', 'success');
      }
      
      // Verifica se há obras cadastradas
      if(res.data.kpis.obras_total === 0) {
        console.warn('[PAINEL OBRAS] ⚠️  NENHUMA OBRA ENCONTRADA!');
        console.warn('[PAINEL OBRAS] Possíveis causas:');
        console.warn('  1. Não há dados sincronizados do Nibo');
        console.warn('  2. Lançamentos não têm centros de custo associados');
        console.warn('  3. Período selecionado não contém lançamentos');
        loadingOverlay.innerHTML = '<div style="text-align:center;padding:40px;max-width:600px"><div style="color:#2563eb;font-size:48px;margin-bottom:16px"><i class="bi bi-building-exclamation"></i></div><div style="color:#0f172a;font-size:18px;font-weight:600;margin-bottom:8px">Nenhuma obra/centro de custo encontrado</div><div style="color:#64748b;font-size:14px;margin-bottom:16px">O painel de obras funciona a partir dos centros de custo do Nibo.</div><div style="color:#64748b;font-size:13px;margin-bottom:24px">Certifique-se de que:<br>1. Há dados sincronizados do Nibo (aba Financeiro)<br>2. Os lançamentos têm centros de custo associados</div><a href="/admin/finance" class="po-btn-primary"><i class="bi bi-arrow-clockwise"></i> Ir para Financeiro</a></div>';
        loadingOverlay.style.display = 'flex';
        return;
      }
      
      // Log detalhado de cada obra
      console.group('[PAINEL OBRAS] 📋 Detalhamento das Obras');
      (res.data.obras || []).forEach((obra, idx) => {
        const lancs = res.data.lancamentos_por_obra?.[obra.id];
        console.log(`Obra ${idx + 1}: ${obra.codigo} - ${obra.nome}`);
        console.log('  ├─ ID:', obra.id);
        console.log('  ├─ Tipo:', obra.tipo);
        console.log('  ├─ Contratado:', 'R$', obra.contratado.toFixed(2));
        console.log('  ├─ Orçado:', 'R$', obra.orcado.toFixed(2));
        console.log('  ├─ Gasto:', 'R$', obra.gasto.toFixed(2));
        console.log('  ├─ A Pagar:', 'R$', obra.a_pagar.toFixed(2));
        console.log('  ├─ Desvio:', 'R$', obra.desvio.toFixed(2), '(' + obra.desvio_pct.toFixed(1) + '%)');
        console.log('  ├─ Situação:', obra.situacao);
        console.log('  ├─ Lançamentos pagos:', lancs?.pagos?.length || 0);
        console.log('  ├─ Lançamentos a pagar:', lancs?.a_pagar?.length || 0);
        console.log('  └─ Top categorias:', obra.top_cats || []);
      });
      console.groupEnd();
      
      console.log('%c[PAINEL OBRAS] ========== FIM DO CARREGAMENTO ==========', 'color: #3b82f6; font-weight: bold; font-size: 14px');
      
      _d=res.data; 
      renderAll(res.data,res.synced_at);
      renderSnapBanner(res.snapshot);
      if(window._abrirConf){window._abrirConf=false;poAbrirConfirmacoes();}
    }).catch(e=>{
      console.error('%c[PAINEL OBRAS] ❌ ERRO FATAL:', 'color: #dc2626; font-weight: bold', e);
      console.error('[PAINEL OBRAS] Stack:', e.stack);
      loadingOverlay.innerHTML = '<div style="text-align:center;padding:40px;max-width:500px"><div style="color:#dc2626;font-size:48px;margin-bottom:16px"><i class="bi bi-wifi-off"></i></div><div style="color:#0f172a;font-size:18px;font-weight:600;margin-bottom:8px">Falha de conexão</div><div style="color:#64748b;font-size:14px;margin-bottom:24px">'+e.message+'</div><button class="po-btn-primary" onclick="location.reload()"><i class="bi bi-arrow-clockwise"></i> Recarregar</button></div>';
      loadingOverlay.style.display = 'flex';
      poToast('Falha: '+e.message,'error');
    });
};

// Aguarda o DOM carregar
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', function() {
    setTimeout(poLoad, 100);
  });
} else {
  setTimeout(poLoad, 100);
}

function renderAll(d,at){
  _catSuspende=true;
  renderKpis(d.kpis);
  renderAlertas(d.obras_alerta||[]);
  renderAlertasOrcamento(d.alertas_orcamento||[]);
  renderTabela(d.obras||[]);
  renderCat(d.gasto_por_cat||{},d.orcado_por_cat||{},d.semana_categoria||{});
  renderConc(d.conciliacao||{});
  renderFluxo(d.fluxo_mensal||[]);
  renderMeta(d,at);
  renderSemObra(d);
  _catSuspende=false;
}

function renderMeta(d,at){
  document.getElementById('po-ativas').textContent=d.kpis.obras_total;
  if(at){
    const dt=at.substring(0,10).split('-').reverse().join('/');
    document.getElementById('po-sync-time').textContent='Última atualização: '+dt;
    document.getElementById('po-footer-sync').textContent='Sinc. Nibo: '+at.substring(0,16).replace('T',' ');
  }
  if(d.nao_mapeadas>0){
    document.getElementById('po-pending-msg').textContent=d.nao_mapeadas+' categoria(s) do Nibo sem de-para.';
    document.getElementById('po-pending-bar').style.display='flex';
  }
}

function renderKpis(k){
  console.log('[PAINEL OBRAS] KPIs recebidos:', k);
  console.log('[PAINEL OBRAS] Saldo:', k.saldo);
  
  // Saldos só consideram obras que TÊM a base cadastrada (contratado / orçado); sem base não há o que comparar
  const _ob=(_d&&_d.obras)||[];
  const oC=_ob.filter(o=>o.contratado>0), oO=_ob.filter(o=>o.orcado>0);
  const sDisp=oC.reduce((a,o)=>a+o.contratado-o.gasto,0), sOrc=oO.reduce((a,o)=>a+o.orcado-o.gasto,0);
  const cBase=oC.reduce((a,o)=>a+o.contratado,0), oBase=oO.reduce((a,o)=>a+o.orcado,0);
  const fora=(n)=>n>0?' · '+n+' obra(s) sem base cadastrada ficaram de fora':'';
  const dispOk=oC.length>0, orcOk=oO.length>0;
  const gO=oO.reduce((a,o)=>a+o.gasto,0), gC=oC.reduce((a,o)=>a+o.gasto,0);
  const kTips=[
    'Valor Contratado Total = soma do valor contratado cadastrado em cada obra ('+k.obras_total+' obra(s)).\n= '+BRL(k.contratado),
    '',
    'Gasto Real Acumulado = soma das despesas pagas no Nibo (pela data do pagamento) nas obras exibidas, no período selecionado.\n= '+BRL(k.gasto),
    'Saldo Disponível = Contratado − Gasto real, só das obras com valor contratado cadastrado ('+oC.length+' de '+_ob.length+').\n= '+BRL(cBase)+' − '+BRL(gC)+' = '+BRL(sDisp),
    'Saldo do Orçamento = Orçado − Gasto, só das obras com custos previstos cadastrados ('+oO.length+' de '+_ob.length+'). Orçado = soma dos custos previstos de cada obra.\n= '+BRL(oBase)+' − '+BRL(gO)+' = '+BRL(sOrc),
    'Obras em Estouro = obras cujo gasto passou mais de 5% do orçado ('+k.obras_estouro+'). Em atenção = gasto acima do orçado até 5% ('+k.obras_atencao+'). Obras sem orçado não entram.',
    'Valor Total Recebido = soma dos recebimentos confirmados (entrada, parcelas e receitas do Nibo marcadas como recebidas) das obras exibidas.\n= '+BRL(k.recebido||0)
  ];
  const defs=[
    {icon:'bi-file-earmark-text',ib:'rgba(59,130,246,.15)',ic:'#2563eb',pill:'Período',pc:'info',
     val:BRL(k.contratado),note:'Soma dos contratos das '+k.obras_total+' obras',
     pct:100,bc:'var(--po-blue)'},
    {icon:'bi-calculator',ib:'rgba(100,116,139,.15)',ic:'#64748b',
     pill:k.contratado>0?PCT(((k.orcado/k.contratado)-1)*100)+' do contratado':'—',pc:'pending',
     val:BRL(k.orcado),note:'Base de referência para controle',
     pct:k.contratado>0?Math.min((k.orcado/k.contratado)*100,100):0,bc:'var(--po-gray)'},
    {icon:'bi-cash-stack',ib:'rgba(59,130,246,.15)',ic:'#2563eb',
     pill:k.orcado>0?PCT(((k.gasto/k.orcado)-1)*100)+' do orçado':'—',
     pc:k.gasto>k.orcado?'danger':'ok',
     val:BRL(k.gasto),note:'Lançamentos pagos no período',
     pct:k.orcado>0?Math.min((k.gasto/k.orcado)*100,100):0,
     bc:'linear-gradient(90deg,var(--po-blue),var(--po-cyan))'},
    {icon:'bi-wallet2',ib:!dispOk?'rgba(100,116,139,.15)':sDisp>=0?'rgba(16,185,129,.15)':'rgba(239,68,68,.15)',
     ic:!dispOk?'#64748b':sDisp>=0?'var(--po-green-t)':'var(--po-red-t)',
     pill:dispOk&&cBase>0?PCT((sDisp/cBase)*100)+' do contratado':'—',
     pc:!dispOk?'pending':sDisp>=0?'ok':'danger',
     val:dispOk?BRL(sDisp):'—',vc:!dispOk?'':sDisp>=0?'var(--po-green-t)':'var(--po-red-t)',
     note:dispOk?'Contratado - Gasto Real'+fora(_ob.length-oC.length):'Nenhuma obra com valor contratado cadastrado',
     pct:dispOk&&cBase>0?Math.min(Math.abs((sDisp/cBase)*100),100):0,
     bc:sDisp>=0?'var(--po-green)':'var(--po-red)'},
    {icon:'bi-graph-up-arrow',ib:!orcOk?'rgba(100,116,139,.15)':sOrc<0?'rgba(239,68,68,.15)':'rgba(16,185,129,.15)',
     ic:!orcOk?'#64748b':sOrc<0?'var(--po-red-t)':'var(--po-green-t)',
     pill:orcOk&&oBase>0?PCT((sOrc/oBase)*100):'—',pc:!orcOk?'pending':sOrc<0?'danger':'ok',
     val:orcOk?(sOrc>0?'+':'')+BRL(sOrc):'—',vc:!orcOk?'':sOrc<0?'var(--po-red-t)':'var(--po-green-t)',
     note:!orcOk?'Nenhuma obra com custos previstos (orçamento) cadastrados':(sOrc<0?'Orçamento estourado (gasto acima do orçado)':'Ainda há orçamento disponível (Orçado − Gasto)')+fora(_ob.length-oO.length),
     pct:orcOk&&oBase>0?Math.min(Math.abs((sOrc/oBase)*100),100):0,
     bc:sOrc<0?'var(--po-red)':'var(--po-green)'},
    {icon:'bi-exclamation-triangle',ib:'rgba(245,158,11,.15)',ic:'var(--po-yellow-t)',
     pill:k.obras_atencao+' em atenção',pc:'warn',
     val:k.obras_estouro+' de '+k.obras_total,note:'Desvio acima de 5% do orçado',
     pct:k.obras_total>0?(k.obras_estouro/k.obras_total)*100:0,bc:'var(--po-yellow)'},
    {icon:'bi-cash-coin',ib:'rgba(16,185,129,.15)',ic:'var(--po-green-t)',
     pill:k.contratado>0?PCT((k.recebido/k.contratado)*100)+' do contratado':'—',pc:'ok',
     val:BRL(k.recebido||0),vc:'var(--po-green-t)',
     note:'Total recebido de clientes',
     pct:k.contratado>0?Math.min((k.recebido/k.contratado)*100,100):0,
     bc:'var(--po-green)'},
  ];
  const labels=['Valor Contratado Total','Orçamento Estimado','Gasto Real Acumulado','Saldo Disponível','Saldo do Orçamento','Obras em Estouro','Valor Total Recebido'];
  defs.forEach((d,i)=>{
    const el=document.getElementById('kpi-'+i);
    el.innerHTML=`<div class="po-kpi-icon" style="background:${d.ib};color:${d.ic}"><i class="bi ${d.icon}"></i></div>
    <span class="po-kpi-pill po-pill ${d.pc}">${d.pill||''}</span>
    <div class="po-kpi-label">${labels[i]}</div>
    <div class="po-kpi-value" style="${d.vc?'color:'+d.vc:''}"><span class="po-tv"${poTa(kTips[i])}>${d.val}</span></div>
    <div class="po-kpi-bar"><div class="po-kpi-bar-fill" style="width:0%;background:${d.bc}" data-pct="${d.pct}"></div></div>
    <div class="po-kpi-note">${d.note}</div>
    <div style="font-size:10px;color:var(--po-txt2);margin-top:6px"><i class="bi bi-info-circle"></i> Clique para ver a composição</div>`;
    el.style.cursor='pointer'; el.onclick=()=>poKpiDetalhe(i);
  });
  requestAnimationFrame(()=>{
    document.querySelectorAll('.po-kpi-bar-fill').forEach(b=>{b.style.width=Math.min(parseFloat(b.dataset.pct||0),100)+'%';});
  });
}

function renderAlertas(list){
  const el=document.getElementById('po-alertas');
  document.getElementById('po-alerta-pill').innerHTML=`<span class="dot" style="background:var(--po-red)"></span>${list.length} obra(s)`;
  if(!list.length){
    el.innerHTML='<div class="po-card" style="grid-column:1/-1;text-align:center;padding:32px;color:var(--po-txt2)"><i class="bi bi-check-circle" style="font-size:24px;color:var(--po-green-t)"></i><br>Nenhuma obra em alerta neste período.</div>';
    return;
  }
  el.innerHTML=list.map(a=>{
    const critico=a.desvio_pct>10;
    const pc=critico?'danger':a.situacao==='danger'?'danger':'warn';
    const lbl=critico?'ESTOURO CRÍTICO':a.situacao==='danger'?'ESTOURO':'ATENÇÃO';
    const pct=a.orcado>0?Math.min((a.gasto/a.orcado)*100,120):0;
    const bc=pc==='danger'?'var(--po-red)':'var(--po-yellow)';
    const cats=(a.top_cats||[]).filter(Boolean).join(' e ')||'diversas categorias';
    return `<div class="po-card po-alerta-card ${a.situacao==='warn'?'warn':''}">
      <div class="po-code">${a.codigo}</div>
      <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:8px">${a.nome}</div>
      <span class="po-pill ${pc}" style="margin-bottom:10px"><span class="dot" style="background:${bc}"></span>${lbl}</span>
      <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--po-txt2);margin-bottom:4px"${poTa('Orçado = soma dos custos previstos cadastrados nesta obra (Obras → Editar obra → Custos Previstos). Sem custos previstos, o orçado é 0.\nValor: '+BRL(a.orcado))}><span>Orçado</span><span class="po-tv" style="color:var(--po-txt)">${BRL(a.orcado)}</span></div>
      <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--po-txt2);margin-bottom:6px;cursor:pointer" onclick="poVerLancamentos(${a.id},'${poEsc(a.codigo)}')"${poTa('Gasto = despesas desta obra já pagas no Nibo no período (valor rateado por centro de custo, pela data do pagamento).\nValor: '+BRL(a.gasto))}><span>Gasto</span><span class="po-tv" style="color:var(--po-txt)">${BRL(a.gasto)}</span></div>
      <div class="po-kpi-bar"><div class="po-bar-fill" style="height:6px;width:${pct}%;background:${bc}"></div></div>
      <div style="font-size:12px;color:${bc};margin-top:4px"${poTa('Desvio = Gasto − Orçado = '+BRL(a.gasto)+' − '+BRL(a.orcado)+' = '+BRL(a.desvio)+'\nPercentual = Desvio ÷ Orçado = '+PCT(a.desvio_pct)+'\nAtenção: gasto acima do orçado até 5%. Estouro: acima de 5%. Crítico: acima de 10%.')}><span class="po-tv">${a.desvio>0?'+':''}${BRL(a.desvio)} (${PCT(a.desvio_pct)})</span></div>
      <div style="font-size:12px;color:var(--po-txt2);margin-top:8px;border-top:1px solid var(--po-border);padding-top:6px">Concentrado em <strong style="color:var(--po-txt)">${cats}</strong></div>
    </div>`;
  }).join('');
}

const poTa=t=>` data-tip="${String(t==null?'':t).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]))}" tabindex="0"`;
const poEsc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const poDt=s=>s?String(s).substring(0,10).split('-').reverse().join('/'):'';
const poDtHr=(s,seg)=>s?poDt(s)+' '+String(s).substring(11,seg?19:16):'';

function renderAlertasOrcamento(list){
  const wrap=document.getElementById('po-orc-wrap');
  if(!list.length){wrap.style.display='none';return;}
  wrap.style.display='block';
  document.getElementById('po-orc-pill').innerHTML=`<span class="dot" style="background:var(--po-red)"></span>${list.length} alerta(s)`;
  window._alertasOrc=list;
  document.getElementById('po-orc-alertas').innerHTML=list.map((a,ai)=>{
    const proj=a.tipo==='projetado';
    const cor=proj?'var(--po-yellow)':'var(--po-red)';
    const tOrc='Orçamento acumulado = soma do orçado semanal desta categoria nesta obra, da semana 1 até a semana '+a.semana+' (até '+poDt(a.semana_fim)+').\nOrçado semanal = custo previsto da categoria ÷ nº de semanas em que ela foi orçada (por padrão todas as semanas da obra; pode ser limitado em Editar obra → Custos Previstos), dividido igualmente.\nO que não foi gasto numa semana passa para a seguinte.\nValor: '+BRL(a.previsto_acumulado);
    const tPago='Pago acumulado = despesas desta categoria nesta obra já pagas no Nibo (pela data real do pagamento), da semana 1 até a semana '+a.semana+'.\nValor: '+BRL(a.gasto_acumulado);
    const tPrev=proj
      ?'Previsto a pagar = despesas programadas ainda NÃO pagas (pela data prevista) até a semana '+a.semana+', mais o que já foi pago com data posterior a esta semana. Quando um lançamento é pago, ele sai daqui e passa a contar em Pago.\nValor: '+BRL(a.comprometido)
      :'Previsto a pagar = despesas programadas ainda NÃO pagas (data prevista). Informativo neste alerta: o estouro já aconteceu só com o que foi pago.\nValor: '+BRL(a.comprometido);
    const tDes=proj
      ?'Desvio projetado = Orçamento acumulado − Pago acumulado − Previsto a pagar\n= '+BRL(a.previsto_acumulado)+' − '+BRL(a.gasto_acumulado)+' − '+BRL(a.comprometido)+' = '+BRL(a.desvio)+'\nNegativo = os compromissos já lançados superam o orçamento acumulado.'
      :'Desvio = Orçamento acumulado − Pago acumulado\n= '+BRL(a.previsto_acumulado)+' − '+BRL(a.gasto_acumulado)+' = '+BRL(a.desvio)+'\nNegativo = o que já foi pago superou o orçamento acumulado.';
    const tPill=proj?'ESTOURO PROJETADO: até agora o pago está dentro do orçamento acumulado, mas somando o que está previsto a pagar o saldo fica negativo.':'ESTOURO: o que já foi pago supera o orçamento acumulado até a semana atual.';
    return `<div class="po-card po-alerta-card ${proj?'warn':''}">
    <div class="po-code">${poEsc(a.obra_codigo)}</div>
    <div style="font-size:14px;font-weight:700;color:#0f172a;margin-bottom:4px">${poEsc(a.obra_nome)}</div>
    <div style="font-size:13px;color:var(--po-txt);margin-bottom:6px"><i class="bi bi-tag"></i> ${poEsc(a.categoria)}</div>
    <span class="po-pill ${proj?'warn':'danger'}" style="margin-bottom:8px"${poTa(tPill)}><span class="dot" style="background:${cor}"></span>${proj?'ESTOURO PROJETADO':'ESTOURO'}</span>
    <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--po-txt2);margin-bottom:4px;cursor:pointer"${poTa(tOrc)} onclick="poAlertaDetalhe(${ai},'orcado')"><span>Orçamento acumulado</span><span class="po-tv" style="color:var(--po-txt)">${BRL(a.previsto_acumulado)}</span></div>
    <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--po-txt2);margin-bottom:4px;cursor:pointer"${poTa(tPago)} onclick="poAlertaDetalhe(${ai},'pago')"><span>Pago acumulado</span><span class="po-tv" style="color:var(--po-txt)">${BRL(a.gasto_acumulado)}</span></div>
    <div style="display:flex;justify-content:space-between;font-size:13px;color:var(--po-txt2);margin-bottom:4px;cursor:pointer"${poTa(tPrev)} onclick="poAlertaDetalhe(${ai},'aberto')"><span>Previsto a pagar (em aberto)</span><span class="po-tv" style="color:var(--po-txt)">${BRL(a.comprometido)}</span></div>
    <div style="display:flex;justify-content:space-between;font-size:13px;color:${cor};font-weight:700;cursor:pointer"${poTa(tDes)} onclick="poAlertaDetalhe(${ai},'desvio')"><span>Desvio${proj?' projetado':''}</span><span class="po-tv">${BRL(a.desvio)}</span></div>
    <div style="font-size:11px;color:var(--po-txt2);margin-top:6px"><i class="bi bi-info-circle"></i> Clique num valor para ver os lançamentos que o formam</div>
    <div style="font-size:12px;color:var(--po-txt2);margin-top:8px;border-top:1px solid var(--po-border);padding-top:6px"${poTa('Semana '+a.semana+' da obra ('+poDt(a.semana_inicio)+' a '+poDt(a.semana_fim)+'). As semanas contam a partir da data de início da obra, de 7 em 7 dias.')}>Semana ${a.semana} (${poDt(a.semana_inicio)} a ${poDt(a.semana_fim)})${proj?' — compromissos em aberto superam o saldo acumulado':''}</div>
  </div>`;}).join('');
}

// ─── Snapshots históricos (somente leitura) ───
function poCarregarSnapshots(){
  const co=document.getElementById('po-company')?.value||'brooks';
  const sel=document.getElementById('po-snapshot');
  const atual=sel.value;
  fetch('/admin/painel-obras/snapshots?company='+encodeURIComponent(co)).then(r=>r.json()).then(res=>{
    // Data/hora com segundos + nº do snapshot: várias sincronizações no mesmo minuto continuam distinguíveis
    sel.innerHTML='<option value="">Atual (ao vivo)</option>'+(res.snapshots||[]).map(s=>`<option value="${s.id}">${poDtHr(s.em,true)} · #${s.id}</option>`).join('');
    sel.value=atual;
  }).catch(()=>{});
}
window.poTrocarEmpresa=function(){document.getElementById('po-snapshot').value='';poCarregarSnapshots();poLoad();};
window.poSnapVoltar=function(){document.getElementById('po-snapshot').value='';poLoad();};
window.poSnapToggle=function(){
  const box=document.getElementById('po-snap-detalhe');
  if(box.style.display==='block'){box.style.display='none';return;}
  const id=document.getElementById('po-snapshot').value;
  box.style.display='block';box.innerHTML='Carregando…';
  fetch('/admin/painel-obras/snapshots/detalhe?snapshot_id='+id).then(r=>r.json()).then(res=>{
    if(!res.ok){box.innerHTML=poEsc(res.error||'Erro');return;}
    box.innerHTML='<table style="width:100%;border-collapse:collapse"><thead><tr style="text-align:left;color:var(--po-txt2)"><th>Obra</th><th>Início</th><th>Fim</th><th style="text-align:right">Contratado</th><th style="text-align:right">Custos previstos</th><th>Alertas</th><th></th></tr></thead><tbody>'
      +res.obras.map(o=>`<tr style="border-top:1px solid var(--po-border)"><td>${poEsc(o.codigo)} — ${poEsc(o.nome)}</td><td>${poDt(o.data_inicio)}</td><td>${poDt(o.data_prev_fim)}</td><td style="text-align:right">${BRL(o.valor_contratado)}</td><td style="text-align:right">${BRL(o.custos_previstos_total)}</td><td>${o.alertas}</td><td><a href="#" onclick="poSnapObra(${o.id});return false" style="color:var(--po-blue-t)">semanas</a></td></tr><tr id="po-snap-obra-${o.id}" style="display:none"><td colspan="7"></td></tr>`).join('')
      +'</tbody></table>';
  }).catch(()=>{box.innerHTML='Falha ao carregar.';});
};
window.poSnapObra=function(obraId){
  const row=document.getElementById('po-snap-obra-'+obraId);
  if(row.style.display!=='none'){row.style.display='none';return;}
  const cell=row.firstElementChild;row.style.display='';cell.innerHTML='Carregando…';
  const id=document.getElementById('po-snapshot').value;
  fetch('/admin/painel-obras/snapshots/detalhe?snapshot_id='+id+'&obra_id='+obraId).then(r=>r.json()).then(res=>{
    if(!res.ok){cell.innerHTML=poEsc(res.error||'Erro');return;}
    const p=res.previsao;
    if(!p.configurada){cell.innerHTML=poEsc(p.motivo||'Sem previsão semanal.');return;}
    cell.innerHTML=p.categorias.map(c=>{
      const linhas=c.semanas.map(s=>`<tr style="${s.saldo!==null&&s.saldo<0?'color:var(--po-red-t)':''}${s.futura?';opacity:.6':''}"><td>${s.semana}${s.atual?' ●':''}</td><td>${poDt(s.inicio)}–${poDt(s.fim)}</td><td style="text-align:right">${BRL(s.orcado)}</td><td style="text-align:right">${BRL(s.previsto)}</td><td style="text-align:right">${BRL(s.pago)}</td><td style="text-align:right">${s.saldo===null?(s.projetado===null?'—':`<span style="color:var(--po-txt2);font-style:italic" title="Projeção (semana futura)">${BRL(s.projetado)}</span>`):BRL(s.saldo)}</td><td style="text-align:right">${BRL(s.projetado)}</td></tr>`).join('');
      return `<details style="margin:4px 0"><summary>${poEsc(c.categoria)} — ${BRL(c.previsto_total)} ${c.alerta?'<strong style="color:var(--po-red-t)">('+(c.alerta==='projetado'?'projetado':'estouro')+')</strong>':''}</summary><table style="width:100%;font-size:11px"><thead><tr style="text-align:left"><th>Sem.</th><th>Período</th><th style="text-align:right">Orçado</th><th style="text-align:right">Previsto</th><th style="text-align:right">Pago</th><th style="text-align:right">Saldo</th><th style="text-align:right">Projetado</th></tr></thead><tbody>${linhas}</tbody></table></details>`;
    }).join('')||'Nenhum custo previsto neste snapshot.';
  }).catch(()=>{cell.innerHTML='Falha ao carregar.';});
};
function renderSnapBanner(snap){
  const antes=_snapEm; _snapEm=snap?snap.em:null;
  if(antes!==_snapEm){ _catRef=null; if(_catMode!=='mes') poCatRender(); }
  const b=document.getElementById('po-snap-banner');
  if(!snap){b.style.display='none';return;}
  document.getElementById('po-snap-em').textContent=poDtHr(snap.em,true)+' (#'+snap.id+')';
  document.getElementById('po-snap-detalhe').style.display='none';
  b.style.display='block';
}
poCarregarSnapshots();

window.poFiltrar = function(){
  poFiltrosSalvar();
  if(!_obras.length) return;
  const q=document.getElementById('po-busca').value.toLowerCase();
  const tipo=document.getElementById('po-ftipo').value;
  const sit=document.getElementById('po-fsit').value;
  const cat=document.getElementById('po-fcat').value;
  const f=_obras.filter(o=>{
    if(q&&!o.nome.toLowerCase().includes(q)&&!o.codigo.toLowerCase().includes(q)) return false;
    if(tipo&&o.tipo!==tipo) return false;
    if(sit&&o.situacao!==sit) return false;
    if(cat&&!(o.gasto_cat&&o.gasto_cat[cat]>0)) return false;
    return true;
  });
  // O quadro Orçado × Gasto segue as obras exibidas na tabela (busca, tipo, situação, categoria e obras visíveis)
  const filtrado=f.length<_obras.length||!!(_d&&_d.filtro_obras);
  const novoEscopo=filtrado?f.map(o=>o.id):null;
  const mudouEscopo=JSON.stringify(novoEscopo)!==JSON.stringify(_catObras);
  _catObras=novoEscopo;
  if(mudouEscopo&&!_catSuspende&&_catMes) poCatRender();
  document.getElementById('po-mostrando').textContent=f.length;
  document.getElementById('po-obras-pill').innerHTML=`<span class="dot" style="background:var(--po-blue)"></span>${f.length} obras`;
  const tb=document.getElementById('po-tbody');
  if(!f.length){tb.innerHTML='<tr><td colspan="9" style="text-align:center;padding:32px;color:var(--po-txt2)">Nenhuma obra corresponde aos filtros.</td></tr>';return;}
  tb.innerHTML=f.map(o=>{
    const pct=o.orcado>0?Math.min((o.gasto/o.orcado)*100,120):0;
    const bc=o.situacao==='danger'?'var(--po-red)':o.situacao==='warn'?'var(--po-yellow)':'var(--po-blue)';
    const saldo=-o.desvio;                       // Orçado − Gasto
    const dCls=saldo>0?'po-saldo-pos':saldo<0?'po-saldo-neg':'po-saldo-zero';
    const dPct=o.orcado>0?((saldo/o.orcado)*100).toFixed(1).replace('.',',')+' %':'—';
    const badge=o.tipo==='Reforma'?'<span class="po-badge-ref">Reforma</span>':'<span class="po-badge-con">Construção</span>';
    const conc=o.planilha_total==null
      ?'<span class="po-pill pending">Pendente</span>'
      :Math.abs(o.planilha_dif||0)===0?'<span class="po-pill ok">Conciliado</span>'
      :Math.abs(o.planilha_dif||0)<=2000?'<span class="po-pill warn">Div. pequena</span>'
      :'<span class="po-pill danger">Divergente</span>';
    return `<tr>
      <td><span class="po-code">${o.codigo}</span><span class="po-name">${o.nome}</span></td>
      <td class="po-hide-sm">${badge}</td>
      <td class="r po-hide-xs"${poTa('Contratado = valor do contrato cadastrado na obra: '+BRL(o.contratado))}>${BRL(o.contratado)}</td>
      <td class="r"${poTa(o.orcado>0?'Orçado = soma dos custos previstos cadastrados na obra: '+BRL(o.orcado):'Obra sem custos previstos cadastrados: orçado = 0 (nada é estimado).')}>${o.orcado>0?BRL(o.orcado):'<a href="/admin/painel-obras/obras" style="color:var(--po-blue-t);font-size:11px">— Preencher</a>'}</td>
      <td class="r"${poTa('Gasto = despesas pagas no Nibo (data do pagamento) vinculadas a esta obra no período: '+BRL(o.gasto)+'. Clique para ver os lançamentos.')}><a href="#" onclick="poVerLancamentos(${o.id},'${o.codigo}');return false" style="color:var(--po-blue-t)">${BRL(o.gasto)}</a></td>
      <td class="r ${dCls}"${poTa(o.orcado>0?'Saldo = Orçado − Gasto = '+BRL(o.orcado)+' − '+BRL(o.gasto)+' = '+BRL(saldo)+'\nPercentual = Saldo ÷ Orçado = '+dPct+'\nVerde: ainda há orçamento. Vermelho: orçamento estourado.':'Sem orçado cadastrado, não há saldo a calcular.')}>${o.orcado>0?(saldo>0?'+':'')+BRL(saldo):'—'}<br><small>${o.orcado>0?(saldo>0?'+':'')+dPct:''}</small></td>
      <td class="po-hide-sm"${poTa(o.orcado>0?'Consumo = Gasto ÷ Orçado = '+BRL(o.gasto)+' ÷ '+BRL(o.orcado)+' = '+pct.toFixed(0)+'% (barra limitada a 120%).':'Sem orçado cadastrado.')}><div class="po-bar-track"><div class="po-bar-fill" style="width:${pct}%;background:${bc}"></div></div><div style="font-size:10px;color:var(--po-txt2);margin-top:2px">${pct.toFixed(0)}% do orçado</div></td>
      <td${poTa('Situação pelo desvio = (Gasto − Orçado) ÷ Orçado. OK: gasto dentro do orçado. Atenção: acima do orçado até 5%. Estouro: acima de 5%. Obra sem orçado fica OK.')}><span class="po-pill ${o.situacao}"><span class="dot" style="background:${bc}"></span>${o.situacao==='ok'?'OK':o.situacao==='warn'?'Atenção':'Estouro'}</span></td>
      <td class="po-hide-xs">${conc}</td>
    </tr>`;
  }).join('');
};

function renderTabela(obras){_obras=obras;poFiltrar();}

window.poResetFiltros=function(){
  ['po-busca','po-ftipo','po-fsit','po-fcat'].forEach(id=>{document.getElementById(id).value='';});
  poFiltrar();poToast('Filtros redefinidos.');
};

// ─── Quadro Orçado × Gasto por Categoria: Mês | Semana | Dia ───
let _catMode='mes', _catRef=null, _catMes=null, _catReq=0, _snapEm=null;
// Escopo de obras do quadro: null = todas; senão, ids das obras que estão na tabela (filtros de busca/tipo/situação/categoria/obras visíveis)
let _catObras=null, _catSuspende=false;
const poObraSel=id=>!_catObras||_catObras.map(String).includes(String(id));
function poEscopoTxt(){
  if(!_catObras) return 'todas as obras ativas';
  if(_catObras.length===0) return 'nenhuma obra (o filtro não encontrou obras)';
  const nomes=(_obras||[]).filter(o=>poObraSel(o.id)).map(o=>o.codigo);
  return _catObras.length===1?'a obra '+(nomes[0]||'selecionada'):'as '+_catObras.length+' obras filtradas ('+nomes.slice(0,4).join(', ')+(nomes.length>4?'…':'')+')';
}
function poCatEscopoBadge(){
  if(!_catObras) return;
  const el=document.getElementById('po-cat-sub');
  const obras=(_obras||[]).filter(o=>poObraSel(o.id));
  const lista=obras.slice(0,3).map(o=>poEsc(o.codigo+' · '+o.nome)).join(' | ')+(obras.length>3?' | +'+(obras.length-3):'');
  el.innerHTML+=`<div class="po-cat-escopo">🔎 Filtrando por <strong>${_catObras.length} obra(s)</strong>: ${lista||'nenhuma'} — todos os valores abaixo são só dessa seleção. <a href="#" onclick="poLimparFiltroObras();return false">Limpar filtro</a></div>`;
}
window.poLimparFiltroObras=function(){ ['po-busca','po-ftipo','po-fsit','po-fcat'].forEach(id=>{const e=document.getElementById(id); if(e) e.value='';}); window.poFiltrar(); };
// totais por categoria considerando só as obras selecionadas (a partir dos dados já carregados por obra)
function poMesAgregado(){
  if(!_catObras) return {gasto:_catMes.gasto, orcado:_catMes.orcado};
  const gasto={}, orcado={};
  ((_d&&_d.obras)||[]).forEach(o=>{
    if(!poObraSel(o.id)) return;
    Object.keys(o.gasto_cat||{}).forEach(k=>{gasto[k]=(gasto[k]||0)+(o.gasto_cat[k]||0);});
    Object.keys(o.orcado_cat||{}).forEach(k=>{orcado[k]=(orcado[k]||0)+(o.orcado_cat[k]||0);});
  });
  return {gasto,orcado};
}
let _tipReg={}, _tipSeq=0;
const poIso=d=>d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
const poAddDias=(iso,n)=>{const d=new Date(iso+'T12:00:00');d.setDate(d.getDate()+n);return poIso(d);};
const poSegunda=iso=>{const d=new Date(iso+'T12:00:00');const w=(d.getDay()+6)%7;d.setDate(d.getDate()-w);return poIso(d);};
const poRefHoje=()=>_snapEm?String(_snapEm).substring(0,10):poIso(new Date());
const poVerde='var(--po-green-t)', poVerm='var(--po-red-t)';
const poSigned=v=>(v>0?'+':'')+BRL(v);
const poStatus={paid:'pago',open:'em aberto',overdue:'vencido'};

// Número com tooltip. `tip` pode ser texto simples ou um objeto rico {t,i,rows,mais,tot,n,vazio} (lista de lançamentos)
const poFig=(rot,val,cor,cqd,tip)=>{
  let attr='';
  if(tip){
    if(typeof tip==='object'){ const id='t'+(++_tipSeq); _tipReg[id]=tip; attr=` class="po-has-tip" data-tipid="${id}" tabindex="0"`; }
    else attr=` class="po-has-tip" data-tip="${poEsc(tip)}" tabindex="0"`;
  }
  return `<div${attr}><div class="po-fig-l">${cqd?`<i style="color:${cqd}">■</i>`:''}${rot}</div><div class="po-fig-v" style="${cor?'color:'+cor:''}">${val}</div></div>`;
};
// ordena por valor, limita e informa o excedente (para o total sempre fechar)
function poRowsCap(rows,max){
  max=max||14; rows=rows.slice().sort((a,b)=>b.v-a.v);
  if(rows.length<=max) return {rows,mais:null};
  const resto=rows.slice(max);
  return {rows:rows.slice(0,max),mais:{n:resto.length,valor:resto.reduce((s,r)=>s+r.v,0)}};
}
// quando a lista detalhada não soma o total exibido, mostra a diferença em vez de esconder
function poFechar(rows,total,rotulo){
  const soma=rows.reduce((s,r)=>s+r.v,0), dif=Math.round((total-soma)*100)/100;
  if(Math.abs(dif)>=0.01) rows=rows.concat([{t:rotulo,s:'não detalhado individualmente',v:dif}]);
  return rows;
}
const poSemCurto={sem_datas:'obra sem datas de início/fim',sem_custo:'obra sem custo previsto desta categoria',fora_janela:'fora do período da obra'};
const poRowsLanc=(lista,rotData)=>(lista&&lista.itens?lista.itens:[]).map(i=>({
  t:i.desc||'(sem descrição)',
  s:[i.forn&&i.forn!=='—'?i.forn:'',i.obra,rotData+' '+poDt(i.data),poStatus[i.st]||'',i.sem?'⚠ sem orçamento semanal: '+(poSemCurto[i.sem]||''):''].filter(Boolean).join(' · '),
  v:i.valor}));

function renderCat(gasto,orcado,semana){
  _catMes={gasto:gasto||{},orcado:orcado||{}};
  poCatRender();
}

function poCatRender(){
  const seg=document.getElementById('po-cat-seg');
  seg.querySelectorAll('button').forEach(b=>b.classList.toggle('active',b.dataset.m===_catMode));
  document.getElementById('po-cat-nav').style.display=_catMode==='mes'?'none':'inline-flex';
  const leg=document.getElementById('po-cat-legend');
  leg.innerHTML=_catMode==='mes'
    ?'<span style="color:var(--po-gray)">■ Orçado</span><span style="color:var(--po-blue-t)">■ Gasto</span>'
    :'<span style="color:var(--po-gray)">■ Orçado</span><span style="color:var(--po-yellow-t)">■ Previsto</span><span style="color:var(--po-blue-t)">■ Pago</span>';
  if(_catMode==='mes'){
    document.getElementById('po-cat-sub').innerHTML='Consolidado de '+poEscopoTxt()+' no período selecionado — valores em reais. Passe o mouse sobre um valor para ver os lançamentos que o formam.';
    poCatEscopoBadge();
    drawCatMes();
  } else {
    poCatCarregar();
  }
}

// Lançamentos pagos (já carregados na página) que formam o Gasto de uma categoria no mês
function poLancsGastoMes(cat){
  const por=(_d&&_d.lancamentos_por_obra)||{}, obras={};
  ((_d&&_d.obras)||[]).forEach(o=>{obras[o.id]=o;});
  const grupos={};
  Object.keys(por).forEach(oid=>{
    if(!poObraSel(oid)) return;
    ((por[oid]&&por[oid].pagos)||[]).forEach(l=>{
      if((l.categoria_obra||'Sem categoria / Não mapeado')!==cat) return;
      const k=oid+'|'+(l.schedule_id||l.description||'');
      const o=obras[oid];
      const g=grupos[k]||(grupos[k]={t:l.description||'(sem descrição)',
        s:[l.contact_name&&l.contact_name!=='—'?l.contact_name:'',o?o.codigo:(l.cost_center||''),'prevista '+poDt(l.forecast_date||l.due_date)].filter(Boolean).join(' · '),v:0});
      g.v+=Number(l.valor_rateado)||0;
    });
  });
  return Object.values(grupos);
}

function drawCatMes(){
  if(!_catMes) return;
  _tipReg={};
  const agg=poMesAgregado(), gasto=agg.gasto, orcado=agg.orcado;
  const todasCats=[...catObra];
  Object.keys(orcado).concat(Object.keys(gasto)).forEach(k=>{ if(k!=='Sem categoria / Não mapeado' && !todasCats.includes(k)) todasCats.push(k); });
  const cats=todasCats.filter(c=>(gasto[c]||0)>0||(orcado[c]||0)>0);
  const mx=Math.max(...Object.values(gasto),...Object.values(orcado),1);
  const el=document.getElementById('po-cat-rows');
  const per=document.getElementById('po-periodo')?.selectedOptions?.[0]?.text||'período selecionado';
  const tipGasto=(cat,g,intro)=>{
    const cap=poRowsCap(poFechar(poLancsGastoMes(cat),g,'Outros lançamentos'));
    return {t:'Gasto — '+cat, i:intro, rows:cap.rows, mais:cap.mais, tot:{l:'Total do gasto',v:g}, vazio:'Nenhum lançamento pago encontrado.'};
  };
  el.innerHTML=cats.map(cat=>{
    const g=gasto[cat]||0,o=orcado[cat]||0,dv=g-o;
    const sal=o-g;                                // Saldo = Orçado − Gasto
    const dc=sal>0?poVerde:sal<0?poVerm:'var(--po-txt2)';
    // Orçado: custos previstos por obra
    const rOrc=poFechar(((_d&&_d.obras)||[]).filter(ob=>poObraSel(ob.id)&&(ob.orcado_cat||{})[cat]>0).map(ob=>({t:ob.codigo+' · '+ob.nome,s:'custo previsto cadastrado',v:ob.orcado_cat[cat]})),o,'Outras obras (fora do filtro de visualização)');
    const tOrc={t:'Orçado — '+cat,i:'Custo previsto cadastrado (aba "Custos Previstos") por obra. É o orçamento TOTAL da obra, não só do mês.',rows:poRowsCap(rOrc).rows,mais:poRowsCap(rOrc).mais,tot:{l:'Total orçado',v:o},vazio:'Nenhum custo previsto cadastrado.'};
    const tGas=tipGasto(cat,g,'Despesas já PAGAS no Nibo de '+poEscopoTxt()+', com data prevista em '+per+' (nesta visão a data usada é a prevista, não a do pagamento).');
    const tDes={t:'Saldo — '+cat,i:'Orçado − Gasto. Verde (positivo): ainda há orçamento disponível. Vermelho (negativo): o gasto passou do orçado (estouro).',rows:[{t:'Orçado',v:o},{t:'Gasto (−)',v:-g}],tot:{l:'Saldo',v:sal}};
    return `<div class="po-cat-row">
      <div class="po-cat-label">${poEsc(cat)}</div>
      <div class="po-cat-bars">
        <div class="po-cat-bar" style="width:${(o/mx)*100}%;background:var(--po-gray2)" data-tip="Barra cinza — Orçado\n${poEsc(BRL(o))}. O comprimento é proporcional ao maior valor entre todas as categorias exibidas."></div>
        <div class="po-cat-bar" style="width:0%;background:linear-gradient(90deg,var(--po-blue),var(--po-cyan))" data-pct="${(g/mx)*100}" data-tip="Barra azul — Gasto\n${poEsc(BRL(g))} pagos no período. Mesma escala da barra de Orçado."></div>
        <div class="po-cat-figs">
          ${poFig('Orçado',BRL(o),'','var(--po-gray)',tOrc)}
          ${poFig('Gasto',BRL(g),'','var(--po-blue-t)',tGas)}
          ${poFig(sal<0?'Estouro':'Saldo',poSigned(sal),dc,'',tDes)}
        </div>
      </div>
    </div>`;
  }).join('');
  const sc=gasto['Sem categoria / Não mapeado'];
  if(sc){
    el.innerHTML+=`<div class="po-cat-row"><div class="po-cat-label" style="color:var(--po-txt2)">Sem categoria</div>
    <div class="po-cat-bars"><div class="po-cat-bar" style="width:${(sc/mx)*100}%;background:var(--po-gray)"></div>
    <div class="po-cat-figs">${poFig('Gasto',BRL(sc),'','var(--po-blue-t)',tipGasto('Sem categoria / Não mapeado',sc,'Despesas pagas cuja categoria do Nibo ainda não foi mapeada no De-para. Use "Mapear categoria" para classificá-las.'))}<div style="align-self:end"><a href="/admin/painel-obras/depara" style="color:var(--po-blue-t);font-size:14px;font-weight:600">Mapear categoria</a></div></div></div></div>`;
  }
  if(!cats.length&&!sc) el.innerHTML='<div style="padding:28px;text-align:center;color:var(--po-txt2);font-size:15px">Sem dados de categorias neste período.</div>';
  requestAnimationFrame(()=>{document.querySelectorAll('.po-cat-bar[data-pct]').forEach(b=>{b.style.width=Math.min(parseFloat(b.dataset.pct||0),100)+'%';});});
}

function poCatPeriodo(){
  const ref=_catRef||poRefHoje();
  if(_catMode==='dia') return {ini:ref,fim:ref};
  const ini=poSegunda(ref);return {ini,fim:poAddDias(ini,6)};
}

function poCatCarregar(){
  if(!_catRef) _catRef=poRefHoje();
  const per=poCatPeriodo();
  const dd=poDt(per.ini), df=poDt(per.fim);
  document.getElementById('po-cat-nav-label').textContent=_catMode==='dia'?dd:dd+' – '+df;
  document.getElementById('po-cat-date').value=_catRef;
  document.getElementById('po-cat-sub').innerHTML=_catMode==='dia'
    ?'<strong>Dia '+dd+'</strong> — Orçado = parcela diária do custo previsto · Previsto = despesas programadas para o dia e ainda NÃO pagas · Pago = despesas pagas no dia. Cada lançamento conta só em um deles. Passe o mouse sobre um valor para ver os lançamentos que o formam.'
    :'<strong>Semana de '+dd+' a '+df+'</strong> — Orçado = custo previsto distribuído na semana · Previsto = despesas programadas e ainda NÃO pagas (data prevista) · Pago = despesas já pagas (data do pagamento). Cada lançamento conta só em um deles. Considera '+poEscopoTxt()+'. Passe o mouse sobre um valor para ver os lançamentos que o formam.';
  poCatEscopoBadge();
  const el=document.getElementById('po-cat-rows');
  el.innerHTML='<div class="po-skel" style="height:200px"></div>';
  const tk=++_catReq;
  const co=document.getElementById('po-company')?.value||'brooks';
  const sn=document.getElementById('po-snapshot')?.value||'';
  fetch('/admin/painel-obras/categorias-periodo?granularidade='+_catMode+'&data='+_catRef+'&company='+encodeURIComponent(co)+(sn?'&snapshot_id='+sn:'')+(_catObras?'&obras='+_catObras.join(','):''))
    .then(r=>r.json()).then(res=>{ if(tk!==_catReq) return; drawCatPeriodo(res); })
    .catch(()=>{ if(tk===_catReq) el.innerHTML='<div style="padding:28px;text-align:center;color:var(--po-red-t);font-size:15px">Falha ao carregar o período.</div>'; });
}

function poSubPeriodo(res){
  const dd=poDt(res.inicio), df=poDt(res.fim), a=res.alinhada_obra;
  const fim=' Considera '+poEscopoTxt()+'. Passe o mouse sobre um valor para ver os lançamentos que o formam.';
  const pp='Previsto = despesas programadas e ainda NÃO pagas (data prevista) · Pago = despesas já pagas (data do pagamento). Cada lançamento conta só em um deles.';
  if(res.granularidade==='dia') return '<strong>Dia '+dd+'</strong> — Orçado = parcela diária do custo previsto · Previsto = despesas programadas para o dia e ainda NÃO pagas · Pago = despesas pagas no dia. Cada lançamento conta só em um deles.'+fim;
  if(a){
    const nome=a.n<1?'Antes do início da obra '+a.obra:a.n>a.total?'Após o fim da obra '+a.obra:'Semana '+a.n+' de '+a.total+' da obra '+a.obra;
    return '<strong>'+poEsc(nome)+' ('+dd+' a '+df+')</strong> — Orçado = custo previsto ÷ '+a.total+' semanas da obra ('+poDt(a.inicio_obra)+' a '+poDt(a.fim_obra)+') · '+pp+fim;
  }
  return '<strong>Semana civil de '+dd+' a '+df+' (segunda a domingo)</strong> — Orçado = custo previsto ÷ nº de semanas de cada obra; cada semana da obra é contada inteira na semana civil em que ela começa · '+pp+fim;
}
function drawCatPeriodo(res){
  const el=document.getElementById('po-cat-rows');
  _tipReg={};
  if(!res.ok){ el.innerHTML='<div style="padding:28px;text-align:center;color:var(--po-red-t);font-size:15px">'+poEsc(res.error||'Erro')+'</div>'; return; }
  // Janela definida pelo servidor: semana DA OBRA (uma obra selecionada) ou semana civil seg–dom
  if(res.inicio){
    if(_catMode==='semana') _catRef=res.inicio;
    const a=res.alinhada_obra;
    let rot=_catMode==='dia'?poDt(res.inicio):poDt(res.inicio)+' – '+poDt(res.fim);
    if(a&&_catMode==='semana') rot=(a.n<1?'Antes do início da obra':a.n>a.total?'Após o fim da obra':'Semana '+a.n+' de '+a.total)+' · '+rot;
    document.getElementById('po-cat-nav-label').textContent=rot;
    document.getElementById('po-cat-date').value=_catRef;
    document.getElementById('po-cat-sub').innerHTML=poSubPeriodo(res);
    poCatEscopoBadge();
  }
  const nomes=Object.keys(res.categorias).filter(n=>{const c=res.categorias[n];return c.orcado>0||c.previsto>0||c.pago>0;});
  const foraHtml=poForaHtml(res);
  if(!nomes.length){ el.innerHTML='<div style="padding:28px;text-align:center;color:var(--po-txt2);font-size:15px">Nenhuma categoria com orçamento neste período.</div>'+foraHtml; return; }
  const mx=Math.max(...nomes.map(n=>Math.max(res.categorias[n].orcado,res.categorias[n].previsto,res.categorias[n].pago)),1);
  const t=res.totais;
  const dia=res.granularidade==='dia';
  const per=dia?poDt(res.inicio):poDt(res.inicio)+' a '+poDt(res.fim);
  const refSaldo=res.fim<res.hoje?res.fim:res.hoje;
  // Totais do cabeçalho: lista as categorias que os formam
  const totTip=(titulo,campo,intro)=>{
    const rows=nomes.filter(n=>res.categorias[n][campo]>0).map(n=>({t:n,v:res.categorias[n][campo]}));
    const cap=poRowsCap(rows);
    return {t:titulo,i:intro,rows:cap.rows,mais:cap.mais,tot:{l:'Total',v:t[campo]}};
  };
  const cab=`<div class="po-cat-figs" style="padding:12px 0 16px;border-bottom:2px solid var(--po-border)">
      ${poFig('Total orçado',BRL(t.orcado),'','var(--po-gray)',totTip('Total orçado — '+per,'orcado','Soma do Orçado das categorias abaixo.'))}
      ${poFig('Total previsto',BRL(t.previsto),'','var(--po-yellow-t)',totTip('Total previsto — '+per,'previsto','Soma do Previsto das categorias abaixo: despesas programadas que ainda NÃO foram pagas (pela data prevista).'))}
      ${poFig('Total pago',BRL(t.pago),'','var(--po-blue-t)',totTip('Total pago — '+per,'pago','Soma do Pago das categorias abaixo (pela data real do pagamento).'))}
    </div>`
    +poForaAviso(res);
  el.innerHTML=cab+nomes.map(n=>{
    const c=res.categorias[n], d=c.det||{};
    const estouro=c.saldo!==null&&c.saldo<0;
    const proj=c.saldo===null&&c.saldo_proj!=null&&c.saldo_proj!==undefined;
    const sVal=proj?c.saldo_proj:c.saldo;
    const estouroP=proj&&c.saldo_proj<0;
    const sCor=proj?(estouroP?poVerm:c.saldo_proj>0?poVerde:'var(--po-txt2)'):c.saldo===null?'var(--po-txt2)':estouro?poVerm:c.saldo>0?poVerde:'var(--po-txt2)';
    const dupObra=ob=>(d.orcado||[]).filter(x=>x.obra===ob).length>1;
    const nJan=o=>o.janela?o.janela[1]-o.janela[0]+1:o.semanas;
    const txtJan=o=>(o.janela&&nJan(o)!==o.semanas)?' (só nas semanas '+o.janela[0]+' a '+o.janela[1]+' da obra)':'';
    const rOrc=(d.orcado||[]).map(o=>({t:o.obra+' · '+o.nome+(dupObra(o.obra)?' ⚠ categoria Nibo ID '+poEsc(String(o.cat_id||'').slice(-8))+' (a obra tem mais de uma categoria com este nome)':''),
      s:dia?'custo previsto '+BRL(o.custo)+' ÷ '+nJan(o)+' semanas'+txtJan(o)+' = '+BRL(o.por_semana)+' por semana; o dia recebe a parcela diária desta semana'
           :'custo previsto '+BRL(o.custo)+' ÷ '+nJan(o)+' semanas'+txtJan(o)+' = '+BRL(o.por_semana)+' por semana'+(o.sem_n&&o.sem_n.length?' · semana '+o.sem_n.join(' e ')+' de '+o.semanas+' da obra':''),
      v:o.valor}));
    const tOrc={t:'Orçado — '+n,i:dia?'Parcela diária do custo previsto (orçado da semana da obra ÷ dias dessa semana), por obra.':'Custo previsto da categoria dividido igualmente entre as semanas da obra (início → fim). Cada semana da obra é contada INTEIRA no período em que ela começa.',rows:poFechar(rOrc,c.orcado,'Outras obras'),tot:{l:'Total orçado',v:c.orcado},vazio:'Nenhuma obra tem orçamento semanal (datas + custo previsto) para esta categoria neste período.'};
    const tPrev={t:'Previsto — '+n,i:'Despesas programadas no Nibo com data prevista em '+per+' que ainda NÃO foram pagas (em aberto ou vencidas). Quando o lançamento é pago, ele sai do Previsto e passa a contar em Pago. Não é gasto realizado. Inclui obras sem orçamento semanal (marcadas com ⚠), como o quadro Mês.',rows:poRowsLanc(d.previsto,'prevista'),mais:d.previsto&&d.previsto.mais,tot:{l:'Total previsto (não pago)',v:c.previsto},vazio:'Nada previsto e ainda não pago neste período.'};
    const tPago={t:'Pago — '+n,i:'Lançamentos baixados no Nibo com data de pagamento em '+per+'. Pagamento parcial conta só o valor já pago (o restante continua em Previsto). Um lançamento pago deixa de ser Previsto. Inclui obras sem orçamento semanal (marcadas com ⚠), como o quadro Mês.',rows:poRowsLanc(d.pago,'pago em'),mais:d.pago&&d.pago.mais,tot:{l:'Total pago',v:c.pago},vazio:'Nenhum pagamento neste período.'};
    const rSal=(d.saldo||[]).map(o=>({t:o.obra+' · '+o.nome,s:'orçado acumulado '+BRL(o.orc_acum)+' − pago acumulado '+BRL(o.pago_acum),v:o.valor}));
    const rProj=(d.proj||[]).map(o=>({t:o.obra+' · '+o.nome,s:'orçado acumulado '+BRL(o.orc_acum)+' − pago '+BRL(o.pago_acum)+' − previsto em aberto '+BRL(o.aberto_acum),v:o.valor}));
    const tSal=proj
      ?{t:(estouroP?'Estouro projetado — ':'Saldo projetado — ')+n,i:'Período futuro: projeção, não é saldo realizado. Orçado acumulado até '+poDt(res.fim)+' − pago − previsto em aberto (lançamentos já programados até essa data), por obra.',rows:rProj,tot:{l:'Saldo projetado',v:c.saldo_proj},n:estouroP?'Negativo: os compromissos já lançados superam o orçamento acumulado.':'Positivo: o orçamento acumulado cobre o que já está lançado.'}
      :c.saldo===null
      ?{t:'Saldo acumulado — '+n,i:(c.orcado<=0&&!(d.saldo&&d.saldo.length))
          ?'Nenhuma obra tem orçamento semanal (datas + custo previsto) para esta categoria neste período, então não há saldo a calcular. Os valores de Previsto e Pago acima são só informativos.'
          :'Período futuro: ainda não há pagamento realizado, por isso o saldo não é calculado.'}
      :{t:(estouro?'Estouro acumulado — ':'Saldo acumulado — ')+n,i:'Orçamento disponível − já pago, até '+poDt(refSaldo)+', por obra. O orçamento da semana inteira da obra já está disponível. Mesmo cálculo da previsão semanal e dos alertas.',rows:rSal,tot:{l:'Saldo',v:c.saldo},n:estouro?'Negativo: o gasto superou todo o orçamento acumulado.':'Positivo: ainda há orçamento disponível.'};
    return `<div class="po-cat-row">
      <div class="po-cat-label">${poEsc(n)}</div>
      <div class="po-cat-bars">
        <div class="po-cat-bar" style="width:${(c.orcado/mx)*100}%;background:var(--po-gray2)" data-tip="Barra cinza — Orçado\n${poEsc(BRL(c.orcado))}. Escala comum a todas as categorias deste período."></div>
        <div class="po-cat-bar" style="width:${(c.previsto/mx)*100}%;background:var(--po-yellow)" data-tip="Barra amarela — Previsto\n${poEsc(BRL(c.previsto))} programados e ainda não pagos (data prevista). Mesma escala."></div>
        <div class="po-cat-bar" style="width:${Math.min(c.pago/mx*100,100)}%;background:linear-gradient(90deg,var(--po-blue),var(--po-cyan))" data-tip="Barra azul — Pago\n${poEsc(BRL(c.pago))} efetivamente pagos (data do pagamento). Mesma escala."></div>
        <div class="po-cat-figs">
          ${poFig('Orçado',BRL(c.orcado),'','var(--po-gray)',tOrc)}
          ${poFig('Previsto',BRL(c.previsto),'','var(--po-yellow-t)',tPrev)}
          ${poFig('Pago',BRL(c.pago),'','var(--po-blue-t)',tPago)}
          ${poFig(proj?(estouroP?'Estouro projetado':'Saldo projetado'):estouro?'Estouro acumulado':'Saldo acumulado',sVal===null?'—':(proj?'<i>'+poSigned(sVal)+'</i>':poSigned(sVal)),sCor,'',tSal)}
        </div>
      </div>
    </div>`;
  }).join('')+foraHtml;
}

// Valores do período que o Mês soma mas o orçamento semanal não aloca (e o motivo de cada um)
const poForaAjuda={
  sem_obra:'O lançamento não tem centro de custo que o ligue a uma obra. Vincule o centro de custo à obra (Obras → Editar obra) ou corrija o lançamento no Nibo.',
  sem_datas:'A obra não tem data de início e/ou fim, então o orçamento não pode ser distribuído por semana. Informe as datas em Obras → Editar obra.',
  sem_custo:'A obra não tem custo previsto cadastrado para esta categoria (Obras → Editar obra → Custos Previstos). Sem orçamento não há semanas para comparar.',
  fora_janela:'A data do lançamento é anterior ao início ou posterior ao fim da obra. Se o período da obra estiver incorreto, ajuste as datas em Obras → Editar obra.'
};
function poForaAviso(res){ return ''; // avisos removidos a pedido (painel mais limpo)
  /* eslint-disable no-unreachable */
  const f=res.fora_orcamento; if(!f||!f.itens||!f.itens.length) return '';
  let pg=0,pv=0,sg=0,sv=0;
  Object.keys(f.totais).forEach(m=>{ const t=f.totais[m]; if(m==='sem_obra'){sg+=t.pago;sv+=t.previsto;} else {pg+=t.pago;pv+=t.previsto;} });
  let h='';
  if(pg>0||pv>0) h+=`<div class="po-fora-aviso">ℹ ${BRL(pv)} previstos e ${BRL(pg)} pagos vêm de <strong>obras sem orçamento semanal</strong> (sem datas, sem custo previsto da categoria ou fora do período da obra). Estão <strong>incluídos</strong> nos valores abaixo — como no quadro Mês —, mas não geram Orçado nem Saldo. Passe o mouse num valor para ver cada lançamento (marcado com ⚠).</div>`;
  if(sg>0||sv>0) h+=`<div class="po-fora-aviso">⚠ ${BRL(sv)} previstos e ${BRL(sg)} pagos <strong>não têm obra vinculada</strong> e ficam fora das categorias (como no quadro Mês). Veja o detalhe no fim do quadro.</div>`;
  return h;
}
function poForaHtml(res){
  const f=res.fora_orcamento; if(!f||!f.itens||!f.itens.length) return '';
  const dia=res.granularidade==='dia';
  const per=dia?poDt(res.inicio):poDt(res.inicio)+' a '+poDt(res.fim);
  const grupos=Object.keys(f.rotulos).filter(m=>f.totais[m]).map(m=>{
    const t=f.totais[m];
    const linhas=f.itens.filter(i=>i.motivo===m).map(i=>{
      const obra=i.obra_codigo?poEsc(i.obra_codigo+' · '+(i.obra_nome||'')):'Sem obra vinculada';
      const ctx=i.categoria+(i.obra_codigo?' ('+i.obra_codigo+')':'');
      const d=i.det||{};
      const nota=m==='sem_obra'?' NÃO está somado nas categorias acima.':' Já está somado nas categorias acima.';
      const tp=(titulo,campo,rot,intro,total)=>({t:titulo+' — '+ctx,i:intro+' Motivo: '+f.rotulos[m]+'.'+nota,rows:poRowsLanc(d[campo],rot),mais:d[campo]&&d[campo].mais,tot:{l:'Total',v:total},vazio:'Nenhum lançamento.'});
      return `<div class="po-fora-row">
        <div class="po-fora-nome"><strong>${poEsc(i.categoria)}</strong><span>${obra}</span></div>
        <div class="po-cat-figs" style="flex:1;margin-top:0">
          ${poFig('Previsto',BRL(i.previsto),'','var(--po-yellow-t)',tp('Previsto','previsto','prevista','Lançamentos programados em '+per+' (data prevista) e ainda NÃO pagos.',i.previsto))}
          ${poFig('Pago',BRL(i.pago),'','var(--po-blue-t)',tp('Pago','pago','pago em','Lançamentos pagos em '+per+' (data do pagamento).',i.pago))}
        </div></div>`;
    }).join('');
    const rotulo=f.rotulos[m]+(m==='sem_obra'?' — não incluído nas categorias':' — incluído nas categorias');
    return `<div class="po-fora-h po-has-tip" data-tip="${poEsc(f.rotulos[m]+'\n'+(poForaAjuda[m]||''))}" tabindex="0">
        <div>${poEsc(rotulo)}</div><span>Previsto ${BRL(t.previsto)} · Pago ${BRL(t.pago)}</span></div>${linhas}`;
  }).join('');
  return `<div class="po-fora"><div class="po-fora-t">Sem orçamento semanal</div>
    <p class="po-fora-sub">Detalhe do que, em ${per}, vem de obras sem orçamento semanal. Esses valores já estão somados em Previsto (não pago) e Pago de cada categoria (como no quadro Mês), mas não geram Orçado nem Saldo — exceto "Sem obra vinculada", que fica fora das categorias. Passe o mouse no título de cada grupo para ver como resolver.</p>${grupos}</div>`;
}

// ─── Tooltip: texto simples (data-tip) ou lista de lançamentos (data-tipid) ───
let _tipEl=null;
function poTipEl(){
  if(!_tipEl){ _tipEl=document.createElement('div'); _tipEl.id='po-tip'; _tipEl.setAttribute('role','tooltip'); document.body.appendChild(_tipEl); }
  return _tipEl;
}
function poTipPos(x,y){
  const el=poTipEl(), w=el.offsetWidth, h=el.offsetHeight;
  let left=x+16, top=y+18;
  if(left+w>window.innerWidth-8) left=x-w-16;
  if(left<8) left=8;
  if(top+h>window.innerHeight-8) top=y-h-14;
  if(top<8) top=8;
  el.style.left=left+'px'; el.style.top=top+'px';
}
function poTipHtml(c){
  if(typeof c==='string'){
    const l=c.split('\n');
    return '<strong>'+poEsc(l[0])+'</strong>'+(l.length>1?'<div class="po-tip-txt">'+poEsc(l.slice(1).join('\n'))+'</div>':'');
  }
  let h='<strong>'+poEsc(c.t)+'</strong>';
  if(c.i) h+='<div class="po-tip-txt">'+poEsc(c.i)+'</div>';
  if(c.rows&&c.rows.length){
    h+='<table class="po-tip-tab">'+c.rows.map(r=>`<tr><td>${poEsc(r.t)}${r.s?`<small>${poEsc(r.s)}</small>`:''}</td><td class="v">${poEsc(BRL(r.v))}</td></tr>`).join('')
      +(c.mais?`<tr><td><em>… e mais ${c.mais.n} lançamento(s)</em></td><td class="v">${poEsc(BRL(c.mais.valor))}</td></tr>`:'')+'</table>';
  } else if(c.vazio){ h+='<div class="po-tip-txt">'+poEsc(c.vazio)+'</div>'; }
  if(c.tot) h+=`<div class="po-tip-total"><span>${poEsc(c.tot.l)}</span><span>${poEsc(BRL(c.tot.v))}</span></div>`;
  if(c.n) h+='<div class="po-tip-nota">'+poEsc(c.n)+'</div>';
  return h;
}
function poTipShow(c,x,y){
  const el=poTipEl();
  el.innerHTML=poTipHtml(c);
  el.className=typeof c==='object'?'rico':'';
  el.style.display='block'; poTipPos(x,y);
}
function poTipHide(){ if(_tipEl) _tipEl.style.display='none'; }
const poTipAlvo=e=>e.target&&e.target.closest?e.target.closest('[data-tip],[data-tipid]'):null;
const poTipConteudo=t=>{ const id=t.getAttribute('data-tipid'); return id?_tipReg[id]:t.getAttribute('data-tip'); };
document.addEventListener('mouseover',e=>{ const t=poTipAlvo(e); if(t){ const c=poTipConteudo(t); if(c) poTipShow(c,e.clientX,e.clientY); } });
document.addEventListener('mousemove',e=>{ if(_tipEl&&_tipEl.style.display==='block') poTipPos(e.clientX,e.clientY); });
document.addEventListener('mouseout',e=>{ const t=poTipAlvo(e); if(t&&(!e.relatedTarget||!t.contains(e.relatedTarget))) poTipHide(); });
document.addEventListener('focusin',e=>{ const t=poTipAlvo(e); if(t){ const c=poTipConteudo(t); if(c){ const r=t.getBoundingClientRect(); poTipShow(c,r.left,r.bottom); } } });
document.addEventListener('focusout',poTipHide);
document.addEventListener('scroll',poTipHide,true);

window.poCatModo=function(m){ _catMode=m; _catRef=null; poCatRender(); };
window.poCatMover=function(dir){ _catRef=poAddDias(_catRef||poRefHoje(),dir*(_catMode==='dia'?1:7)); poCatCarregar(); };
window.poCatData=function(v){ if(v){ _catRef=v; poCatCarregar(); } };
window.poCatHoje=function(){ _catRef=poRefHoje(); poCatCarregar(); };

function renderConc(c){
  const p=document.getElementById('po-conc-pill');
  const tot=(c.lista||[]).length;
  p.innerHTML=`<span class="dot" style="background:var(--po-green)"></span>${c.conciliadas||0} de ${tot} conciliadas`;
  document.getElementById('po-conc-cards').innerHTML=`
    <div class="po-conc-card"><div style="font-size:24px;font-weight:700;color:var(--po-green-t)">${c.conciliadas||0}</div><div style="font-size:12px;color:var(--po-txt2)">Conciliadas</div></div>
    <div class="po-conc-card"><div style="font-size:24px;font-weight:700;color:var(--po-yellow-t)">${c.divergencia_pequena||0}</div><div style="font-size:12px;color:var(--po-txt2)">Div. pequena (≤ R$ 2.000)</div></div>
    <div class="po-conc-card"><div style="font-size:24px;font-weight:700;color:var(--po-red-t)">${c.divergentes||0}</div><div style="font-size:12px;color:var(--po-txt2)">Divergentes</div></div>`;
  document.getElementById('po-conc-tbody').innerHTML=(c.lista||[]).map(o=>{
    const dc=o.dif==null?'var(--po-txt2)':Math.abs(o.dif)===0?'var(--po-txt2)':Math.abs(o.dif)<=2000?'var(--po-yellow-t)':'var(--po-red-t)';
    return `<tr>
      <td><span class="po-code">${o.codigo}</span><span class="po-name">${o.nome}</span></td>
      <td class="r">${BRL(o.nibo)}</td>
      <td class="r">${o.planilha!=null?BRL(o.planilha):'<a href="/admin/painel-obras/planilha" style="color:var(--po-blue-t);font-size:11px">— Preencher</a>'}</td>
      <td class="r" style="color:${dc}">${o.dif!=null?(o.dif>0?'+':'')+BRL(o.dif):'—'}</td>
    </tr>`;
  }).join('');
}

function renderFluxo(meses){
  const mx=Math.max(...meses.map(m=>m.pago+m.a_pagar+m.previsto),1);
  const H=180;
  document.getElementById('po-fluxo-chart').innerHTML=meses.map(m=>{
    const pH=Math.round((m.pago/mx)*H);
    const aH=Math.round((m.a_pagar/mx)*H);
    const pvH=Math.round((m.previsto/mx)*H);
    const isAt=m.mes===mesAtual;
    return `<div class="po-fluxo-col" title="${m.label}\nPago: ${BRL(m.pago)}\nA pagar: ${BRL(m.a_pagar)}\nPrevisto: ${BRL(m.previsto)}">
      ${isAt?'<span style="font-size:9px;color:var(--po-cyan);font-weight:700">Atual</span>':''}
      <div class="po-fluxo-bar" style="height:${pvH}px;background:var(--po-gray2)"></div>
      <div class="po-fluxo-bar" style="height:${aH}px;background:var(--po-cyan)"></div>
      <div class="po-fluxo-bar" style="height:${pH}px;background:var(--po-blue)"></div>
      <span class="po-fluxo-mes">${m.label}</span>
    </div>`;
  }).join('');
  const tPago=meses.slice(0,mesAtual).reduce((s,m)=>s+m.pago,0);
  const tApagar=meses.reduce((s,m)=>s+m.a_pagar,0);
  const tPrev=meses.slice(mesAtual).reduce((s,m)=>s+m.previsto,0);
  const nm=meses[mesAtual-1]?.label||'';
  document.getElementById('po-fluxo-boxes').innerHTML=`
    <div class="po-fluxo-box"><div style="font-size:11px;color:var(--po-txt2);margin-bottom:4px">Realizado até ${nm}</div><div style="font-size:18px;font-weight:700;color:var(--po-blue-t)">${BRL(tPago)}</div></div>
    <div class="po-fluxo-box"><div style="font-size:11px;color:var(--po-txt2);margin-bottom:4px">A pagar (comprometido)</div><div style="font-size:18px;font-weight:700;color:var(--po-cyan)">${BRL(tApagar)}</div></div>
    <div class="po-fluxo-box"><div style="font-size:11px;color:var(--po-txt2);margin-bottom:4px">Previsto para ${nm}</div><div style="font-size:18px;font-weight:700;color:var(--po-txt2)">${BRL(tPrev)}</div></div>`;
}

function renderSemObra(d){
  if(!d.sem_obra_count) return;
  /* bloco 'sem obra vinculada' oculto a pedido */
  document.getElementById('po-sem-obra-count').textContent=d.sem_obra_count+' lançamentos';
}

window.poCopiar=function(){
  if(!_d){poToast('Aguarde os dados carregarem.','error');return;}
  const k=_d.kpis;
  const per=document.getElementById('po-periodo').value;
  const al=(_d.obras_alerta||[]).map(a=>'  - '+a.codigo+' '+a.nome+' ('+PCT(a.desvio_pct)+')').join('\n');
  const txt=['PAINEL FINANCEIRO DE OBRAS','Período: '+per,'',
    'Contratado: '+BRL(k.contratado),'Orçado: '+BRL(k.orcado),'Gasto: '+BRL(k.gasto),
    'Saldo do orçamento (Orçado − Gasto): '+(k.desvio<0?'+':'')+BRL(-k.desvio),'Obras em Estouro: '+k.obras_estouro+' de '+k.obras_total,
    '','Obras em Alerta:',al||'  Nenhuma'].join('\n');
  navigator.clipboard.writeText(txt).then(()=>poToast('Copiado!')).catch(()=>poToast('Erro ao copiar.','error'));
};

window.poAdicionarPauta=function(){
  if(!_d||!(_d.obras_alerta||[]).length){poToast('Nenhuma obra em alerta.','error');return;}
  const p=new URLSearchParams();
  _d.obras_alerta.forEach(a=>p.append('obra_ids[]',a.id));
  fetch('/admin/painel-obras/pauta/store',{method:'POST',body:p})
    .then(r=>r.json()).then(res=>{
      if(res.ok) poToast(_d.obras_alerta.length+' obra(s) adicionadas à pauta.');
      else poToast('Erro: '+(res.error||''),'error');
    });
};

window.poToast=function(msg,type='ok'){
  const c=document.getElementById('po-toast');
  const e=document.createElement('div');
  e.className='po-toast-item '+type; e.textContent=msg; c.appendChild(e);
  setTimeout(()=>e.remove(),3200);
};

// ─── Configurações e Filtros ──────────────────────────────────────────

let _poConfig = {
  centros_custo_visiveis: [],
  obras_visiveis: []
};

window.poAbrirConfig=function(){
  console.log('[DEBUG] Abrindo configurações...');
  console.log('[DEBUG] Dados disponíveis:', _d);
  
  // Busca configuração atual do usuário
  fetch('/admin/painel-obras/config/get')
    .then(r=>r.json())
    .then(cfg=>{
      console.log('[DEBUG] Config carregada:', cfg);
      _poConfig=cfg||{centros_custo_visiveis:[],obras_visiveis:[]};
      
      console.log('[DEBUG] Renderizando CCs...');
      poRenderConfigCc();
      
      console.log('[DEBUG] Renderizando Obras...');
      poRenderConfigObras();
      
      console.log('[DEBUG] Abrindo modal...');
      document.getElementById('po-modal-config').style.display='flex';
    })
    .catch(err=>{
      console.error('[DEBUG] Erro ao carregar config:', err);
      poToast('Erro ao carregar configurações','error');
    });
};

window.poFecharConfig=function(){
  document.getElementById('po-modal-config').style.display='none';
};

window.poRenderConfigCc=function(){
  if(!_d||!_d.centros_custo) return;
  const selected=_poConfig.centros_custo_visiveis||[];
  
  const html=_d.centros_custo.map(cc=>{
    // Se lista vazia, marca todos. Senão, marca apenas os que estão na lista
    const isChecked=selected.length===0||selected.includes(cc.id);
    return `<label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;color:#1e293b">
      <input type="checkbox" value="${cc.id}" ${isChecked?'checked':''} 
             onchange="poToggleCc('${cc.id}',this.checked)"
             style="width:16px;height:16px">
      <span>${cc.name}</span>
    </label>`;
  }).join('');
  
  document.getElementById('po-cfg-cc-list').innerHTML=html;
  
  // Atualiza checkbox "Selecionar Todos" após renderizar
  const allChecked = selected.length === 0 || selected.length === _d.centros_custo.length;
  document.getElementById('po-cfg-select-all').checked = allChecked;
  
  // Limpa campo de busca
  const searchField = document.getElementById('po-cfg-search-cc');
  if(searchField) searchField.value = '';
};

window.poRenderConfigObras=function(){
  if(!_d||!_d.obras) return;
  const selected=_poConfig.obras_visiveis||[];
  
  const html=_d.obras.map(o=>{
    // Se lista vazia, marca todos. Senão, marca apenas os que estão na lista
    const isChecked=selected.length===0||selected.includes(o.id);
    return `<label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;color:#1e293b">
      <input type="checkbox" value="${o.id}" ${isChecked?'checked':''} 
             onchange="poToggleObra(${o.id},this.checked)"
             style="width:16px;height:16px">
      <span>${o.codigo} - ${o.nome}</span>
    </label>`;
  }).join('');
  
  document.getElementById('po-cfg-obras-list').innerHTML=html;
  
  // Atualiza checkbox "Selecionar Todos" após renderizar
  const allChecked = selected.length === 0 || selected.length === _d.obras.length;
  document.getElementById('po-cfg-select-all-obras').checked = allChecked;
  
  // Limpa campo de busca
  const searchField = document.getElementById('po-cfg-search-obras');
  if(searchField) searchField.value = '';
};

window.poToggleCc=function(ccId,checked){
  console.log('[DEBUG] Toggle CC:', ccId, checked);
  
  // Garante que a lista existe
  if(!_poConfig.centros_custo_visiveis) {
    _poConfig.centros_custo_visiveis = [];
  }
  
  // Se lista estava vazia (= todos selecionados), inicializa com todos os IDs
  if(_poConfig.centros_custo_visiveis.length === 0 && !checked) {
    // Só inicializa se estiver DESMARCANDO (pois vazio = todos marcados)
    _poConfig.centros_custo_visiveis = _d.centros_custo.map(cc=>cc.id);
    console.log('[DEBUG] Lista inicializada com todos os CCs:', _poConfig.centros_custo_visiveis);
  }
  
  if(checked){
    // Adiciona se não estiver na lista
    if(!_poConfig.centros_custo_visiveis.includes(ccId)){
      _poConfig.centros_custo_visiveis.push(ccId);
      console.log('[DEBUG] CC adicionado:', ccId);
    }
  }else{
    // Remove da lista
    const lengthBefore = _poConfig.centros_custo_visiveis.length;
    _poConfig.centros_custo_visiveis = _poConfig.centros_custo_visiveis.filter(id=>id!==ccId);
    console.log('[DEBUG] CC removido:', ccId, '- Antes:', lengthBefore, 'Depois:', _poConfig.centros_custo_visiveis.length);
  }
  
  console.log('[DEBUG] CCs visíveis ATUAIS:', _poConfig.centros_custo_visiveis);
  console.log('[DEBUG] Total:', _poConfig.centros_custo_visiveis.length, 'de', _d.centros_custo.length);
  
  // Atualiza checkbox "Selecionar Todos"
  const allSelected = _poConfig.centros_custo_visiveis.length === _d.centros_custo.length;
  document.getElementById('po-cfg-select-all').checked = allSelected;
};

window.poToggleObra=function(obraId,checked){
  console.log('[DEBUG] Toggle Obra:', obraId, checked);
  
  // Garante que a lista existe
  if(!_poConfig.obras_visiveis) {
    _poConfig.obras_visiveis = [];
  }
  
  // Se lista estava vazia (= todos selecionados), inicializa com todos os IDs
  if(_poConfig.obras_visiveis.length === 0 && !checked) {
    // Só inicializa se estiver DESMARCANDO (pois vazio = todos marcados)
    _poConfig.obras_visiveis = _d.obras.map(o=>o.id);
    console.log('[DEBUG] Lista inicializada com todas as obras:', _poConfig.obras_visiveis);
  }
  
  if(checked){
    // Adiciona se não estiver na lista
    if(!_poConfig.obras_visiveis.includes(obraId)){
      _poConfig.obras_visiveis.push(obraId);
      console.log('[DEBUG] Obra adicionada:', obraId);
    }
  }else{
    // Remove da lista
    const lengthBefore = _poConfig.obras_visiveis.length;
    _poConfig.obras_visiveis = _poConfig.obras_visiveis.filter(id=>id!==obraId);
    console.log('[DEBUG] Obra removida:', obraId, '- Antes:', lengthBefore, 'Depois:', _poConfig.obras_visiveis.length);
  }
  
  console.log('[DEBUG] Obras visíveis ATUAIS:', _poConfig.obras_visiveis);
  console.log('[DEBUG] Total:', _poConfig.obras_visiveis.length, 'de', _d.obras.length);
  
  // Atualiza checkbox "Selecionar Todos"
  const allSelected = _poConfig.obras_visiveis.length === _d.obras.length;
  document.getElementById('po-cfg-select-all-obras').checked = allSelected;
};

window.poToggleAllCc=function(checked){
  console.log('[DEBUG] Toggle All CCs:', checked);
  if(!_d||!_d.centros_custo) return;
  
  if(checked){
    // Marca todos
    _poConfig.centros_custo_visiveis = _d.centros_custo.map(cc=>cc.id);
    console.log('[DEBUG] Todos CCs marcados:', _poConfig.centros_custo_visiveis.length);
  }else{
    // Desmarca todos
    _poConfig.centros_custo_visiveis = [];
    console.log('[DEBUG] Todos CCs desmarcados');
  }
  
  // Atualiza apenas os checkboxes individuais sem re-renderizar
  document.querySelectorAll('#po-cfg-cc-list input[type="checkbox"]').forEach(cb=>{
    cb.checked = checked;
  });
};

window.poToggleAllObras=function(checked){
  console.log('[DEBUG] Toggle All Obras:', checked);
  if(!_d||!_d.obras) return;
  
  if(checked){
    // Marca todos
    _poConfig.obras_visiveis = _d.obras.map(o=>o.id);
    console.log('[DEBUG] Todas obras marcadas:', _poConfig.obras_visiveis.length);
  }else{
    // Desmarca todos
    _poConfig.obras_visiveis = [];
    console.log('[DEBUG] Todas obras desmarcadas');
  }
  
  // Atualiza apenas os checkboxes individuais sem re-renderizar
  document.querySelectorAll('#po-cfg-obras-list input[type="checkbox"]').forEach(cb=>{
    cb.checked = checked;
  });
};

// ─── Funções de Busca/Filtro ─────────────────────────────────────────

window.poFilterCcList=function(searchTerm){
  if(searchTerm===undefined){
    searchTerm = document.getElementById('po-cfg-search-cc').value;
  }
  searchTerm = (searchTerm || '').toLowerCase();
  
  const labels = document.querySelectorAll('#po-cfg-cc-list label');
  
  let visibleCount = 0;
  labels.forEach(label=>{
    const text = label.textContent.toLowerCase();
    if(text.includes(searchTerm)){
      label.style.display = 'flex';
      visibleCount++;
    }else{
      label.style.display = 'none';
    }
  });
  
  console.log('[DEBUG] Filtro CC:', searchTerm, '- Visíveis:', visibleCount, 'de', labels.length);
};

window.poFilterObrasList=function(searchTerm){
  if(searchTerm===undefined){
    searchTerm = document.getElementById('po-cfg-search-obras').value;
  }
  searchTerm = (searchTerm || '').toLowerCase();
  
  const labels = document.querySelectorAll('#po-cfg-obras-list label');
  
  let visibleCount = 0;
  labels.forEach(label=>{
    const text = label.textContent.toLowerCase();
    if(text.includes(searchTerm)){
      label.style.display = 'flex';
      visibleCount++;
    }else{
      label.style.display = 'none';
    }
  });
  
  console.log('[DEBUG] Filtro Obras:', searchTerm, '- Visíveis:', visibleCount, 'de', labels.length);
};

// ─────────────────────────────────────────────────────────────────────

window.poSalvarConfig=function(){
  console.log('[DEBUG] ========== SALVANDO CONFIGURAÇÕES ==========');
  console.log('[DEBUG] Estado atual do _poConfig:', JSON.parse(JSON.stringify(_poConfig)));
  console.log('[DEBUG] CCs visíveis (length):', _poConfig.centros_custo_visiveis?.length);
  console.log('[DEBUG] CCs visíveis (array):', _poConfig.centros_custo_visiveis);
  console.log('[DEBUG] Obras visíveis (length):', _poConfig.obras_visiveis?.length);
  console.log('[DEBUG] Obras visíveis (array):', _poConfig.obras_visiveis);
  console.log('[DEBUG] Total de CCs disponíveis:', _d.centros_custo?.length);
  console.log('[DEBUG] Total de obras disponíveis:', _d.obras?.length);
  
  // Se todos estão selecionados, salva array vazio (= todos visíveis)
  const ccTodos = _d.centros_custo && _poConfig.centros_custo_visiveis.length === _d.centros_custo.length;
  const obrasTodas = _d.obras && _poConfig.obras_visiveis.length === _d.obras.length;
  
  console.log('[DEBUG] Todos CCs selecionados?', ccTodos, '(', _poConfig.centros_custo_visiveis.length, '===', _d.centros_custo?.length, ')');
  console.log('[DEBUG] Todas obras selecionadas?', obrasTodas, '(', _poConfig.obras_visiveis.length, '===', _d.obras?.length, ')');
  
  const configToSave = {
    centros_custo_visiveis: ccTodos ? [] : _poConfig.centros_custo_visiveis,
    obras_visiveis: obrasTodas ? [] : _poConfig.obras_visiveis,
    filtros_ativos: _poConfig.filtros_ativos || {}
  };
  
  console.log('[DEBUG] ========== CONFIG A SER ENVIADA ==========');
  console.log('[DEBUG]', JSON.stringify(configToSave, null, 2));
  console.log('[DEBUG] ============================================');
  
  fetch('/admin/painel-obras/config/save', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body:JSON.stringify(configToSave)
  })
  .then(r=>r.json())
  .then(res=>{
    console.log('[DEBUG] ========== RESPOSTA DO SERVIDOR ==========');
    console.log('[DEBUG]', res);
    console.log('[DEBUG] ============================================');
    if(res.ok){
      poToast('Configurações salvas!');
      poFecharConfig();
      console.log('[DEBUG] Recarregando dashboard...');
      poLoad(); // Recarrega dashboard com novos filtros
    }else{
      poToast('Erro ao salvar: '+(res.error||''),'error');
    }
  })
  .catch(err=>{
    console.error('[DEBUG] ========== ERRO AO SALVAR ==========');
    console.error('[DEBUG]', err);
    console.error('[DEBUG] ======================================');
    poToast('Erro de conexão','error');
  });
};

window.poLimparFiltros=function(){
  if(!_d) return;
  // Seleciona todos (= array vazio no backend)
  _poConfig={
    centros_custo_visiveis:[],
    obras_visiveis:[],
    filtros_ativos:{}
  };
  poRenderConfigCc();
  poRenderConfigObras();
  poToast('Filtros limpos. Clique em Salvar para aplicar.');
};

window.poToast=function(msg,type='ok'){
  const c=document.getElementById('po-toast');
  const e=document.createElement('div');
  e.className='po-toast-item '+type; e.textContent=msg; c.appendChild(e);
  setTimeout(()=>e.remove(),3200);
};

window.poVerLancamentos=function(obraId,codigo){
  if(!_d||!_d.lancamentos_por_obra||!_d.lancamentos_por_obra[obraId]){
    poToast('Lançamentos não disponíveis.','error');
    return;
  }
  const lancs=_d.lancamentos_por_obra[obraId];
  const obra=_d.obras.find(o=>o.id===obraId);
  
  window._currentObraId = obraId; // Salva para usar no cálculo de parcelas
  
  document.getElementById('po-modal-tabs').style.display='flex';
  document.getElementById('po-modal-title').textContent='Lançamentos da Obra '+codigo;
  
  // Calcula totais de receitas e despesas em "Pagos"
  let totalReceitas = 0;
  let totalDespesas = 0;
  lancs.pagos.forEach(l => {
    if (l.type === 'receivable') {
      totalReceitas += (l.valor_rateado || 0);
    } else {
      totalDespesas += (l.valor_rateado || 0);
    }
  });
  
  // Adiciona resumo visual no subtítulo com cores
  const saldo = totalReceitas - totalDespesas;
  const resumoHtml = `
    <span>${obra?obra.nome:''}</span> • 
    <span style="color:#dc2626">Despesas: ${BRL(totalDespesas)}</span> • 
    <span style="color:#059669">Receitas: ${BRL(totalReceitas)}</span> • 
    <span style="color:${saldo >= 0 ? '#059669' : '#dc2626'};font-weight:600">Saldo: ${BRL(saldo)}</span>
  `;
  document.getElementById('po-modal-subtitle').innerHTML = resumoHtml;
  
  document.getElementById('po-tab-count-pagos').textContent=lancs.pagos.length;
  document.getElementById('po-tab-count-a_pagar').textContent=lancs.a_pagar.length;
  
  // Conta parcelas previstas usando a obra já carregada
  let countAReceber = lancs.a_receber.length;
  
  if(obra){
    const numParcelas = parseInt(obra.numero_parcelas || 0);
    const entrada = parseFloat(obra.valor_entrada || 0);
    countAReceber += numParcelas + (entrada > 0 ? 1 : 0);
  }
  
  (document.getElementById('po-tab-count-a_receber')||{}).textContent=countAReceber;
  
  window._currentLancs=lancs;
  poMudarTab('pagos');
  document.getElementById('po-modal-lancamentos').style.display='block';
};

// ─── Confirmações de pagamento (antiga aba "A Receber" do modal de lançamentos) ───
window.poAbrirConfirmacoes=function(obraId){
  if(!_d||!_d.obras){poToast('Aguarde o carregamento dos dados.','error');return;}
  const obras=(_d.obras||[]).slice().sort((a,b)=>String(a.codigo).localeCompare(String(b.codigo),'pt',{numeric:true}));
  if(!obras.length){poToast('Nenhuma obra disponível.','error');return;}
  const sel=obraId!=null?obraId:(window._currentObraId!=null&&obras.some(o=>o.id===window._currentObraId)?window._currentObraId:obras[0].id);
  document.getElementById('po-modal-title').textContent='Confirmações de pagamento';
  document.getElementById('po-modal-subtitle').innerHTML='<label style="font-size:12px;color:var(--po-txt2)">Obra:&nbsp;</label><select id="po-conf-obra" class="po-input-dark" style="min-width:260px" onchange="poConfTrocarObra(this.value)">'
    +obras.map(o=>`<option value="${o.id}"${o.id===sel?' selected':''}>${poEsc(o.codigo+' · '+o.nome)}</option>`).join('')+'</select>';
  document.getElementById('po-modal-tabs').style.display='none';
  poConfTrocarObra(sel);
  document.getElementById('po-modal-lancamentos').style.display='block';
};
window.poConfTrocarObra=function(id){
  const oid=parseInt(id,10);
  window._currentObraId=oid;
  window._currentLancs=((_d&&_d.lancamentos_por_obra)||{})[oid]||{pagos:[],a_pagar:[],a_receber:[]};
  poMudarTab('a_receber');
};
// ─── Composição dos cards de KPI (clique no card) ───
window.poKpiDetalhe=function(i){
  const k=(_d&&_d.kpis)||{}, obras=((_d&&_d.obras)||[]).slice().sort((a,b)=>String(a.codigo).localeCompare(String(b.codigo),'pt',{numeric:true}));
  const th=(t,r)=>`<th style="padding:8px 10px;font-size:11px;text-transform:uppercase;color:var(--po-txt2);text-align:${r?'right':'left'};border-bottom:1px solid var(--po-border)">${t}</th>`;
  const td=(v,r,st)=>`<td style="padding:8px 10px;font-size:13px;text-align:${r?'right':'left'};border-bottom:1px solid var(--po-border);${st||''}">${v}</td>`;
  const cor=v=>v>0?'color:var(--po-green-t);font-weight:600':v<0?'color:var(--po-red-t);font-weight:600':'';
  const sg=v=>(v>0?'+':'')+BRL(v);
  const nome=o=>`<strong>${poEsc(o.codigo)}</strong> · ${poEsc(o.nome)}`;
  let titulo='',intro='',cab='',linhas='',tot='',extra='';
  if(i===0){
    titulo='Valor Contratado Total'; intro='Soma do valor contratado cadastrado em cada obra (Obras → Editar obra).';
    cab=th('Obra')+th('Contratado',1);
    linhas=obras.map(o=>`<tr>${td(nome(o))}${td(BRL(o.contratado),1)}</tr>`).join('');
    tot=`<tr>${td('<strong>Total</strong>')}${td('<strong>'+BRL(k.contratado)+'</strong>',1)}</tr>`;
  }else if(i===2){
    titulo='Gasto Real Acumulado'; intro='Despesas já pagas no Nibo, por obra, no período selecionado. Clique no valor para ver os lançamentos.';
    cab=th('Obra')+th('Gasto (pago)',1);
    linhas=obras.map(o=>`<tr>${td(nome(o))}${td(`<a href="#" onclick="poVerLancamentos(${o.id},'${poEsc(o.codigo)}');return false" style="color:var(--po-blue-t)">${BRL(o.gasto)}</a>`,1)}</tr>`).join('');
    tot=`<tr>${td('<strong>Total</strong>')}${td('<strong>'+BRL(k.gasto)+'</strong>',1)}</tr>`;
  }else if(i===3){
    titulo='Saldo Disponível'; intro='Contratado − Gasto real, por obra. Não usa o orçamento.';
    cab=th('Obra')+th('Contratado',1)+th('Gasto',1)+th('Saldo',1);
    linhas=obras.map(o=>{const ok=o.contratado>0,v=(o.contratado||0)-(o.gasto||0);return `<tr>${td(nome(o))}${td(ok?BRL(o.contratado):'—',1)}${td(BRL(o.gasto),1)}${td(ok?sg(v):'sem contratado',1,ok?cor(v):'color:var(--po-txt2)')}</tr>`;}).join('');
    {const oc=obras.filter(o=>o.contratado>0),sd=oc.reduce((a,o)=>a+o.contratado-o.gasto,0);tot=`<tr>${td('<strong>Total (só obras com contratado)</strong>')}${td('<strong>'+BRL(oc.reduce((a,o)=>a+o.contratado,0))+'</strong>',1)}${td('<strong>'+BRL(oc.reduce((a,o)=>a+o.gasto,0))+'</strong>',1)}${td(oc.length?'<strong>'+sg(sd)+'</strong>':'—',1,cor(sd))}</tr>`;}
  }else if(i===4||i===5){
    titulo=i===4?'Saldo do Orçamento':'Obras em Estouro';
    intro=i===4?'Orçado − Gasto, por obra. O Orçado é a soma dos custos previstos cadastrados na obra. Obras sem custos previstos cadastrados ficam com orçado 0 (nada é estimado).'
               :'Obra em estouro = gasto acima de 5% do orçado. Atenção = gasto acima do orçado até 5%.';
    cab=th('Obra')+th('Orçado',1)+th('A pagar',1)+th('Gasto',1)+th(i===4?'Saldo':'Desvio',1)+(i===5?th('Situação'):'');
    linhas=obras.map(o=>{const ok=o.orcado>0,v=(o.orcado||0)-(o.gasto||0);
      const est='';
      const sit=o.situacao==='danger'?'Estouro':o.situacao==='warn'?'Atenção':'OK';
      return `<tr>${td(nome(o)+est)}${td((o.orcado>0?BRL(o.orcado):'—'),1)}${td(BRL(o.a_pagar||0),1)}${td(BRL(o.gasto),1)}${i===4?td(ok?sg(v):'sem orçamento',1,ok?cor(v):'color:var(--po-txt2)'):td(ok?PCT(o.desvio_pct||0):'—',1,(o.desvio_pct||0)>0?'color:var(--po-red-t);font-weight:600':'')}${i===5?td(sit):''}</tr>`;}).join('');
    tot=`<tr>${td('<strong>Total</strong>')}${td('<strong>'+BRL(k.orcado)+'</strong>',1)}${td('<strong>'+BRL(obras.reduce((a,o)=>a+(o.a_pagar||0),0))+'</strong>',1)}${td('<strong>'+BRL(k.gasto)+'</strong>',1)}${i===4?(()=>{const oo=obras.filter(o=>o.orcado>0),sv=oo.reduce((a,o)=>a+o.orcado-o.gasto,0);return td(oo.length?'<strong>'+sg(sv)+'</strong>':'—',1,cor(sv));})():td('')}${i===5?td(''):''}</tr>`;
    if(obras.some(o=>!(o.orcado>0))) extra='<p style="font-size:12px;color:var(--po-txt2);margin-top:10px">— Obra sem custos previstos cadastrados: orçado = 0. Cadastre em Obras → Editar obra → Custos Previstos.</p>';
  }else if(i===6){
    titulo='Valor Total Recebido'; intro='Soma dos recebimentos confirmados (entrada, parcelas e receitas do Nibo marcadas como recebidas) nas obras exibidas.';
    extra='<p style="font-size:13px;margin:12px 0"><strong>Total: '+BRL(k.recebido||0)+'</strong></p><button class="po-btn po-btn-primary" onclick="poAbrirConfirmacoes()"><i class="bi bi-check2-circle"></i> Abrir Confirmações de pagamento</button>';
  }else return;
  document.getElementById('po-modal-tabs').style.display='none';
  document.getElementById('po-modal-title').textContent='Composição — '+titulo;
  document.getElementById('po-modal-subtitle').textContent='';
  document.getElementById('po-modal-body').innerHTML=`<p style="font-size:13px;color:var(--po-txt2);margin:0 0 12px">${intro}</p>`
    +(cab?`<table style="width:100%;border-collapse:collapse"><thead><tr>${cab}</tr></thead><tbody>${linhas||'<tr><td colspan="6" style="padding:20px;text-align:center;color:var(--po-txt2)">Nenhuma obra.</td></tr>'}${tot}</tbody></table>`:'')+extra;
  document.getElementById('po-modal-lancamentos').style.display='block';
};

// ─── Lançamentos que formam os números de um alerta de orçamento (clique) ───
window.poAlertaDetalhe=function(i,campo){
  const a=(window._alertasOrc||[])[i]; if(!a) return;
  const snap=document.getElementById('po-snapshot')?.value;
  const co=document.getElementById('po-company')?.value||'brooks';
  document.getElementById('po-modal-tabs').style.display='none';
  document.getElementById('po-modal-title').textContent='Composição — '+a.obra_codigo+' · '+a.categoria;
  document.getElementById('po-modal-subtitle').textContent='Semana '+a.semana+' ('+poDt(a.semana_inicio)+' a '+poDt(a.semana_fim)+')';
  const body=document.getElementById('po-modal-body');
  body.innerHTML='<div style="padding:30px;text-align:center;color:var(--po-txt2)">Carregando lançamentos…</div>';
  document.getElementById('po-modal-lancamentos').style.display='block';
  if(snap){body.innerHTML='<div style="padding:30px;text-align:center;color:var(--po-txt2)">O detalhe por lançamento está disponível só na visão atual (ao vivo), não em snapshots.</div>';return;}
  fetch('/admin/painel-obras/alerta/detalhe?obra_id='+a.obra_id+'&categoria_id='+encodeURIComponent(a.categoria_id)+'&company='+encodeURIComponent(co))
    .then(r=>r.json()).then(r=>{
      if(!r.ok){body.innerHTML='<div style="padding:30px;text-align:center;color:var(--po-red-t)">'+poEsc(r.error||'Erro ao carregar.')+'</div>';return;}
      const N=a.semana, atual=r.semana_atual, proj=a.tipo==='projetado';
      const th=(t,d)=>`<th style="padding:7px 10px;font-size:11px;text-transform:uppercase;color:var(--po-txt2);text-align:${d?'right':'left'};border-bottom:1px solid var(--po-border)">${t}</th>`;
      const td=(v,d,st)=>`<td style="padding:7px 10px;font-size:13px;text-align:${d?'right':'left'};border-bottom:1px solid var(--po-border);${st||''}">${v}</td>`;
      const soma=l=>l.reduce((x,y)=>x+y.valor,0);
      const nota=(lista,ref)=>Math.abs(soma(lista)-ref)>0.01?`<p style="font-size:12px;color:var(--po-yellow-t);margin:6px 0 0">Atenção: a soma da lista (${BRL(soma(lista))}) difere do valor do alerta (${BRL(ref)}). Os lançamentos mudaram desde o último cálculo; salve a obra ou sincronize para recalcular.</p>`:'';
      const secOrc=()=>{
        const sem=r.semanas.filter(s=>s.n<=N); let ac=0;
        return `<h6 style="margin:14px 0 6px">Orçamento acumulado — semanas 1 a ${N}</h6>
          <p style="font-size:12px;color:var(--po-txt2);margin:0 0 6px">Custo previsto da categoria ÷ ${r.total_semanas} semanas da obra, por semana.</p>
          <table style="width:100%;border-collapse:collapse"><thead><tr>${th('Semana')}${th('Período')}${th('Orçado da semana',1)}${th('Acumulado',1)}</tr></thead><tbody>`
          +sem.map(s=>{ac+=s.valor;return `<tr>${td(s.n+(s.n===atual?' ●':''))}${td(poDt(s.inicio)+' – '+poDt(s.fim))}${td(BRL(s.valor),1)}${td(BRL(ac),1)}</tr>`;}).join('')
          +`<tr>${td('<strong>Total</strong>')}${td('')}${td('<strong>'+BRL(soma(sem))+'</strong>',1)}${td('',1)}</tr></tbody></table>`+nota(sem,a.previsto_acumulado);};
      const lista=(tit,intro,itens,ref,extra)=>`<h6 style="margin:14px 0 6px">${tit}</h6><p style="font-size:12px;color:var(--po-txt2);margin:0 0 6px">${intro}</p>`
        +(itens.length?`<table style="width:100%;border-collapse:collapse"><thead><tr>${th('Data')}${th('Lançamento')}${th('Fornecedor')}${th('Valor',1)}</tr></thead><tbody>`
          +itens.map(x=>`<tr>${td(poDt(x.data))}${td(poEsc(x.desc||'—')+(x.fut?' <span class="po-pill warn">pago com data futura</span>':''))}${td(poEsc(x.forn||'—'))}${td(BRL(x.valor),1)}</tr>`).join('')
          +`<tr>${td('<strong>Total</strong>')}${td('')}${td('')}${td('<strong>'+BRL(soma(itens))+'</strong>',1)}</tr></tbody></table>`
         :'<p style="font-size:13px;color:var(--po-txt2)">Nenhum lançamento.</p>')+nota(itens,ref);
      const pagos=r.pagos.filter(x=>x.w<=atual);
      const futPagos=proj?r.pagos.filter(x=>x.w>atual&&x.w<=N).map(x=>Object.assign({fut:1},x)):[];
      const abertos=r.abertos.filter(x=>x.w<=N).concat(futPagos);
      const secPago=()=>lista('Pago acumulado — até a semana '+atual,'Despesas desta categoria nesta obra já pagas no Nibo (data real do pagamento), da semana 1 até a semana atual da obra.',pagos,a.gasto_acumulado);
      const secAb=()=>lista('Previsto a pagar',proj?'Despesas programadas e ainda não pagas (data prevista) até a semana '+N+', mais pagamentos com data posterior à semana atual.':'Despesas programadas e ainda não pagas (data prevista) até a semana '+N+'.',abertos,a.comprometido);
      let h='';
      if(campo==='orcado') h=secOrc();
      else if(campo==='pago') h=secPago();
      else if(campo==='aberto') h=secAb();
      else h=`<p style="font-size:13px;margin:0 0 4px"><strong>Desvio${proj?' projetado':''}</strong> = Orçamento acumulado − Pago acumulado${proj?' − Previsto a pagar':''}</p>
        <p style="font-size:13px;margin:0">= ${BRL(a.previsto_acumulado)} − ${BRL(a.gasto_acumulado)}${proj?' − '+BRL(a.comprometido):''} = <strong style="color:var(--po-red-t)">${BRL(a.desvio)}</strong></p>`+secOrc()+secPago()+(proj?secAb():'');
      body.innerHTML=h;
    }).catch(()=>{body.innerHTML='<div style="padding:30px;text-align:center;color:var(--po-red-t)">Falha ao carregar o detalhe.</div>';});
};

window.poFecharModal=function(){
  document.getElementById('po-modal-lancamentos').style.display='none';
};

window.poMarcarRecebido=function(tipo, obraId, numeroParcela, valor, vencimento, niboId){
  const mensagem = tipo === 'nibo'
    ? `Confirmar recebimento de ${BRL(valor)} (lançamento do Nibo)?`
    : tipo === 'entrada' 
    ? `Confirmar recebimento da ENTRADA de ${BRL(valor)}?` 
    : `Confirmar recebimento da PARCELA ${numeroParcela} de ${BRL(valor)}?`;
  
  if(!confirm(mensagem)){
    return;
  }
  
  const data = {
    obra_id: obraId,
    tipo: tipo,
    numero_parcela: numeroParcela || '',
    valor: valor,
    data_vencimento: vencimento || new Date().toISOString().split('T')[0],
    nibo_schedule_id: niboId || '',
    data_recebimento: new Date().toISOString().split('T')[0]
  };
  
  fetch('/admin/painel-obras/recebimento/registrar', {
    method: 'POST',
    body: new URLSearchParams(data)
  })
  .then(r => r.json())
  .then(res => {
    if(res.ok){
      // Mostra modal com total recebido
      const totalRecebidoFormatado = BRL(res.total_recebido || 0);
      const html = `
        <div style="position:fixed;inset:0;background:rgba(0,0,0,.8);z-index:11000;display:flex;align-items:center;justify-content:center;padding:20px" onclick="this.remove()">
          <div style="background:var(--po-card);border:1px solid rgba(16,185,129,.3);border-radius:16px;padding:32px;max-width:400px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.5)" onclick="event.stopPropagation()">
            <div style="width:80px;height:80px;border-radius:50%;background:rgba(16,185,129,.15);display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
              <i class="bi-check-circle-fill" style="font-size:48px;color:#059669"></i>
            </div>
            <h3 style="color:var(--po-txt);margin:0 0 8px;font-size:20px">Recebimento Registrado!</h3>
            <p style="color:var(--po-txt2);margin:0 0 20px;font-size:14px">${tipo === 'entrada' ? 'Entrada' : tipo === 'nibo' ? 'Receita do Nibo' : 'Parcela ' + numeroParcela} registrada com sucesso</p>
            <div style="background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);border-radius:10px;padding:16px;margin-bottom:20px">
              <div style="font-size:12px;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Total Recebido até Agora</div>
              <div style="font-size:28px;font-weight:700;color:#059669">${totalRecebidoFormatado}</div>
            </div>
            <button onclick="this.closest('[style*=fixed]').remove();poLoad();poFecharModal();" style="background:#059669;color:white;border:none;padding:10px 24px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;width:100%">
              Fechar
            </button>
          </div>
        </div>
      `;
      document.body.insertAdjacentHTML('beforeend', html);
    } else {
      poToast(res.error || 'Erro ao registrar recebimento', 'error');
    }
  })
  .catch(err => {
    console.error('Erro:', err);
    poToast('Erro ao registrar recebimento', 'error');
  });
};

window.poMudarTab=function(tab){
  document.querySelectorAll('.po-tab').forEach(t=>{
    t.classList.toggle('active',t.dataset.tab===tab);
  });
  if(!window._currentLancs)return;
  
  const body=document.getElementById('po-modal-body');
  
  // Se for "a_receber", busca dados atualizados da obra e mostra parcelas previstas
  if(tab === 'a_receber'){
    const obraId = window._currentObraId;
    
    // Busca dados atualizados da obra no servidor
    fetch(`/admin/painel-obras/obras/data?id=${obraId}`)
      .then(r => r.json())
      .then(res => {
        if(!res.ok || !res.obra){
          body.innerHTML='<div style="text-align:center;padding:40px;color:var(--po-txt2)">Erro ao carregar dados da obra.</div>';
          return;
        }
        
        const obra = res.obra;
        
        // Cria mapa de recebimentos já registrados
        const recebimentosMap = {};
        if(obra.recebimentos){
          obra.recebimentos.forEach(r => {
            const key = r.tipo === 'entrada' ? 'entrada' : r.tipo === 'nibo' ? `nibo_${r.nibo_schedule_id}` : `parcela_${r.numero_parcela}`;
            recebimentosMap[key] = r;
          });
        }
        
        // Calcula parcelas previstas do planejamento financeiro
        const contratado = parseFloat(obra.valor_contratado || 0);
        const entrada = parseFloat(obra.valor_entrada || 0);
        const numParcelas = parseInt(obra.numero_parcelas || 0);
        const freq = obra.frequencia_parcelas || 'Mensal';
        const carencia = parseInt(obra.carencia_meses || 0);
        const dataContrato = obra.data_contrato;
        
        let parcelasPrevistas = [];
        
        if(numParcelas > 0 && contratado > 0){
          const valorFinanciado = contratado - entrada;
          const valorParcela = valorFinanciado / numParcelas;
          
          // Calcula datas das parcelas
          const mesesEntreParcelas = freq === 'Trimestral' ? 3 : freq === 'Semestral' ? 6 : freq === 'Anual' ? 12 : 1;
          
          for(let i = 1; i <= numParcelas; i++){
            const mesesAteVenc = carencia + (i * mesesEntreParcelas);
            const dataVenc = new Date(dataContrato);
            dataVenc.setMonth(dataVenc.getMonth() + mesesAteVenc);
            
            // Verifica se já passou da data de vencimento
            const hoje = new Date();
            const vencida = dataVenc < hoje;
            
            parcelasPrevistas.push({
              numero: i,
              valor: valorParcela,
              vencimento: dataVenc.toISOString().substring(0,10),
              vencida: vencida,
              tipo: 'prevista'
            });
          }
        }
        
        // Busca receitas reais do Nibo
        const receitasReais = window._currentLancs.a_receber || [];
        
        // Calcula totais
        const totalEntrada = entrada;
        const totalParcelas = parcelasPrevistas.reduce((sum, p) => sum + p.valor, 0);
        const receitasRecebidas = Object.values(recebimentosMap).reduce((sum, r) => sum + parseFloat(r.valor), 0);
        const totalReceitasNibo = receitasReais.reduce((sum, r) => sum + (r.valor_rateado || 0), 0);
        const totalReceitasNiboPagas = receitasReais.filter(r => r.status === 'paid').reduce((sum, r) => sum + (r.valor_rateado || 0), 0);
        const totalAPrevisto = totalEntrada + totalParcelas + totalReceitasNibo; // inclui receitas do Nibo
        const totalJaRecebido = receitasRecebidas + totalReceitasNiboPagas;
        const totalAReceber = totalAPrevisto - totalJaRecebido;
        
        // Cards de resumo
        let html = `<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;margin-bottom:20px;padding:16px;background:rgba(16,185,129,.05);border:1px solid rgba(16,185,129,.2);border-radius:10px">
          <div style="text-align:center">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Total Previsto</div>
            <div style="font-size:20px;font-weight:700;color:#059669">${BRL(totalAPrevisto)}</div>
          </div>
          <div style="text-align:center;border-left:1px solid rgba(16,185,129,.2)">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">Já Recebido</div>
            <div style="font-size:20px;font-weight:700;color:#059669">${BRL(totalJaRecebido)}</div>
          </div>
          <div style="text-align:center;border-left:1px solid rgba(16,185,129,.2)">
            <div style="font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:4px">A Receber</div>
            <div style="font-size:20px;font-weight:700;color:${totalAReceber>=0?'#059669':'#dc2626'}">${BRL(totalAReceber)}</div>
          </div>
        </div>`;
        
        // Mostra entrada se houver
        if(entrada > 0){
          const dataVencEntrada = dataContrato ? new Date(dataContrato) : new Date();
          const vencidaEntrada = dataVencEntrada < new Date();
          const jaRecebida = recebimentosMap['entrada'];
          const statusEntrada = jaRecebida ? 'Recebido' : (vencidaEntrada ? 'A confirmar' : 'Previsto');
          const statusColor = jaRecebida ? 'ok' : (vencidaEntrada ? 'warn' : 'pending');
          
          html += `<div class="po-lanc-item" style="background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.3);border-left:4px solid #059669">
            <div class="po-lanc-header">
              <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                  <i class="bi-arrow-down-circle-fill" style="color:#059669;font-size:18px"></i>
                  <span style="font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;background:rgba(16,185,129,.2);color:#059669">ENTRADA</span>
                  <span style="font-weight:600;color:var(--po-txt)">Valor de Entrada</span>
                </div>
                <div class="po-lanc-info"><strong>Vencimento:</strong> ${dataContrato?dataContrato.split('-').reverse().join('/'):'Na assinatura'}</div>
                ${jaRecebida ? `<div class="po-lanc-info" style="color:#059669"><strong>Recebido em:</strong> ${jaRecebida.data_recebimento.split('-').reverse().join('/')}</div>` : ''}
              </div>
              <div style="text-align:right;display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                <div class="po-lanc-valor" style="color:#059669;font-size:20px;font-weight:700">+ ${BRL(entrada)}</div>
                <span class="po-pill ${statusColor}" style="margin-top:0"><span class="dot" style="background:var(--po-${statusColor==='ok'?'green':statusColor==='warn'?'yellow':'gray'})"></span>${statusEntrada}</span>
                ${!jaRecebida ? `<button onclick="poMarcarRecebido('entrada', ${obraId}, null, ${entrada}, '${dataContrato}')" style="background:#059669;color:white;border:none;padding:6px 16px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;transition:all .15s" onmouseover="this.style.background='#047857'" onmouseout="this.style.background='#059669'">
                  <i class="bi-check-circle"></i> Marcar como Recebido
                </button>` : ''}
              </div>
            </div>
          </div>`;
        }
        
        // Mostra parcelas previstas
        parcelasPrevistas.forEach(p => {
          const jaRecebida = recebimentosMap[`parcela_${p.numero}`];
          const statusParcela = jaRecebida ? 'Recebido' : (p.vencida ? 'A confirmar' : 'Previsto');
          const statusColor = jaRecebida ? 'ok' : (p.vencida ? 'warn' : 'pending');
          
          html += `<div class="po-lanc-item" style="background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.3);border-left:4px solid #059669">
            <div class="po-lanc-header">
              <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                  <i class="bi-arrow-down-circle-fill" style="color:#059669;font-size:18px"></i>
                  <span style="font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;background:rgba(16,185,129,.2);color:#059669">PARCELA ${p.numero}/${numParcelas}</span>
                  <span style="font-weight:600;color:var(--po-txt)">Parcela ${p.numero} - ${freq}</span>
                </div>
                <div class="po-lanc-info"><strong>Vencimento previsto:</strong> ${p.vencimento.split('-').reverse().join('/')}</div>
                ${jaRecebida ? `<div class="po-lanc-info" style="color:#059669"><strong>Recebido em:</strong> ${jaRecebida.data_recebimento.split('-').reverse().join('/')}</div>` : ''}
              </div>
              <div style="text-align:right;display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                <div class="po-lanc-valor" style="color:#059669;font-size:20px;font-weight:700">+ ${BRL(p.valor)}</div>
                <span class="po-pill ${statusColor}" style="margin-top:0"><span class="dot" style="background:var(--po-${statusColor==='ok'?'green':statusColor==='warn'?'yellow':'gray'})"></span>${statusParcela}</span>
                ${!jaRecebida ? `<button onclick="poMarcarRecebido('parcela', ${obraId}, ${p.numero}, ${p.valor}, '${p.vencimento}')" style="background:#059669;color:white;border:none;padding:6px 16px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;transition:all .15s" onmouseover="this.style.background='#047857'" onmouseout="this.style.background='#059669'">
                  <i class="bi-check-circle"></i> Marcar como Recebido
                </button>` : ''}
              </div>
            </div>
          </div>`;
        });
        
        // Mostra receitas reais do Nibo
        if(receitasReais.length > 0){
          html += '<div style="margin:20px 0;border-top:2px solid var(--po-border);padding-top:16px"><strong style="color:var(--po-txt2);font-size:11px;text-transform:uppercase;letter-spacing:0.5px">Receitas Registradas no Nibo</strong></div>';
          
          receitasReais.forEach(l => {
            const conf=recebimentosMap[`nibo_${l.schedule_id}`];
            const pagoNibo=l.status==='paid';
            const statusClass=(pagoNibo||conf)?'ok':l.status==='overdue'?'danger':'warn';
            const statusLabel=pagoNibo?'Recebido':conf?'Recebido (confirmado)':l.status==='overdue'?'Vencido':'A confirmar';
            const vencNibo=l.due_date?l.due_date.substring(0,10):'';
            
            html += `<div class="po-lanc-item" style="background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.3);border-left:4px solid #059669">
              <div class="po-lanc-header">
                <div>
                  <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                    <i class="bi-arrow-down-circle-fill" style="color:#059669;font-size:18px"></i>
                    <span style="font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;background:rgba(16,185,129,.2);color:#059669">RECEITA NIBO</span>
                    <span style="font-weight:600;color:var(--po-txt)">${l.description||'—'}</span>
                  </div>
                  <div class="po-lanc-info"><strong style="color:#059669">Cliente:</strong> ${l.contact_name||'—'}</div>
                  <div class="po-lanc-info"><strong>Vencimento:</strong> ${l.due_date?l.due_date.substring(0,10).split('-').reverse().join('/'):'—'}</div>
                  ${conf?`<div class="po-lanc-info" style="color:#059669"><strong>Recebido em:</strong> ${String(conf.data_recebimento).split('-').reverse().join('/')}</div>`:''}
                </div>
                <div style="text-align:right;display:flex;flex-direction:column;align-items:flex-end;gap:8px">
                  <div class="po-lanc-valor" style="color:#059669;font-size:20px;font-weight:700">+ ${BRL(l.valor_rateado||0)}</div>
                  <span class="po-pill ${statusClass}" style="margin-top:0"><span class="dot" style="background:var(--po-${statusClass==='ok'?'green':statusClass==='danger'?'red':'yellow'})"></span>${statusLabel}</span>
                  ${(!pagoNibo&&!conf)?`<button onclick="poMarcarRecebido('nibo', ${obraId}, null, ${l.valor_rateado||0}, '${vencNibo}', '${String(l.schedule_id||'').replace(/[^\w-]/g,'')}')" style="background:#059669;color:white;border:none;padding:6px 16px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer;transition:all .15s" onmouseover="this.style.background='#047857'" onmouseout="this.style.background='#059669'"><i class="bi-check-circle"></i> Marcar como Recebido</button>`:''}
                </div>
              </div>
            </div>`;
          });
        }
        
        if(!html || (!entrada && parcelasPrevistas.length === 0 && receitasReais.length === 0)){
          html = '<div style="text-align:center;padding:40px;color:var(--po-txt2)">Configure o Planejamento Financeiro para ver as parcelas previstas.</div>';
        }
        
        body.innerHTML = html;
        
        // Atualiza contador da aba A Receber com valor correto
        const countAReceber = (entrada > 0 ? 1 : 0) + parcelasPrevistas.length + receitasReais.length;
        (document.getElementById('po-tab-count-a_receber')||{}).textContent = countAReceber;
      })
      .catch(err => {
        console.error('Erro ao buscar dados da obra:', err);
        body.innerHTML='<div style="text-align:center;padding:40px;color:#ef4444">Erro ao carregar dados da obra.</div>';
      });
    
    return;
  }
  
  // Outras abas (pagos, a_pagar) - código original
  const list=window._currentLancs[tab]||[];
  if(!list.length){
    body.innerHTML='<div style="text-align:center;padding:40px;color:var(--po-txt2)">Nenhum lançamento nesta categoria.</div>';
    return;
  }
  body.innerHTML=list.map(l=>{
    const statusClass=l.status==='paid'?'ok':l.status==='overdue'?'danger':'warn';
    const statusLabel=l.status==='paid'?'Pago':l.status==='overdue'?'Vencido':'Em aberto';
    const catNome=l.categoria_nibo_nome||'Sem categoria';
    const catObra=l.categoria_obra||'Não mapeado';
    
    // Identifica se é RECEITA ou DESPESA
    const isReceita = l.type === 'receivable';
    const tipoLabel = isReceita ? 'RECEITA' : 'DESPESA';
    const tipoBg = isReceita ? 'rgba(16,185,129,.08)' : 'rgba(239,68,68,.08)';
    const tipoBorder = isReceita ? 'rgba(16,185,129,.3)' : 'rgba(239,68,68,.3)';
    const tipoColor = isReceita ? '#059669' : '#dc2626';
    const tipoIcon = isReceita ? 'bi-arrow-down-circle-fill' : 'bi-arrow-up-circle-fill';
    
    return `<div class="po-lanc-item" style="background:${tipoBg};border:1px solid ${tipoBorder};border-left:4px solid ${tipoColor}">
      <div class="po-lanc-header">
        <div>
          <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
            <i class="${tipoIcon}" style="color:${tipoColor};font-size:18px" title="${tipoLabel}"></i>
            <span style="font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;background:${isReceita?'rgba(16,185,129,.2)':'rgba(239,68,68,.2)'};color:${tipoColor};letter-spacing:0.5px">${tipoLabel}</span>
            <span style="font-weight:600;color:var(--po-txt)">${l.description||'—'}</span>
          </div>
          <div class="po-lanc-info"><strong style="color:${tipoColor}">${isReceita?'Cliente':'Fornecedor'}:</strong> ${l.contact_name||'—'}</div>
          <div class="po-lanc-info"><strong>Vencimento:</strong> ${l.due_date?l.due_date.substring(0,10).split('-').reverse().join('/'):'—'}</div>
          <div class="po-lanc-info"><strong>Centro de custo:</strong> ${l.cost_center||'—'}</div>
          <div style="margin-top:6px;display:flex;gap:6px;flex-wrap:wrap">
            <span class="po-lanc-cat" title="Categoria Nibo original"><i class="bi bi-tag"></i> ${catNome}</span>
            <span class="po-lanc-cat" style="background:rgba(34,211,238,.15);color:var(--po-cyan)" title="Categoria de obra mapeada"><i class="bi bi-folder"></i> ${catObra}</span>
          </div>
        </div>
        <div style="text-align:right">
          <div class="po-lanc-valor" style="color:${tipoColor};font-size:20px;font-weight:700">
            ${isReceita?'+ ':' '} ${BRL(l.valor_rateado||0)}
          </div>
          <span class="po-pill ${statusClass}" style="margin-top:6px"><span class="dot" style="background:var(--po-${statusClass==='ok'?'green':statusClass==='danger'?'red':'yellow'})"></span>${statusLabel}</span>
        </div>
      </div>
    </div>`;
  }).join('');
};

// poLoad(); // Removido - já é chamado no DOMContentLoaded acima
})();
</script>

<!-- Modal de Configurações/Filtros -->
<div id="po-modal-config" class="po-modal" style="display:none">
  <div class="po-modal-box" style="max-width:600px">
    <div class="po-modal-header">
      <h5 class="po-modal-title">Configurações de Visualização</h5>
      <button class="po-btn-close" onclick="poFecharConfig()">×</button>
    </div>
    
    <div style="margin:20px 0">
      <h6 style="color:#0f172a;font-size:13px;font-weight:600;margin-bottom:12px">
        <i class="bi bi-building"></i> Centros de Custo Visíveis
      </h6>
      <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px;max-height:300px;overflow-y:auto">
        <div style="margin-bottom:10px">
          <input type="text" id="po-cfg-search-cc" placeholder="Buscar centro de custo..." 
                 oninput="poFilterCcList(this.value)"
                 style="width:100%;padding:6px 10px;border:1px solid #e2e8f0;border-radius:6px;font-size:13px;margin-bottom:8px">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:#2563eb;font-size:13px">
            <input type="checkbox" id="po-cfg-select-all" onchange="poToggleAllCc(this.checked)" style="width:16px;height:16px">
            <span style="font-weight:600">Selecionar / Desmarcar Todos</span>
          </label>
        </div>
        <div style="border-top:1px solid #e2e8f0;padding-top:10px;display:grid;gap:8px" id="po-cfg-cc-list">
          <!-- Preenchido via JavaScript -->
        </div>
      </div>
    </div>
    
    <div style="margin:20px 0">
      <h6 style="color:#0f172a;font-size:13px;font-weight:600;margin-bottom:12px">
        <i class="bi bi-buildings"></i> Obras Visíveis
      </h6>
      <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:12px;max-height:300px;overflow-y:auto">
        <div style="margin-bottom:10px">
          <input type="text" id="po-cfg-search-obras" placeholder="Buscar obra por código ou nome..." 
                 oninput="poFilterObrasList(this.value)"
                 style="width:100%;padding:6px 10px;border:1px solid #e2e8f0;border-radius:6px;font-size:13px;margin-bottom:8px">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:#2563eb;font-size:13px">
            <input type="checkbox" id="po-cfg-select-all-obras" onchange="poToggleAllObras(this.checked)" style="width:16px;height:16px">
            <span style="font-weight:600">Selecionar / Desmarcar Todas</span>
          </label>
        </div>
        <div style="border-top:1px solid #e2e8f0;padding-top:10px;display:grid;gap:8px" id="po-cfg-obras-list">
          <!-- Preenchido via JavaScript -->
        </div>
      </div>
    </div>
    
    <div class="po-modal-footer" style="display:flex;gap:10px;margin-top:20px">
      <button class="po-btn po-btn-primary" onclick="poSalvarConfig()">
        <i class="bi bi-check2"></i> Salvar Filtros
      </button>
      <button class="po-btn-secondary" onclick="poLimparFiltros()">
        <i class="bi bi-arrow-counterclockwise"></i> Limpar Filtros
      </button>
      <button class="po-btn-secondary" onclick="poFecharConfig()">Cancelar</button>
    </div>
  </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php require ROOT_PATH . '/app/Views/admin/layouts/app.php'; ?>

