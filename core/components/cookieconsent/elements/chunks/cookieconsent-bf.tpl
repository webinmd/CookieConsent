<div id="cc-root">
    <div class="cc-banner" id="cc-banner" role="region" aria-label="[[%cookieconsent_chunk_title]]" hidden>
        <div class="cc-banner__text">
            <p class="cc-banner__title">[[%cookieconsent_chunk_title]]</p>
            <p class="cc-banner__desc">[[%cookieconsent_chunk_description_bf? &policy_url=`[[~[[+policy_url]]? &scheme=`full`]]`]]</p>
        </div>
        <div class="cc-banner__actions"> 
            <button type="button" class="cc-btn cc-btn--link" id="cc-reject">[[%cookieconsent_chunk_btn_reject_all]]</button>
            <div class="cc-banner__actions--inner d-flex gap-10 w-100 justify-content-center mt-3">
                <button type="button" class="cc-btn cc-btn--dark" id="cc-accept">[[%cookieconsent_chunk_btn_accept_all]]</button>
                <button type="button" class="cc-btn cc-btn--dark cc-btn--settings" id="cc-settings">[[%cookieconsent_chunk_btn_settings]]</button>
            </div>
        </div>
    </div>

    <div class="cc-overlay" id="cc-overlay" hidden="">
        <div class="cc-modal" role="dialog" aria-modal="true" aria-labelledby="cc-modal-title" tabindex="-1">
            <div class="cc-modal__head">
                <h2 class="cc-modal__title" id="cc-modal-title">[[%cookieconsent_chunk_modal_title]]</h2>
                <button type="button" class="cc-close" id="cc-close" aria-label="Close">×</button>
            </div>
            <p class="cc-modal__intro">[[%cookieconsent_chunk_modal_intro_bf]]</p>
            
            <button type="button" class="cc-btn cc-btn--dark w-100 my-2" id="cc-accept2">[[%cookieconsent_chunk_btn_accept_all]]</button>
                
            <div class="cc-cat">
                <div class="cc-cat__info">
                    <p class="cc-cat__name">[[%cookieconsent_chunk_cat0_title]]</p>
                    <p class="cc-cat__desc">[[%cookieconsent_chunk_cat0_description]]</p>
                </div>
                <span class="cc-always">[[%cookieconsent_chunk_modal_active_always]]</span>
            </div>
            <div class="cc-cat">
                <div class="cc-cat__info">
                    <p class="cc-cat__name">[[%cookieconsent_chunk_cat1_title]]</p>
                    <p class="cc-cat__desc">[[%cookieconsent_chunk_cat1_description]]</p>
                </div>
                <button type="button" class="cc-toggle" role="switch" aria-checked="false" data-cat="analytics" aria-label="[[%cookieconsent_chunk_cat1_title]]"></button>
            </div>
            <div class="cc-cat">
                <div class="cc-cat__info">
                    <p class="cc-cat__name">[[%cookieconsent_chunk_cat2_title]]</p>
                    <p class="cc-cat__desc">[[%cookieconsent_chunk_cat2_description]]</p>
                </div>
                <button type="button" class="cc-toggle" role="switch" aria-checked="false" data-cat="marketing" aria-label="[[%cookieconsent_chunk_cat2_title]]"></button>
            </div>
            <div class="cc-cat">
                <div class="cc-cat__info">
                    <p class="cc-cat__name">[[%cookieconsent_chunk_cat3_title]]</p>
                    <p class="cc-cat__desc">[[%cookieconsent_chunk_cat3_description]]</p>
                </div>
                <button type="button" class="cc-toggle" role="switch" aria-checked="false" data-cat="functional" aria-label="[[%cookieconsent_chunk_cat3_title]]"></button>
            </div>
            <div class="cc-modal__actions">
                <button type="button" class="cc-btn cc-btn--dark cc-btn--save" id="cc-save">[[%cookieconsent_chunk_btn_save_settings]]</button>
                <button type="button" class="cc-btn cc-btn--ghost" id="cc-reject2">[[%cookieconsent_chunk_btn_refuse_all]]</button>
            </div>
        </div>
    </div>
</div>

<script type="text/plain" data-cc="analytics">
[[+ga:notempty=`
  gtag('js', new Date());
  gtag('config', '[[+ga]]');
`]]
[[+analytics]]
</script>

[[+marketing:notempty=`<script type="text/plain" data-cc="marketing">[[+marketing]]</script>`]]
[[+functional:notempty=`<script type="text/plain" data-cc="functional">[[+functional]]</script>`]]
[[+ga:notempty=`
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=[[+ga]]"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
`]]