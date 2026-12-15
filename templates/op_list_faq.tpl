<script type="text/javascript">
$(document).ready(function(){
    <{if $smarty.session.tad_faq_adm|default:false}>
        $("#sort").sortable({ opacity: 0.6, cursor: "move", update: function() {
            var order = $(this).sortable("serialize");
            $.post("save_sort.php", order, function(theResponse){
                $("#save_msg").html(theResponse);
            });
        }
        });
    <{/if}>



    $(".faq_content").hide();

    $(".faq_title").on('click', function (e) {
        let fqsn = $(this).data("sn");
        let content_id = "#tr_" + fqsn + "_ans";
        let $this = $(this);
        let isExpanded = $this.attr('aria-expanded') === 'true';

        // 立即切換狀態以符合實際動作
        $this.attr('aria-expanded', !isExpanded);

        $(content_id).slideToggle(function() {
            let isVisible = $(this).is(':visible');
            if (isVisible) {
                $(this).css("background-color", "#F4F9EA");
                $.post("ajax.php", { sn: fqsn }, function(data) {
                    $("#counter_" + fqsn).html(data);
                });
            } else {
                $(this).css("background-color", "white");
            }
        });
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
                    <option value="<{$fcsn|default:''}>" <{if $smarty.get.fcsn == $fcsn}>selected<{/if}>><{$cate.title}></option>
                <{/foreach}>
            <{/foreach}>
            </select>
            <div class="input-group-append input-group-btn">
                <button type="button" class="btn btn-primary" onclick="location.href='index.php?fcsn='+$('#fcsn_select').val()"><{$smarty.const._TAD_GO|default:'GO'}></button>
            </div>
        </div>

    </div>
<{/if}>

<h2><{$cate_title|default:''}></h2>

<{if $smarty.session.tad_faq_adm|default:false || $faq_edit_power|default:false}>
    <a href="index.php?op=tad_faq_content_form&fcsn=<{$fcsn|default:''}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}></a>
<{/if}>

<{assign var="n" value=1}>
<div id="sort">
<{foreach from=$faq item=data}>
    <{if $data.enable|default:false || $smarty.session.tad_faq_adm|default:false || $edit_power|default:false}>
        <div class="well card card-body bg-light m-1 p-0 overflow-hidden">
            <div class="row no-gutters align-items-center">
                <div class="col-sm-10">
                    <button type="button" class="faq_title btn btn-link text-left text-start w-100 p-3 text-decoration-none border-0"
                        style="color: inherit; display: block; background: transparent;"
                        id="tr_<{$data.fqsn}>"
                        data-sn="<{$data.fqsn}>"
                        aria-expanded="false"
                        aria-controls="tr_<{$data.fqsn}>_ans"
                        aria-label="<{$smarty.const._MD_TADFAQ_FAQ_TITLE|default:'問題'}>: <{$data.title}>">

                        <{if $data.enable=="1"}>
                        <{$n|default:''}>.
                        <{assign var="n" value=$n+1}>
                        <{else}>
                        ?.
                        <{/if}>
                        <{$data.title}>
                    </button>
                </div>

                <div class="col-sm-2 text-right text-end p-2 d-flex justify-content-end align-items-center">
                    <{if $smarty.session.tad_faq_adm|default:false || $edit_power|default:false}>
                        <a href="index.php?op=update_status&fcsn=<{$fcsn|default:''}>&fqsn=<{$data.fqsn}>&enable=<{$data.update_enable}>" class="btn btn-info m-1 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;" title="<{$data.enable_txt}>" aria-label="<{$data.enable_txt}>"><i class="fa fa-power-off " aria-hidden="true"></i></a>
                        <{if $data.enable!="1"}>
                        <a href="javascript:delete_tad_faq_content_func(<{$data.fqsn}>);" class="btn btn-danger m-1 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;" title="<{$smarty.const._TAD_DEL}>" aria-label="<{$smarty.const._TAD_DEL}>"><i class="fa fa-trash" aria-hidden="true"></i></a>
                        <{/if}>
                        <a href="index.php?op=tad_faq_content_form&fqsn=<{$data.fqsn}>" class="btn btn-warning m-1 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;" title="<{$smarty.const._TAD_EDIT}>" aria-label="<{$smarty.const._TAD_EDIT}>"><i class="fa fa-pencil" aria-hidden="true"></i></a>
                    <{/if}>
                    <span class="badge bg-dark mr-2 me-2" id="counter_<{$data.fqsn}>" aria-label="<{$smarty.const._MD_TADFAQ_COUNTER|default:'點閱數'}>: <{$data.counter}>" style="font-size: 1rem; padding: 0.5rem;"><{$data.counter}></span>
                </div>
            </div>
        </div>

        <div id="tr_<{$data.fqsn}>_ans" class="well card card-body m-1 faq_content" style="line-height: 1.8; display: none;">
            <{$data.content}>
            <div class="text-right text-end mt-2">
                <button type="button" class="btn btn-sm btn-light border" onclick="$('#tr_<{$data.fqsn}>').click();" aria-label="<{$smarty.const._MD_TADFAQ_UNABLE|default:'關閉'}> <{$data.title}>">
                    <i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TADFAQ_UNABLE|default:'關閉'}>
                </button>
            </div>
        </div>
    <{/if}>
<{/foreach}>
</div>
<div id="save_msg"></div>