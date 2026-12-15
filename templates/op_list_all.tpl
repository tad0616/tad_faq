<div class="mod-page-header">
    <div class="mod-page-title-wrap">
        <h2 class="mod-page-title"><{$module_title|default:''|escape:'html'}></h2>
        <{if $cate_count|default:0 > 0}>
            <span class="mod-badge-soft"><{$cate_count}></span>
        <{/if}>
    </div>
    <{if $smarty.session.tad_faq_adm|default:false || $edit_power|default:false}>
        <div class="mod-page-actions">
            <a href="index.php?op=tad_faq_content_form" class="btn btn-mod-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            </a>
        </div>
    <{/if}>
</div>

<{if $cate_count|default:0 > 0}>
    <div class="mod-cate-grid">
        <{foreach from=$faq item=data}>
            <{if $data.counter|default:false}>
                <a href="index.php?fcsn=<{$data.fcsn}>" class="mod-cate-card">
                    <span class="mod-cate-title"><{$data.title|escape:'html'}></span>
                    <span class="mod-badge-count"><{$data.num}></span>
                </a>
            <{/if}>
        <{/foreach}>
    </div>
<{else}>
    <div class="mod-empty-state">
        <p class="mb-0"><{$smarty.const._MD_TADFAQ_ALL_FAQ}></p>
    </div>
<{/if}>
