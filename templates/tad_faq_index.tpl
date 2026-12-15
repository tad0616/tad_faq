<{$toolbar|default:''}>
<div class="mod-tad-faq">
    <{if $now_op|default:false}>
        <{include file="$xoops_rootpath/modules/tad_faq/templates/op_`$now_op`.tpl"}>
    <{/if}>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        if (typeof $.fn.tooltip === 'function') {
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });
</script>
