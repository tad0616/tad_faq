<div class="mod-page-header">
    <div class="mod-page-title-wrap">
        <h2 class="mod-page-title"><{$smarty.const._MA_TADFAQ_CATE_INPUT_FORM}></h2>
        <{if $cate_count|default:0 > 0}>
            <span class="mod-badge-soft"><{$cate_count}></span>
        <{/if}>
    </div>
    <{if $fcsn|default:false}>
        <div class="mod-page-actions">
            <a href="main.php" class="btn btn-outline-dark">
                <i class="fa fa-arrow-left" aria-hidden="true"></i> <{$smarty.const._MA_TADFAQ_CATE_INPUT_FORM}>
            </a>
        </div>
    <{/if}>
</div>

<{if $all_content|default:false}>
    <{$jquery|default:''}>
    <script type="text/javascript">
        $(document).ready(function(){
            $('#sort').sortable({
                opacity: 0.6,
                cursor: 'move',
                update: function() {
                    var order = $(this).sortable('serialize') + '&XOOPS_TOKEN_REQUEST=' + encodeURIComponent('<{$xoops_token|default:''}>');
                    $.post('save_sort.php', order, function(theResponse){
                        $('#save_msg').html(theResponse);
                    });
                }
            });
        });
    </script>
    <div id="save_msg" class="mb-2" role="status" aria-live="polite"></div>

    <div class="table-responsive">
        <table class="table mod-table">
            <thead>
                <tr>
                    <th scope="col" style="width: 90px;"><{$smarty.const._MA_TADFAQ_SORT}></th>
                    <th scope="col"><{$smarty.const._MA_TADFAQ_TITLE}></th>
                    <th scope="col"><{$smarty.const._MA_TADFAQ_DESCRIPTION}></th>
                    <th scope="col"><{$smarty.const._MA_TADFAQ_ACCESS_POWER}></th>
                    <th scope="col"><{$smarty.const._MA_TADFAQ_EDIT_POWER}></th>
                    <th scope="col" style="width: 200px;"><{$smarty.const._TAD_FUNCTION}></th>
                </tr>
            </thead>
            <tbody id="sort">
                <{foreach from=$all_content item=faq}>
                    <tr id="tr_<{$faq.fcsn}>">
                        <td>
                            <span class="mod-drag-handle" title="<{$smarty.const._MA_TADFAQ_SORT}>">
                                <i class="fa fa-arrows-alt" aria-hidden="true"></i>
                                <span><{$faq.sort}></span>
                            </span>
                        </td>
                        <td class="fw-semibold"><{$faq.title|escape:'html'}></td>
                        <td><{$faq.description|escape:'html'}></td>
                        <td><{$faq.faq_read|escape:'html'}></td>
                        <td><{$faq.faq_edit|escape:'html'}></td>
                        <td>
                            <div class="mod-table-actions">
                                <a href="main.php?op=tad_faq_cate_form&amp;fcsn=<{$faq.fcsn}>" class="btn btn-warning">
                                    <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>
                                </a>
                                <button type="button" onclick="delete_tad_faq_cate_func(<{$faq.fcsn}>);" class="btn btn-danger">
                                    <i class="fa fa-trash" aria-hidden="true"></i> <{$smarty.const._TAD_DEL}>
                                </button>
                            </div>
                        </td>
                    </tr>
                <{/foreach}>
            </tbody>
        </table>
    </div>
<{/if}>

<div class="mod-panel">
    <div class="mod-section-header">
        <h3 class="mod-section-title">
            <{if $fcsn|default:false}>
                <i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._TAD_EDIT}>：<{$title|default:''|escape:'html'}>
            <{else}>
                <i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._TAD_ADD}>
            <{/if}>
        </h3>
    </div>

    <form action="main.php" method="post" id="myForm" enctype="multipart/form-data">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="cate_title">
                        <{$smarty.const._MA_TADFAQ_TITLE}>
                    </label>
                    <input type="text" name="title" id="cate_title" value="<{$title|default:''|escape:'html'}>" class="form-control" required>
                </div>

                <div class="mb-0">
                    <label class="form-label fw-semibold">
                        <{$smarty.const._MA_TADFAQ_CONTENT}>
                    </label>
                    <div>
                        <{$editor|default:''}>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="mod-perm-select-group">
                    <label><{$smarty.const._MA_TADFAQ_SET_ACCESS_POWER}></label>
                    <{$faq_read_group|default:''}>
                </div>
                <div class="mod-perm-select-group">
                    <label><{$smarty.const._MA_TADFAQ_SET_EDIT_POWER}></label>
                    <{$faq_edit_group|default:''}>
                </div>
                <div class="d-grid mt-3">
                    <input type="hidden" name="fcsn" value="<{$fcsn|default:''}>">
                    <input type="hidden" name="op" value="<{$op|default:''}>">
                    <{$token_html|default:''}>
                    <button type="submit" class="btn btn-mod-primary">
                        <i class="fa fa-floppy-disk" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
