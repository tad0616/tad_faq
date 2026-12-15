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

    $(".faq_title").on('click', function (e) {
        let fqsn = $(this).data("sn");
        let content_id = "#faq_ans_" + fqsn;
        let $this = $(this);
        let isExpanded = $this.attr('aria-expanded') === 'true';

        // 立即切換狀態以符合實際動作
        $this.attr('aria-expanded', !isExpanded);

        $(content_id).slideToggle(function() {
            let isVisible = $(this).is(':visible');
            if (isVisible) {
                $(this).css("background-color", "#F4F9EA");
                $.post("ajax.php", { sn: fqsn }, function(data) {
                    if (data !== '') {
                        $("#counter_" + fqsn).text(data);
                    }
                });
            } else {
                $(this).css("background-color", "white");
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

<{if $cates|is_array && $cates|@count > 0}>
    <div class="alert alert-info">
        <div class="input-group">
            <div class="input-group-prepend input-group-addon">
                <label class="input-group-text" for="fcsn_select"><{$smarty.const._MD_TADFAQ_CHANGE_CATE}></label>
            </div>
            <select id="fcsn_select" class="form-control form-select" title="<{$smarty.const._MD_TADFAQ_SELECT_CATE}>">
            <{foreach from=$cates key=of_fcsn item=of_fcsn_cate}>
                <{foreach from=$of_fcsn_cate key=fcsn item=cate}>
                    <option value="<{$fcsn|default:''}>" <{if $smarty.get.fcsn|default:'' == $fcsn}>selected<{/if}>><{$cate.title|escape:'html'}></option>
                <{/foreach}>
            <{/foreach}>
            </select>
            <div class="input-group-append input-group-btn">
                <button type="button" class="btn btn-primary" onclick="location.href='index.php?fcsn='+$('#fcsn_select').val()"><{$smarty.const._TAD_GO|default:'GO'}></button>
            </div>
        </div>

    </div>
<{/if}>

<h2><{$cate_title|default:''|escape:'html'}></h2>

<{if $smarty.session.tad_faq_adm|default:false || $faq_edit_power|default:false}>
    <a href="index.php?op=tad_faq_content_form&fcsn=<{$fcsn|default:''}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></a>
<{/if}>

<{assign var="n" value=1}>
<div id="sort">
<{foreach from=$faq item=data}>
    <{if $data.enable|default:false || $smarty.session.tad_faq_adm|default:false || $edit_power|default:false}>
    <div class="faq-item" id="tr_<{$data.fqsn}>">
        <div class="well card card-body bg-light m-1 p-0 overflow-hidden">
            <div class="row no-gutters align-items-center">
                <div class="col-sm-10">
                    <button type="button" class="faq_title btn btn-link text-left text-start w-100 p-3 text-decoration-none border-0"
                        style="color: inherit; display: block; background: transparent;"
                        id="faq_title_<{$data.fqsn}>"
                        data-sn="<{$data.fqsn}>"
                        aria-expanded="false"
                        aria-controls="faq_ans_<{$data.fqsn}>">

                        <{if $data.enable=="1"}>
                        <{$n|default:''}>.
                        <{assign var="n" value=$n+1}>
                        <{else}>
                        ?.
                        <{/if}>
                        <{$data.title|escape:'html'}>
                    </button>
                </div>

                <div class="col-sm-2 text-right text-end p-2 d-flex justify-content-end align-items-center">
                    <{if $smarty.session.tad_faq_adm|default:false || $edit_power|default:false}>
                        <form action="index.php" method="post" class="m-0">
                            <input type="hidden" name="op" value="update_status">
                            <input type="hidden" name="fcsn" value="<{$fcsn|default:''}>">
                            <input type="hidden" name="fqsn" value="<{$data.fqsn}>">
                            <input type="hidden" name="enable" value="<{$data.update_enable}>">
                            <input type="hidden" name="XOOPS_TOKEN_REQUEST" value="<{$xoops_token|default:''}>">
                            <button type="submit" class="btn btn-info m-1 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;" title="<{$data.enable_txt}>" aria-label="<{$data.enable_txt}>：<{$data.title|escape:'html'}>"><i class="fa fa-power-off " aria-hidden="true"></i></button>
                        </form>
                        <{if $data.enable!="1"}>
                        <button type="button" onclick="delete_tad_faq_content_func(<{$data.fqsn}>);" class="btn btn-danger m-1 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}>：<{$data.title|escape:'html'}>"><i class="fa fa-trash" aria-hidden="true"></i></button>
                        <{/if}>
                        <a href="index.php?op=tad_faq_content_form&fqsn=<{$data.fqsn}>" class="btn btn-warning m-1 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;" title="<{$smarty.const._TAD_EDIT}>" aria-label="<{$smarty.const._TAD_EDIT}>：<{$data.title|escape:'html'}>"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                    <{/if}>
                    <span class="badge bg-dark mr-2 me-2" style="font-size: 1rem; padding: 0.5rem;"><span class="visually-hidden"><{$smarty.const._MD_TADFAQ_COUNTER}>：</span><span id="counter_<{$data.fqsn}>"><{$data.counter}></span></span>
                </div>
            </div>
        </div>

        <div id="faq_ans_<{$data.fqsn}>" class="well card card-body m-1 faq_content" style="line-height: 1.8; display: none;">
            <{$data.content}>
            <div class="text-right text-end mt-2">
                <button type="button" class="faq_close btn btn-sm btn-light border" data-sn="<{$data.fqsn}>">
                    <i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TADFAQ_CLOSE}>
                </button>
            </div>
        </div>
    </div>
    <{/if}>
<{/foreach}>
</div>
<div id="save_msg" role="status" aria-live="polite"></div>
