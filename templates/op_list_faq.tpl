<script type="text/javascript">
$(document).ready(function(){
    <{if $smarty.session.tad_faq_adm|default:false}>
        $("#sort").sortable({ items: "> .faq-item", opacity: 0.6, cursor: "move", update: function() {
            var order = $(this).sortable("serialize") + "&XOOPS_TOKEN_REQUEST=" + encodeURIComponent("<{$xoops_token|default:''}>");
            $.post("save_sort.php", order, function(theResponse){
                $("#save_msg").html(theResponse);
            });
        }
        });
    <{/if}>

    $(".faq_content").hide();

    $(".faq_title").on('click', function () {
        let fqsn = $(this).data("sn");
        let content_id = "#faq_ans_" + fqsn;
        let $this = $(this);
        let $item = $this.closest('.mod-faq-item');
        let isExpanded = $this.attr('aria-expanded') === 'true';

        // 立即切換狀態以符合實際動作
        $this.attr('aria-expanded', !isExpanded);
        $item.toggleClass('is-open', !isExpanded);

        $(content_id).slideToggle(200, function() {
            let isVisible = $(this).is(':visible');
            if (isVisible) {
                $.post("ajax.php", { sn: fqsn }, function(data) {
                    if (data !== '') {
                        $("#counter_" + fqsn).text(data);
                    }
                });
            }
        });
    });

    // 答案內的「關閉」按鈕：收合答案並把焦點移回問題
    $(".faq_close").on('click', function () {
        let $title = $("#faq_title_" + $(this).data("sn"));
        $title.trigger('click').trigger('focus');
    });
});
</script>

<div class="mod-page-header">
    <div class="mod-page-title-wrap">
        <h2 class="mod-page-title"><{$cate_title|default:''|escape:'html'}></h2>
        <span class="mod-badge-soft"><{$faq_count|default:0}></span>
    </div>
    <div class="mod-page-actions">
        <a href="index.php" class="btn btn-outline-dark">
            <i class="fa fa-list" aria-hidden="true"></i> <{$smarty.const._MD_TADFAQ_ALL_FAQ}>
        </a>
        <{if $smarty.session.tad_faq_adm|default:false || $faq_edit_power|default:false}>
            <a href="index.php?op=tad_faq_content_form&amp;fcsn=<{$fcsn|default:''}>" class="btn btn-mod-primary">
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            </a>
        <{/if}>
    </div>
</div>

<{if $has_cates|default:false}>
    <div class="mod-panel">
        <div class="mod-cate-switcher">
            <label for="fcsn_select"><i class="fa fa-folder-open" aria-hidden="true"></i> <{$smarty.const._MD_TADFAQ_CHANGE_CATE}></label>
            <select id="fcsn_select" class="form-select" title="<{$smarty.const._MD_TADFAQ_SELECT_CATE}>">
            <{foreach from=$cates key=of_fcsn item=of_fcsn_cate}>
                <{foreach from=$of_fcsn_cate key=cate_fcsn item=cate}>
                    <option value="<{$cate_fcsn|default:''}>" <{if $fcsn|default:'' == $cate_fcsn}>selected<{/if}>><{$cate.title|escape:'html'}></option>
                <{/foreach}>
            <{/foreach}>
            </select>
            <button type="button" class="btn btn-mod-primary" onclick="location.href='index.php?fcsn='+$('#fcsn_select').val()"><{$smarty.const._TAD_GO|default:'GO'}></button>
        </div>
    </div>
<{/if}>

<{assign var="n" value=1}>
<div id="sort" class="mod-faq-list">
<{foreach from=$faq item=data}>
    <{if $data.enable|default:false || $smarty.session.tad_faq_adm|default:false || $edit_power|default:false}>
    <div class="faq-item mod-faq-item<{if $data.enable!='1'}> is-disabled<{/if}>" id="tr_<{$data.fqsn}>">
        <div class="mod-faq-header">
            <button type="button" class="faq_title"
                id="faq_title_<{$data.fqsn}>"
                data-sn="<{$data.fqsn}>"
                aria-expanded="false"
                aria-controls="faq_ans_<{$data.fqsn}>">
                <span class="mod-faq-title-main">
                    <{if $data.enable=="1"}>
                        <span class="mod-faq-num">Q<{$n|default:''}></span>
                        <{assign var="n" value=$n+1}>
                    <{else}>
                        <span class="mod-faq-num">?</span>
                    <{/if}>
                    <span><{$data.title|escape:'html'}></span>
                </span>
                <i class="fa fa-chevron-down mod-faq-chevron" aria-hidden="true"></i>
            </button>

            <div class="mod-faq-meta">
                <{if $data.enable!="1"}>
                    <span class="mod-badge-disabled"><{$smarty.const._MD_TADFAQ_FAQ_UNABLE}></span>
                <{/if}>
                <span class="mod-faq-counter" title="<{$smarty.const._MD_TADFAQ_COUNTER}>">
                    <i class="fa fa-eye" aria-hidden="true"></i>
                    <span class="visually-hidden"><{$smarty.const._MD_TADFAQ_COUNTER}>：</span>
                    <span id="counter_<{$data.fqsn}>"><{$data.counter}></span>
                </span>

                <{if $smarty.session.tad_faq_adm|default:false || $edit_power|default:false}>
                    <form action="index.php" method="post" class="m-0">
                        <input type="hidden" name="op" value="update_status">
                        <input type="hidden" name="fcsn" value="<{$fcsn|default:''}>">
                        <input type="hidden" name="fqsn" value="<{$data.fqsn}>">
                        <input type="hidden" name="enable" value="<{$data.update_enable}>">
                        <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                        <button type="submit" class="btn btn-icon <{if $data.enable=='1'}>btn-mod-outline<{else}>btn-success<{/if}>" title="<{$data.enable_txt}>" aria-label="<{$data.enable_txt}>：<{$data.title|escape:'html'}>">
                            <i class="fa fa-power-off" aria-hidden="true"></i>
                        </button>
                    </form>
                    <a href="index.php?op=tad_faq_content_form&amp;fqsn=<{$data.fqsn}>" class="btn btn-icon btn-warning" title="<{$smarty.const._TAD_EDIT}>" aria-label="<{$smarty.const._TAD_EDIT}>：<{$data.title|escape:'html'}>">
                        <i class="fa fa-pencil" aria-hidden="true"></i>
                    </a>
                    <{if $data.enable!="1"}>
                        <button type="button" onclick="delete_tad_faq_content_func(<{$data.fqsn}>);" class="btn btn-icon btn-danger" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}>：<{$data.title|escape:'html'}>">
                            <i class="fa fa-trash" aria-hidden="true"></i>
                        </button>
                    <{/if}>
                <{/if}>
            </div>
        </div>

        <div id="faq_ans_<{$data.fqsn}>" class="faq_content" style="display: none;">
            <{$data.content}>
            <div class="mod-faq-answer-footer">
                <button type="button" class="faq_close btn btn-outline-dark" data-sn="<{$data.fqsn}>">
                    <i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TADFAQ_CLOSE}>
                </button>
            </div>
        </div>
    </div>
    <{/if}>
<{/foreach}>
</div>
<div id="save_msg" class="mt-2" role="status" aria-live="polite"></div>
