document.addEventListener('DOMContentLoaded', () => {
    const moneyInputs = document.querySelectorAll('[data-money]');
    moneyInputs.forEach(input => {
        input.addEventListener('blur', () => {
            const raw = String(input.value || '').replace(/[^0-9,.-]/g, '').replace('.', '').replace(',', '.');
            const value = Number(raw || 0);
            input.value = value.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        });
    });

    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', ev => {
            if (!confirm(el.getAttribute('data-confirm'))) ev.preventDefault();
        });
    });

    const tipoCliente = document.querySelector('[name="tipo_cliente"]');
    const blocoNovo = document.querySelector('#bloco-novo-cliente');
    const blocoExistente = document.querySelector('#bloco-cliente-existente');
    function toggleCliente(){
        if (!tipoCliente || !blocoNovo || !blocoExistente) return;
        const novo = tipoCliente.value === 'novo';
        blocoNovo.style.display = novo ? 'grid' : 'none';
        blocoExistente.style.display = novo ? 'none' : 'block';
    }
    if (tipoCliente) { tipoCliente.addEventListener('change', toggleCliente); toggleCliente(); }

    const itensWrap = document.querySelector('#itens-os');
    const addItem = document.querySelector('#add-item');
    const itemTemplate = document.querySelector('#item-template');

    function calcRow(row){
        const qtd = Number(row.querySelector('[name="qtd[]"]')?.value || 0);
        const valor = brToNumber(row.querySelector('[name="valor_unitario[]"]')?.value || 0);
        const total = qtd * valor;
        const totalInput = row.querySelector('[data-row-total]');
        if (totalInput) totalInput.value = total.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        calcTotal();
    }

    function brToNumber(v){
        return Number(String(v).replace(/[^0-9,.-]/g,'').replace(/\./g,'').replace(',', '.') || 0);
    }

    function calcTotal(){
        let subtotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const qtd = Number(row.querySelector('[name="qtd[]"]')?.value || 0);
            const valor = brToNumber(row.querySelector('[name="valor_unitario[]"]')?.value || 0);
            subtotal += qtd * valor;
        });
        const desconto = brToNumber(document.querySelector('[name="desconto"]')?.value || 0);
        const acrescimo = brToNumber(document.querySelector('[name="acrescimo"]')?.value || 0);
        const total = Math.max(0, subtotal - desconto + acrescimo);
        const subtotalEl = document.querySelector('[data-subtotal]');
        const totalEl = document.querySelector('[data-total]');
        if (subtotalEl) subtotalEl.textContent = subtotal.toLocaleString('pt-BR', {style:'currency', currency:'BRL'});
        if (totalEl) totalEl.textContent = total.toLocaleString('pt-BR', {style:'currency', currency:'BRL'});
    }

    function bindRow(row){
        row.querySelectorAll('input, select').forEach(el => el.addEventListener('input', () => calcRow(row)));
        const servicoSelect = row.querySelector('[name="servico_id[]"]');
        if (servicoSelect) {
            servicoSelect.addEventListener('change', () => {
                const opt = servicoSelect.options[servicoSelect.selectedIndex];
                const price = opt?.dataset?.preco;
                if (price) row.querySelector('[name="valor_unitario[]"]').value = Number(price).toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                calcRow(row);
            });
        }
        const remove = row.querySelector('.remove-item');
        if (remove) remove.addEventListener('click', () => { row.remove(); calcTotal(); });
        calcRow(row);
    }

    if (itensWrap) {
        itensWrap.querySelectorAll('.item-row').forEach(bindRow);
        ['desconto','acrescimo'].forEach(name => {
            const el = document.querySelector(`[name="${name}"]`);
            if (el) el.addEventListener('input', calcTotal);
        });
    }

    if (addItem && itemTemplate && itensWrap) {
        addItem.addEventListener('click', () => {
            const clone = itemTemplate.content.cloneNode(true);
            itensWrap.appendChild(clone);
            bindRow(itensWrap.querySelector('.item-row:last-child'));
        });
    }

    document.querySelectorAll('[data-print]').forEach(btn => btn.addEventListener('click', () => window.print()));
});
