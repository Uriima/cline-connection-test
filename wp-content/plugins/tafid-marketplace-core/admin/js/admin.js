(function(){
    const cfg = window.tafidMarketplaceAdmin || {};
    function api(action, data) {
        data = data || {};
        data.action = action;
        data._nonce = cfg.nonce;
        return fetch(cfg.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {'Accept': 'application/json'},
            body: new URLSearchParams(data)
        }).then(r=>r.json());
    }

    function el(id){return document.getElementById(id);} 

    function renderMarkets() {
        const target = el('tafid-markets-app');
        if (!target) return;
        api('tafid_admin_list_markets').then(res=>{
            if (!res.success) { target.innerText = 'Error loading markets'; return; }
            const rows = res.data;
            let html = '<table class="widefat"><thead><tr><th>ID</th><th>Name</th><th>City</th><th>Active</th><th>Actions</th></tr></thead><tbody>';
            rows.forEach(m=>{
                html += `<tr><td>${m.id}</td><td>${m.name}</td><td>${m.city}</td><td>${m.is_active? 'Yes':'No'}</td><td><button class="button button-secondary tafid-delete-market" data-id="${m.id}">Delete</button></td></tr>`;
            });
            html += '</tbody></table>';
            target.innerHTML = html;
            // attach row click to populate form
            target.querySelectorAll('tbody tr').forEach(tr=>{
                tr.addEventListener('click', ()=>{
                    const id = tr.children[0].innerText;
                    api('tafid_admin_get_market', {id: id}).then(r=>{
                        if (!r.success) return;
                        const m = r.data;
                        el('market_id').value = m.id;
                        el('market_slug').value = m.slug;
                        el('market_name').value = m.name;
                        el('market_city').value = m.city;
                        el('market_country').value = m.country;
                        el('market_lat').value = m.lat;
                        el('market_lng').value = m.lng;
                        el('market_eta').value = m.eta;
                        el('market_specialty').value = m.specialty || '';
                        el('market_description').value = m.description || '';
                        el('market_image_url').value = m.image_url || '';
                        el('market_is_active').checked = m.is_active ? true : false;
                        document.getElementById('tafid-market-form-title').innerText = 'Edit market';
                    });
                });
            });
            // attach delete handlers
            target.querySelectorAll('.tafid-delete-market').forEach(btn=>{
                btn.addEventListener('click', (e)=>{
                    e.stopPropagation();
                    const id = btn.dataset.id;
                    if (!confirm('Delete this market? This will mark it inactive.')) return;
                    api('tafid_admin_delete_market', {id: id, _nonce: cfg.nonce}).then(r=>{
                        if (!r.success) { showMessage('Delete failed', 'error'); return; }
                        showMessage('Market deleted');
                        renderMarkets();
                    });
                });
            });
        });
    }

    function renderItems() {
        const target = el('tafid-items-app');
        if (!target) return;
        const marketId = target.dataset.marketId || 0;
        api('tafid_admin_list_items', {market_id: marketId}).then(res=>{
            if (!res.success) { target.innerText = 'Error loading items'; return; }
            const rows = res.data;
            let html = '<table class="widefat"><thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Active</th><th>Actions</th></tr></thead><tbody>';
            rows.forEach(i=>{
                html += `<tr><td>${i.id}</td><td>${i.name}</td><td>${i.category}</td><td>${i.price}</td><td>${i.is_active? 'Yes':'No'}</td><td><button class="button button-secondary tafid-delete-item" data-id="${i.id}">Delete</button></td></tr>`;
            });
            html += '</tbody></table>';
            target.innerHTML = html;
            target.querySelectorAll('tbody tr').forEach(tr=>{
                tr.addEventListener('click', ()=>{
                    const id = tr.children[0].innerText;
                    // fetch item by listing API not implemented; reuse list to populate by id
                    api('tafid_admin_list_items').then(r=>{
                        if (!r.success) return;
                        const item = r.data.find(x=>String(x.id) === String(id));
                        if (!item) return;
                        el('item_id').value = item.id;
                        el('item_market').value = item.market_id;
                        el('item_slug').value = item.item_slug;
                        el('item_name').value = item.name;
                        el('item_unit').value = item.unit || '';
                        el('item_category').value = item.category || '';
                        el('item_availability').value = item.availability || '';
                        el('item_image_url').value = item.image_url || '';
                        el('item_price').value = item.price || 0;
                        el('item_is_active').checked = item.is_active ? true : false;
                    });
                });
            });
            // attach delete handlers for items
            target.querySelectorAll('.tafid-delete-item').forEach(btn=>{
                btn.addEventListener('click', (e)=>{
                    e.stopPropagation();
                    const id = btn.dataset.id;
                    if (!confirm('Delete this product? This will mark it inactive.')) return;
                    api('tafid_admin_delete_item', {id: id, _nonce: cfg.nonce}).then(r=>{
                        if (!r.success) { showMessage('Delete failed', 'error'); return; }
                        showMessage('Item deleted');
                        renderItems();
                    });
                });
            });
        });
    }

    function showMessage(msg, type) {
        const wrap = document.querySelector('.wrap');
        if (!wrap) return;
        const elmsg = document.createElement('div');
        elmsg.className = 'notice notice-' + (type || 'success');
        elmsg.innerHTML = '<p>' + msg + '</p>';
        wrap.insertBefore(elmsg, wrap.firstChild);
        setTimeout(()=>elmsg.remove(), 4000);
    }

    // handle market form submit
    document.addEventListener('DOMContentLoaded', function(){
        const mform = el('tafid-market-form');
        if (mform) {
            mform.addEventListener('submit', function(e){
                e.preventDefault();
                const data = {};
                ['id','slug','name','city','country','lat','lng','eta','specialty','description','image_url','is_active'].forEach(k=>{
                    const eln = el(k==='id' ? 'market_id' : 'market_'+k);
                    if (!eln) return;
                    if (eln.type === 'checkbox') data[k] = eln.checked ? 1 : 0;
                    else data[k] = eln.value;
                });
                data._nonce = cfg.nonce;
                api('tafid_admin_save_market', data).then(r=>{
                    if (!r.success) { showMessage('Save failed', 'error'); return; }
                    showMessage('Market saved');
                    mform.reset();
                    document.getElementById('tafid-market-form-title').innerText = 'Add market';
                    renderMarkets();
                });
            });
        }

        const iform = el('tafid-item-form');
        if (iform) {
            iform.addEventListener('submit', function(e){
                e.preventDefault();
                const data = {};
                data.id = el('item_id').value || '';
                data.market_id = el('item_market').value || '';
                data.item_slug = el('item_slug').value || '';
                data.name = el('item_name').value || '';
                data.unit = el('item_unit').value || '';
                data.category = el('item_category').value || '';
                data.availability = el('item_availability').value || '';
                data.image_url = el('item_image_url').value || '';
                data.price = el('item_price').value || 0;
                data.is_active = el('item_is_active').checked ? 1 : 0;
                data._nonce = cfg.nonce;
                api('tafid_admin_save_item', data).then(r=>{
                    if (!r.success) { showMessage('Save failed', 'error'); return; }
                    showMessage('Item saved');
                    iform.reset();
                    renderItems();
                });
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function(){
        renderMarkets();
        renderItems();
    });

})();
