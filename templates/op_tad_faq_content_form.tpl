<div class="mod-page-header">
    <div class="mod-page-title-wrap">
        <h2 class="mod-page-title"><{$smarty.const._MD_TADFAQ_ADD_CONTENT}></h2>
    </div>
    <div class="mod-page-actions">
        <a href="index.php<{if $fcsn|default:false}>?fcsn=<{$fcsn}><{/if}>" class="btn btn-outline-dark">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._MD_TADFAQ_ALL_FAQ}>
        </a>
    </div>
</div>

<div class="mod-panel">
    <form action="index.php" method="post" id="myForm" enctype="multipart/form-data">
        <div class="row mb-3 align-items-center">
            <label class="col-sm-2 col-form-label text-sm-end" for="<{if $faq_cate_opt|default:false}>faq_fcsn<{else}>faq_new_cate<{/if}>">
                <{$smarty.const._MD_TADFAQ_CATE_MENU}>
            </label>
            <{if $faq_cate_opt|default:false}>
                <div class="col-sm-4 mb-2 mb-sm-0">
                    <select name="fcsn" id="faq_fcsn" size="1" class="form-select">
                        <{$faq_cate_opt|default:''}>
                    </select>
                </div>

                <{if $smarty.session.tad_faq_adm|default:false}>
                    <div class="col-sm-6">
                        <input type="text" name="new_cate" class="form-control" placeholder="<{$smarty.const._MD_TADFAQ_NEW_CATE}>" aria-label="<{$smarty.const._MD_TADFAQ_NEW_CATE}>">
                    </div>
                <{/if}>
            <{else}>
                <{if $smarty.session.tad_faq_adm|default:false}>
                    <div class="col-sm-10">
                        <input type="text" name="new_cate" id="faq_new_cate" class="form-control" placeholder="<{$smarty.const._MD_TADFAQ_NEW_CATE}>">
                    </div>
                <{/if}>
            <{/if}>
        </div>

        <div class="row mb-3 align-items-center">
            <label class="col-sm-2 col-form-label text-sm-end" for="faq_title">
                <{$smarty.const._MD_TADFAQ_FAQ_TITLE}>
            </label>
            <div class="col-sm-6 mb-2 mb-sm-0">
                <input type="text" name="title" id="faq_title" value="<{$title|default:''|escape:'html'}>" class="form-control" required>
            </div>
            <div class="col-sm-4">
                <div class="mod-radio-group">
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="enable" id="faq_enable_1" value="1" <{if $enable=='1'}>checked<{/if}>>
                        <label class="form-check-label" for="faq_enable_1"><{$smarty.const._MD_TADFAQ_FAQ_ENABLE}></label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="radio" name="enable" id="faq_enable_0" value="0" <{if $enable=='0'}>checked<{/if}>>
                        <label class="form-check-label" for="faq_enable_0"><{$smarty.const._MD_TADFAQ_FAQ_UNABLE}></label>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <label class="col-sm-2 col-form-label text-sm-end">
                <{$smarty.const._MD_TADFAQ_CONTENT}>
            </label>
            <div class="col-sm-10">
                <{$editor|default:''}>
            </div>
        </div>

        <div class="text-center">
            <input type="hidden" name="fqsn" value="<{$fqsn|default:''}>">
            <input type="hidden" name="op" value="<{$op|default:''}>">
            <{$token_html|default:''}>
            <button type="submit" class="btn btn-mod-primary px-4">
                <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
            </button>
        </div>
    </form>
</div>
