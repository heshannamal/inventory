@canany(['manage product display settings','create product display settings','edit product display settings'])
<style>
#shopify-display-modal .modal-dialog{max-width:720px}
#shopify-display-modal .modal-title{font-weight:600;color:#14191d}
#shopify-display-modal .modal-content{border:0;border-radius:6px}
#shopify-display-modal .form-control{font-size:13px}
#shopify-display-modal label{font-size:13px;color:#14191d;font-weight:500}
#shopify-display-modal .display-image-slot{margin-bottom:12px}
#shopify-display-modal .display-preview{display:block;width:92px;height:92px;object-fit:contain;background:#f4f5f6;border:1px solid #e1e3e5;border-radius:4px;margin:8px auto 0}
#shopify-display-modal .display-preview[hidden]{display:none}
#shopify-display-modal .display-save{background:#47d6b6;color:white;border:0;padding:7px 14px;font-size:12px;font-weight:600}
#shopify-display-modal .display-save:disabled{opacity:.5}
</style>
<div class="modal fade" id="shopify-display-modal" tabindex="-1" role="dialog" aria-labelledby="shopify-display-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="shopify-display-form" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="shopify-display-title">Product Display Settings</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div id="shopify-display-error" class="alert alert-danger" role="alert" hidden></div>
                    <div id="shopify-display-success" class="alert alert-success" role="status" hidden></div>
                    <div id="shopify-display-loading" class="small text-muted mb-2" role="status">Loading Shopify product...</div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="display-sub-product">Sub Product <span class="text-danger">*</span></label><select id="display-sub-product" name="sub_product_id" class="form-control" required style="width:100%"><option value="">Search local product</option></select></div>
                        <div class="col-md-6 mb-3"><label for="display-inventory">Inventory Type <span class="text-danger">*</span></label><select id="display-inventory" name="inventory_type_id" class="form-control" required><option value="">Select inventory type</option></select></div>
                        <div class="col-md-6 mb-3"><label for="display-name">Display Product Name</label><input id="display-name" name="product_name" type="text" maxlength="255" class="form-control"></div>
                        <div class="col-md-6 mb-3"><label for="display-price">Display Product Price ($)</label><input id="display-price" name="product_price" type="number" min="0" max="99999999.99" step="0.01" class="form-control"></div>
                        @foreach(['product_main_image'=>'Product Main Image','product_sub_image_1'=>'Product Sub Image 1','product_sub_image_2'=>'Product Sub Image 2','product_sub_image_3'=>'Product Sub Image 3'] as $key=>$label)
                        <div class="col-md-6 display-image-slot" data-slot="{{ $key }}">
                            <label for="source-{{ $key }}">{{ $label }}</label>
                            <select id="source-{{ $key }}" name="sources[{{ $key }}]" class="form-control display-source mb-1"></select>
                            <input type="file" name="{{ $key }}" class="form-control display-upload" accept="image/jpeg,image/png,image/gif,image/webp" aria-label="Upload replacement for {{ $label }}">
                            <img class="display-preview" alt="{{ $label }}" hidden>
                        </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="existing_id" id="display-existing-id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="gray_button" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn display-save" id="shopify-display-save" disabled>SAVE CHANGES</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded',function(){
    const modal=document.getElementById('shopify-display-modal'), form=document.getElementById('shopify-display-form');
    if(!modal||!form)return;
    const jq=window.jQuery, sub=document.getElementById('display-sub-product'), inventory=document.getElementById('display-inventory');
    const name=document.getElementById('display-name'), price=document.getElementById('display-price'), existing=document.getElementById('display-existing-id');
    const error=document.getElementById('shopify-display-error'), success=document.getElementById('shopify-display-success'), loading=document.getElementById('shopify-display-loading'), save=document.getElementById('shopify-display-save');
    const slots=Array.from(modal.querySelectorAll('[data-slot]'));
    let context=null, endpoints=null, record=null, revision=0, ready=false, busy=false, opening=false;
    const message=(element,text)=>{element.textContent=text||'';element.hidden=!text;};
    const refresh=()=>{save.disabled=busy||!ready||!sub.value||!inventory.value;};
    const clearPreview=slot=>{if(slot.dataset.previewUrl){URL.revokeObjectURL(slot.dataset.previewUrl);delete slot.dataset.previewUrl;}};
    const showPreview=slot=>{
        clearPreview(slot);
        const source=slot.querySelector('.display-source').value, file=slot.querySelector('.display-upload').files[0], preview=slot.querySelector('.display-preview');
        let url='';
        if(file){url=URL.createObjectURL(file);slot.dataset.previewUrl=url;}
        else if(source==='keep')url=record?.images?.[slot.dataset.slot]||'';
        else url=context?.images?.find(img=>String(img.id)===source)?.url||'';
        if(url)preview.src=url;else preview.removeAttribute('src');
        preview.hidden=!url;
    };
    const populate=()=>{
        existing.value=record?.id||'';
        name.value=record ? (record.product_name??'') : (context?.title||'');
        price.value=record ? (record.product_price??'') : (context?.currency==='USD' ? (context.price??'') : '');
        slots.forEach((slot,index)=>{
            const select=slot.querySelector('.display-source');slot.querySelector('.display-upload').value='';
            select.replaceChildren(new Option('No image','none'));
            if(record?.images?.[slot.dataset.slot])select.add(new Option('Keep existing image','keep'));
            (context?.images||[]).forEach((img,i)=>select.add(new Option('Shopify image '+(i+1),String(img.id))));
            select.value=record?.images?.[slot.dataset.slot]?'keep':(context?.images?.[index]?String(context.images[index].id):'none');
            showPreview(slot);
        });
    };
    const json=async(url,options={})=>{
        const response=await fetch(url,{...options,headers:{Accept:'application/json',...(options.headers||{})}});
        const result=await response.json().catch(()=>({}));
        if(!response.ok)throw Error(result.message||'Unable to complete the request. Please try again.');
        return result;
    };
    const checkExisting=async()=>{
        if(opening||!context)return;
        const token=++revision;
        ready=false;refresh();message(error,'');message(success,'');
        if(!sub.value||!inventory.value){record=null;populate();message(loading,'Select a sub-product and inventory.');return;}
        message(loading,'Loading selected inventory settings...');
        try{
            const query=new URLSearchParams({sub_product_id:sub.value,inventory_type_id:inventory.value});
            const result=await json(endpoints.existing+'?'+query.toString());
            if(token!==revision)return;
            record=result.detail;populate();ready=true;message(loading,record?'Editing existing inventory-specific settings.':'');
            document.getElementById('shopify-display-title').textContent=record?'Edit Product Display Detail':'Add Product Display Detail';
        }catch(e){if(token===revision){message(error,e.message);message(loading,'');}}
        finally{if(token===revision)refresh();}
    };
    const initializeSelect=()=>{
        if(!jq||typeof jq.fn.select2!=='function')return;
        if(jq(sub).hasClass('select2-hidden-accessible'))jq(sub).select2('destroy');
        jq(sub).select2({width:'100%',dropdownParent:jq(modal),placeholder:'Search local product',ajax:{url:@json(route('shopify.local-products')),dataType:'json',delay:250,data:params=>({q:params.term||''}),processResults:r=>r}});
        jq(sub).off('change.shopifyDisplay').on('change.shopifyDisplay',checkExisting);
    };
    if(!jq||typeof jq.fn.select2!=='function')sub.addEventListener('change',checkExisting);
    inventory.addEventListener('change',checkExisting);
    slots.forEach(slot=>{
        slot.querySelector('.display-source').addEventListener('change',()=>{slot.querySelector('.display-upload').value='';showPreview(slot);});
        slot.querySelector('.display-upload').addEventListener('change',()=>showPreview(slot));
    });
    document.querySelectorAll('[data-display-settings]').forEach(button=>button.addEventListener('click',async()=>{
        if(busy)return;
        opening=true;ready=false;context=null;record=null;revision++;refresh();message(error,'');message(success,'');message(loading,'Loading Shopify product...');
        form.reset();sub.disabled=false;sub.replaceChildren(new Option('Search local product',''));inventory.replaceChildren(new Option('Select inventory type',''));slots.forEach(slot=>{clearPreview(slot);slot.querySelector('.display-preview').hidden=true;});
        endpoints={show:button.dataset.showUrl,existing:button.dataset.existingUrl,save:button.dataset.saveUrl};
        document.body.appendChild(modal);
        if(jq&&typeof jq.fn.modal==='function')jq(modal).modal('show');
        else if(window.bootstrap?.Modal){const instance=window.bootstrap.Modal.getOrCreateInstance(modal);instance.show();modal.querySelectorAll('[data-dismiss="modal"]').forEach(b=>b.onclick=()=>instance.hide());}
        else{opening=false;return;}
        const token=revision;
        try{
            const loaded=await json(endpoints.show);
            if(token!==revision)return;
            context=loaded;
            (context.inventories||[]).forEach(type=>inventory.add(new Option(type.name,String(type.id))));
            if(Array.from(inventory.options).some(o=>o.value==='2'))inventory.value='2';
            else if(context.default_inventory&&Array.from(inventory.options).some(o=>o.value===String(context.default_inventory)))inventory.value=String(context.default_inventory);
            else if(context.inventories?.length===1)inventory.value=String(context.inventories[0].id);
            if(context.matched){sub.add(new Option(context.matched.text,String(context.matched.id),true,true));sub.disabled=true;}
            initializeSelect();populate();
            if(!context.matched&&(!jq||typeof jq.fn.select2!=='function'))message(error,'Match this product on the Shopify product page before editing display settings.');
            opening=false;await checkExisting();
        }catch(e){if(token===revision){message(error,e.message);message(loading,'');opening=false;}}
    }));
    form.addEventListener('submit',async event=>{
        event.preventDefault();if(save.disabled)return;
        busy=true;refresh();message(error,'');message(success,'');message(loading,'Saving product display settings...');
        try{
            const payload=new FormData(form);payload.set('sub_product_id',sub.value);
            const result=await json(endpoints.save,{method:'POST',body:payload});
            await checkExisting();
            message(success,result.message);
        }catch(e){message(error,e.message);message(loading,'');}
        finally{busy=false;refresh();}
    });
});
</script>
@endcanany
