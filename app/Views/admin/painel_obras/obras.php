<?php $pageTitle = 'Obras — Painel Financeiro'; $currentPage = 'painel_obras'; ?>
<?php ob_start(); ?>
<link rel="stylesheet" href="/assets/css/painel-obras-light.css">
<style>
#ob{font-family:'Inter',system-ui,sans-serif;font-variant-numeric:tabular-nums;color:#0f172a;padding-bottom:48px}
#ob h5{color:#0f172a}
.ob-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.06)}
.ob-inp{background:#fff;border:1px solid #cbd5e1;color:#0f172a;border-radius:8px;padding:8px 12px;width:100%;outline:none;font-size:14px}
.ob-inp::placeholder{color:#64748b;opacity:1}
.ob-inp:focus{border-color:#3b82f6;box-shadow:0 0 0 2px rgba(59,130,246,.15)} .ob-inp option{background:#fff;color:#0f172a}
.ob-label{font-size:12px;color:#0f172a;font-weight:500;margin-bottom:4px;display:block}
.ob-btn-p{background:linear-gradient(135deg,#2563eb,#0891b2);color:#fff;border:none;border-radius:10px;padding:8px 18px;font-size:13px;font-weight:600;cursor:pointer}
.ob-btn-g{background:#fff;border:1px solid #cbd5e1;color:#0f172a;border-radius:10px;padding:8px 14px;font-size:13px;cursor:pointer}
.ob-btn-g:hover{background:#f1f5f9}
.ob-btn-d{background:#fee2e2;border:1px solid #fecaca;color:#b91c1c;border-radius:8px;padding:5px 10px;font-size:12px;cursor:pointer}
.ob-table{width:100%;border-collapse:collapse}
.ob-table th{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;color:#334155;background:#f8fafc;padding:10px 16px;border-bottom:1px solid #e2e8f0;text-align:left;white-space:nowrap}
.ob-table td{padding:11px 16px;border-bottom:1px solid #eef2f7;font-size:13px;color:#0f172a;vertical-align:middle}
.ob-table tr:last-child td{border-bottom:none}
.ob-table tbody tr:hover{background:#f1f5f9}
.ob-pill-ok{font-size:11px;font-weight:600;padding:2px 8px;border-radius:12px;background:#d1fae5;color:#047857}
.ob-pill-warn{font-size:11px;font-weight:600;padding:2px 8px;border-radius:12px;background:#fef3c7;color:#92400e}
.ob-pill-blue{font-size:11px;font-weight:600;padding:2px 8px;border-radius:12px;background:#dbeafe;color:#1d4ed8}
.ob-pill-gray{font-size:11px;font-weight:600;padding:2px 8px;border-radius:12px;background:#e2e8f0;color:#334155}
.ob-modal{display:none;position:fixed;inset:0;background:rgba(15,23,42,.45);z-index:1050;align-items:center;justify-content:center;padding:16px}
.ob-modal-box{background:#fff;color:#0f172a;border:1px solid #e2e8f0;border-radius:16px;width:100%;max-width:700px;max-height:90vh;overflow-y:auto;padding:28px;box-shadow:0 20px 50px rgba(15,23,42,.25)}
.ob-modal-box .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.ob-modal-box .col-full{grid-column:1/-1}
.ob-modal-box .col-third{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;grid-column:1/-1}
.ob-modal-box small{color:#475569}
.ob-cc-tag{background:#dbeafe;color:#1d4ed8;font-size:12px;padding:3px 10px;border-radius:20px;display:inline-flex;align-items:center;gap:6px;margin:2px}
.ob-subnav{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:16px}
.ob-subnav a{font-size:13px;padding:6px 14px;border-radius:8px;color:#334155;background:#fff;text-decoration:none;border:1px solid #e2e8f0;transition:all .15s}
.ob-subnav a:hover,.ob-subnav a.active{background:#dbeafe;color:#1d4ed8;border-color:#93c5fd}
.ob-warn{background:#fef3c7;border:1px solid #fcd34d;border-radius:10px;padding:10px 16px;font-size:13px;color:#78350f;margin-bottom:14px;display:flex;align-items:center;gap:8px}
.ob-tab{background:transparent;border:none;color:#334155;font-size:13px;padding:8px 16px;cursor:pointer;border-bottom:2px solid transparent;transition:all .15s}
.ob-tab:hover{color:#0f172a}
.ob-tab.active{color:#1d4ed8;border-bottom-color:#2563eb;font-weight:600}
.ob-tab-content{animation:obFadeIn .2s ease}
@keyframes obFadeIn{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}
.ob-custo-item{display:grid;grid-template-columns:1fr auto;gap:10px;align-items:center;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px 12px}
.ob-custo-item label{font-size:13px;color:#0f172a;margin:0}
.ob-custo-item input{max-width:160px}
</style>

<div id="ob">

<div class="ob-subnav">
  <a href="/admin/painel-obras"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="/admin/painel-obras/obras" class="active"><i class="bi bi-buildings"></i> Obras</a>
  <a href="/admin/painel-obras?confirmacoes=1"><i class="bi bi-check2-circle"></i> Confirmações de pagamento</a>
</div>

<?php if($pendentes>0): ?>
<div class="ob-warn">
  <i class="bi bi-exclamation-triangle-fill"></i>
  <?=$pendentes?> obra<?=$pendentes!==1?'s':''?> com informações pendentes (contratado, orçamento, centro de custo ou planilha do mês).
</div>
<?php endif; ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:10px">
  <h5 style="margin:0;color:#0f172a">Obras Cadastradas</h5>
  <button class="ob-btn-p" onclick="document.getElementById('ob-modal').style.display='flex'">
    <i class="bi bi-plus-circle"></i> Nova Obra
  </button>
</div>

<div style="display:flex;gap:10px;margin-bottom:14px;flex-wrap:wrap">
  <input type="text" id="ob-busca" class="ob-inp" style="max-width:280px" placeholder="Buscar por nome, código ou cliente" oninput="obFiltrar()">
  <select id="ob-tipo-f" class="ob-inp" style="max-width:160px" onchange="obFiltrar()">
    <option value="">Todos os tipos</option><option>Reforma</option><option>Construção</option>
  </select>
  <select id="ob-sit" class="ob-inp" style="max-width:160px" onchange="obFiltrar()">
    <option value="">Todas as situações</option>
    <option>Ativa</option><option>Concluída</option><option>Pausada</option><option>Cancelada</option>
  </select>
</div>

<div class="ob-card" style="overflow-x:auto">
  <table class="ob-table">
    <thead>
      <tr><th>Código</th><th>Nome</th><th>Tipo</th><th>Cliente</th><th style="text-align:right">Contratado</th><th>Situação</th><th>Completude</th><th></th></tr>
    </thead>
    <tbody id="ob-tbody">
    <?php foreach($obras as $o): $falta=$o['completude']['falta']; $ok=$o['completude']['completa']; ?>
      <tr data-nome="<?=strtolower(htmlspecialchars($o['nome']))?>"
          data-codigo="<?=strtolower(htmlspecialchars($o['codigo']))?>"
          data-cliente="<?=strtolower(htmlspecialchars($o['cliente']??''))?>"
          data-sit="<?=htmlspecialchars($o['situacao'])?>"
          data-tipo="<?=htmlspecialchars($o['tipo'])?>">
        <td><span style="color:#1d4ed8;font-weight:600"><?=htmlspecialchars($o['codigo'])?></span></td>
        <td style="font-weight:600"><?=htmlspecialchars($o['nome'])?></td>
        <td><?=$o['tipo']==='Reforma'?'<span style="color:#0e7490;background:#cffafe;font-size:11px;font-weight:600;padding:2px 8px;border-radius:8px">Reforma</span>':'<span style="color:#1d4ed8;background:#dbeafe;font-size:11px;font-weight:600;padding:2px 8px;border-radius:8px">Construção</span>'?></td>
        <td style="color:#475569"><?=htmlspecialchars($o['cliente']??'—')?></td>
        <td style="text-align:right"><?=$o['valor_contratado']>0?'R$ '.number_format($o['valor_contratado'],2,',','.'):'<a href="/admin/painel-obras/obras#" style="color:#1d4ed8;font-size:11px" onclick="obEditar('.json_encode($o).')">— Preencher</a>'?></td>
        <td><?php
          $sit=$o['situacao'];
          $sc=$sit==='Ativa'?'ob-pill-ok':($sit==='Concluída'?'ob-pill-blue':'ob-pill-gray');
          echo "<span class=\"{$sc}\">{$sit}</span>";
        ?></td>
        <td><?php if($ok):?>
          <span class="ob-pill-ok">Completa</span>
          <?php else:?>
          <span class="ob-pill-warn" title="Falta: <?=implode(', ',$falta)?>">Pendente: <?=implode(', ',$falta)?></span>
          <?php endif;?></td>
        <td style="white-space:nowrap">
          <button class="ob-btn-g" style="padding:4px 10px;font-size:12px" onclick='obEditar(<?=json_encode($o)?>)'><i class="bi bi-pencil"></i></button>
          <button class="ob-btn-d ms-1" onclick="obDel(<?=$o['id']?>,'<?=htmlspecialchars($o['nome'],ENT_QUOTES)?>')"><i class="bi bi-trash3"></i></button>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if(empty($obras)): ?>
      <tr><td colspan="8" style="text-align:center;padding:40px;color:#475569">
        Nenhuma obra cadastrada.
        <button class="ob-btn-p" style="margin-left:12px" onclick="document.getElementById('ob-modal').style.display='flex'">Cadastrar primeira obra</button>
      </td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<!-- Modal -->
<div id="ob-modal" class="ob-modal">
  <div class="ob-modal-box">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
      <h5 style="margin:0;color:#0f172a" id="ob-modal-title">Nova Obra</h5>
      <button style="background:none;border:none;color:#475569;font-size:20px;cursor:pointer" onclick="obFechar()">×</button>
    </div>
    <input type="hidden" id="ob-id">
    <input type="hidden" id="ob-custos-json" value="{}">
    <input type="hidden" id="ob-custos-sem-json" value="{}">
    
    <!-- Abas -->
    <div class="ob-tabs" style="display:flex;gap:4px;margin-bottom:20px;border-bottom:1px solid #e2e8f0">
      <button class="ob-tab active" data-tab="geral" onclick="obMudarAba('geral')">Informações Gerais</button>
      <button class="ob-tab" data-tab="financeiro" onclick="obMudarAba('financeiro')">Planejamento Financeiro</button>
      <button class="ob-tab" data-tab="custos" onclick="obMudarAba('custos')">Custos Previstos</button>
    </div>
    
    <!-- Aba Geral -->
    <div class="ob-tab-content" id="tab-geral">
    <div class="row">
      <div>
        <label class="ob-label">Código *</label>
        <input id="ob-codigo" class="ob-inp" placeholder="REF-07, CON-03, P002" style="text-transform:uppercase">
      </div>
      <div>
        <label class="ob-label">Situação *</label>
        <select id="ob-situacao" class="ob-inp"><option>Ativa</option><option>Concluída</option><option>Pausada</option><option>Cancelada</option></select>
      </div>
      <div class="col-full">
        <label class="ob-label">Nome *</label>
        <input id="ob-nome" class="ob-inp" placeholder="Nome completo da obra">
      </div>
      <div class="col-third">
        <div>
          <label class="ob-label">Tipo *</label>
          <select id="ob-tipo" class="ob-inp"><option>Reforma</option><option>Construção</option></select>
        </div>
        <div>
          <label class="ob-label">Cliente</label>
          <input id="ob-cliente" class="ob-inp" placeholder="Nome do cliente">
        </div>
        <div>
          <label class="ob-label">Responsável</label>
          <input id="ob-resp" class="ob-inp" placeholder="Nome">
        </div>
      </div>
      <div>
        <label class="ob-label">Valor Contratado *</label>
        <input id="ob-contratado" class="ob-inp" placeholder="R$ 0,00" oninput="fmtMoeda(this)">
      </div>
      <div>
        <label class="ob-label">Data do Contrato *</label>
        <input id="ob-dcontrato" type="date" class="ob-inp">
      </div>
      <div>
        <label class="ob-label">Data de Início</label>
        <input id="ob-dinicio" type="date" class="ob-inp">
      </div>
      <div>
        <label class="ob-label">Data Prev. Fim</label>
        <input id="ob-dfim" type="date" class="ob-inp">
      </div>
      <div class="col-full">
        <label class="ob-label">Centros de Custo do Nibo <small style="color:#475569">(vincula lançamentos à obra)</small></label>
        <div id="ob-cc-tags" style="display:flex;flex-wrap:wrap;gap:4px;margin-bottom:6px;min-height:28px"></div>
        <select id="ob-cc-sel" class="ob-inp" onchange="obAddCc()">
          <option value="">— Selecionar centro de custo —</option>
          <?php foreach($costCenters as $cc): ?>
          <option value="<?=htmlspecialchars($cc['id'])?>"><?=htmlspecialchars($cc['name'])?></option>
          <?php endforeach; ?>
        </select>
        <input type="hidden" id="ob-cc-json" value="[]">
      </div>
      <div class="col-full">
        <label class="ob-label">Códigos alternativos <small style="color:#475569">(separados por vírgula, ex.: ADM-105, P002)</small></label>
        <input id="ob-codalt" class="ob-inp" placeholder="ADM-105, P002">
      </div>
      <div class="col-full">
        <label class="ob-label">Observações</label>
        <textarea id="ob-obs" class="ob-inp" rows="2" placeholder="Observações gerais"></textarea>
      </div>
    </div>
    </div>
    
    <!-- Aba Financeiro -->
    <div class="ob-tab-content" id="tab-financeiro" style="display:none">
    <div class="row">
      <div>
        <label class="ob-label">Valor de Entrada</label>
        <input id="ob-entrada" class="ob-inp" placeholder="R$ 0,00" oninput="fmtMoeda(this)">
      </div>
      <div>
        <label class="ob-label">Número de Parcelas</label>
        <input id="ob-nparcelas" type="number" class="ob-inp" placeholder="Ex: 12" min="0">
      </div>
      <div>
        <label class="ob-label">Frequência de Parcelas</label>
        <select id="ob-freq" class="ob-inp">
          <option value="">Selecione</option>
          <option value="Semanal">Semanal</option>
          <option value="Quinzenal">Quinzenal</option>
          <option value="Mensal">Mensal</option>
          <option value="Bimestral">Bimestral</option>
          <option value="Trimestral">Trimestral</option>
          <option value="Personalizado">Personalizado</option>
        </select>
      </div>
      <div>
        <label class="ob-label">Carência (meses)</label>
        <input id="ob-carencia" type="number" class="ob-inp" placeholder="Ex: 2" min="0" value="0">
        <small style="color:#475569;font-size:11px">Meses antes da primeira parcela</small>
      </div>
      <div class="col-full">
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:12px;margin-top:8px">
          <div style="font-size:12px;color:#475569;margin-bottom:6px">Simulação de Parcelas</div>
          <div id="ob-sim-parcelas" style="font-size:13px;color:#0f172a">
            Preencha o valor contratado, número de parcelas e frequência para ver a simulação.
          </div>
        </div>
      </div>
    </div>
    </div>
    
    <!-- Aba Custos Previstos -->
    <div class="ob-tab-content" id="tab-custos" style="display:none">
    <div class="row">
      <div class="col-full">
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:14px;margin-bottom:16px">
          <div style="font-size:13px;font-weight:600;color:var(--po-blue-t);margin-bottom:6px">
            <i class="bi bi-info-circle"></i> Como funciona o controle de custos
          </div>
          <div style="font-size:12px;color:#475569;line-height:1.6">
            Defina o <strong>custo previsto</strong> para cada categoria abaixo. O sistema irá comparar automaticamente com os 
            <strong>lançamentos do Nibo</strong> vinculados a esta obra e mostrar no dashboard se você está dentro do orçamento ou se estourou.
          </div>
        </div>
      </div>
      <div class="col-full">
        <div style="margin-bottom:14px">
          <label class="ob-label">Categorias do Nibo</label>
          <small style="color:#475569;font-size:11px;display:block;margin-top:4px">
            As categorias são carregadas do Nibo. Preencha os valores previstos para cada uma que será utilizada nesta obra.
          </small>
        </div>
      </div>
      <div class="col-full">
        <input type="search" id="ob-custos-busca" class="ob-inp" placeholder="Buscar categoria (ex.: comissão, aluguel)" oninput="obFiltrarCustos()" autocomplete="off">
        <small id="ob-custos-busca-info" style="display:block;margin-top:4px;min-height:14px"></small>
      </div>
      <div class="col-full">
        <div id="ob-custos-list" style="display:grid;gap:10px">
          <!-- Categorias serão preenchidas dinamicamente -->
        </div>
      </div>
      <div class="col-full" style="margin-top:12px">
        <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:12px">
          <div style="display:flex;justify-content:space-between;align-items:center">
            <span style="font-size:12px;color:#475569">Total de Custos Previstos:</span>
            <span style="font-size:15px;font-weight:600;color:#92400e" id="ob-custos-total">R$ 0,00</span>
          </div>
        </div>
      </div>
      <div class="col-full" style="margin-top:16px">
        <label class="ob-label">Previsão semanal acumulativa</label>
        <small style="color:#475569;font-size:11px;display:block;margin:4px 0 10px">
          O previsto de cada categoria é dividido igualmente entre as semanas da obra (início → fim). O saldo não usado passa para a semana seguinte e o gasto efetivo vem do Nibo. Salve a obra para recalcular após alterar datas ou valores.
        </small>
        <div id="ob-prev-semanal" style="display:grid;gap:8px"></div>
      </div>
    </div>
    </div>
    
    <div id="ob-err" style="color:#b91c1c;font-size:13px;margin-top:10px;display:none"></div>
    <div style="display:flex;gap:10px;margin-top:16px">
      <button class="ob-btn-p" onclick="obSalvar()"><i class="bi bi-check2"></i> Salvar</button>
      <button class="ob-btn-g" onclick="obFechar()">Cancelar</button>
    </div>
  </div>
</div>

</div><!-- /ob -->
<script>
// Categorias por tipo de obra (será carregado do backend)
let obCategorias = {
  'Construção': [],
  'Reforma': []
};

// Carregar categorias do backend
fetch('/admin/painel-obras/obras/categorias').then(r=>r.json()).then(data=>{
  obCategorias = data;
}).catch(()=>console.warn('Falha ao carregar categorias'));

function obMudarAba(aba){
  document.querySelectorAll('.ob-tab').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.ob-tab-content').forEach(c=>c.style.display='none');
  document.querySelector(`[data-tab="${aba}"]`).classList.add('active');
  document.getElementById(`tab-${aba}`).style.display='block';
  
  if(aba==='custos'){
    obRenderCustos();
  }
}

function obRenderCustos(){
  const id = document.getElementById('ob-id').value;
  if (!id) {
    document.getElementById('ob-custos-list').innerHTML = '<div style="color:#475569;font-size:13px;padding:20px;text-align:center">Salve a obra primeiro para cadastrar custos previstos.</div>';
    return;
  }
  
  const custosAtuais = JSON.parse(document.getElementById('ob-custos-json')?.value||'{}');
  
  // Busca categorias do Nibo
  fetch('/admin/painel-obras/obras/categorias')
    .then(r => r.json())
    .then(data => {
      // Pega todas as categorias (Construção e Reforma são iguais agora)
      const cats = data.Construção || [];
      
      if (cats.length === 0) {
        document.getElementById('ob-custos-list').innerHTML = '<div style="color:#b45309;font-size:13px;padding:20px;text-align:center;background:#fffbeb;border:1px solid #fde68a;border-radius:8px"><i class="bi bi-exclamation-triangle-fill"></i> Nenhuma categoria encontrada no Nibo. Execute a sincronização primeiro.</div>';
        return;
      }
      
      const contaNome = {}; cats.forEach(c => { contaNome[c.nome] = (contaNome[c.nome]||0)+1; });
      const semAtuais = JSON.parse(document.getElementById('ob-custos-sem-json')?.value||'{}');
      const nSem = obTotalSemanas();
      const html = cats.map(cat => {
        const val = custosAtuais[cat.id] || '';
        const sj = semAtuais[cat.id] || [];
        const dup = contaNome[cat.nome] > 1 ? ` <small style="color:#b45309" title="Existem 2 categorias com este nome no Nibo. Preencha só a que você usa nos lançamentos.">⚠ ID …${obEsc(String(cat.id).slice(-6))}</small>` : '';
        return `<div class="ob-custo-item">
          <div>
            <label>${cat.nome}${dup}</label>
            <div class="ob-sem" style="margin-top:6px;font-size:12px;color:#475569;display:flex;align-items:center;gap:6px;flex-wrap:wrap" title="Em quais semanas da obra este valor é distribuído. Vazio = todas as semanas. Se não for gasto nessas semanas, o saldo continua acumulando para as seguintes.">
              Semanas: de
              <input type="number" min="1" ${nSem?`max="${nSem}"`:''} class="ob-inp" style="width:72px;padding:3px 6px;font-size:12px" placeholder="todas" data-sem-ini="${cat.id}" value="${sj[0]||''}" oninput="obSemMudou()">
              até
              <input type="number" min="1" ${nSem?`max="${nSem}"`:''} class="ob-inp" style="width:72px;padding:3px 6px;font-size:12px" placeholder="todas" data-sem-fim="${cat.id}" value="${sj[1]||''}" oninput="obSemMudou()">
              ${nSem?`<span>(a obra tem ${nSem} semanas)</span>`:'<span>(informe as datas da obra para ver o total de semanas)</span>'}
            </div>
          </div>
          <input type="text" class="ob-inp" data-cat-id="${cat.id}" 
                 value="${val ? fmtBRL(parseFloat(val)) : ''}" 
                 placeholder="R$ 0,00" 
                 oninput="fmtMoeda(this);obCalcCustosTotal()">
        </div>`;
      }).join('');
      
      document.getElementById('ob-custos-list').innerHTML = html || '<div style="color:#475569;text-align:center;padding:20px">Nenhuma categoria disponível.</div>';
      obCalcCustosTotal();
      obFiltrarCustos();
      obCarregarPrevisao(id);
    })
    .catch(err => {
      console.error('Erro ao carregar categorias:', err);
      document.getElementById('ob-custos-list').innerHTML = '<div style="color:#b91c1c;font-size:13px;padding:20px;text-align:center;background:#fef2f2;border:1px solid #fecaca;border-radius:8px"><i class="bi bi-x-circle-fill"></i> Erro ao carregar categorias do Nibo.</div>';
    });
}

function obEsc(s){return String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function obData(d){return d?d.split('-').reverse().join('/'):'';}

function obCarregarPrevisao(id){
  const box=document.getElementById('ob-prev-semanal');
  if(!box) return;
  box.innerHTML='<div style="color:#475569;font-size:12px">Calculando previsão semanal…</div>';
  fetch('/admin/painel-obras/obras/previsao-semanal?id='+encodeURIComponent(id))
    .then(r=>r.json())
    .then(d=>{
      if(!d.ok){box.innerHTML='<div style="color:#b91c1c;font-size:12px">'+obEsc(d.error||'Erro ao calcular.')+'</div>';return;}
      if(!d.configurada){box.innerHTML='<div style="color:#92400e;font-size:12px">'+obEsc(d.motivo)+'</div>';return;}
      if(!d.categorias.length){box.innerHTML='<div style="color:#475569;font-size:12px">Nenhum custo previsto salvo para distribuir.</div>';return;}
      const head='<div style="font-size:12px;color:#475569">Obra de '+obData(d.inicio)+' a '+obData(d.fim)+': '+d.total_semanas+' semanas'+(d.semana_atual>0?' (semana atual: '+d.semana_atual+')':' (ainda não iniciada)')+'</div>';
      box.innerHTML=head+d.categorias.map(c=>{
        const neg=c.saldo_atual!==null&&c.saldo_atual<0;
        const cor=neg?'#b91c1c':'#047857';
        let badge=c.saldo_atual===null?'':`<span style="color:${cor};font-weight:600">${neg?'Estouro ':'Saldo '}${fmtBRL(c.saldo_atual)}</span>`;
        if(c.alerta==='projetado') badge+=' <span style="color:#92400e;font-weight:600">· estouro projetado</span>';
        const linhas=c.semanas.map(s=>`<tr style="${s.saldo!==null&&s.saldo<0?'color:#b91c1c;':''}${s.futura?'opacity:.6;':''}${s.atual?'background:rgba(59,130,246,.12);':''}">
          <td>${s.semana}${s.atual?' ●':''}</td><td>${obData(s.inicio)} – ${obData(s.fim)}</td>
          <td style="text-align:right">${fmtBRL(s.orcado)}</td><td style="text-align:right">${fmtBRL(s.saldo_anterior)}</td>
          <td style="text-align:right">${fmtBRL(s.disponivel)}</td><td style="text-align:right">${fmtBRL(s.previsto)}</td>
          <td style="text-align:right">${fmtBRL(s.pago)}</td>
          <td style="text-align:right;font-weight:600">${s.saldo===null?(s.projetado===null?'—':`<span style="color:#475569;font-style:italic;font-weight:400" title="Projeção: semana ainda não ocorreu. Considera orçado acumulado menos pago e previsto já lançados.">${fmtBRL(s.projetado)}</span>`):fmtBRL(s.saldo)}</td>
          <td style="text-align:right">${s.projetado===null?'—':fmtBRL(s.projetado)}</td></tr>`).join('');
        return `<details style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:8px 12px">
          <summary style="cursor:pointer;display:flex;justify-content:space-between;gap:10px;font-size:13px;color:#0f172a">
            <span>${obEsc(c.categoria)} <small style="color:#475569">${fmtBRL(c.previsto_total)} · ${fmtBRL(c.orcado_semanal)}/sem${c.janela_parcial?' · semanas '+c.janela[0]+' a '+c.janela[1]:''}</small></span><span>${badge}</span>
          </summary>
          <div style="overflow-x:auto;margin-top:8px"><table style="width:100%;font-size:11px;color:#1e293b;border-collapse:collapse">
            <thead><tr style="color:#475569;text-align:left"><th>Sem.</th><th>Período</th><th style="text-align:right" title="Custo previsto distribuído na semana">Orçado</th><th style="text-align:right">Saldo ant.</th><th style="text-align:right">Disponível</th><th style="text-align:right" title="Programado e ainda NÃO pago (data prevista). Quando é pago, passa para a coluna Pago.">Previsto</th><th style="text-align:right" title="Despesas pagas (data do pagamento)">Pago</th><th style="text-align:right">Saldo</th><th style="text-align:right" title="Saldo descontando o previsto ainda não pago">Projetado</th></tr></thead>
            <tbody>${linhas}</tbody></table>
            <div style="font-size:10px;color:#475569;margin-top:4px">Cada lançamento conta só em um: Previsto (ainda não pago) ou Pago (já baixado). O saldo usa só o Pago; o Projetado também desconta o Previsto. Em semanas futuras, o Saldo aparece em cinza itálico e é a projeção.</div></div>
        </details>`;
      }).join('');
    })
    .catch(()=>{box.innerHTML='<div style="color:#b91c1c;font-size:12px">Falha ao carregar a previsão semanal.</div>';});
}

// Semanas da obra (mesma regra do servidor: dias de início a fim, de 7 em 7)
function obTotalSemanas(){
  const i=document.getElementById('ob-dinicio').value, f=document.getElementById('ob-dfim').value;
  if(!i||!f) return 0;
  const dias=Math.round((new Date(f+'T00:00:00Z')-new Date(i+'T00:00:00Z'))/86400000)+1;
  return dias>0?Math.ceil(dias/7):0;
}
function obSemMudou(){ /* validação ocorre ao salvar; aqui só mantém os valores */ }
function obColetaSemanas(){
  const out={}, N=obTotalSemanas();
  document.querySelectorAll('#ob-custos-list input[data-sem-ini]').forEach(ini=>{
    const id=ini.dataset.semIni;
    const fim=document.querySelector('#ob-custos-list input[data-sem-fim="'+id+'"]');
    let a=parseInt(ini.value,10)||0, b=parseInt(fim&&fim.value,10)||0;
    if(!a&&!b) return;
    if(!a) a=1; if(!b) b=N||a;
    out[id]=[a,b];
  });
  return out;
}
function obFiltrarCustos(){
  const norm=t=>String(t||'').normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
  const q=norm((document.getElementById('ob-custos-busca')||{}).value).trim();
  const itens=document.querySelectorAll('#ob-custos-list .ob-custo-item');
  let vis=0;
  itens.forEach(it=>{
    const ok=!q||norm(it.querySelector('label')?.textContent).includes(q);
    it.style.display=ok?'':'none';
    if(ok) vis++;
  });
  const info=document.getElementById('ob-custos-busca-info');
  if(info) info.textContent=q&&itens.length?(vis?vis+' de '+itens.length+' categorias (o total abaixo considera todas)':'Nenhuma categoria encontrada.'):'';
}

function obCalcCustosTotal(){
  let total=0;
  document.querySelectorAll('#ob-custos-list input').forEach(inp=>{
    const v=inp.value.replace(/[^\d,]/g,'').replace(',','.');
    total+=parseFloat(v)||0;
  });
  document.getElementById('ob-custos-total').textContent=fmtBRL(total);
}

function obSimularParcelas(){
  const contratado=document.getElementById('ob-contratado').value.replace(/[^\d,]/g,'').replace(',','.');
  const entrada=document.getElementById('ob-entrada').value.replace(/[^\d,]/g,'').replace(',','.');
  const nparcelas=parseInt(document.getElementById('ob-nparcelas').value)||0;
  const freq=document.getElementById('ob-freq').value;
  const carencia=parseInt(document.getElementById('ob-carencia').value)||0;
  
  const vContratado=parseFloat(contratado)||0;
  const vEntrada=parseFloat(entrada)||0;
  
  if(!vContratado||!nparcelas||!freq){
    document.getElementById('ob-sim-parcelas').innerHTML='Preencha o valor contratado, número de parcelas e frequência.';
    return;
  }
  
  const saldo=vContratado-vEntrada;
  const vParcela=saldo/nparcelas;
  
  let html=`<strong>Resumo:</strong><br>`;
  if(vEntrada>0) html+=`• Entrada: ${fmtBRL(vEntrada)}<br>`;
  html+=`• ${nparcelas}x de ${fmtBRL(vParcela)} (${freq})<br>`;
  if(carencia>0) html+=`• Carência: ${carencia} ${carencia===1?'mês':'meses'}<br>`;
  html+=`• Total a financiar: ${fmtBRL(saldo)}`;
  
  document.getElementById('ob-sim-parcelas').innerHTML=html;
}

// Adiciona listeners para simulação automática
['ob-contratado','ob-entrada','ob-nparcelas','ob-freq','ob-carencia'].forEach(id=>{
  const el=document.getElementById(id);
  if(el) el.addEventListener('input',obSimularParcelas);
  if(el) el.addEventListener('change',obSimularParcelas);
});

// Listener para mudança de tipo de obra
document.getElementById('ob-tipo')?.addEventListener('change',()=>{
  const abaAtiva=document.querySelector('.ob-tab.active')?.dataset.tab;
  if(abaAtiva==='custos') obRenderCustos();
});

const PO_FKEY='po_filtros'; // mesma chave do Dashboard
function obFiltrosLer(){try{return JSON.parse(localStorage.getItem(PO_FKEY)||'{}')||{};}catch(e){return {};}}
function obFiltrar(salvar){
  const q=document.getElementById('ob-busca').value.toLowerCase().trim();
  const tipo=document.getElementById('ob-tipo-f').value;
  const sit=document.getElementById('ob-sit').value;
  if(salvar!==false){
    try{localStorage.setItem(PO_FKEY,JSON.stringify(Object.assign(obFiltrosLer(),{busca:document.getElementById('ob-busca').value,tipo:tipo,obSit:sit})));}catch(e){}
  }
  document.querySelectorAll('#ob-tbody tr[data-nome]').forEach(tr=>{
    const ok=(!q||tr.dataset.nome.includes(q)||tr.dataset.codigo.includes(q)||tr.dataset.cliente.includes(q))&&(!tipo||tr.dataset.tipo===tipo)&&(!sit||tr.dataset.sit===sit);
    tr.style.display=ok?'':'none';
  });
}
(function(){
  const f=obFiltrosLer();
  if(f.busca) document.getElementById('ob-busca').value=f.busca;
  if(f.tipo) document.getElementById('ob-tipo-f').value=f.tipo;
  if(f.obSit) document.getElementById('ob-sit').value=f.obSit;
  obFiltrar(false);
})();
function obFechar(){
  document.getElementById('ob-modal').style.display='none';
  document.getElementById('ob-id').value='';
  document.getElementById('ob-cc-json').value='[]';
  document.getElementById('ob-cc-tags').innerHTML='';
  document.getElementById('ob-err').style.display='none';
  document.getElementById('ob-entrada').value='';
  document.getElementById('ob-nparcelas').value='';
  document.getElementById('ob-freq').value='';
  document.getElementById('ob-carencia').value='0';
  if(document.getElementById('ob-custos-json')) document.getElementById('ob-custos-json').value='{}';
  if(document.getElementById('ob-custos-sem-json')) document.getElementById('ob-custos-sem-json').value='{}';
  const cb=document.getElementById('ob-custos-busca'); if(cb) cb.value='';
  obMudarAba('geral');
}
function obEditar(o){
  document.getElementById('ob-modal-title').textContent='Editar Obra';
  document.getElementById('ob-id').value=o.id;
  document.getElementById('ob-codigo').value=o.codigo;
  document.getElementById('ob-nome').value=o.nome;
  document.getElementById('ob-tipo').value=o.tipo;
  document.getElementById('ob-situacao').value=o.situacao;
  document.getElementById('ob-cliente').value=o.cliente||'';
  document.getElementById('ob-resp').value=o.responsavel||'';
  document.getElementById('ob-contratado').value=o.valor_contratado>0?fmtBRL(o.valor_contratado):'';
  document.getElementById('ob-dcontrato').value=o.data_contrato||'';
  document.getElementById('ob-dinicio').value=o.data_inicio||'';
  document.getElementById('ob-dfim').value=o.data_prev_fim||'';
  document.getElementById('ob-obs').value=o.observacoes||'';
  document.getElementById('ob-codalt').value=JSON.parse(o.codigos_alt||'[]').join(', ');
  
  // Centros de custo
  const ccs=JSON.parse(o.centros_custo||'[]');
  document.getElementById('ob-cc-json').value=JSON.stringify(ccs);
  renderCcTags(ccs);
  
  // Dados financeiros
  document.getElementById('ob-entrada').value=o.valor_entrada>0?fmtBRL(o.valor_entrada):'';
  document.getElementById('ob-nparcelas').value=o.numero_parcelas||'';
  document.getElementById('ob-freq').value=o.frequencia_parcelas||'';
  document.getElementById('ob-carencia').value=o.carencia_meses||'0';
  
  // Custos previstos (será carregado via AJAX ou já vem no objeto)
  if(o.custos_previstos){
    const custos={};
    o.custos_previstos.forEach(c=>custos[c.categoria_nibo_id]=c.valor_previsto);
    document.getElementById('ob-custos-json').value=JSON.stringify(custos);
    const sem={};
    o.custos_previstos.forEach(c=>{ if(c.semana_inicio||c.semana_fim) sem[c.categoria_nibo_id]=[c.semana_inicio||'',c.semana_fim||'']; });
    document.getElementById('ob-custos-sem-json').value=JSON.stringify(sem);
  } else {
    document.getElementById('ob-custos-json').value='{}';
    document.getElementById('ob-custos-sem-json').value='{}';
  }
  
  obSimularParcelas();
  document.getElementById('ob-modal').style.display='flex';
}
function renderCcTags(ccs){
  const sel=document.getElementById('ob-cc-sel');
  document.getElementById('ob-cc-tags').innerHTML=ccs.map((id,i)=>{
    const opt=[...sel.options].find(o=>o.value===id);
    return `<span class="ob-cc-tag">${opt?opt.text:id} <span style="cursor:pointer" onclick="obRmCc(${i})">×</span></span>`;
  }).join('');
}
function obAddCc(){
  const sel=document.getElementById('ob-cc-sel');
  const val=sel.value; if(!val) return;
  const ccs=JSON.parse(document.getElementById('ob-cc-json').value||'[]');
  if(!ccs.includes(val)){ccs.push(val);document.getElementById('ob-cc-json').value=JSON.stringify(ccs);renderCcTags(ccs);}
  sel.value='';
}
function obRmCc(i){const ccs=JSON.parse(document.getElementById('ob-cc-json').value||'[]');ccs.splice(i,1);document.getElementById('ob-cc-json').value=JSON.stringify(ccs);renderCcTags(ccs);}
function obSalvar(){
  const id=document.getElementById('ob-id').value;
  const url=id?'/admin/painel-obras/obras/update':'/admin/painel-obras/obras/store';
  
  // Coleta custos previstos
  const custos={};
  document.querySelectorAll('#ob-custos-list input[data-cat-id]').forEach(inp=>{
    const v=inp.value.replace(/[^\d,]/g,'').replace(',','.');
    const val=parseFloat(v)||0;
    if(val>0) custos[inp.dataset.catId]=val;
  });
  
  const semanas=obColetaSemanas(), NS=obTotalSemanas();
  for(const k of Object.keys(semanas)){
    const [a,b]=semanas[k];
    if(!custos[k]) { delete semanas[k]; continue; }   // sem valor, janela não se aplica
    if(a>b || (NS && b>NS)){
      const e=document.getElementById('ob-err');
      const nome=(document.querySelector('#ob-custos-list input[data-cat-id="'+k+'"]')?.closest('.ob-custo-item')?.querySelector('label')?.textContent||'categoria').trim();
      e.textContent='Semanas inválidas em "'+nome+'": use de 1 até '+(NS||'N')+', com início menor ou igual ao fim.';
      e.style.display='block'; obMudarAba('custos'); return;
    }
  }
  const p=new URLSearchParams({id,
    codigo:document.getElementById('ob-codigo').value.trim().toUpperCase(),
    nome:document.getElementById('ob-nome').value.trim(),
    tipo:document.getElementById('ob-tipo').value,
    situacao:document.getElementById('ob-situacao').value,
    cliente:document.getElementById('ob-cliente').value.trim(),
    responsavel:document.getElementById('ob-resp').value.trim(),
    valor_contratado:document.getElementById('ob-contratado').value,
    data_contrato:document.getElementById('ob-dcontrato').value,
    data_inicio:document.getElementById('ob-dinicio').value,
    data_prev_fim:document.getElementById('ob-dfim').value,
    observacoes:document.getElementById('ob-obs').value.trim(),
    centros_custo:document.getElementById('ob-cc-json').value,
    codigos_alt:document.getElementById('ob-codalt').value,
    valor_entrada:document.getElementById('ob-entrada').value,
    numero_parcelas:document.getElementById('ob-nparcelas').value,
    frequencia_parcelas:document.getElementById('ob-freq').value,
    carencia_meses:document.getElementById('ob-carencia').value,
    custos_previstos:JSON.stringify(custos),
    custos_semanas:JSON.stringify(semanas)
  });
  fetch(url,{method:'POST',body:p}).then(r=>r.json()).then(res=>{
    if(!res.ok){const e=document.getElementById('ob-err');e.textContent=res.error||'Erro';e.style.display='block';return;}
    location.reload();
  }).catch(()=>{const e=document.getElementById('ob-err');e.textContent='Falha de conexão';e.style.display='block';});
}
function obDel(id,nome){
  if(!confirm('Excluir a obra "'+nome+'"?')) return;
  fetch('/admin/painel-obras/obras/delete',{method:'POST',body:new URLSearchParams({id})}).then(r=>r.json()).then(res=>{if(res.ok)location.reload();});
}
function fmtMoeda(el){let v=el.value.replace(/\D/g,'');v=(parseInt(v||'0')/100).toFixed(2);el.value='R$ '+v.replace('.',',').replace(/\B(?=(\d{3})+(?!\d))/g,'.');}
function fmtBRL(v){return 'R$ '+parseFloat(v).toFixed(2).replace('.',',').replace(/\B(?=(\d{3})+(?!\d))/g,'.');}
</script>
<?php $content = ob_get_clean(); ?>
<?php require ROOT_PATH . '/app/Views/admin/layouts/app.php'; ?>
