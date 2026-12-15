<div class="container-fluid mod-tad-faq mod-tad-faq-admin">
    <{if $now_op|default:false}>
        <{include file="$xoops_rootpath/modules/$xoops_dirname/templates/op_`$now_op`.tpl"}>
    <{/if}>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        if (typeof $.fn.tooltip === 'function') {
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });
</script>
