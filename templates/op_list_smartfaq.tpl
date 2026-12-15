<{if $show_error=='1'}>
    <{$error|default:''}>
    <div class="mod-empty-state">
        <h3><{$smarty.const._MA_TADFAQ_NO_SFAQ}></h3>
    </div>
<{else}>
    <div class="mod-page-header">
        <div class="mod-page-title-wrap">
            <h2 class="mod-page-title">SmartFAQ</h2>
            <span class="mod-badge-soft"><{$item_count|default:0}></span>
        </div>
        <div class="mod-page-actions">
            <form action="copysfaq.php" method="post" class="m-0">
                <input type="hidden" name="op" value="copyfaq">
                <{$token_html|default:''}>
                <button type="submit" class="btn btn-mod-primary">
                    <i class="fa fa-file" aria-hidden="true"></i> copy all
                </button>
            </form>
        </div>
    </div>

    <table class="table table-hover"
        data-toggle="table"
        data-pagination="true"
        data-page-size="20"
        data-page-list="[10, 20, 50, 100, All]"
        data-search="true"
        data-mobile-responsive="true"
        data-sticky-header="true">
        <thead>
            <tr>
                <th scope="col" data-sortable="true">#</th>
                <th scope="col" data-sortable="true">categoryid</th>
                <th scope="col" data-sortable="true">parentid</th>
                <th scope="col" data-sortable="true">name</th>
                <th scope="col">description</th>
                <th scope="col" data-sortable="true">total</th>
                <th scope="col" data-sortable="true">weight</th>
                <th scope="col" data-sortable="true">created</th>
                <th scope="col" data-sortable="false">tools</th>
                <th scope="col" data-sortable="true">FAQs</th>
            </tr>
        </thead>
        <tbody>
            <{foreach item=faq from=$all_content}>
                <tr>
                    <td><{$faq.i}></td>
                    <td><{$faq.categoryid}></td>
                    <td><{$faq.parentid}></td>
                    <td><{$faq.name|escape:'html'}></td>
                    <td><{$faq.description|escape:'html'}></td>
                    <td><{$faq.total}></td>
                    <td><{$faq.weight}></td>
                    <td><{$faq.created}></td>
                    <td>
                        <{if $faq.exist==0}>
                            <span class="mod-badge-soft">done</span>
                        <{elseif $faq.exist > 0}>
                            <a href="copysfaq.php?op=listfaq&amp;categoryid=<{$faq.categoryid}>" class="btn <{if $faq.exist > 0 and $faq.faq_number==0}>btn-danger<{else}>btn-mod-outline<{/if}>">
                                <{$faq.exist}> FAQs
                            </a>
                        <{else}>
                            <form action="copysfaq.php" method="post" class="d-inline m-0">
                                <input type="hidden" name="op" value="copyfaq">
                                <input type="hidden" name="categoryid" value="<{$faq.categoryid}>">
                                <{$token_html|default:''}>
                                <button type="submit" class="btn btn-mod-primary">copy</button>
                            </form>
                        <{/if}>
                    </td>
                    <td><{$faq.faq_number}></td>
                </tr>
            <{/foreach}>
        </tbody>
    </table>
<{/if}>
